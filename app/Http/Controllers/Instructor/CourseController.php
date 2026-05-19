<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Course\StoreCourseRequest;
use App\Http\Requests\Course\UpdateCourseRequest;
use App\Http\Resources\CourseResource;
use App\Models\Course;
use App\Services\CourseService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use OpenApi\Attributes as OA;

class CourseController extends Controller
{
    public function __construct(private CourseService $courseService) {}

    #[OA\Get(
        path: '/instructor/courses',
        summary: 'List my courses (instructor)',
        security: [['bearerAuth' => []]],
        tags: ['Instructor - Courses'],
        responses: [
            new OA\Response(response: 200, description: 'Paginated list of instructor courses', content: new OA\JsonContent(type: 'array', items: new OA\Items(ref: '#/components/schemas/Course'))),
        ],
    )]
    public function index(): AnonymousResourceCollection
    {
        $courses = auth()->user()
            ->courses()
            ->withCount('enrollments')
            ->with('lessons')
            ->latest()
            ->paginate(15);

        return CourseResource::collection($courses);
    }

    #[OA\Post(
        path: '/instructor/courses',
        summary: 'Create a new course (instructor)',
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(mediaType: 'multipart/form-data', schema: new OA\Schema(ref: '#/components/schemas/StoreCourseRequest'))),
        tags: ['Instructor - Courses'],
        responses: [
            new OA\Response(response: 201, description: 'Course created', content: new OA\JsonContent(ref: '#/components/schemas/Course')),
            new OA\Response(response: 422, description: 'Validation error'),
        ],
    )]
    public function store(StoreCourseRequest $request): CourseResource
    {
        $course = $this->courseService->createForInstructor(
            auth()->user(),
            $request->validated()
        );

        return new CourseResource($course);
    }

    #[OA\Get(
        path: '/instructor/courses/{course}',
        summary: 'Get course details (instructor)',
        security: [['bearerAuth' => []]],
        tags: ['Instructor - Courses'],
        parameters: [
            new OA\Parameter(name: 'course', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Course details', content: new OA\JsonContent(ref: '#/components/schemas/Course')),
            new OA\Response(response: 403, description: 'Forbidden'),
        ],
    )]
    public function show(Course $course): CourseResource
    {
        $this->authorize('view', $course);

        return new CourseResource($course->load('lessons.sessions'));
    }

    #[OA\Put(
        path: '/instructor/courses/{course}',
        summary: 'Update a course (instructor)',
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(mediaType: 'multipart/form-data', schema: new OA\Schema(ref: '#/components/schemas/UpdateCourseRequest'))),
        tags: ['Instructor - Courses'],
        parameters: [
            new OA\Parameter(name: 'course', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Course updated', content: new OA\JsonContent(ref: '#/components/schemas/Course')),
            new OA\Response(response: 403, description: 'Forbidden'),
        ],
    )]
    public function update(UpdateCourseRequest $request, Course $course): CourseResource
    {
        $this->authorize('update', $course);

        $updated = $this->courseService->update($course, $request->validated());

        return new CourseResource($updated);
    }

    #[OA\Delete(
        path: '/instructor/courses/{course}',
        summary: 'Delete a course (instructor)',
        security: [['bearerAuth' => []]],
        tags: ['Instructor - Courses'],
        parameters: [
            new OA\Parameter(name: 'course', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Course deleted', content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse')),
            new OA\Response(response: 403, description: 'Forbidden'),
        ],
    )]
    public function destroy(Course $course): JsonResponse
    {
        $this->authorize('delete', $course);

        $course->delete();

        return response()->json(['message' => 'Course deleted.']);
    }

    #[OA\Get(
        path: '/instructor/courses/{course}/students',
        summary: 'Get enrolled students for a course (instructor)',
        security: [['bearerAuth' => []]],
        tags: ['Instructor - Courses'],
        parameters: [
            new OA\Parameter(name: 'course', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Paginated list of enrolled students'),
            new OA\Response(response: 403, description: 'Forbidden'),
        ],
    )]
    public function students(Course $course): JsonResponse
    {
        $this->authorize('viewStudents', $course);

        $students = $course->students()
            ->select('users.id', 'users.name', 'users.email', 'enrollments.enrolled_at')
            ->paginate(20);

        return response()->json($students);
    }
}
