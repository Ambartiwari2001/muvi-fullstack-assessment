<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Content;
use App\Models\Category;

class DashboardController extends Controller
{
    public function index()
    {
        $categoryWise = Category::withCount('contents')->get()
            ->map(function ($category) {
                return [
                    'category' => $category->name,
                    'count'    => $category->contents_count,
                ];
            });

        return response()->json([
            'total_contents'    => Content::count(),
            'active_contents'   => Content::where('status', 'active')->count(),
            'inactive_contents' => Content::where('status', 'inactive')->count(),
            'category_wise'     => $categoryWise,
        ]);
    }
}