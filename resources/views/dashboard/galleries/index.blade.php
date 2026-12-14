@extends('layouts.dashboard')

@php($scopeLabel = $client ? $client->name : ($filter === 'lainnya' ? 'Tanpa klien' : 'Hasil pencarian'))
@php($createUrl = route('dashboard.galeri.create', $client ? ['klien' => $client->id] : []))

@section('title', $scopeLabel)

@section('crumbs')
  <a href="{{ route('dashboard.galeri.index') }}">Galeri</a> / {{ \Illuminate\Support\Str::limit($scopeLabel, 40) }}
@endsection

@section('actions')
  @if ($client)
    <a href="{{ route('dashboard.klien.edit', $client) }}" class="btn btn-soft d-none d-sm-inline-flex"><i class="bi bi-pencil me-1"></i> Ubah klien</a>
  @endif
  <a href="{{ $createUrl }}" class="btn btn-brand"><i class="bi bi-plus-lg me-1"></i> <span class="d-none d-sm-inline">Buat album</span></a>
@endsection

@section('content')
@if ($client)
  <div class="panel mb-4">
    <div class="panel-body d-flex align-items-center gap-3">
      <div class="lp-box flex-shrink-0" style="width:140px;height:72px"><img src="{{ $client->logoUrl() }}" alt="{{ $client->name }}" style="max-width:80%;max-height:70%;object-fit:contain"></div>
      <div class="min-w-0">
        <h2 class="h5 mb-1">{{ $client->name }}</h2>
        @if ($client->project)
          <div class="small text-muted-2">{{ $client->project }}</div>
        @endif
      </div>
    </div>
  </div>
@endif

<form class="filter-bar mb-4" method="get">
  @if ($filter)
    <input type="hidden" name="klien" value="{{ $filter }}">
  @endif
  <input type="search" class="form-control" name="q" value="{{ request('q') }}" placeholder="Cari judul album…">
</form>

@if ($galleries->isEmpty())
  <div class="panel">
    <div class="empty">
      <div class="ico"><i class="bi bi-images"></i></div>
      @if (request('q'))
        <h3>Tidak ada album yang cocok</h3>
        <p class="mb-0">Coba kata kunci lain.</p>
      @else
        <h3>Belum ada album</h3>
        <p class="mb-3">Buat album untuk setiap kegiatan, lalu unggah foto atau videonya sekaligus.</p>
        <a href="{{ $createUrl }}" class="btn btn-brand btn-sm">Buat album</a>
      @endif
    </div>
  </div>
@else
  <div class="row g-4">
    @foreach ($galleries as $gallery)
      <div class="col-sm-6 col-xl-4 col-xxl-3">
        <div class="album-card">
          <a class="cv" href="{{ route('dashboard.galeri.edit', $gallery) }}">
            @if ($gallery->cover)
              @if ($gallery->cover->isVideo())
                <span class="media-poster-placeholder"><i class="bi bi-play-circle"></i><span>Video</span></span>
              @else
                <img src="{{ $gallery->cover->thumbUrl() }}" alt="" loading="lazy">
              @endif
            @else
              <i class="bi bi-images fs-2"></i>
            @endif
            <span class="count"><i class="bi bi-images me-1"></i>{{ $gallery->photos_count }}</span>
          </a>
          <div class="bd">
            <span @class(['badge-status', 's-live' => $gallery->is_published, 's-draft' => ! $gallery->is_published])>{{ $gallery->is_published ? 'Tayang' : 'Draf' }}</span>
            <h3><a class="t-title text-decoration-none" style="color:var(--ink)" href="{{ route('dashboard.galeri.edit', $gallery) }}">{{ $gallery->title }}</a></h3>
            <div class="small text-muted-2">{{ $gallery->displayDate()->translatedFormat('d F Y') }}</div>
            @if (! $filter)
              <div class="small text-muted-2"><i class="bi bi-buildings me-1"></i>{{ $gallery->client->name ?? 'Tanpa klien' }}</div>
            @endif
          </div>
          <div class="ft">
            <a href="{{ route('galeri.show', $gallery) }}" target="_blank" rel="noopener" class="btn btn-icon btn-soft" title="{{ $gallery->is_published ? 'Lihat di situs' : 'Pratinjau' }}"><i class="bi bi-eye"></i></a>
            <a href="{{ route('dashboard.galeri.edit', $gallery) }}" class="btn btn-icon btn-soft" title="Ubah"><i class="bi bi-pencil"></i></a>
            <form method="post" action="{{ route('dashboard.galeri.destroy', $gallery) }}" data-confirm="Hapus album &quot;{{ $gallery->title }}&quot; beserta {{ $gallery->photos_count }} media? Tindakan ini tidak bisa dibatalkan.">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-icon btn-soft-danger" title="Hapus"><i class="bi bi-trash3"></i></button>
            </form>
          </div>
        </div>
      </div>
    @endforeach
  </div>
  @if ($galleries->hasPages())
    <div class="mt-4">{{ $galleries->links() }}</div>
  @endif
@endif
@endsection
