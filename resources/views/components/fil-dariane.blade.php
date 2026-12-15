@props(['items' => []])

<nav aria-label="Fil d'ariane" class="mt-6 mb-4">
    <ol class="flex items-center gap-2 text-sm text-gray-500">
        @foreach($items as $item)
            <li class="flex items-center gap-2">
                @if(!$loop->first)
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"
                         aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                    </svg>
                @endif

                @if(!$loop->last && isset($item['link']))
                    <a href="{{ $item['link'] }}"
                       class="px-3 py-1 rounded-xl hover:bg-white hover:text-black">
                        {{ $item['name'] }}
                    </a>
                @else
                    <span aria-current="page" class="px-3 py-1 rounded-xl bg-white text-black font-semibold">
                        {{ $item['name'] }}
                    </span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
