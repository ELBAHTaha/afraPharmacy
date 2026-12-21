{{-- Link opening WhatsApp with a pre-filled message. --}}
@props(['message', 'label' => null])

<a href="{{ $settings->whatsappUrl($message) }}"
   target="_blank"
   rel="noopener noreferrer"
   {{ $attributes }}>
    {{ $slot }}
    <span class="sr-only">{{ __('site.whatsapp.opens_in_new_tab') }}</span>
</a>
