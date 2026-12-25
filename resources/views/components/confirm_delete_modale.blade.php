<div class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4"
     wire:click.self="$set('contactToDelete', null)"
     wire:keydown.escape.window="$set('contactToDelete', null)">
    <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
        <h3 class="text-lg font-bold text-gray-900">Supprimer ce contact ?</h3>
        <p class="mt-2 text-sm text-gray-500">
            Cette action est définitive. Le contact sera retiré de vos jiris et de vos projets.
        </p>

        <div class="mt-6 flex justify-end gap-3">
            <button type="button" wire:click="$set('contactToDelete', null)"
                    class="cursor-pointer rounded-xl bg-white px-4 py-2 text-sm font-semibold text-[#375a86] ring-1 ring-gray-200 transition hover:bg-[#e8eef8]">
                Annuler
            </button>
            <button type="button" wire:click="deleteContact" wire:loading.attr="disabled"
                    class="cursor-pointer rounded-xl bg-red-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-red-700 disabled:cursor-not-allowed disabled:opacity-60">
                Supprimer
            </button>
        </div>
    </div>
</div>
