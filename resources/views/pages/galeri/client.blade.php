@extends('layouts.app')

@section('title', 'Galeri '.$client->name.' | Arsytech')
@section('description', \Illuminate\Support\Str::limit('Dokumentasi kegiatan tim Arsytech bersama '.$client->name.($client->project ? ' dalam proyek '.$client->project : '').': kick-off, pelatihan pengguna, dan pendampingan implementasi.', 155))

@section('content')
@include('layouts.components.page-head', [
    'title' => e($client->name),
    'meta' => ($client->project ? '<span><i class="bi bi-briefcase"></i>'.e($client->project).'</span>' : '').'<span><i class="bi bi-images"></i>'.$galleries->total().' album</span>',
    'back' => route('galeri.index'),
    'backLabel' => 'Kembali ke galeri',
    'breadcrumbs' => [
        'Galeri' => route('galeri.index'),
        e(\Illuminate\Support\Str::limit($client->name, 60)) => null,
    ],
])

<section class="section">
  <div class="container">
    <div class="client-head rv">
      <span class="ccard-logo"><img src="{{ $client->logoUrl() }}" alt="{{ $client->name }}" @if ($client->logo_width) width="{{ $client->logo_width }}" height="{{ $client->logo_height }}" @endif></span>
      @if ($client->website)
        <a href="{{ $client->website }}" target="_blank" rel="noopener nofollow" class="btn btn-outline-ink btn-sm">Kunjungi situs {{ $client->name }} <i class="bi bi-box-arrow-up-right ms-1"></i></a>
      @endif
    </div>

    @if ($galleries->isEmpty())
      <div class="empty-state rv">
        <div class="ico mx-auto"><i class="bi bi-images"></i></div>
        <h2>Belum ada album yang ditampilkan</h2>
        <p>Album untuk klien ini belum ditayangkan atau belum memiliki foto.</p>
      </div>
    @else
      <div class="row g-4 g-lg-5">
        @foreach ($galleries as $gallery)
          <div class="col-sm-6 col-lg-4 rv">
            @include('pages.galeri.card', ['gallery' => $gallery])
          </div>
        @endforeach
      </div>
      @if ($galleries->hasPages())
        <div class="pager mt-5">{{ $galleries->links() }}</div>
      @endif
    @endif
  </div>
</section>

@include('layouts.components.cta-band')
@endsection
