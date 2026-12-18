@props([
    'name',
    'email',
    'href' => null,
    'delete'=>null,
    'role'=>null,
    'photo'=>null,
])

<div class="flex justify-between p-4">

    <div class="flex gap-3 mb-6">
        <img class="m-auto w-16 h-16 rounded-full" alt="" src="{{$photo}}">

        <div class="grid gap-1">
            @if ($href && $role === 'Evaluated')
                <a href="{{ $href }}" class="hover:underline font-bold">{{ $name }} - {{$role}}</a>
            @else
                <span class="font-bold">{{ $name }}  {{$role}}</span>
            @endif
            <span>{{ $email }}</span>
        </div>
    </div>

    <div>

        <span wire:click="{{$delete}}" class="mr-4 cursor-pointer">Supprimer</span>
        @if ($href && $role === 'Evaluated')
            <a href="{{ $href }}">Voir</a>
        @else
            <span></span>
        @endif
    </div>

</div>
