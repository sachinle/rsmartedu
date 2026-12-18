<?php

/**
 * Main menu in the site header (partials/site-header), in display order.
 *
 * 'route' is the Laravel route name (with optional 'params'); 'id' is the
 * original menu item id, kept because the header stylesheet targets it;
 * 'type' is the original item type class (custom link or page).
 */
return [

    'menu' => [
        ['label' => 'Home', 'route' => 'home', 'id' => 3134, 'type' => 'custom', 'home' => true],
        ['label' => 'Arts & Science', 'route' => 'programmes.show', 'params' => ['rsmart-intellect-arts-science'], 'id' => 3124, 'type' => 'page'],
        ['label' => 'Engineering', 'route' => 'programmes.show', 'params' => ['rsmart-intellect-engineering'], 'id' => 3123, 'type' => 'page'],
        ['label' => 'Management', 'route' => 'programmes.show', 'params' => ['rsmart-intellect-management'], 'id' => 3122, 'type' => 'page'],
        ['label' => 'Campus', 'route' => 'campus', 'id' => 4141, 'type' => 'page'],
        ['label' => 'Placements', 'route' => 'placements', 'id' => 4142, 'type' => 'page'],
        ['label' => 'Our Team', 'route' => 'team', 'id' => 4143, 'type' => 'page'],
        ['label' => 'Admission 2026-2027', 'route' => 'admission', 'id' => 4140, 'type' => 'custom'],
        ['label' => 'Contact Us', 'route' => 'contact', 'id' => 4189, 'type' => 'page'],
    ],

];
