{{-- Admin panel brand: the pharmacy emblem with its name (Filament renders it in the sidebar and on the login page). --}}
<span class="flex items-center gap-2.5">
    <img src="{{ asset('images/logo-mark.webp') }}" alt="" width="185" height="168" class="h-10 w-auto dark:hidden">
    <img src="{{ asset('images/logo-mark-white.webp') }}" alt="" width="185" height="168" class="hidden h-10 w-auto dark:block">
    <span class="text-lg leading-tight font-bold text-gray-950 dark:text-white">
        Pharmacie Afra
        <span class="block text-xs font-medium text-gray-500 dark:text-gray-400">Administration</span>
    </span>
</span>
