@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<div class="page-header">
    <div>
        <div class="page-eyebrow">Panel Utama</div>
        <h1 class="page-title">Dashboard Admin</h1>
        <p class="page-desc">Pilih modul di bawah ini untuk mengelola konten website AP Law Firm.</p>
    </div>
</div>

<div class="dashboard-grid">
    {{-- Area Praktik --}}
    <div class="dash-card">
        <div class="dash-card-top">
            <span class="badge badge-active">Aktif</span>
            <span class="dash-num">{{ $practiceAreaCount }} data ({{ $activePracticeAreaCount }} aktif)</span>
        </div>
        <h2 class="dash-title">Area Praktik</h2>
        <p class="dash-desc">Kelola layanan hukum, deskripsi, cakupan, dan urutan tampil di halaman beranda.</p>
        <div class="dash-actions">
            <a href="{{ route('admin.practice-areas.index') }}" class="btn btn-gold btn-sm">Kelola Area Praktik</a>
            <a href="{{ route('admin.practice-areas.create') }}" class="btn btn-outline btn-sm">+ Tambah</a>
        </div>
    </div>

    {{-- Permintaan Konsultasi --}}
    <div class="dash-card">
        <div class="dash-card-top">
            <span class="badge badge-info">Kotak Masuk</span>
            <span class="dash-num">{{ $consultationCount }} total ({{ $newConsultationCount }} baru)</span>
        </div>
        <h2 class="dash-title">Permintaan Konsultasi</h2>
        <p class="dash-desc">Pantau pesan masuk dari formulir kontak pengunjung, perbarui status, dan catat tindak lanjut.</p>
        <div class="dash-actions">
            <a href="{{ route('admin.consultations.index') }}" class="btn btn-navy btn-sm">Buka Kotak Masuk</a>
        </div>
    </div>

    {{-- Tim / Advokat --}}
    <div class="dash-card">
        <h2 class="dash-title">Tim &amp; Advokat</h2>
        <p class="dash-desc">Kelola profil Managing Partner, Associate, dan konsultan hukum.</p>
        <div class="dash-actions">
            <a href="{{ route('admin.team-members.index') }}" class="btn btn-navy btn-sm">Kelola Tim</a>
        </div>
    </div>

    {{-- Wawasan Hukum --}}
    <div class="dash-card">
        <div class="dash-card-top">
            <span class="badge badge-active">Aktif</span>
            <span class="dash-num">Kelola Artikel</span>
        </div>
        <h2 class="dash-title">Wawasan Hukum</h2>
        <p class="dash-desc">Kelola artikel edukasi hukum dan kategori filter di halaman depan.</p>
        <div class="dash-actions">
            <a href="{{ route('admin.legal-insights.index') }}" class="btn btn-navy btn-sm">Kelola Wawasan Hukum</a>
        </div>
    </div>
</div>
@endsection