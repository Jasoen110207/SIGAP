<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Report;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(): View
    {
        $hasReportsTable = Schema::hasTable('reports');
        $hasCategoriesTable = Schema::hasTable('categories');

        if (! $hasReportsTable || ! $hasCategoriesTable) {
            return view('landing-redesign', [
                'stats' => [
                    'total' => 0,
                    'completed' => 0,
                    'in_progress' => 0,
                    'avg_rating' => 0,
                    'rated_count' => 0,
                ],
                'completedReports' => collect(),
                'ratedReports' => collect(),
                'categories' => collect(),
            ]);
        }

        $stats = [
            'total' => Report::count(),
            'completed' => Report::where('status', Report::STATUS_COMPLETED)->count(),
            'in_progress' => Report::whereIn('status', [Report::STATUS_VALIDATED, Report::STATUS_IN_PROGRESS])->count(),
            'avg_rating' => round((float) Report::whereNotNull('rating')->avg('rating'), 1),
            'rated_count' => Report::whereNotNull('rating')->count(),
        ];

        $completedReports = Report::with(['category', 'user:id,name'])
            ->where('status', Report::STATUS_COMPLETED)
            ->whereNotNull('photo_after')
            ->latest('updated_at')
            ->take(7)
            ->get();

        $ratedReports = Report::with(['category', 'user:id,name'])
            ->where('status', Report::STATUS_COMPLETED)
            ->whereNotNull('rating')
            ->latest('updated_at')
            ->take(6)
            ->get();

        $categories = Category::orderBy('name')->get();

<<<<<<< HEAD
        return view('landing', compact('stats', 'completedReports', 'ratedReports', 'categories'));
=======
        return view('landing-redesign', compact('stats', 'completedReports', 'categories'));
>>>>>>> afb3bb8db64b9f8bc454d321928830283f3bfe30
    }
}