@extends('layouts.public')

@section('title', 'AP Law Firm — Advokat & Konsultan Hukum')

@section('content')
@php
    $insightCategories = $legalInsights
        ->pluck('category')
        ->filter()
        ->unique()
        ->values()
        ->all();

    $categories = array_merge(['Semua'], $insightCategories);

    $articlesForJs = $legalInsights->map(function ($item) {
        return [
            'id' => $item->id,
            'category' => $item->category ?? 'Umum',
            'date' => $item->published_at
                ? $item->published_at->translatedFormat('d M Y')
                : $item->created_at->translatedFormat('d M Y'),
            'title' => $item->title,
            'excerpt' => $item->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($item->content), 120),
            'content' => $item->content,
            'thumbnail' => $item->thumbnail ? asset('storage/' . $item->thumbnail) : null,
            'url' => route('insights.show', $item->slug),
        ];
    })->values();
@endphp

{{-- HERO --}}
<section id="beranda" class="hero">
    <div class="container hero-grid">
        <div>
            <span class="eyebrow">AP Law Firm · Jakarta</span>
            <h1 class="hero-title">Pendampingan Hukum yang <span>Terukur, Jelas,</span> dan Berintegritas</h1>
            <p class="hero-desc">
                Kami mendampingi pelaku usaha maupun individu dalam menata kepastian hukum, merancang perjanjian bisnis, dan menangani penyelesaian sengketa secara profesional.
            </p>
            <div class="hero-actions">
                <a href="#kontak" class="btn btn-gold">Konsultasi Dengan Kami</a>
                <a href="#area-praktik" class="btn btn-outline-light">Lihat Area Praktik</a>
            </div>
        </div>

        <aside class="hero-panel">
            <span class="eyebrow">Pendekatan Kami</span>
            <div class="hero-stat-list">
                <div class="hero-stat">
                    <strong>Analisis Objektif</strong>
                    <span>Pemetaan posisi hukum dan risiko berdasarkan fakta serta regulasi yang berlaku.</span>
                </div>
                <div class="hero-stat">
                    <strong>Komunikasi Lugas</strong>
                    <span>Penjelasan opsi dan tahapan hukum dengan bahasa yang mudah dipahami klien.</span>
                </div>
                <div class="hero-stat">
                    <strong>Kerahasiaan Terjaga</strong>
                    <span>Setiap informasi awal dan dokumen klien ditangani secara tertutup dan beretika.</span>
                </div>
            </div>
        </aside>
    </div>
</section>

{{-- TENTANG KAMI --}}
<section id="tentang" class="section">
    <div class="container about-grid">
        <div class="about-copy">
            <span class="eyebrow">Tentang Kami</span>
            <h2 class="section-title">Mitra Hukum yang Mengutamakan Kejelasan Langkah</h2>
            <p>
                AP Law Firm hadir dengan fokus memberikan pendampingan hukum yang relevan, terstruktur, dan berorientasi pada pencegahan risiko sejak awal.
            </p>
            <p>
                Setiap perkara maupun kebutuhan bisnis memiliki konteks berbeda. Karena itu, kami membangun proses konsultasi yang tenang, berbasis dokumen, dan selaras dengan Kode Etik Advokat Indonesia—tanpa janji berlebihan di luar kendali proses hukum.
            </p>
        </div>

        <div class="principles-grid">
            <div class="principle-card">
                <div class="principle-num">PRINSIP 01</div>
                <h3>Preventif Sebelum Sengketa</h3>
                <p>Menata legalitas dan kontrak secara rapi di awal guna menekan potensi perselisihan di kemudian hari.</p>
            </div>
            <div class="principle-card">
                <div class="principle-num">PRINSIP 02</div>
                <h3>Transparansi Lingkup Kerja</h3>
                <p>Tahapan pengerjaan dan kebutuhan dokumen dijelaskan secara terbuka sebelum pendampingan dimulai.</p>
            </div>
            <div class="principle-card">
                <div class="principle-num">PRINSIP 03</div>
                <h3>Standar Etika Profesi</h3>
                <p>Bekerja secara independen, profesional, dan menghormati kerahasiaan informasi setiap klien.</p>
            </div>
        </div>
    </div>
</section>

