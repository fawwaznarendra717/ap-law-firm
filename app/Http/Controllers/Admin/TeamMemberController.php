<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TeamMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TeamMemberController extends Controller
{
    public function index()
    {
        $teamMembers = TeamMember::orderBy('sort_order')->orderBy('id')->get();

        return view('admin.team-members.index', compact('teamMembers'));
    }

    public function create()
    {
        $nextOrder = TeamMember::count() + 1;

        return view('admin.team-members.create', compact('nextOrder'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'role' => ['required', 'string', 'max:150'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'bio' => ['nullable', 'string', 'max:2000'],
            'sort_order' => ['nullable', 'integer', 'min:1'],
        ]);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('team', 'public');
        }

        $data['sort_order'] = $data['sort_order'] ?? (TeamMember::count() + 1);
        $data['is_active'] = $request->boolean('is_active');

        TeamMember::create($data);

        return redirect()
            ->route('admin.team-members.index')
            ->with('success', 'Data tim & advokat berhasil ditambahkan.');
    }

    public function edit(TeamMember $teamMember)
    {
        return view('admin.team-members.edit', compact('teamMember'));
    }

    public function update(Request $request, TeamMember $teamMember)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'role' => ['required', 'string', 'max:150'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'bio' => ['nullable', 'string', 'max:2000'],
            'sort_order' => ['nullable', 'integer', 'min:1'],
        ]);

        unset($data['photo']);

        if ($request->hasFile('photo')) {
            if ($teamMember->photo) {
                Storage::disk('public')->delete($teamMember->photo);
            }
            $data['photo'] = $request->file('photo')->store('team', 'public');
        }

        $data['sort_order'] = $data['sort_order'] ?? $teamMember->sort_order;
        $data['is_active'] = $request->boolean('is_active');

        $teamMember->update($data);

        return redirect()
            ->route('admin.team-members.index')
            ->with('success', 'Data tim & advokat berhasil diperbarui.');
    }

    public function destroy(TeamMember $teamMember)
    {
        if ($teamMember->photo) {
            Storage::disk('public')->delete($teamMember->photo);
        }

        $teamMember->delete();

        return redirect()
            ->route('admin.team-members.index')
            ->with('success', 'Data tim & advokat berhasil dihapus.');
    }
}