<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Lesson\StoreLessonRequest;
use App\Http\Requests\Lesson\UpdateLessonRequest;
use App\Http\Resources\LessonResource;
use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use OpenApi\Attributes as OA;

class LessonController extends Controller
{
    #[OA\Get(
        path: '/instructor/courses/{course}/lessons',
        summary: 'List lessons for a course (instructor)',
        security: [['bearerAuth' => []]],
        tags: ['Instructor - Lessons'],
        parameters: [
            new OA\Parameter(name: 'course', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'List of lessons', content: new OA\JsonContent(type: 'array', items: new OA\Items(ref: '#/components/schemas/Lesson'))),
            new OA\Response(response: 403, description: 'Forbidden'),
        ],
    )]
    public function index(Course $course): AnonymousResourceCollection
    {
        $this->authorize('update', $course);

        $lessons = $course->lessons()->with('sessions')->get();

        return LessonResource::collection($lessons);
    }

    #[OA\Post(
        path: '/instructor/courses/{course}/lessons',
        summary: 'Create a lesson (instructor)',
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/StoreLessonRequest')),
        tags: ['Instructor - Lessons'],
        parameters: [
            new OA\Parameter(name: 'course', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 201, description: 'Lesson created', content: new OA\JsonContent(ref: '#/components/schemas/Lesson')),
            new OA\Response(response: 403, description: 'Forbidden'),
        ],
    )]
    public function store(StoreLessonRequest $request, Course $course): LessonResource
    {
        $this->authorize('update', $course);

        $lesson = $course->lessons()->create($request->validated());

        return new LessonResource($lesson->load('sessions'));
    }

    #[OA\Get(
        path: '/instructor/lessons/{lesson}',
        summary: 'Get lesson details (instructor)',
        security: [['bearerAuth' => []]],
        tags: ['Instructor - Lessons'],
        parameters: [
            new OA\Parameter(name: 'lesson', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Lesson details', content: new OA\JsonContent(ref: '#/components/schemas/Lesson')),
            new OA\Response(response: 403, description: 'Forbidden'),
        ],
    )]
    public function show(Lesson $lesson): LessonResource
    {
        $this->authorize('update', $lesson->course);

        return new LessonResource($lesson->load('sessions'));
    }

    #[OA\Put(
        path: '/instructor/lessons/{lesson}',
        summary: 'Update a lesson (instructor)',
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/StoreLessonRequest')),
        tags: ['Instructor - Lessons'],
        parameters: [
            new OA\Parameter(name: 'lesson', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Lesson updated', content: new OA\JsonContent(ref: '#/components/schemas/Lesson')),
            new OA\Response(response: 403, description: 'Forbidden'),
        ],
    )]
    public function update(UpdateLessonRequest $request, Lesson $lesson): LessonResource
    {
        $this->authorize('update', $lesson->course);

        $lesson->update($request->validated());

        return new LessonResource($lesson->fresh()->load('sessions'));
    }

    #[OA\Delete(
        path: '/instructor/lessons/{lesson}',
        summary: 'Delete a lesson (instructor)',
        security: [['bearerAuth' => []]],
        tags: ['Instructor - Lessons'],
        parameters: [
            new OA\Parameter(name: 'lesson', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Lesson deleted', content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse')),
            new OA\Response(response: 403, description: 'Forbidden'),
        ],
    )]
    public function destroy(Lesson $lesson): JsonResponse
    {
        $this->authorize('update', $lesson->course);

        $lesson->delete();

        return response()->json(['message' => 'Lesson deleted.']);
    }
}
