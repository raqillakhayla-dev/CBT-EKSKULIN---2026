@if ($paginator->hasPages())
    <nav class="ekskulin-pagination-nav" aria-label="Navigasi halaman">
        <div class="ekskulin-pagination-info">
            Menampilkan
            <strong>{{ $paginator->firstItem() }}</strong>&ndash;<strong>{{ $paginator->lastItem() }}</strong>
            dari <strong>{{ $paginator->total() }}</strong> data
        </div>

        <ul class="pagination ekskulin-pagination-list mb-0">
            {{-- Tombol Previous --}}
            @if ($paginator->onFirstPage())
                <li class="page-item disabled" aria-disabled="true" aria-label="Sebelumnya">
                    <span class="page-link page-link-arrow" aria-hidden="true">
                        <i class="fa-solid fa-chevron-left"></i>
                    </span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link page-link-arrow" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Sebelumnya" title="Halaman sebelumnya">
                        <i class="fa-solid fa-chevron-left"></i>
                    </a>
                </li>
            @endif

            {{-- Nomor Halaman (Desktop & Tablet) --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <li class="page-item disabled d-none d-sm-inline-block" aria-disabled="true">
                        <span class="page-link">{{ $element }}</span>
                    </li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="page-item active" aria-current="page">
                                <span class="page-link">{{ $page }}</span>
                            </li>
                        @else
                            <li class="page-item d-none d-sm-inline-block">
                                <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Indikator ringkas di layar sangat kecil --}}
            <li class="page-item disabled d-inline-block d-sm-none" aria-hidden="true">
                <span class="page-link page-link-mobile-count">
                    {{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}
                </span>
            </li>

            {{-- Tombol Next --}}
            @if ($paginator->hasMorePages())
                <li class="page-item">
                    <a class="page-link page-link-arrow" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Berikutnya" title="Halaman berikutnya">
                        <i class="fa-solid fa-chevron-right"></i>
                    </a>
                </li>
            @else
                <li class="page-item disabled" aria-disabled="true" aria-label="Berikutnya">
                    <span class="page-link page-link-arrow" aria-hidden="true">
                        <i class="fa-solid fa-chevron-right"></i>
                    </span>
                </li>
            @endif
        </ul>
    </nav>
@endif

