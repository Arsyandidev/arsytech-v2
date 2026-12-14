@extends('layouts.dashboard')

@section('title', 'Galeri')

@section('actions')
  <a href="{{ route('dashboard.klien.create') }}" class="btn btn-brand"><i class="bi bi-plus-lg me-1"></i> <span class="d-none d-sm-inline">Tambah klien</span></a>
@endsection

@section('content')
<form class="filter-bar mb-3" method="get">
  <input type="search" class="form-control" name="q" value="{{ request('q') }}" placeholder="Cari judul album…">
</form>
<p class="text-muted-2 mb-4">Album galeri dikelompokkan per klien. Tambahkan dulu logo dan nama klien, lalu pilih kliennya untuk mengisi album foto dan video.</p>

@if ($clients->isEmpty() && $unassigned === 0)
  <div class="panel">
    <div class="empty">
      <div class="ico"><i class="bi bi-buildings"></i></div>
      <h3>Belum ada klien</h3>
      <p class="mb-3">Mulai dengan menambahkan logo dan nama perusahaan klien. Setelah itu Anda bisa membuat album di dalamnya.</p>
      <a href="{{ route('dashboard.klien.create') }}" class="btn btn-brand btn-sm">Tambah klien</a>
    </div>
  </div>
@else
  <div class="row g-4">
    @foreach ($clients as $client)
      <div class="col-sm-6 col-xl-4 col-xxl-3">
        <div class="album-card">
          <a class="client-logo-box" href="{{ route('dashboard.galeri.index', ['klien' => $client->id]) }}">
            <img src="{{ $client->logoUrl() }}" alt="{{ $client->name }}" loading="lazy">
            <span class="count"><i class="bi bi-images me-1"></i>{{ $client->galleries_count }} album</span>
          </a>
          <div class="bd">
            <h3 class="mt-0"><a class="t-title text-decoration-none" style="color:var(--ink)" href="{{ route('dashboard.galeri.index', ['klien' => $client->id]) }}">{{ $client->name }}</a></h3>
            @if ($client->project)
              <div class="small text-muted-2">{{ $client->project }}</div>
            @endif
          </div>
          <div class="ft">
            <a href="{{ route('dashboard.galeri.create', ['klien' => $client->id]) }}" class="btn btn-icon btn-soft" title="Buat album untuk klien ini"><i class="bi bi-plus-lg"></i></a>
            <a href="{{ route('dashboard.klien.edit', $client) }}" class="btn btn-icon btn-soft" title="Ubah logo &amp; nama klien"><i class="bi bi-pencil"></i></a>
            <a href="{{ route('dashboard.galeri.index', ['klien' => $client->id]) }}" class="btn btn-soft btn-sm">Buka album <i class="bi bi-arrow-right ms-1"></i></a>
          </div>
        </div>
      </div>
    @endforeach

    <div class="col-sm-6 col-xl-4 col-xxl-3">
      <div class="album-card">
        <a class="client-logo-box" href="{{ route('dashboard.galeri.index', ['klien' => 'lainnya']) }}">
          <i class="bi bi-collection fs-1 text-muted-2"></i>
          <span class="count"><i class="bi bi-images me-1"></i>{{ $unassigned }} album</span>
        </a>
        <div class="bd">
          <h3 class="mt-0"><a class="t-title text-decoration-none" style="color:var(--ink)" href="{{ route('dashboard.galeri.index', ['klien' => 'lainnya']) }}">Tanpa klien</a></h3>
          <div class="small text-muted-2">Kegiatan internal atau album yang belum dikaitkan ke klien</div>
        </div>
        <div class="ft">
          <a href="{{ route('dashboard.galeri.create') }}" class="btn btn-icon btn-soft" title="Buat album tanpa klien"><i class="bi bi-plus-lg"></i></a>
          <a href="{{ route('dashboard.galeri.index', ['klien' => 'lainnya']) }}" class="btn btn-soft btn-sm">Buka album <i class="bi bi-arrow-right ms-1"></i></a>
        </div>
      </div>
    </div>
  </div>
@endif
@endsection
