<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PracticeArea;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PracticeAreaController extends Controller
{
    public function index()
    {
        $practiceAreas = PracticeArea::orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('admin.practice-areas.index', compact('practiceAreas'));
    }

    public function create()
    {
        $nextOrder = PracticeArea::count() + 1;

        return view('admin.practice-areas.create', compact('nextOrder'));
    }

    public function store(Request $request)
    {
        $this->normalizeSlug($request);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('practice_areas', 'slug')],
            'summary' => ['required', 'string'],
            'description' => ['nullable', 'string'],
            'scopes' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:1'],
        ]);

        DB::transaction(function () use ($request, $data) {
            $maxOrder = PracticeArea::count() + 1;
                $desiredOrder = isset($data['sort_order'])
                ? max(1, min((int) $data['sort_order'], $maxOrder))
                : $maxOrder;

            $data['sort_order'] = $desiredOrder;
            $data['code'] = str_pad((string) $desiredOrder, 2, '0', STR_PAD_LEFT);
            $data['is_active'] = $request->boolean('is_active');

            $practiceArea = PracticeArea::create($data);

            $this->reorderPracticeAreas($practiceArea, $desiredOrder);
        });

        return redirect()
            ->route('admin.practice-areas.index')
            ->with('success', 'Area praktik berhasil ditambahkan dan urutan telah disesuaikan.');
    }

    public function show(PracticeArea $practiceArea)
    {
        return view('admin.practice-areas.show', compact('practiceArea'));
    }

    public function edit(PracticeArea $practiceArea)
    {
        return view('admin.practice-areas.edit', compact('practiceArea'));
    }

    public function update(Request $request, PracticeArea $practiceArea)
    {
        $this->normalizeSlug($request);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('practice_areas', 'slug')->ignore($practiceArea->id),
            ],
            'summary' => ['required', 'string'],
            'description' => ['nullable', 'string'],
            'scopes' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:1'],
        ]);

        DB::transaction(function () use ($request, $practiceArea, $data) {
            $desiredOrder = isset($data['sort_order'])
                ? (int) $data['sort_order']
                : max(1, (int) $practiceArea->sort_order);

            $data['sort_order'] = $desiredOrder;
            $data['is_active'] = $request->boolean('is_active');

            $practiceArea->update($data);

            $this->reorderPracticeAreas($practiceArea, $desiredOrder);
        });

        return redirect()
            ->route('admin.practice-areas.show', $practiceArea)
            ->with('success', 'Area praktik berhasil diperbarui dan urutan telah disesuaikan.');
    }

    public function destroy(PracticeArea $practiceArea)
    {
        DB::transaction(function () use ($practiceArea) {
            $practiceArea->delete();
            $this->syncOrderAndCodes();
        });

        return redirect()
            ->route('admin.practice-areas.index')
            ->with('success', 'Area praktik berhasil dihapus dan nomor urutan dirapikan kembali.');
    }

    private function normalizeSlug(Request $request): void
    {
        $source = $request->filled('slug')
            ? $request->input('slug')
            : $request->input('title');

        if (filled($source)) {
            $request->merge([
                'slug' => Str::slug((string) $source),
            ]);
        }
    }

    private function reorderPracticeAreas(PracticeArea $target, int $desiredPosition): void
    {
        $ordered = PracticeArea::where('id', '!=', $target->id)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->all();

        $index = max(0, min($desiredPosition - 1, count($ordered)));
        array_splice($ordered, $index, 0, [$target]);

        $this->applySequentialOrder($ordered);
    }

    private function syncOrderAndCodes(): void
    {
        $ordered = PracticeArea::orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->all();

        $this->applySequentialOrder($ordered);
    }

    private function applySequentialOrder(array $ordered): void
    {
        foreach ($ordered as $i => $area) {
            $position = $i + 1;
            $code = str_pad((string) $position, 2, '0', STR_PAD_LEFT);

            if ($area->sort_order === $position && $area->code === $code) {
                continue;
            }

            $area->forceFill([
                'sort_order' => $position,
                'code' => $code,
            ])->saveQuietly();
        }
    }
}