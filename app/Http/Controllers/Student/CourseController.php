<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Resources\CourseResource;
use App\Http\Resources\LessonResource;
use App\Http\Resources\SessionResource;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Session;
use App\Services\CourseService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use OpenApi\Attributes as OA;

class CourseController extends Controller
{
    public function __construct(private CourseService $courseService) {}

    #[OA\Get(
        path: '/courses',
        summary: 'List published courses with filters',
        tags: ['Courses (Public)'],
        parameters: [
            new OA\Parameter(name: 'search', in: 'query', description: 'Search in title/description', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'min_price', in: 'query', schema: new OA\Schema(type: 'number')),
            new OA\Parameter(name: 'max_price', in: 'query', schema: new OA\Schema(type: 'number')),
            new OA\Parameter(name: 'sort', in: 'query', schema: new OA\Schema(type: 'string', enum: ['price', 'created_at', 'title'])),
            new OA\Parameter(name: 'direction', in: 'query', schema: new OA\Schema(type: 'string', enum: ['asc', 'desc'])),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Paginated list of courses', content: new OA\JsonContent(type: 'array', items: new OA\Items(ref: '#/components/schemas/Course'))),
        ],
    )]
    public function index(): AnonymousResourceCollection
    {
        $filters = request()->only(['search', 'min_price', 'max_price', 'sort', 'direction']);
        $courses = $this->courseService->listPublished($filters);

        return CourseResource::collection($courses);
    }

    #[OA\Get(
        path: '/courses/{course}',
        summary: 'Get course details with lessons and sessions',
        tags: ['Courses (Public)'],
        parameters: [
            new OA\Parameter(name: 'course', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Course details', content: new OA\JsonContent(ref: '#/components/schemas/Course')),
            new OA\Response(response: 404, description: 'Course not found'),
        ],
    )]
    public function show(Course $course): CourseResource
    {
        $this->authorize('view', $course);

        return new CourseResource(
            $course->load(['instructor:id,name,role,created_at', 'lessons.sessions'])
        );
    }

    #[OA\Get(
        path: '/courses/{course}/lessons',
        summary: 'Get course lessons (requires enrollment)',
        security: [['bearerAuth' => []], ['enrollment' => []]],
        tags: ['Student (Enrolled)'],
        parameters: [
            new OA\Parameter(name: 'course', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'List of lessons', content: new OA\JsonContent(type: 'array', items: new OA\Items(ref: '#/components/schemas/Lesson'))),
            new OA\Response(response: 403, description: 'Not enrolled'),
        ],
    )]
    public function lessons(Course $course): AnonymousResourceCollection
    {
        $lessons = $course->lessons()->with('sessions')->get();

        return LessonResource::collection($lessons);
    }

    #[OA\Get(
        path: '/courses/{course}/lessons/{lesson}/sessions',
        summary: 'Get sessions for a lesson (requires enrollment)',
        security: [['bearerAuth' => []], ['enrollment' => []]],
        tags: ['Student (Enrolled)'],
        parameters: [
            new OA\Parameter(name: 'course', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'lesson', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'List of sessions', content: new OA\JsonContent(type: 'array', items: new OA\Items(ref: '#/components/schemas/Session'))),
            new OA\Response(response: 403, description: 'Not enrolled'),
        ],
    )]
    public function sessions(Course $course, Lesson $lesson): AnonymousResourceCollection
    {
        $sessions = $lesson->sessions()->get();

        return SessionResource::collection($sessions);
    }

    #[OA\Get(
        path: '/courses/{course}/sessions/{session}/content',
        summary: 'Get session full content (requires enrollment)',
        security: [['bearerAuth' => []], ['enrollment' => []]],
        tags: ['Student (Enrolled)'],
        parameters: [
            new OA\Parameter(name: 'course', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'session', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Session with content', content: new OA\JsonContent(ref: '#/components/schemas/Session')),
            new OA\Response(response: 403, description: 'Not enrolled'),
        ],
    )]
    public function sessionContent(Course $course, Session $session): SessionResource
    {
        return new SessionResource(
            $session->load('video', 'assignment', 'exam')
        );
    }
}
