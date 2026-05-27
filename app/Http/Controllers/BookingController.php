<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\CourseSession;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function store(CourseSession $courseSession)
    {
        $user = auth('api')->user();

        if ($user->role !== 'participant') {
            return response()->json([
                'message' => 'Nur Teilnehmer:innen können Termine buchen.'
            ], 403);
        }

        if ($courseSession->status !== 'planned') {
            return response()->json([
                'message' => 'Dieser Termin kann nicht gebucht werden.'
            ], 422);
        }

        if ($courseSession->starts_at->isPast()) {
            return response()->json([
                'message' => 'Vergangene Termine können nicht gebucht werden.'
            ], 422);
        }

        $alreadyBooked = Booking::where('user_id', $user->id)
            ->where('course_session_id', $courseSession->id)
            ->where('status', 'booked')
            ->exists();

        if ($alreadyBooked) {
            return response()->json([
                'message' => 'Du hast diesen Termin bereits gebucht.'
            ], 422);
        }

        $activeBookingsCount = $courseSession->activeBookings()->count();
        $maxParticipants = $courseSession->course->max_participants;

        if ($activeBookingsCount >= $maxParticipants) {
            return response()->json([
                'message' => 'Dieser Termin ist bereits ausgebucht.'
            ], 422);
        }

        $booking = Booking::create([
            'user_id' => $user->id,
            'course_session_id' => $courseSession->id,
            'status' => 'booked',
            'booked_at' => now(),
        ]);

        $booking->load([
            'courseSession.course',
            'participant:id,name,email'
        ]);

        return response()->json([
            'message' => 'Termin wurde gebucht.',
            'booking' => $booking,
        ], 201);
    }

    public function myBookings(Request $request)
    {
        $user = auth('api')->user();

        if ($user->role !== 'participant') {
            return response()->json([
                'message' => 'Nur Teilnehmer:innen können eigene Buchungen anzeigen.'
            ], 403);
        }

        $scope = $request->query('scope', 'future');

        $query = Booking::with([
            'courseSession.course.trainer:id,name,email,phone,contact_email',
            'courseSession.course.difficulty',
            'courseSession.course.categories'
        ])
            ->where('user_id', $user->id);

        if ($scope === 'past') {
            $query->whereHas('courseSession', function ($q) {
                $q->where('starts_at', '<', now());
            });
        } else {
            $query->whereHas('courseSession', function ($q) {
                $q->where('starts_at', '>=', now());
            });
        }

        $bookings = $query
            ->orderByDesc('created_at')
            ->get();

        return response()->json($bookings);
    }

    public function cancel(Booking $booking)
    {
        $user = auth('api')->user();

        if ($user->role !== 'participant' || $booking->user_id !== $user->id) {
            return response()->json([
                'message' => 'Du darfst nur eigene Buchungen stornieren.'
            ], 403);
        }

        if ($booking->status === 'cancelled') {
            return response()->json([
                'message' => 'Diese Buchung wurde bereits storniert.'
            ], 422);
        }

        if ($booking->courseSession->starts_at->isPast()) {
            return response()->json([
                'message' => 'Vergangene Termine können nicht mehr storniert werden.'
            ], 422);
        }

        $booking->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
        ]);

        return response()->json([
            'message' => 'Buchung wurde storniert.',
            'booking' => $booking->fresh()->load('courseSession.course'),
        ]);
    }
}
