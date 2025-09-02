@extends('layouts.dashboard.master')

@section('title', 'Daftar Portofolio')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Daftar Portofolio</h2>
        <a href="{{ route('portofolios.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Tambah Portofolio
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-striped table-bordered align-middle">
            <thead class="table-dark">
                <tr>
                    <th width="5%">#</th>
                    <th width="15%">Cover</th>
                    <th>Judul</th>
                    <th>Deskripsi</th>
                    <th>Gambar Tambahan</th>
                    <th width="15%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($portofolios as $index => $portofolio)
                    <tr>
                        <td>{{ $portofolios->firstItem() + $index }}</td>
                        <td>
                            <img src="{{ asset('storage/' . $portofolio->cover_image) }}"
                                 alt="{{ $portofolio->title }}"
                                 class="img-thumbnail"
                                 style="max-height: 80px;">
                        </td>
                        <td>{{ $portofolio->title }}</td>
                        <td>{{ Str::limit($portofolio->description, 50) }}</td>
                        <td>{{ $portofolio->images->count() }} gambar</td>
                        <td>
                            <a href="{{ route('portofolios.edit', $portofolio->id) }}"
                               class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <form action="{{ route('portofolios.destroy', $portofolio->id) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus portofolio ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">Belum ada portofolio.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-3">
        {{ $portofolios->links() }}
    </div>
</div>
@endsection
