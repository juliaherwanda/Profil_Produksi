@extends('admin.layout')
@section('title', 'Kelola Kegiatan')

@section('content')
<div class="card">
    <div class="card-header">
        <h3>Daftar Kegiatan</h3>
        <a href="{{ route('admin.kegiatan.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Tambah Kegiatan
        </a>
    </div>
    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Gambar</th>
                    <th>Judul</th>
                    <th>Tanggal</th>
                    <th>Tampil di Home</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kegiatan as $k)
                <tr>
                    <td style="color:#9ca3af;">{{ $loop->iteration }}</td>
                    <td>
                        @if($k->gambar)
                            <img src="{{ asset('images/kegiatan/'.$k->gambar) }}" alt=""
                                style="width:56px;height:40px;object-fit:cover;border-radius:6px;border:1px solid #e5e7eb;">
                        @else
                            <div style="width:56px;height:40px;background:#e8f0fe;border-radius:6px;display:flex;align-items:center;justify-content:center;color:#1a56db;">
                                <i class="fas fa-image"></i>
                            </div>
                        @endif
                    </td>
                    <td style="font-weight:600;max-width:300px;">{{ $k->judul }}</td>
                    <td style="white-space:nowrap;">{{ $k->tanggal->format('d M Y') }}</td>
                    <td>
                        @if($k->tampil_di_home)
                            <span class="badge badge-success">Ya</span>
                        @else
                            <span class="badge badge-gray">Tidak</span>
                        @endif
                    </td>
                    <td style="display:flex;gap:6px;flex-wrap:wrap;">
                        <a href="{{ route('admin.kegiatan.edit', $k) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-pen"></i> Edit
                        </a>
                        <form method="POST" action="{{ route('admin.kegiatan.destroy', $k) }}"
                            onsubmit="return confirm('Hapus kegiatan ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center;color:#9ca3af;padding:32px;">Belum ada kegiatan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection