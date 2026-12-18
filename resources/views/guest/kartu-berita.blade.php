<div class="kartu p-3 h-100">
    <img class="foto" src="{{ asset($item->gambar) }}" alt="{{ $item->judul }}">
    <small class="text-secondary d-block mt-2">{{ $item->tanggal->format('d-m-Y') }}</small>
    <h3 class="h5">{{ $item->judul }}</h3>
    <a href="{{ route('berita.detail', $item->slug) }}">Baca selengkapnya</a>
</div>
