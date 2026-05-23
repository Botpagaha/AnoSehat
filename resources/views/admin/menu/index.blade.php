@extends('layouts.admin')

@section('title', 'Data Menu')
@section('page-title', 'Data Menu')
@section('breadcrumb', 'Admin › Menu')

@section('topbar-action')
    <a href="{{ route('admin.menu.create') }}" class="btn btn-primary">
        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path d="M12 4v16m8-8H4"/>
        </svg>
        Buat Menu Baru
    </a>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <span class="card-title">Daftar Menu ({{ $menus->total() }})</span>
    </div>
    <div class="card-body" style="padding-bottom:0">

        <form method="GET" class="search-bar">
            <input type="text" name="search" placeholder="Cari nama menu…"
                   value="{{ request('search') }}">
            <select name="waktu_makan" style="max-width:180px">
                <option value="">Semua Waktu Makan</option>
                <option value="sarapan"    {{ request('waktu_makan') === 'sarapan'    ? 'selected' : '' }}>Sarapan</option>
                <option value="makan_siang" {{ request('waktu_makan') === 'makan_siang' ? 'selected' : '' }}>Makan Siang</option>
                <option value="makan_malam" {{ request('waktu_makan') === 'makan_malam' ? 'selected' : '' }}>Makan Malam</option>
                <option value="snack"      {{ request('waktu_makan') === 'snack'      ? 'selected' : '' }}>Snack</option>
            </select>
            <button type="submit" class="btn btn-secondary">Filter</button>
            @if(request('search') || request('waktu_makan'))
                <a href="{{ route('admin.menu.index') }}" class="btn btn-secondary">Reset</a>
            @endif
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama Menu</th>
                        <th>Waktu Makan</th>
                        <th>Bahan</th>
                        <th>Total Kalori</th>
                        <th>Protein</th>
                        <th>Karbo</th>
                        <th>Lemak</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($menus as $i => $menu)
                    <tr>
                        <td style="color:var(--muted)">{{ $menus->firstItem() + $i }}</td>
                        <td style="font-weight:600">{{ $menu->nama_menu }}</td>
                        <td>
                            @php
                                $badgeMap = [
                                    'sarapan'    => 'badge-yellow',
                                    'makan_siang'=> 'badge-green',
                                    'makan_malam'=> 'badge-blue',
                                    'snack'      => 'badge-purple',
                                ];
                                $cls = $badgeMap[$menu->waktu_makan] ?? 'badge-green';
                            @endphp
                            <span class="badge {{ $cls }}">{{ str_replace('_', ' ', $menu->waktu_makan) }}</span>
                        </td>
                        <td>{{ $menu->details_count }} bahan</td>
                        <td><strong>{{ $menu->total_kalori }}</strong> kkal</td>
                        <td>{{ $menu->total_protein }} g</td>
                        <td>{{ $menu->total_karbohidrat }} g</td>
                        <td>{{ $menu->total_lemak }} g</td>
                        <td>
                            <div style="display:flex;gap:6px">
                                <a href="{{ route('admin.menu.show', $menu) }}"
                                   class="btn btn-secondary btn-sm">Kelola</a>
                                <a href="{{ route('admin.menu.edit', $menu) }}"
                                   class="btn btn-secondary btn-sm">Edit</a>
                                <form action="{{ route('admin.menu.destroy', $menu) }}" method="POST"
                                      onsubmit="return confirm('Hapus menu ini beserta semua bahannya?')">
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
                                    <path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                </svg>
                                <p>Belum ada menu. Buat menu pertama!</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="pagination">
    {{ $menus->links('pagination::simple-bootstrap-5') }}
</div>
@endsection
