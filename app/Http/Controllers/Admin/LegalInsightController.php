<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LegalInsight;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class LegalInsightController extends Controller
{
    public function index()
    {
        $insights = LegalInsight::latest()->paginate(10);
        return view('admin.legal_insights.index', compact('insights'));
    }

    public function create()
    {
        return view('admin.legal_insights.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'category'     => 'nullable|string|max:100',
            'excerpt'      => 'nullable|string|max:500',
            'content'      => 'required|string',
            'thumbnail'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_published' => 'nullable|boolean',
            'published_at' => 'nullable|date',
        ]);

        // Generate slug unik otomatis
        $slug = Str::slug($validated['title']);
        $originalSlug = $slug;
        $counter = 1;
        while (LegalInsight::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter++;
        }
        $validated['slug'] = $slug;

        $validated['is_published'] = $request->has('is_published');
        $validated['published_at'] = $validated['published_at'] ?? ($validated['is_published'] ? now() : null);

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')->store('legal-insights', 'public');
        }

        LegalInsight::create($validated);

        return redirect()
            ->route('admin.legal-insights.index')
            ->with('success', 'Artikel Wawasan Hukum berhasil ditambahkan.');
    }

    public function edit(LegalInsight $legalInsight)
    {
        return view('admin.legal_insights.edit', compact('legalInsight'));
    }

    public function update(Request $request, LegalInsight $legalInsight)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'category'     => 'nullable|string|max:100',
            'excerpt'      => 'nullable|string|max:500',
            'content'      => 'required|string',
            'thumbnail'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_published' => 'nullable|boolean',
            'published_at' => 'nullable|date',
        ]);

        // Update slug kalau judul berubah
        if ($validated['title'] !== $legalInsight->title) {
            $slug = Str::slug($validated['title']);
            $originalSlug = $slug;
            $counter = 1;
            while (LegalInsight::where('slug', $slug)->where('id', '!=', $legalInsight->id)->exists()) {
                $slug = $originalSlug . '-' . $counter++;
            }
            $validated['slug'] = $slug;
        }

        $validated['is_published'] = $request->has('is_published');
        if ($validated['is_published'] && empty($validated['published_at']) && is_null($legalInsight->published_at)) {
            $validated['published_at'] = now();
        }

        if ($request->hasFile('thumbnail')) {
            if ($legalInsight->thumbnail) {
                Storage::disk('public')->delete($legalInsight->thumbnail);
            }
            $validated['thumbnail'] = $request->file('thumbnail')->store('legal-insights', 'public');
        }

        $legalInsight->update($validated);

        return redirect()
            ->route('admin.legal-insights.index')
            ->with('success', 'Artikel Wawasan Hukum berhasil diperbarui.');
    }

    public function destroy(LegalInsight $legalInsight)
    {
        if ($legalInsight->thumbnail) {
            Storage::disk('public')->delete($legalInsight->thumbnail);
        }

        $legalInsight->delete();

        return redirect()
            ->route('admin.legal-insights.index')
            ->with('success', 'Artikel Wawasan Hukum berhasil dihapus.');
    }
}