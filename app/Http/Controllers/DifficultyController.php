<?php

namespace App\Http\Controllers;

use App\Models\Difficulty;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DifficultyController extends Controller
{
    public function index()
    {
        return response()->json(
            Difficulty::orderBy('sort_order')->get()
        );
    }

    public function show(Difficulty $difficulty)
    {
        return response()->json($difficulty);
    }

    public function store(Request $request)
    {
        $user = auth('api')->user();

        if ($user->role !== 'trainer') {
            return response()->json([
                'message' => 'Nur Trainer:innen können Schwierigkeitsgrade erstellen.'
            ], 403);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:difficulties,name'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['slug'] = Str::slug($data['name']);
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $difficulty = Difficulty::create($data);

        return response()->json([
            'message' => 'Schwierigkeitsgrad wurde erstellt.',
            'difficulty' => $difficulty,
        ], 201);
    }

    public function update(Request $request, Difficulty $difficulty)
    {
        $user = auth('api')->user();

        if ($user->role !== 'trainer') {
            return response()->json([
                'message' => 'Nur Trainer:innen können Schwierigkeitsgrade bearbeiten.'
            ], 403);
        }

        $data = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255', 'unique:difficulties,name,' . $difficulty->id],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        if (isset($data['name'])) {
            $data['slug'] = Str::slug($data['name']);
        }

        $difficulty->update($data);

        return response()->json([
            'message' => 'Schwierigkeitsgrad wurde aktualisiert.',
            'difficulty' => $difficulty,
        ]);
    }

    public function destroy(Difficulty $difficulty)
    {
        $user = auth('api')->user();

        if ($user->role !== 'trainer') {
            return response()->json([
                'message' => 'Nur Trainer:innen können Schwierigkeitsgrade löschen.'
            ], 403);
        }

        if ($difficulty->courses()->exists()) {
            return response()->json([
                'message' => 'Dieser Schwierigkeitsgrad kann nicht gelöscht werden, weil er Kursen zugeordnet ist.'
            ], 422);
        }

        $difficulty->delete();

        return response()->json([
            'message' => 'Schwierigkeitsgrad wurde gelöscht.'
        ]);
    }
}
