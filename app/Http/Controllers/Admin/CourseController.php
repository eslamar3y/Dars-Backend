<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Services\CourseService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use OpenApi\Attributes as OA;

class CourseController extends Controller
{
    public function __construct(private CourseService $courseService) {}

    #[OA\Get(
        path: '/admin/courses',
        summary: 'List all courses (admin)',
        security: [['bearerAuth' => []]],
        tags: ['Admin'],
        responses: [
            new OA\Response(response: 200, description: 'Paginated list of all courses', content: new OA\JsonContent(type: 'array', items: new OA\Items(ref: '#/components/schemas/Course'))),
            new OA\Response(response: 403, description: 'Forbidden'),
        ],
    )]
    public function index(): AnonymousResourceCollection
    {
        $courses = Course::with(['instructor:id,name,role,created_at'])
            ->withCount('enrollments')
            ->latest()
            ->paginate(20);

        return \App\Http\Resources\CourseResource::collection($courses);
    }

    #[OA\Get(
        path: '/admin/courses/pending',
        summary: 'List courses pending admin approval',
        security: [['bearerAuth' => []]],
        tags: ['Admin'],
        responses: [
            new OA\Response(response: 200, description: 'Paginated list of pending courses'),
            new OA\Response(response: 403, description: 'Forbidden'),
        ],
    )]
    public function pending(): AnonymousResourceCollection
    {
        $courses = Course::pendingApproval()
            ->with(['instructor:id,name,role,created_at'])
            ->withCount('enrollments')
            ->latest()
            ->paginate(20);

        return \App\Http\Resources\CourseResource::collection($courses);
    }

    #[OA\Post(
        path: '/admin/courses/{course}/approve',
        summary: 'Approve a course',
        security: [['bearerAuth' => []]],
        tags: ['Admin'],
        parameters: [
            new OA\Parameter(name: 'course', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Course approved'),
            new OA\Response(response: 403, description: 'Forbidden'),
        ],
    )]
    public function approve(Course $course): JsonResponse
    {
        $course = $this->courseService->approve($course);

        return response()->json([
            'message' => 'Course approved successfully.',
            'course' => new \App\Http\Resources\CourseResource($course),
        ]);
    }
}
