@php($announcement = $settings->announcement() ?? __('site.announcement'))

<div class="bg-afra-800 text-afra-50 text-center text-xs sm:text-sm font-medium px-4 py-2">
    <p class="container-afra text-balance">{{ $announcement }}</p>
</div>
