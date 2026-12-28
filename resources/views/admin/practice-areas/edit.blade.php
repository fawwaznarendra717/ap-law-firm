@extends('layouts.admin')

@section('title', 'Edit: ' . $practiceArea->title)

@section('content')
<div class="page-header">
    <div>
        <div class="page-eyebrow">Edit Area Praktik</div>
        <h1 class="page-title">{{ $practiceArea->title }}</h1>
        <p class="page-desc">Perbarui informasi layanan hukum ini.</p>
    </div>
    <div class="page-actions">
        <a href="{{ route('admin.practice-areas.show', $practiceArea) }}" class="btn btn-outline">&larr; Kembali ke Detail</a>
    </div>
</div>

@if ($errors->any())
    <div class="alert alert-error" role="alert">
        <strong>Mohon periksa kembali isian berikut:</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.practice-areas.update', $practiceArea) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <div class="form-group">
                    <label for="title">Nama Area Praktik <span class="req">*</span></label>
                    <input type="text"
                           id="title"
                           name="title"
                           value="{{ old('title', $practiceArea->title) }}"
                           class="form-control @error('title') is-invalid @enderror"
                           required>
                    @error('title') <div class="field-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="slug">Slug URL</label>
                    <input type="text"
                           id="slug"
                           name="slug"
                           value="{{ old('slug', $practiceArea->slug) }}"
                           class="form-control @error('slug') is-invalid @enderror"
                           placeholder="Kosongkan agar dibuat otomatis dari nama">
                    @error('slug') <div class="field-error">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="form-group" style="max-width: 320px;">
                <label for="sort_order">Nomor / Urutan Tampil</label>
                <input type="number"
                       id="sort_order"
                       name="sort_order"
                       value="{{ old('sort_order', max(1, $practiceArea->sort_order)) }}"
                       min="1"
                       class="form-control @error('sort_order') is-invalid @enderror">
                <div class="form-hint">Otomatis jadi kode kartu (01, 02, dst.). Mengubah nomor akan menggeser urutan data lain secara otomatis.</div>
                @error('sort_order') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="summary">Ringkasan Singkat <span class="req">*</span></label>
                <textarea id="summary"
                          name="summary"
                          rows="3"
                          class="form-control @error('summary') is-invalid @enderror"
                          required>{{ old('summary', $practiceArea->summary) }}</textarea>
                @error('summary') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="description">Deskripsi Lengkap</label>
                <textarea id="description"
                          name="description"
                          rows="4"
                          class="form-control @error('description') is-invalid @enderror">{{ old('description', $practiceArea->description) }}</textarea>
                @error('description') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="scopes">Cakupan Layanan (1 poin per baris)</label>
                <textarea id="scopes"
                          name="scopes"
                          rows="5"
                          class="form-control @error('scopes') is-invalid @enderror">{{ old('scopes', $practiceArea->scopes) }}</textarea>
                <div class="form-hint">Tekan Enter untuk membuat poin baru.</div>
                @error('scopes') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <input type="hidden" name="is_active" value="0">
                <label class="checkbox-row">
                    <input type="checkbox"
                           name="is_active"
                           value="1"
                           @checked(old('is_active', $practiceArea->is_active))>
                    <span><strong>Tampilkan di website publik (Aktif)</strong></span>
                </label>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-gold">Simpan Perubahan</button>
                <a href="{{ route('admin.practice-areas.show', $practiceArea) }}" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection