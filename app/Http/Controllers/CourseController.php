<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::with([
            'trainer:id,name,bio,phone,contact_email',
            'difficulty',
            'categories',
            'sessions' => function ($query) {
                $query->orderBy('starts_at');
            }
        ])
            ->where('is_public', true)
            ->latest()
            ->get();

        return response()->json($courses);
    }

    public function show(Course $course)
    {
        if (!$course->is_public) {
            return response()->json([
                'message' => 'Dieser Kurs ist nicht öffentlich sichtbar.'
            ], 403);
        }

        $course->load([
            'trainer:id,name,bio,phone,contact_email',
            'difficulty',
            'categories',
            'sessions' => function ($query) {
                $query->withCount('activeBookings')
                    ->orderBy('starts_at');
            }
        ]);

        return response()->json($course);
    }

    public function myCourses()
    {
        $user = auth('api')->user();

        if ($user->role !== 'trainer') {
            return response()->json([
                'message' => 'Nur Trainer:innen können eigene Kurse anzeigen.'
            ], 403);
        }

        $courses = Course::with([
            'difficulty',
            'categories',
            'sessions' => function ($query) {
                $query->withCount('activeBookings')
                    ->orderBy('starts_at');
            }
        ])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return response()->json($courses);
    }

    public function store(Request $request)
    {
        $user = auth('api')->user();

        if ($user->role !== 'trainer') {
            return response()->json([
                'message' => 'Nur Trainer:innen können Kurse erstellen.'
            ], 403);
        }

        $data = $request->validate([
            'difficulty_id' => ['required', 'exists:difficulties,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'location' => ['required', 'string', 'max:255'],
            'max_participants' => ['required', 'integer', 'min:1'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'requirements' => ['nullable', 'string'],
            'image_url' => ['nullable', 'string', 'max:1000'],
            'is_public' => ['boolean'],
            'category_ids' => ['nullable', 'array'],
            'category_ids.*' => ['exists:categories,id'],
        ]);

        $categoryIds = $data['category_ids'] ?? [];
        unset($data['category_ids']);

        $data['user_id'] = $user->id;
        $data['is_public'] = $data['is_public'] ?? true;

        $course = Course::create($data);
        $course->categories()->sync($categoryIds);

        $course->load([
            'trainer:id,name,bio,phone,contact_email',
            'difficulty',
            'categories'
        ]);

        return response()->json([
            'message' => 'Kurs wurde erstellt.',
            'course' => $course
        ], 201);
    }

    public function update(Request $request, Course $course)
    {
        $user = auth('api')->user();

        if ($user->role !== 'trainer' || $course->user_id !== $user->id) {
            return response()->json([
                'message' => 'Du darfst nur eigene Kurse bearbeiten.'
            ], 403);
        }

        $data = $request->validate([
            'difficulty_id' => ['sometimes', 'required', 'exists:difficulties,id'],
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['sometimes', 'required', 'string'],
            'location' => ['sometimes', 'required', 'string', 'max:255'],
            'max_participants' => ['sometimes', 'required', 'integer', 'min:1'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'requirements' => ['nullable', 'string'],
            'image_url' => ['nullable', 'string', 'max:1000'],
            'is_public' => ['boolean'],
            'category_ids' => ['nullable', 'array'],
            'category_ids.*' => ['exists:categories,id'],
        ]);

        $categoryIds = $data['category_ids'] ?? null;
        unset($data['category_ids']);

        $course->update($data);

        if ($categoryIds !== null) {
            $course->categories()->sync($categoryIds);
        }

        $course->load([
            'trainer:id,name,bio,phone,contact_email',
            'difficulty',
            'categories'
        ]);

        return response()->json([
            'message' => 'Kurs wurde aktualisiert.',
            'course' => $course
        ]);
    }

    public function destroy(Course $course)
    {
        $user = auth('api')->user();

        if ($user->role !== 'trainer' || $course->user_id !== $user->id) {
            return response()->json([
                'message' => 'Du darfst nur eigene Kurse löschen.'
            ], 403);
        }

        $hasActiveBookings = $course->sessions()
            ->whereHas('activeBookings')
            ->exists();

        if ($hasActiveBookings) {
            return response()->json([
                'message' => 'Dieser Kurs kann nicht gelöscht werden, weil bereits aktive Buchungen existieren.'
            ], 422);
        }

        $course->delete();

        return response()->json([
            'message' => 'Kurs wurde gelöscht.'
        ]);
    }
}
