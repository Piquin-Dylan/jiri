<div x-data="{ show: false, message: '' }"
     x-on:toast.window="message = $event.detail.message; show = true; setTimeout(() => show = false, 3000)"
     x-show="show"
     x-cloak
     x-transition
     role="status"
     class="fixed bottom-6 right-6 z-50 px-6 py-4 rounded-2xl bg-[#385A87] text-white shadow-lg">
    <span x-text="message"></span>
</div>
