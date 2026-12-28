<?php

namespace App\Http\Controllers;

use App\Models\LegalInsight;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('public.home');
    }

    public function insights()
    {
        $insights = LegalInsight::where('is_published', true)
            ->orderByDesc('published_at')
            ->orderByDesc('created_at')
            ->paginate(9);

        return view('public.insights', compact('insights'));
    }

    public function insightShow(string $slug)
    {
        $insight = LegalInsight::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $recentInsights = LegalInsight::where('is_published', true)
            ->where('id', '!=', $insight->id)
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        return view('public.insight_detail', compact('insight', 'recentInsights'));
    }
}