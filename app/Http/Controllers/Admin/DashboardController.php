<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Consultation;
use App\Models\PracticeArea;

class DashboardController extends Controller
{
    public function index()
    {
        $practiceAreaCount = PracticeArea::count();
        $activePracticeAreaCount = PracticeArea::where('is_active', true)->count();

        $consultationCount = Consultation::count();
        $newConsultationCount = Consultation::where('status', 'new')->count();

        return view('admin.dashboard', compact(
            'practiceAreaCount',
            'activePracticeAreaCount',
            'consultationCount',
            'newConsultationCount'
        ));
    }
}