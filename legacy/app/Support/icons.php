<?php
declare(strict_types=1);

if (!function_exists('brand_mark')) {
    function brand_mark(string $class = ''): string
    {
        return '<span class="brand__mark ' . e($class) . '"><svg viewBox="0 0 48 48" role="img" aria-label="Bali Purnama 99">'
            . '<defs><linearGradient id="bpMark" x1="0" y1="0" x2="1" y2="1">'
            . '<stop offset="0" stop-color="#12374b"/><stop offset="1" stop-color="#0b1f2e"/></linearGradient></defs>'
            . '<rect width="48" height="48" rx="14" fill="url(#bpMark)"/>'
            . '<circle cx="34" cy="14" r="5.5" fill="#d5a253"/>'
            . '<path d="M5 34.5 16.5 17l8.2 10.3 5.4-6.6L43 34.5Z" fill="#0e7c86"/>'
            . '<path d="M5 36c6.3-4.6 12.2-4.6 19 0s12.6 4.6 19 0v3.2c-6.4 4.4-12.4 4.4-19 0s-12.6-4.4-19 0Z" fill="#ffffff" opacity=".9"/>'
            . '<path d="M5 28.6c6.3-3.6 12.2-3.6 19 0" stroke="#ffffff" stroke-width="1.4" fill="none" opacity=".45" stroke-linecap="round"/>'
            . '</svg></span>';
    }
}

