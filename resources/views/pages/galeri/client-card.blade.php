<a class="ccard" href="{{ route('galeri.klien', $client) }}">
  <span class="ccard-logo">
    <img src="{{ $client->logoUrl() }}" alt="{{ $client->name }}" @if ($client->logo_width) width="{{ $client->logo_width }}" height="{{ $client->logo_height }}" @endif loading="lazy">
  </span>
  <span class="ccard-body">
    <span class="ccard-name">{{ $client->name }}</span>
    <span class="ccard-meta"><i class="bi bi-images"></i> {{ $client->galleries_count }} album</span>
  </span>
</a>
