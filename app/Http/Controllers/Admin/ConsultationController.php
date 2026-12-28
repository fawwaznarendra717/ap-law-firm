<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Consultation;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ConsultationController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $allowedStatuses = ['new', 'in_progress', 'done'];

        $query = Consultation::latest();

        if (in_array($status, $allowedStatuses, true)) {
            $query->where('status', $status);
        } else {
            $status = null;
        }

        $consultations = $query->get();

        $counts = [
            'all' => Consultation::count(),
            'new' => Consultation::where('status', 'new')->count(),
            'in_progress' => Consultation::where('status', 'in_progress')->count(),
            'done' => Consultation::where('status', 'done')->count(),
        ];

        return view('admin.consultations.index', compact('consultations', 'status', 'counts'));
    }

    public function show(Consultation $consultation)
    {
        return view('admin.consultations.show', compact('consultation'));
    }

    public function updateStatus(Request $request, Consultation $consultation)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['new', 'in_progress', 'done'])],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $consultation->update($data);

        return redirect()
            ->route('admin.consultations.show', $consultation)
            ->with('success', 'Status dan catatan konsultasi berhasil diperbarui.');
    }

    public function destroy(Consultation $consultation)
    {
        $consultation->delete();

        return redirect()
            ->route('admin.consultations.index')
            ->with('success', 'Data konsultasi berhasil dihapus.');
    }
}