{{-- AREA PRAKTIK (Terhubung ke SQLite via PageController@home) --}}
<section id="area-praktik" class="section section-alt">
    <div class="container">
        <div class="section-header">
            <span class="eyebrow">Area Praktik</span>
            <h2 class="section-title">Fokus Layanan Hukum</h2>
            <p class="section-desc">
                Pilih salah satu bidang layanan di bawah ini untuk melihat cakupan pendampingan.
            </p>
        </div>

        <div class="cards-grid cards-grid-2">
            @forelse ($practiceAreas as $index => $area)
                <article class="practice-card">
                    <div class="practice-icon">{{ $area['code'] }}</div>
                    <h3>{{ $area['title'] }}</h3>
                    <p>{{ $area['summary'] }}</p>
                    <button type="button" class="card-link js-open-practice" data-index="{{ $index }}">
                        Lihat cakupan layanan &rarr;
                    </button>
                </article>
            @empty
                <p class="section-desc">Belum ada area praktik aktif yang ditampilkan saat ini.</p>
            @endforelse
        </div>
    </div>
</section>

{{-- TIM --}}
<section id="tim" class="section">
    <div class="container">
        <div class="section-header">
            <span class="eyebrow">Tim Kami</span>
            <h2 class="section-title">Advokat &amp; Konsultan Hukum</h2>
            <p class="section-desc">
                Berikut daftar anggota tim kami.
            </p>
        </div>

        <div class="cards-grid cards-grid-3">
            @foreach ($teamMembers as $index => $member)
                <article class="team-card">
                    <div class="team-avatar" style="overflow: hidden; padding: 0;">
                        @if (!empty($member['photo']))
                            <img src="{{ asset('storage/' . $member['photo']) }}"
                                 alt="{{ $member['name'] }}"
                                 style="width: 100%; height: 100%; object-fit: cover; object-position: top; display: block;">
                        @else
                            {{ $member['initials'] }}
                        @endif
                    </div>
                    <h3>{{ $member['name'] }}</h3>
                    <div class="team-role">{{ $member['role'] }}</div>
                    <p class="team-focus">{{ $member['focus'] }}</p>
                    <button type="button" class="card-link js-open-team" data-index="{{ $index }}">
                        Lihat profil &rarr;
                    </button>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- WAWASAN HUKUM (Terhubung ke SQLite via PageController@home) --}}
<section id="wawasan" class="section section-alt">
    <div class="container">
        <div class="section-header">
            <span class="eyebrow">Wawasan Hukum</span>
            <h2 class="section-title">Catatan &amp; Edukasi Singkat</h2>
            <p class="section-desc">
                Rangkuman informasi hukum umum sebagai bahan bacaan awal.
            </p>
        </div>

        @if (count($categories) > 1)
            <div class="filter-bar" role="group" aria-label="Filter kategori artikel">
                @foreach ($categories as $category)
                    <button type="button"
                            class="filter-btn {{ $category === 'Semua' ? 'active' : '' }}"
                            data-filter="{{ $category }}">
                        {{ $category }}
                    </button>
                @endforeach
            </div>
        @endif

        <div class="cards-grid cards-grid-3" id="articlesGrid">
            @forelse ($legalInsights as $index => $article)
                @php
                    $categoryLabel = $article->category ?? 'Umum';
                    $dateLabel = $article->published_at
                        ? $article->published_at->translatedFormat('d M Y')
                        : $article->created_at->translatedFormat('d M Y');
                @endphp
                <article class="article-card" data-category="{{ $categoryLabel }}">
                    @if ($article->thumbnail)
                        <div style="margin: -4px 0 14px; border-radius: 6px; overflow: hidden; height: 160px;">
                            <img src="{{ asset('storage/' . $article->thumbnail) }}"
                                 alt="{{ $article->title }}"
                                 style="width: 100%; height: 100%; object-fit: cover; display: block;">
                        </div>
                    @endif
                    <div class="article-meta">
                        <span class="article-tag">{{ $categoryLabel }}</span>
                        <span class="article-date">{{ $dateLabel }}</span>
                    </div>
                    <h3>{{ $article->title }}</h3>
                    <p>{{ $article->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($article->content), 120) }}</p>
                    <a href="{{ route('insights.show', $article->slug) }}" class="card-link">
                         Baca selengkapnya &rarr;
                    </a>
                </article>
            @empty
                <p class="section-desc">Belum ada artikel Wawasan Hukum yang dipublikasikan saat ini.</p>
            @endforelse
        </div>

        @if ($legalInsights->isNotEmpty())
            <div style="text-align: center; margin-top: 32px;">
                <a href="{{ route('insights.index') }}" class="btn btn-outline-navy btn-sm">
                    Lihat Semua Wawasan Hukum &rarr;
                </a>
            </div>
        @endif
    </div>
</section>

