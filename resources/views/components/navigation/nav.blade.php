@props([
    'link',
    'name'
])

@php
    $active = request()->routeIs($link . '*');
@endphp

<li>
    <a href="{{ route($link) }}"
       @if($active) aria-current="page" @endif
       class="block w-full px-4 py-3 rounded-xl text-center text-[#5A78A1] {{ $active ? 'bg-[#EDF2F8]' : 'hover:bg-[#EDF2F8]/50' }}">
        {{ $name }}
    </a>
</li>
