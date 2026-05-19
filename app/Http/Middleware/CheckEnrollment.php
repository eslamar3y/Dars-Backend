<?php

namespace App\Http\Middleware;

use App\Models\Course;
use Closure;
use Illuminate\Http\Request;

class CheckEnrollment
{
    public function handle(Request $request, Closure $next)
    {
        $course = $request->route('course');

        if (!$course instanceof Course) {
            $course = Course::findOrFail($request->route('course'));
        }

        $user = auth()->user();

        if ($user->isAdmin() || ($user->isInstructor() && $course->instructor_id === $user->id)) {
            return $next($request);
        }

        if (!$user->isEnrolledIn($course)) {
            return response()->json(['message' => 'Purchase this course to access content.'], 403);
        }

        return $next($request);
    }
}