{{-- KONTAK & FORM KONSULTASI --}}
<section id="kontak" class="section section-navy">
    <div class="container contact-grid">
        <div>
            <span class="eyebrow">Kontak</span>
            <h2 class="section-title">Hubungi AP Law Firm</h2>
            <p class="section-desc">
                Sampaikan gambaran singkat kebutuhan hukum Anda untuk menjadwalkan diskusi awal. Mohon hindari mengirimkan dokumen rahasia melalui formulir ini.
            </p>

            <div class="contact-list">
                <div class="contact-item">
                    <div class="contact-label">Alamat Kantor </div>
                    <div class="contact-value">Jakarta Selatan, DKI Jakarta</div>
                </div>
                <div class="contact-item">
                    <div class="contact-label">Email Resmi </div>
                    <div class="contact-value">kontak@aplawfirm.id</div>
                </div>
                <div class="contact-item">
                    <div class="contact-label">WhatsApp Bisnis </div>
                    <div class="contact-value">+62 812-0000-0000</div>
                </div>
                <div class="contact-item">
                    <div class="contact-label">Jam Operasional</div>
                    <div class="contact-value">Senin – Jumat, 09.00 – 17.00 WIB</div>
                </div>
            </div>
        </div>

        <div class="form-card">
            <h3>Permintaan Jadwal Konsultasi</h3>
            <p>Isi data singkat di bawah ini untuk menjadwalkan diskusi awal.</p>

            @if (session('consultation_success'))
                <div class="form-feedback show" role="status">
                    {{ session('consultation_success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="form-feedback error show" role="alert">
                    Mohon periksa kembali isian formulir Anda.
                </div>
            @endif

            <form id="consultationForm" action="{{ route('consultations.store') }}" method="POST">
                @csrf

                <div class="form-row">
                    <div class="form-group">
                        <label for="fullName">Nama Lengkap</label>
                        <input type="text"
                               id="fullName"
                               name="full_name"
                               value="{{ old('full_name') }}"
                               class="form-control"
                               placeholder="Nama Anda"
                               required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email atau No. WhatsApp</label>
                        <input type="text"
                               id="email"
                               name="contact"
                               value="{{ old('contact') }}"
                               class="form-control"
                               placeholder="masukkan email atau WA"
                               required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="topic">Topik / Area Praktik</label>
                    <select id="topic" name="topic" class="form-control" required>
                        <option value="">-- Pilih topik --</option>
                        @foreach ($practiceAreas as $area)
                            <option value="{{ $area['slug'] }}" @selected(old('topic') === $area['slug'])>
                                {{ $area['title'] }}
                            </option>
                        @endforeach
                        <option value="lainnya" @selected(old('topic') === 'lainnya')>Konsultasi Umum / Lainnya</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="message">Ringkasan Kebutuhan</label>
                    <textarea id="message"
                              name="message"
                              class="form-control"
                              placeholder="Tuliskan secara singkat topik yang ingin didiskusikan..."
                              required>{{ old('message') }}</textarea>
                </div>

                <button type="submit" class="btn btn-gold" style="width: 100%;">Kirim Permintaan Konsultasi</button>
            </form>
        </div>
    </div>
</section>

{{-- MODAL UMUM (Dipakai ulang untuk Area Praktik, Tim, & Artikel) --}}
<div class="modal-overlay" id="infoModal" aria-hidden="true">
    <div class="modal-box" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
        <button type="button" class="modal-close" id="modalClose" aria-label="Tutup">&times;</button>
        <div class="modal-eyebrow" id="modalEyebrow"></div>
        <h3 class="modal-title" id="modalTitle"></h3>
        <div class="modal-body" id="modalBody"></div>
        <div class="modal-footer" id="modalFooter"></div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const practiceAreasData = @json($practiceAreas);
    const teamMembersData = @json($teamMembers);
    const articlesData = @json($articlesForJs);

    const modal = document.getElementById('infoModal');
    const modalEyebrow = document.getElementById('modalEyebrow');
    const modalTitle = document.getElementById('modalTitle');
    const modalBody = document.getElementById('modalBody');
    const modalFooter = document.getElementById('modalFooter');
    const modalClose = document.getElementById('modalClose');

    function openModal({ eyebrow, title, html, footerHtml = '' }) {
        modalEyebrow.textContent = eyebrow;
        modalTitle.textContent = title;
        modalBody.innerHTML = html;
        modalFooter.innerHTML = footerHtml;
        modal.classList.add('open');
        modal.setAttribute('aria-hidden', 'false');
    }

    function closeModal() {
        modal.classList.remove('open');
        modal.setAttribute('aria-hidden', 'true');
    }

    modalClose.addEventListener('click', closeModal);
    modal.addEventListener('click', (e) => {
        if (e.target === modal) closeModal();
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && modal.classList.contains('open')) closeModal();
    });

    // Modal Area Praktik + auto-pilih topik di form konsultasi
    document.querySelectorAll('.js-open-practice').forEach(btn => {
        btn.addEventListener('click', () => {
            const area = practiceAreasData[btn.dataset.index];
            const items = area.scopes.map(s => `<li>${s}</li>`).join('');
            openModal({
                eyebrow: `Area Praktik ${area.code}`,
                title: area.title,
                html: `<p>${area.description}</p><ul class="modal-list">${items}</ul>`,
                footerHtml: `
                    <button type="button" class="btn btn-outline-navy btn-sm" onclick="closeModal()">Tutup</button>
                    <button type="button" class="btn btn-gold btn-sm" onclick="selectTopicAndScroll('${area.slug}')">Diskusikan Topik Ini</button>
                `,
            });
        });
    });

    function selectTopicAndScroll(slug) {
        closeModal();
        const topicSelect = document.getElementById('topic');
        if (topicSelect) topicSelect.value = slug;
        document.getElementById('kontak').scrollIntoView({ behavior: 'smooth' });
    }

    // Modal Profil Tim
    document.querySelectorAll('.js-open-team').forEach(btn => {
        btn.addEventListener('click', () => {
            const member = teamMembersData[btn.dataset.index];
            const esc = (value) => String(value ?? '').replace(/[&<>"']/g, (ch) => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;',
            }[ch]));
            const creds = (member.credentials || []).map(c => `<li>${esc(c)}</li>`).join('');
            const bioHtml = member.bio ? `<p style="white-space: pre-line;">${esc(member.bio)}</p>` : '';
            const credsHtml = creds ? `<ul class="modal-list">${creds}</ul>` : '';
            openModal({
                eyebrow: member.role,
                title: member.name,
                html: `${bioHtml}${credsHtml}`,
                footerHtml: `<button type="button" class="btn btn-outline-navy btn-sm" onclick="closeModal()">Tutup</button>`,
            });
        });
    });

    // Filter Kategori Artikel
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            const filter = btn.dataset.filter;
            document.querySelectorAll('#articlesGrid .article-card').forEach(card => {
                card.style.display = (filter === 'Semua' || card.dataset.category === filter) ? 'flex' : 'none';
            });
        });
    });

    // Modal Baca Artikel
    document.querySelectorAll('.js-open-article').forEach(btn => {
        btn.addEventListener('click', () => {
            const article = articlesData[btn.dataset.index];
            const esc = (value) => String(value ?? '').replace(/[&<>"']/g, (ch) => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;',
            }[ch]));
            const thumbHtml = article.thumbnail
                ? `<div style="margin-bottom: 16px; border-radius: 6px; overflow: hidden;"><img src="${article.thumbnail}" alt="${esc(article.title)}" style="width: 100%; max-height: 260px; object-fit: cover; display: block;"></div>`
                : '';
            openModal({
                eyebrow: `${article.category} · ${article.date}`,
                title: article.title,
                html: `${thumbHtml}<p style="white-space: pre-line;">${esc(article.content)}</p>`,
                footerHtml: `
                    <button type="button" class="btn btn-outline-navy btn-sm" onclick="closeModal()">Tutup</button>
                    <a href="${article.url}" class="btn btn-gold btn-sm">Buka Halaman Artikel</a>
                `,
            });
        });
    });

    // Otomatis ubah anchor (#beranda, #wawasan, dll) jadi kode (#s01, #s02, ...)
    document.addEventListener('DOMContentLoaded', () => {
        const sections = document.querySelectorAll('section[id]');
        const map = {};

        sections.forEach((sec, index) => {
            const oldId = sec.id;
            const code = 's' + String(index + 1).padStart(2, '0'); // s01, s02, s03...
            map['#' + oldId] = '#' + code;
            sec.id = code;
        });

        // Update semua link yang mengarah ke section tersebut (navbar, footer, tombol hero)
        document.querySelectorAll('a[href*="#"]').forEach((link) => {
            const hash = '#' + link.href.split('#')[1];
            if (map[hash]) {
                link.setAttribute('href', map[hash]);
            }
        });
    });
</script>
<script>
    window.addEventListener('load', () => {
        @if (session('consultation_success'))
            setTimeout(() => {
                document.getElementById('kontak')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }, 50);
        @endif

        if (window.location.hash === '#kontak') {
            history.replaceState(null, '', window.location.pathname + window.location.search);
        }
    });
</script>
@endpush