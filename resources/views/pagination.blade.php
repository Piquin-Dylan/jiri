@if ($paginator->hasPages())
    @php
        $pageName = $paginator->getPageName();
        $btn = 'inline-flex h-10 min-w-10 items-center justify-center rounded-xl px-3 text-sm font-semibold transition';
        $btnLight = $btn . ' cursor-pointer bg-white text-[#375a86] ring-1 ring-gray-200 hover:bg-[#e8eef8]';
        $btnDisabled = $btn . ' cursor-not-allowed bg-white text-gray-300 ring-1 ring-gray-200';
    @endphp

    <nav role="navigation" aria-label="Pagination" class="flex items-center justify-between gap-4 py-6 pr-4">
        <p class="hidden text-sm text-gray-500 sm:block">
            Affichage de
            <span class="font-semibold text-gray-700">{{ $paginator->firstItem() }}</span>
            à
            <span class="font-semibold text-gray-700">{{ $paginator->lastItem() }}</span>
            sur
            <span class="font-semibold text-gray-700">{{ $paginator->total() }}</span>
            résultats
        </p>

        <div class="flex items-center gap-1.5">
            @if ($paginator->onFirstPage())
                <span class="{{ $btnDisabled }}">
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd"
                                                                                       d="M12.7 5.3a1 1 0 010 1.4L9.4 10l3.3 3.3a1 1 0 01-1.4 1.4l-4-4a1 1 0 010-1.4l4-4a1 1 0 011.4 0z"
                                                                                       clip-rule="evenodd"/></svg>
                </span>
            @else
                <button type="button" wire:click="previousPage('{{ $pageName }}')" aria-label="Page précédente"
                        class="{{ $btnLight }}">
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd"
                              d="M12.7 5.3a1 1 0 010 1.4L9.4 10l3.3 3.3a1 1 0 01-1.4 1.4l-4-4a1 1 0 010-1.4l4-4a1 1 0 011.4 0z"
                              clip-rule="evenodd"/>
                    </svg>
                </button>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="{{ $btn }} cursor-default text-gray-400">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page"
                                  class="{{ $btn }} cursor-default bg-[#375a86] text-white shadow-sm">
                                {{ $page }}
                            </span>
                        @else
                            <button type="button" wire:key="page-{{ $page }}"
                                    wire:click="gotoPage({{ $page }}, '{{ $pageName }}')"
                                    aria-label="Aller à la page {{ $page }}"
                                    class="{{ $btnLight }}">
                                {{ $page }}
                            </button>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <button type="button" wire:click="nextPage('{{ $pageName }}')" aria-label="Page suivante"
                        class="{{ $btnLight }}">
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd"
                              d="M7.3 14.7a1 1 0 010-1.4L10.6 10 7.3 6.7a1 1 0 011.4-1.4l4 4a1 1 0 010 1.4l-4 4a1 1 0 01-1.4 0z"
                              clip-rule="evenodd"/>
                    </svg>
                </button>
            @else
                <span class="{{ $btnDisabled }}">
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd"
                                                                                       d="M7.3 14.7a1 1 0 010-1.4L10.6 10 7.3 6.7a1 1 0 011.4-1.4l4 4a1 1 0 010 1.4l-4 4a1 1 0 01-1.4 0z"
                                                                                       clip-rule="evenodd"/></svg>
                </span>
            @endif
        </div>
    </nav>
@endif
