@extends('layouts.admin')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Tambah Artikel Wawasan Hukum</h2>
        <a href="{{ route('admin.legal-insights.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.legal-insights.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Judul Artikel *</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kategori</label>
                        <input type="text" name="category" class="form-control" value="{{ old('category') }}" placeholder="Contoh: Hukum Perusahaan, Pidana, Perdata">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal Terbit</label>
                        <input type="date" name="published_at" class="form-control" value="{{ old('published_at', now()->format('Y-m-d')) }}">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Ringkasan (Excerpt)</label>
                    <textarea name="excerpt" class="form-control" rows="2" placeholder="Ringkasan singkat yang tampil di halaman daftar...">{{ old('excerpt') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Isi Artikel *</label>
                    <textarea name="content" class="form-control" rows="10" required>{{ old('content') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Thumbnail (JPG/PNG/WebP, maks 2MB)</label>
                    <input type="file" name="thumbnail" class="form-control" accept="image/*">
                </div>

                <div class="form-check mb-3">
                    <input type="checkbox" name="is_published" value="1" class="form-check-input" id="is_published" {{ old('is_published', true) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_published">Langsung terbitkan (Published)</label>
                </div>

                <button type="submit" class="btn btn-primary">Simpan Artikel</button>
            </form>
        </div>
    </div>
</div>
@endsection