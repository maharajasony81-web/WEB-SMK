@extends('layouts.admin')
@section('judul', 'Kelola Pengumuman')
@section('isi')
<a class="btn btn-danger mb-3" href="{{ route('admin.pengumuman.create') }}">Tambah</a>
<div class="card p-3 table-responsive">
    <table class="table align-middle">
        <thead><tr><th>Judul</th><th>Tanggal</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse ($daftar as $item)
            <tr>
                <td>{{ $item->judul }}</td>
                <td>{{ $item->tanggal?->format('d-m-Y') }}</td>
                <td class="d-flex gap-2">
                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.pengumuman.edit', $item->id) }}">Edit</a>
                    <form method="POST" action="{{ route('admin.pengumuman.destroy', $item->id) }}" onsubmit="return confirm('Hapus data ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form>
                </td>
            </tr>
        @empty
            <tr><td colspan="3">Belum ada data.</td></tr>
        @endforelse
        </tbody>
    </table>
    {{ $daftar->links() }}
</div>
@endsection
