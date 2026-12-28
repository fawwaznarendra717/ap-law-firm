@extends('layouts.admin')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Wawasan Hukum</h2>
        <a href="{{ route('admin.legal-insights.create') }}" class="btn btn-primary">+ Tambah Artikel</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>Thumbnail</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Tanggal Terbit</th>
                        <th width="160">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($insights as $item)
                        <tr>
                            <td width="100">
                                @if ($item->thumbnail)
                                    <img src="{{ asset('storage/' . $item->thumbnail) }}" alt="{{ $item->title }}" style="width: 80px; height: 50px; object-fit: cover; border-radius: 4px;">
                                @else
                                    <span class="text-muted small">Tidak ada</span>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $item->title }}</strong>
                                <div class="text-muted small">/wawasan-hukum/{{ $item->slug }}</div>
                            </td>
                            <td>{{ $item->category ?? '-' }}</td>
                            <td>
                                @if ($item->is_published)
                                    <span class="badge bg-success">Published</span>
                                @else
                                    <span class="badge bg-secondary">Draft</span>
                                @endif
                            </td>
                            <td>{{ $item->published_at ? $item->published_at->format('d M Y') : '-' }}</td>
                            <td>
                                <a href="{{ route('admin.legal-insights.edit', $item) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('admin.legal-insights.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Belum ada artikel Wawasan Hukum.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $insights->links() }}
        </div>
    </div>
</div>
@endsection