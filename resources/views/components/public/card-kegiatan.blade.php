<div class="bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-sm hover:shadow-md transition group">

    {{-- Foto kegiatan (WebP via helper untuk tampilan publik) --}}
    <div class="relative h-44 overflow-hidden bg-gray-100">
        @php $fotoKegiatan = $kegiatan->foto_dokumentasi ?? $kegiatan->foto ?? null; @endphp
        @if(!empty($fotoKegiatan))
            <img src="{{ get_webp_url($fotoKegiatan) }}"
                 alt="{{ $kegiatan->nama_kegiatan ?? $kegiatan->nama }}"
                 class="w-full h-full object-cover">
        @else
            {{-- Placeholder jika foto belum diisi admin --}}
            <div class="w-full h-full flex items-center justify-center bg-primary-50">
                <i class="fa-regular fa-image text-3xl text-primary-200"></i>
            </div>
        @endif
    </div>

    {{-- Konten --}}
    <div class="p-4">
        {{-- Tanggal --}}
        <p class="text-xs text-gray-400 mb-1">
            {{ \Carbon\Carbon::parse($kegiatan->tanggal)->locale('id')->isoFormat('D MMM YYYY') }}
        </p>

        {{-- Judul --}}
        <h3 class="font-bold text-gray-900 text-sm leading-snug mb-2 line-clamp-2">
            {{ $kegiatan->nama }}
        </h3>

        {{-- Deskripsi singkat --}}
        <p class="text-xs text-gray-500 leading-relaxed line-clamp-2 mb-3">
            {{ $kegiatan->deskripsi }}
        </p>

        {{-- Badge kategori --}}
        <span class="inline-block bg-primary-50 text-primary-700 text-xs font-semibold px-3 py-1 rounded-full">
            {{ $kegiatan->kategori ?? 'Kegiatan' }}
        </span>
    </div>
</div>
