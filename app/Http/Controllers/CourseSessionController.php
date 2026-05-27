<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseSession;
use Illuminate\Http\Request;

class CourseSessionController extends Controller
{
    public function index(Course $course)
    {
        $sessions = $course->sessions()
            ->withCount('activeBookings')
            ->orderBy('starts_at')
            ->get();

        return response()->json($sessions);
    }

    public function store(Request $request, Course $course)
    {
        $user = auth('api')->user();

        if ($user->role !== 'trainer' || $course->user_id !== $user->id) {
            return response()->json([
                'message' => 'Du darfst nur für eigene Kurse Termine erstellen.'
            ], 403);
        }

        $data = $request->validate([
            'starts_at' => ['required', 'date', 'after:now'],
            'duration_minutes' => ['required', 'integer', 'min:15'],
            'note' => ['nullable', 'string'],
            'status' => ['nullable', 'in:planned,cancelled'],
        ]);

        $data['status'] = $data['status'] ?? 'planned';

        $session = $course->sessions()->create($data);
        $session->load('course');

        return response()->json([
            'message' => 'Termin wurde erstellt.',
            'session' => $session,
        ], 201);
    }

    public function update(Request $request, CourseSession $courseSession)
    {
        $user = auth('api')->user();
        $course = $courseSession->course;

        if ($user->role !== 'trainer' || $course->user_id !== $user->id) {
            return response()->json([
                'message' => 'Du darfst nur Termine eigener Kurse bearbeiten.'
            ], 403);
        }

        $data = $request->validate([
            'starts_at' => ['sometimes', 'required', 'date'],
            'duration_minutes' => ['sometimes', 'required', 'integer', 'min:15'],
            'note' => ['nullable', 'string'],
            'status' => ['nullable', 'in:planned,cancelled'],
        ]);

        $courseSession->update($data);

        return response()->json([
            'message' => 'Termin wurde aktualisiert.',
            'session' => $courseSession->fresh()->load('course'),
        ]);
    }

    public function destroy(CourseSession $courseSession)
    {
        $user = auth('api')->user();
        $course = $courseSession->course;

        if ($user->role !== 'trainer' || $course->user_id !== $user->id) {
            return response()->json([
                'message' => 'Du darfst nur Termine eigener Kurse löschen.'
            ], 403);
        }

        if ($courseSession->activeBookings()->exists()) {
            return response()->json([
                'message' => 'Dieser Termin kann nicht gelöscht werden, weil aktive Buchungen existieren.'
            ], 422);
        }

        $courseSession->delete();

        return response()->json([
            'message' => 'Termin wurde gelöscht.'
        ]);
    }

    public function participants(CourseSession $courseSession)
    {
        $user = auth('api')->user();
        $course = $courseSession->course;

        if ($user->role !== 'trainer' || $course->user_id !== $user->id) {
            return response()->json([
                'message' => 'Du darfst nur Teilnehmer:innen eigener Termine anzeigen.'
            ], 403);
        }

        $bookings = $courseSession->bookings()
            ->with('participant:id,name,email')
            ->where('status', 'booked')
            ->get();

        return response()->json($bookings);
    }
}
