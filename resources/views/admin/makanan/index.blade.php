@extends('layouts.admin')

@section('title', 'Data Makanan')
@section('page-title', 'Data Makanan')
@section('breadcrumb', 'Admin › Makanan')

@section('topbar-action')
    <a href="{{ route('admin.makanan.create') }}" class="btn btn-primary">
        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path d="M12 4v16m8-8H4"/>
        </svg>
        Tambah Makanan
    </a>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <span class="card-title">Daftar Makanan ({{ $makanans->total() }})</span>
    </div>
    <div class="card-body" style="padding-bottom:0">

        {{-- Filter & Search --}}
        <form method="GET" class="search-bar">
            <input type="text" name="search" placeholder="Cari nama makanan…"
                   value="{{ request('search') }}">
            <select name="kategori" style="max-width:180px">
                <option value="">Semua Kategori</option>
                @foreach($kategoris as $k)
                    <option value="{{ $k }}" {{ request('kategori') === $k ? 'selected' : '' }}>
                        {{ ucfirst($k) }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-secondary">Filter</button>
            @if(request('search') || request('kategori'))
                <a href="{{ route('admin.makanan.index') }}" class="btn btn-secondary">Reset</a>
            @endif
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama Makanan</th>
                        <th>Kategori</th>
                        <th>Kalori</th>
                        <th>Protein</th>
                        <th>Karbo</th>
                        <th>Lemak</th>
                        <th>Serat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($makanans as $i => $m)
                    <tr>
                        <td style="color:var(--muted)">{{ $makanans->firstItem() + $i }}</td>
                        <td style="font-weight:600">{{ $m->nama }}</td>
                        <td>
                            <span class="badge badge-green">{{ $m->kategori }}</span>
                        </td>
                        <td>{{ $m->kalori }} <small style="color:var(--muted)">kkal</small></td>
                        <td>{{ $m->protein }} g</td>
                        <td>{{ $m->karbohidrat }} g</td>
                        <td>{{ $m->lemak }} g</td>
                        <td>{{ $m->serat }} g</td>
                        <td>
                            <div style="display:flex;gap:6px">
                                <a href="{{ route('admin.makanan.edit', $m) }}"
                                   class="btn btn-secondary btn-sm">Edit</a>
                                <form action="{{ route('admin.makanan.destroy', $m) }}" method="POST"
                                      onsubmit="return confirm('Hapus makanan ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9">
                            <div class="empty-state">
                                <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                    <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                                <p>Belum ada data makanan.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Pagination --}}
<div class="pagination">
    {{ $makanans->links('pagination::simple-bootstrap-5') }}
</div>
@endsection
