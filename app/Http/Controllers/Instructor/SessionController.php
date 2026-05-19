<?php

namespace App\Http\Controllers\Instructor;

use App\Enums\SessionType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Session\StoreSessionRequest;
use App\Http\Requests\Session\UpdateSessionRequest;
use App\Http\Resources\SessionResource;
use App\Models\Lesson;
use App\Models\Session;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class SessionController extends Controller
{
    #[OA\Post(
        path: '/instructor/lessons/{lesson}/sessions',
        summary: 'Create a session (instructor)',
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/StoreSessionRequest')),
        tags: ['Instructor - Sessions'],
        parameters: [
            new OA\Parameter(name: 'lesson', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 201, description: 'Session created', content: new OA\JsonContent(ref: '#/components/schemas/Session')),
            new OA\Response(response: 403, description: 'Forbidden'),
        ],
    )]
    public function store(StoreSessionRequest $request, Lesson $lesson): SessionResource
    {
        $this->authorize('update', $lesson->course);

        $session = $lesson->sessions()->create($request->safe()->except('content'));

        $this->attachContent($session, $request);

        return new SessionResource($session->load('video', 'assignment', 'exam'));
    }

    #[OA\Get(
        path: '/instructor/sessions/{session}',
        summary: 'Get session details (instructor)',
        security: [['bearerAuth' => []]],
        tags: ['Instructor - Sessions'],
        parameters: [
            new OA\Parameter(name: 'session', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Session details', content: new OA\JsonContent(ref: '#/components/schemas/Session')),
            new OA\Response(response: 403, description: 'Forbidden'),
        ],
    )]
    public function show(Session $session): SessionResource
    {
        $this->authorize('update', $session->lesson->course);

        return new SessionResource($session->load('video', 'assignment', 'exam'));
    }

    #[OA\Put(
        path: '/instructor/sessions/{session}',
        summary: 'Update a session (instructor)',
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/StoreSessionRequest')),
        tags: ['Instructor - Sessions'],
        parameters: [
            new OA\Parameter(name: 'session', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Session updated', content: new OA\JsonContent(ref: '#/components/schemas/Session')),
            new OA\Response(response: 403, description: 'Forbidden'),
        ],
    )]
    public function update(UpdateSessionRequest $request, Session $session): SessionResource
    {
        $this->authorize('update', $session->lesson->course);

        $session->update($request->safe()->except('content'));

        $this->syncContent($session, $request);

        return new SessionResource($session->fresh()->load('video', 'assignment', 'exam'));
    }

    #[OA\Delete(
        path: '/instructor/sessions/{session}',
        summary: 'Delete a session (instructor)',
        security: [['bearerAuth' => []]],
        tags: ['Instructor - Sessions'],
        parameters: [
            new OA\Parameter(name: 'session', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Session deleted', content: new OA\JsonContent(ref: '#/components/schemas/MessageResponse')),
            new OA\Response(response: 403, description: 'Forbidden'),
        ],
    )]
    public function destroy(Session $session): JsonResponse
    {
        $this->authorize('update', $session->lesson->course);

        $session->delete();

        return response()->json(['message' => 'Session deleted.']);
    }

    private function attachContent(Session $session, StoreSessionRequest $request): void
    {
        match ($session->type) {
            SessionType::Video => $this->handleVideo($session, $request),
            SessionType::Assignment => $session->assignment()->create([
                'instructions' => $request->input('instructions'),
                'due_days' => $request->input('due_days'),
            ]),
            SessionType::Exam => $session->exam()->create([
                'questions' => $request->input('questions'),
                'pass_score' => $request->input('pass_score', 60),
            ]),
        };
    }

    private function syncContent(Session $session, UpdateSessionRequest $request): void
    {
        match ($session->type) {
            SessionType::Video => $this->handleVideo($session, $request),
            SessionType::Assignment => $session->assignment()->updateOrCreate(
                ['session_id' => $session->id],
                [
                    'instructions' => $request->input('instructions'),
                    'due_days' => $request->input('due_days'),
                ]
            ),
            SessionType::Exam => $session->exam()->updateOrCreate(
                ['session_id' => $session->id],
                [
                    'questions' => $request->input('questions'),
                    'pass_score' => $request->input('pass_score', 60),
                ]
            ),
        };
    }

    private function handleVideo(Session $session, StoreSessionRequest|UpdateSessionRequest $request): void
    {
        if ($request->hasFile('video_file')) {
            $path = $request->file('video_file')->store("videos/sessions/{$session->id}", 'local');

            $session->video()->updateOrCreate(
                ['session_id' => $session->id],
                ['file_path' => $path]
            );
        }
    }
}
