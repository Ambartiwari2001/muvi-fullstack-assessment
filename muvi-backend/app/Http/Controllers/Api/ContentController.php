<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Content;
use Illuminate\Http\Request;

class ContentController extends Controller
{
    // List All Contents
    public function index(Request $request)
    {
        $contents = Content::with('category')
            ->when($request->q, fn($query) => 
                $query->where('title', 'like', "%{$request->q}%")
            )
            ->latest()
            ->paginate(10);

        return response()->json($contents);
    }
    // View Single Content
    public function show($id)
    {
        $content = Content::with('category')->find($id);

        if (!$content) {
            return response()->json(['message' => 'Content not found'], 404);
        }

        return response()->json($content);
    }

    // Add Content
    public function store(Request $request)
    {
        $request->validate([
            'title'         => 'required|string|min:3|max:255',
            'description'   => 'required|string|min:10',
            'category_id'   => 'required|exists:categories,id',
            'release_year'  => 'required|numeric|min:1900|max:2099',
            'duration'      => 'required|numeric|min:1',
            'status'        => 'required|in:active,inactive',
            'thumbnail_url' => 'required|url',
        ]);

        $content = Content::create($request->all());

        return response()->json($content, 201);
    }

    // Edit Content
    public function update(Request $request, $id)
    {
        $content = Content::find($id);

        if (!$content) {
            return response()->json(['message' => 'Content not found'], 404);
        }

        $request->validate([
            'title'         => 'sometimes|string|min:3|max:255',
            'description'   => 'sometimes|string|min:10',
            'category_id'   => 'sometimes|exists:categories,id',
            'release_year'  => 'sometimes|numeric|min:1900|max:2099',
            'duration'      => 'sometimes|numeric|min:1',
            'status'        => 'sometimes|in:active,inactive',
            'thumbnail_url' => 'sometimes|url',
        ]);

        $content->update($request->all());

        return response()->json($content);
    }

    // Delete Content
    public function destroy($id)
    {
        $content = Content::find($id);

        if (!$content) {
            return response()->json(['message' => 'Content not found'], 404);
        }

        $content->delete();

        return response()->json(['message' => 'Content deleted successfully']);
    }

    // Search Contents
    public function search(Request $request)
    {
        $query = $request->get('q');

        $contents = Content::with('category')
            ->where('title', 'like', "%{$query}%")
            ->paginate(10);

        return response()->json($contents);
    }
}