if (!function_exists('icon')) {
    function icon(string $name, string $class = ''): string
    {
        $paths = [
            'arrow-right'   => '<path d="M5 12h14M13 6l6 6-6 6"/>',
            'arrow-up-right'=> '<path d="M7 17 17 7M8 7h9v9"/>',
            'chevron-down'  => '<path d="m6 9 6 6 6-6"/>',
            'chevron-left'  => '<path d="m15 18-6-6 6-6"/>',
            'chevron-right' => '<path d="m9 18 6-6-6-6"/>',
            'menu'          => '<path d="M4 7h16M4 12h16M4 17h16"/>',
            'x'             => '<path d="M6 6l12 12M18 6 6 18"/>',
            'search'        => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
            'ticket'        => '<path d="M3 9a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2 2 2 0 0 0 0 4 2 2 0 0 1-2 2H5a2 2 0 0 1-2-2 2 2 0 0 0 0-4Z"/><path d="M13 7v2M13 15v2M13 11v2"/>',
            'package'       => '<path d="m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3Z"/><path d="m4 7.5 8 4.5 8-4.5M12 12v9"/>',
            'truck'         => '<path d="M3 7h11v10H3zM14 10h4l3 3v4h-7z"/><circle cx="7" cy="18" r="2"/><circle cx="18" cy="18" r="2"/>',
            'phone'         => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2Z"/>',
            'mail'          => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
            'whatsapp'      => '<path d="M20.5 11.7A8.4 8.4 0 0 1 7.9 19L3 20l1.2-4.7a8.4 8.4 0 1 1 16.3-3.6Z"/><path d="M8.5 8.5c.3-.6.6-.6 1-.6h.5c.2 0 .5 0 .7.5l.9 2c.1.3 0 .6-.2.8l-.7.7c-.2.2-.2.4-.1.6.5.9 1.2 1.6 2.1 2.1.2.1.4.1.6-.1l.7-.8c.2-.2.5-.3.8-.2l2 .9c.4.2.5.4.5.6v.5c0 .4-.1.8-.7 1.1-.6.3-1.4.5-2.2.3-1.5-.3-3-1.1-4.3-2.4-1.2-1.2-2.1-2.8-2.4-4.3-.2-.8 0-1.6.3-2.2Z"/>',
            'check'         => '<path d="M20 6 9 17l-5-5"/>',
            'star'          => '<path d="m12 3 2.7 5.6 6.1.9-4.4 4.3 1 6.1-5.4-2.9-5.4 2.9 1-6.1L3.2 9.5l6.1-.9L12 3Z"/>',
            'calendar'      => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/>',
            'clock'         => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
            'map-pin'       => '<path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/>',
            'users'         => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0M16 5a3.5 3.5 0 0 1 0 7M18 20a5.5 5.5 0 0 0-3-5"/>',
            'shield'        => '<path d="M12 3 20 6v6c0 5-3.4 8.4-8 10-4.6-1.6-8-5-8-10V6l8-3Z"/><path d="m9 12 2 2 4-4"/>',
            'sparkles'      => '<path d="M12 3v4M12 17v4M3 12h4M17 12h4M6 6l2.5 2.5M15.5 15.5 18 18M18 6l-2.5 2.5M8.5 15.5 6 18"/>',
            'upload'        => '<path d="M12 16V4M7 9l5-5 5 5M4 16v3a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-3"/>',
            'download'      => '<path d="M12 4v12M7 11l5 5 5-5M4 20h16"/>',
            'bank'          => '<path d="M3 10h18L12 4 3 10ZM5 10v8M9 10v8M15 10v8M19 10v8M3 20h18"/>',
            'print'         => '<path d="M6 9V3h12v6M6 18H4a1 1 0 0 1-1-1v-6a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v6a1 1 0 0 1-1 1h-2"/><rect x="6" y="14" width="12" height="7"/>',
            'facebook'      => '<path d="M14 8h3V4h-3a5 5 0 0 0-5 5v3H6v4h3v5h4v-5h3l1-4h-4V9a1 1 0 0 1 1-1Z"/>',
            'instagram'     => '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1"/>',
            'dashboard'     => '<rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/>',
            'route'         => '<circle cx="6" cy="19" r="2"/><circle cx="18" cy="5" r="2"/><path d="M6 17V9a4 4 0 0 1 4-4h4M18 7v8a4 4 0 0 1-4 4h-4"/>',
            'tag'           => '<path d="M3 12V4a1 1 0 0 1 1-1h8l9 9-9 9-9-9Z"/><circle cx="8" cy="8" r="1.5"/>',
            'image'         => '<rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="8.5" cy="9.5" r="1.5"/><path d="m3 17 5-5 4 4 3-3 6 6"/>',
            'message'       => '<path d="M21 12a8 8 0 0 1-8 8H4l1.5-3A7.9 7.9 0 0 1 3 12a8 8 0 0 1 8-8h2a8 8 0 0 1 8 8Z"/><path d="M8 11h8M8 15h5"/>',
            'settings'      => '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 0 0 .3 1.9l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.9-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1.1-1.5 1.7 1.7 0 0 0-1.9.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.9 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1A1.7 1.7 0 0 0 4.6 9a1.7 1.7 0 0 0-.3-1.9l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.9.3H9a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.9-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.9V9a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1Z"/>',
            'logout'        => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/>',
            'user'          => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
            'edit'          => '<path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5Z"/>',
            'trash'         => '<path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6M10 11v5M14 11v5"/>',
            'plus'          => '<path d="M12 5v14M5 12h14"/>',
            'eye'           => '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/>',
            'wallet'        => '<path d="M3 7a2 2 0 0 1 2-2h13a1 1 0 0 1 1 1v3M3 7v11a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-3"/><path d="M21 11h-5a2 2 0 0 0 0 4h5v-4Z"/>',
            'box'           => '<path d="m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3Z"/><path d="m4 7.5 8 4.5 8-4.5M12 12v9"/>',
            'bell'          => '<path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"/>',
            'filter'        => '<path d="M3 5h18l-7 8v6l-4 2v-8L3 5Z"/>',
            'info'          => '<circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8h.01"/>',
            'alert'         => '<path d="M12 3 2 21h20L12 3Z"/><path d="M12 9v5M12 17h.01"/>',
            'globe'         => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a15 15 0 0 1 0 18 15 15 0 0 1 0-18Z"/>',
        ];
        $path = $paths[$name] ?? $paths['info'];
        return '<svg class="icon ' . e($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $path . '</svg>';
    }
}
