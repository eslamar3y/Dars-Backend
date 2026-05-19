<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Session;
use App\Services\ProgressService;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class ProgressController extends Controller
{
    public function __construct(private ProgressService $progressService) {}

    #[OA\Post(
        path: '/courses/{course}/sessions/{session}/complete',
        summary: 'Mark a session as completed (student)',
        security: [['bearerAuth' => []], ['enrollment' => []]],
        tags: ['Student - Progress'],
        parameters: [
            new OA\Parameter(name: 'course', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'session', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Session marked as completed', content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse')),
            new OA\Response(response: 403, description: 'Not enrolled'),
        ],
    )]
    public function complete(Course $course, Session $session): JsonResponse
    {
        $student = auth()->user();

        $this->progressService->completeSession($student, $session);

        return response()->json(['message' => 'Session marked as completed.']);
    }

    #[OA\Get(
        path: '/courses/{course}/progress',
        summary: 'Get course progress (student)',
        security: [['bearerAuth' => []], ['enrollment' => []]],
        tags: ['Student - Progress'],
        parameters: [
            new OA\Parameter(name: 'course', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Course progress', content: new OA\JsonContent(ref: '#/components/schemas/ProgressResponse')),
            new OA\Response(response: 403, description: 'Not enrolled'),
        ],
    )]
    public function progress(Course $course): JsonResponse
    {
        $student = auth()->user();

        $data = $this->progressService->getCourseProgress($student, $course);

        return response()->json($data);
    }
}
