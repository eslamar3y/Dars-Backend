<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Services\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class StripeController extends Controller
{
    public function __construct(private PaymentService $paymentService) {}

    #[OA\Post(
        path: '/courses/{course}/checkout',
        summary: 'Checkout and pay for a course (student)',
        security: [['bearerAuth' => []]],
        tags: ['Student'],
        parameters: [
            new OA\Parameter(name: 'course', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Enrolled (free course) or Stripe Checkout URL', content: new OA\JsonContent(oneOf: [
                new OA\Schema(ref: '#/components/schemas/MessageResponse'),
                new OA\Schema(ref: '#/components/schemas/CheckoutResponse'),
            ])),
            new OA\Response(response: 409, description: 'Already enrolled'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        ],
    )]
    public function checkout(Course $course): JsonResponse
    {
        $student = auth()->user();

        if ($student->isEnrolledIn($course)) {
            return response()->json(['message' => 'Already enrolled.'], 409);
        }

        if ($course->isFree()) {
            Enrollment::firstOrCreate([
                'student_id' => $student->id,
                'course_id' => $course->id,
            ], ['enrolled_at' => now()]);

            return response()->json(['message' => 'Enrolled successfully (free course).']);
        }

        $data = $this->paymentService->createCheckoutSession($student, $course);

        return response()->json($data);
    }

    #[OA\Post(
        path: '/stripe/webhook',
        summary: 'Stripe webhook endpoint (no auth)',
        tags: ['Stripe'],
        responses: [
            new OA\Response(response: 200, description: 'Webhook processed', content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse')),
            new OA\Response(response: 400, description: 'Webhook error'),
        ],
    )]
    public function webhook(Request $request): JsonResponse
    {
        try {
            $this->paymentService->handleWebhook(
                $request->getContent(),
                $request->header('Stripe-Signature')
            );
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }

        return response()->json(['status' => 'ok']);
    }
}
