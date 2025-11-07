@extends('layouts.app')
@section('content')
<h2 class="text-center mb-4 fw-bold">Aktivitas Saya</h2>

<div class="text-end mb-3">
    <a href="{{ route('aktivitas.create') }}" class="btn btn-primary">+ Tambah Aktivitas</a>
</div>

<table class="table table-hover table-bordered align-middle">
    <thead class="table-primary">
        <tr>
            <th>Nama Aktivitas</th>
            <th>Deskripsi</th>
            <th>Tanggal</th>
            <th>Status</th>
            <th width="160">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($data as $item)
        <tr>
            <td>{{ $item->nama_aktivitas }}</td>
            <td>{{ $item->deskripsi }}</td>
            <td>{{ date('d-m-Y', strtotime($item->tanggal)) }}</td>
            <td>
                @if($item->status)
                    <span class="badge bg-success">Selesai</span>
                @else
                    <span class="badge bg-danger">Belum Selesai</span>
                @endif
            </td>
            <td style="padding: 10px; border: 1px solid #ddd;">
            <a href="{{ route('aktivitas.show', $item->id) }}" class="btn btn-info btn-sm" style="background-color:#4385ca; border:none;">Lihat</a>
            <a href="{{ route('aktivitas.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
            <a action="{{ route('aktivitas.destroy', $item->id) }}" method="POST" style="display: inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus aktivitas ini?')">Delete</button>
            </a>
        </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" class="text-center text-muted">Belum ada aktivitas.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
</html>
