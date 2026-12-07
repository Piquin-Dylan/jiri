@props([
    'title',
    'content',
    'link',
    'delete'=>'',
])

<div class="bg-white rounded-xl p-4 w-[300px] h-[180px] m-auto mt-4 flex flex-col">

    <div class="flex justify-between items-center gap-2 min-h-[28px]">
        <span class="text-[18px] font-bold truncate">{{ $title }}</span>
        <span wire:click="{{$delete}}" class="shrink-0 cursor-pointer">supprimer</span>
    </div>

    <p class="text-[16px] mt-2 line-clamp-2 min-h-[48px]">
        {{ $content }}
    </p>

    <div class="mt-auto">
        <span class="font-bold text-[16px] block">
            Lien du cahier des charges :
        </span>
        <a target="_blank" href="{{ $link }}"
           class="text-[16px] block break-all line-clamp-2">
            {{ $link }}
        </a>
    </div>

</div>
