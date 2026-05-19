<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Resources\CourseResource;
use App\Services\EnrollmentService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use OpenApi\Attributes as OA;

class EnrollmentController extends Controller
{
    public function __construct(private EnrollmentService $enrollmentService) {}

    #[OA\Get(
        path: '/my-courses',
        summary: 'Get my enrolled courses (student)',
        security: [['bearerAuth' => []]],
        tags: ['Student'],
        responses: [
            new OA\Response(response: 200, description: 'Paginated list of enrolled courses', content: new OA\JsonContent(type: 'array', items: new OA\Items(ref: '#/components/schemas/Course'))),
        ],
    )]
    public function index(): AnonymousResourceCollection
    {
        $courses = $this->enrollmentService->getStudentCourses(auth()->user());

        return CourseResource::collection($courses);
    }
}
