<x-site.whatsapp-link
    :message="__('site.whatsapp.general_message', ['pharmacy' => $settings->pharmacy_name])"
    class="fixed bottom-5 end-5 z-40 inline-flex size-14 items-center justify-center rounded-full bg-[#25d366] text-white shadow-lg shadow-black/20 transition hover:scale-105 md:hidden"
    aria-label="{{ __('site.whatsapp.floating') }}"
>
    <x-brand-whatsapp class="size-7" />
</x-site.whatsapp-link>
