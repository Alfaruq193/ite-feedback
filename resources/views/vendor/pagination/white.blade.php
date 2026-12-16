@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi Halaman" class="flex flex-col gap-3 bg-white sm:flex-row sm:items-center sm:justify-between">
        <p class="text-xs text-[#605E5C] tabular-nums">
            Menampilkan
            <span class="font-semibold text-[#252423]">{{ $paginator->firstItem() }}</span>
            &ndash;
            <span class="font-semibold text-[#252423]">{{ $paginator->lastItem() }}</span>
            dari
            <span class="font-semibold text-[#252423]">{{ number_format($paginator->total()) }}</span>
            data
            <span class="text-[#A19F9D]">&bull;</span>
            Halaman <span class="font-semibold text-[#252423]">{{ $paginator->currentPage() }}</span> dari <span class="font-semibold text-[#252423]">{{ $paginator->lastPage() }}</span>
        </p>

        <div class="inline-flex flex-wrap items-center gap-1">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <span
                    aria-disabled="true"
                    class="inline-flex cursor-not-allowed items-center gap-1 rounded-sm border border-[#E1DFDD] bg-white px-2.5 py-1.5 text-xs font-medium text-[#C8C6C4]"
                >
                    &lsaquo; Sebelumnya
                </span>
            @else
                <a
                    href="{{ $paginator->previousPageUrl() }}"
                    rel="prev"
                    class="inline-flex items-center gap-1 rounded-sm border border-[#E1DFDD] bg-white px-2.5 py-1.5 text-xs font-medium text-[#252423] transition-colors hover:border-[#C8C6C4] hover:bg-[#F8F9FA]"
                >
                    &lsaquo; Sebelumnya
                </a>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <span
                        aria-disabled="true"
                        class="inline-flex items-center rounded-sm border border-transparent bg-white px-2 py-1.5 text-xs font-medium text-[#605E5C]"
                    >
                        {{ $element }}
                    </span>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page === $paginator->currentPage())
                            <span
                                aria-current="page"
                                class="inline-flex min-w-[30px] items-center justify-center rounded-sm border border-[#005A9E] bg-[#EFF6FC] px-2.5 py-1.5 text-xs font-bold text-[#005A9E] tabular-nums"
                            >
                                {{ $page }}
                            </span>
                        @else
                            <a
                                href="{{ $url }}"
                                class="inline-flex min-w-[30px] items-center justify-center rounded-sm border border-[#E1DFDD] bg-white px-2.5 py-1.5 text-xs font-medium text-[#252423] tabular-nums transition-colors hover:border-[#C8C6C4] hover:bg-[#F8F9FA]"
                            >
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <a
                    href="{{ $paginator->nextPageUrl() }}"
                    rel="next"
                    class="inline-flex items-center gap-1 rounded-sm border border-[#E1DFDD] bg-white px-2.5 py-1.5 text-xs font-medium text-[#252423] transition-colors hover:border-[#C8C6C4] hover:bg-[#F8F9FA]"
                >
                    Berikutnya &rsaquo;
                </a>
            @else
                <span
                    aria-disabled="true"
                    class="inline-flex cursor-not-allowed items-center gap-1 rounded-sm border border-[#E1DFDD] bg-white px-2.5 py-1.5 text-xs font-medium text-[#C8C6C4]"
                >
                    Berikutnya &rsaquo;
                </span>
            @endif
        </div>
    </nav>
@endif
