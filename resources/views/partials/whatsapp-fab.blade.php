@php
    $waNumber = preg_replace('/[^0-9]/', '', \App\Models\SiteSetting::get('contact_whatsapp', ''));
    $waMessage = \App\Models\SiteSetting::get('whatsapp_message', 'Hello, I would like to make an enquiry.');
@endphp

@if(!empty($waNumber))
<style>
.wa-fab{
    position: fixed; right: 22px; bottom: 22px;
    width: 58px; height: 58px; border-radius: 50%;
    /* Firm theme: navy with gold border, matches header/footer palette */
    background: #111111;
    border: 2px solid #019ba5;
    display: flex; align-items: center; justify-content: center;
    box-shadow: 0 6px 22px rgba(0,0,0,.22);
    z-index: 10000; transition: transform .15s ease, box-shadow .15s ease, background .15s ease;
}
.wa-fab svg{ fill: #019ba5; transition: fill .15s ease; }
.wa-fab:hover{ background: #019ba5; transform: translateY(-2px); box-shadow: 0 8px 26px rgba(0,0,0,.28); }
.wa-fab:hover svg{ fill: #ffffff; }
.wa-fab:focus{ outline: 3px solid rgba(1,155,165,.45); outline-offset: 3px; }

/* Stack the back-to-top arrow ABOVE the WhatsApp button and centre-align them.
   WhatsApp is 58px wide, the arrow is 45px wide, so we offset the smaller one
   by half the difference so both circles share the same vertical centre line. */
.back-to-top{
    bottom: 95px !important;
    right: calc(22px + (58px - 45px) / 2) !important;
    z-index: 9999 !important;
}

@media (max-width: 600px){
    .wa-fab{ width: 52px; height: 52px; right: 16px; bottom: 16px; }
    .wa-fab svg{ width: 28px; height: 28px; }
    .back-to-top{ bottom: 80px !important; right: calc(16px + (52px - 35px) / 2) !important; }
}
</style>
<a class="wa-fab"
   href="https://wa.me/{{ $waNumber }}?text={{ urlencode($waMessage) }}"
   target="_blank" rel="noopener"
   aria-label="Chat on WhatsApp">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" width="32" height="32" fill="#fff" aria-hidden="true">
        <path d="M16 .5C7.44.5.5 7.44.5 16c0 2.83.74 5.5 2.04 7.81L0 32l8.45-2.5A15.5 15.5 0 1 0 16 .5zm0 28a12.5 12.5 0 0 1-6.36-1.74l-.46-.27-5.02 1.48 1.5-4.89-.3-.5A12.5 12.5 0 1 1 16 28.5zm7.07-9.36c-.39-.2-2.3-1.13-2.66-1.26-.36-.13-.61-.2-.87.2-.26.39-1 1.26-1.22 1.52-.22.26-.45.29-.84.1-.39-.2-1.64-.6-3.13-1.93-1.16-1.03-1.94-2.31-2.16-2.7-.22-.39-.02-.6.17-.8.18-.18.39-.45.59-.68.2-.23.26-.39.39-.65.13-.26.07-.49-.03-.68-.1-.2-.87-2.1-1.2-2.88-.31-.75-.63-.65-.87-.66l-.74-.01c-.26 0-.68.1-1.03.49-.36.39-1.36 1.33-1.36 3.25 0 1.92 1.39 3.78 1.58 4.04.2.26 2.74 4.19 6.65 5.87.93.4 1.65.64 2.21.82.93.3 1.78.26 2.45.16.75-.11 2.3-.94 2.63-1.85.32-.91.32-1.7.22-1.85-.1-.16-.36-.26-.74-.45z"/>
    </svg>
</a>
@endif
