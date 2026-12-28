<?php

namespace App\Http\Controllers;

use App\Models\LegalInsight;
use App\Models\Consultation;
use App\Models\PracticeArea;
use App\Models\TeamMember;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
         $legalInsights = LegalInsight::where('is_published', true)
        ->orderByDesc('published_at')
        ->orderByDesc('created_at')
        ->take(3)
        ->get();

        $practiceAreas = PracticeArea::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->values()
            ->map(fn (PracticeArea $area, int $index) => [
                'slug' => $area->slug,
                'code' => $area->code ?: str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT),
                'title' => $area->title,
                'summary' => $area->summary,
                'description' => $area->description ?: $area->summary,
                'scopes' => $area->scopesList(),
            ])
            ->all();
         $teamMembers = TeamMember::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(function (TeamMember $member) {
                $lines = collect(preg_split('/\r\n|\r|\n/', (string) $member->bio))
                    ->map(fn (string $line) => trim($line))
                    ->filter(fn (string $line) => $line !== '');

                $credentials = $lines
                    ->filter(fn (string $line) => preg_match('/^[-•*]\s+/u', $line) === 1)
                    ->map(fn (string $line) => trim((string) preg_replace('/^[-•*]\s+/u', '', $line)))
                    ->values()
                    ->all();

                $bioParagraphs = $lines
                    ->reject(fn (string $line) => preg_match('/^[-•*]\s+/u', $line) === 1)
                    ->implode("\n");

                $firstLine = $credentials[0] ?? $bioParagraphs;

                return [
                    'initials' => collect(explode(' ', trim($member->name)))
                        ->filter()
                        ->take(2)
                        ->map(fn (string $word) => mb_strtoupper(mb_substr($word, 0, 1)))
                        ->implode(''),
                    'name' => $member->name,
                    'role' => $member->role,
                    'photo' => $member->photo,
                    'focus' => $firstLine ? \Illuminate\Support\Str::limit($firstLine, 65) : '',
                    'bio' => $bioParagraphs !== ''
                        ? $bioParagraphs
                        : (empty($credentials) ? 'Profil lengkap akan segera diperbarui.' : ''),
                    'credentials' => $credentials,
                ];
            })
            ->values()
            ->all();

        return view('public.home', compact('practiceAreas', 'teamMembers', 'legalInsights'));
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

    public function storeConsultation(Request $request)
    {
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:150'],
            'contact' => ['required', 'string', 'max:150'],
            'topic' => ['required', 'string', 'max:120'],
            'message' => ['required', 'string', 'max:3000'],
        ]);

        $topicSlug = null;
            $topicLabel = 'Konsultasi Umum / Lainnya';

            if ($data['topic'] !== 'lainnya') {
            $area = PracticeArea::where('is_active', true)
            ->where('slug', $data['topic'])
            ->first();

            if ($area) {
            $topicSlug = $area->slug;
            $topicLabel = $area->title;
        }
    }

        Consultation::create([
            'full_name' => $data['full_name'],
            'contact' => $data['contact'],
            'topic_slug' => $topicSlug,
            'topic_label' => $topicLabel,
            'message' => $data['message'],
            'status' => 'new',
        ]);

        return redirect()
            ->to(route('home') . '#kontak')
            ->with('consultation_success', 'Terima kasih, ' . $data['full_name'] . '. Permintaan konsultasi Anda sudah tercatat dan akan ditinjau tim kami.');
    }
}