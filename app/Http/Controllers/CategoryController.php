<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        return response()->json(
            Category::orderBy('name')->get()
        );
    }

    public function show(Category $category)
    {
        return response()->json($category);
    }

    public function store(Request $request)
    {
        $user = auth('api')->user();

        if ($user->role !== 'trainer') {
            return response()->json([
                'message' => 'Nur Trainer:innen können Kategorien erstellen.'
            ], 403);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:categories,name'],
            'description' => ['nullable', 'string'],
        ]);

        $data['slug'] = Str::slug($data['name']);

        $category = Category::create($data);

        return response()->json([
            'message' => 'Kategorie wurde erstellt.',
            'category' => $category,
        ], 201);
    }

    public function update(Request $request, Category $category)
    {
        $user = auth('api')->user();

        if ($user->role !== 'trainer') {
            return response()->json([
                'message' => 'Nur Trainer:innen können Kategorien bearbeiten.'
            ], 403);
        }

        $data = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255', 'unique:categories,name,' . $category->id],
            'description' => ['nullable', 'string'],
        ]);

        if (isset($data['name'])) {
            $data['slug'] = Str::slug($data['name']);
        }

        $category->update($data);

        return response()->json([
            'message' => 'Kategorie wurde aktualisiert.',
            'category' => $category,
        ]);
    }

    public function destroy(Category $category)
    {
        $user = auth('api')->user();

        if ($user->role !== 'trainer') {
            return response()->json([
                'message' => 'Nur Trainer:innen können Kategorien löschen.'
            ], 403);
        }

        if ($category->courses()->exists()) {
            return response()->json([
                'message' => 'Diese Kategorie kann nicht gelöscht werden, weil sie Kursen zugeordnet ist.'
            ], 422);
        }

        $category->delete();

        return response()->json([
            'message' => 'Kategorie wurde gelöscht.'
        ]);
    }
}
