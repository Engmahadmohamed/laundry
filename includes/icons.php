<?php
// Small line icons (SVG) used in the menu, buttons and dashboard.
function icon($name)
{
    $shapes = [
        'logo'      => '<path d="M8 4 3 7l2 4 2-1v10h10V10l2 1 2-4-5-3a4 4 0 0 1-8 0Z"/>',
        'index'     => '<path d="M4 4h7v7H4zM13 4h7v4h-7zM13 11h7v9h-7zM4 14h7v6H4z"/>',
        'orders'    => '<path d="M6 3h12v18l-3-2-3 2-3-2-3 2zM9 8h6M9 12h6"/>',
        'customers' => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.500-6 8-6s8 2 8 6"/>',
        'services'  => '<rect x="4" y="3" width="16" height="18" rx="2"/><circle cx="12" cy="13" r="4.500"/><path d="M8 6.500h.01M11 6.500h2"/>',
        'users'     => '<circle cx="9" cy="8" r="3.500"/><path d="M2 20c0-3.500 3-5.500 7-5.500s7 2 7 5.500M16 5a3.500 3.500 0 0 1 0 6.500M19 15c2 .8 3 2.500 3 5"/>',
        'settings'  => '<path d="M4 7h9M17 7h3M4 17h3M11 17h9"/><circle cx="15" cy="7" r="2"/><circle cx="9" cy="17" r="2"/>',
        'logout'    => '<path d="M10 4H5v16h5M15 8l4 4-4 4M19 12H9"/>',
        'collected' => '<path d="M5 8h14l1 13H4zM8 8a4 4 0 0 1 8 0M9 14l2 2 4-4"/>',
        'ready'     => '<circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/>',
        'money'     => '<rect x="3" y="6" width="18" height="12" rx="2"/><circle cx="12" cy="12" r="2.500"/>',
        'add'       => '<path d="M12 5v14M5 12h14"/>',
    ];
    echo '<svg class="icon" viewBox="0 0 24 24" aria-hidden="true">' . $shapes[$name] . '</svg>';
}
