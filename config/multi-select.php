<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Multi-Select Dropdown Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration options for the multi-select dropdown component.
    | You can customize the default behavior and appearance here.
    |
    */

    'defaults' => [
        'placeholder' => 'Ketik untuk mencari...',
        'search_placeholder' => 'Cari lainnya...',
        'allow_select_all' => true,
        'debounce_time' => 150,
        'max_height' => '200px',
        'min_search_length' => 0,
        'enable_highlighting' => true,
    ],

    'messages' => [
        'no_results' => 'Tidak ada hasil ditemukan',
        'searching' => 'Mencari...',
        'select_all_success' => 'Ditambahkan :count item',
        'search_summary' => 'Menampilkan :visible dari :total hasil untuk ":term"',
        'loading' => 'Memuat...',
    ],

    'keyboard_shortcuts' => [
        'enable' => true,
        'select_all_key' => 'ctrl+a',
        'clear_search_key' => 'escape',
        'select_first_key' => 'enter',
        'navigation_keys' => ['arrow_up', 'arrow_down'],
    ],

    'styling' => [
        'theme' => 'bootstrap-5', // bootstrap-5, bootstrap-4, custom
        'enable_animations' => true,
        'enable_dark_mode' => true,
        'custom_css_path' => null, // Path to custom CSS file
    ],

    'performance' => [
        'enable_virtual_scrolling' => false, // For large datasets
        'virtual_scroll_threshold' => 100,
        'cache_search_results' => true,
        'lazy_load_options' => false,
    ],

    'accessibility' => [
        'enable_aria_labels' => true,
        'enable_keyboard_navigation' => true,
        'enable_screen_reader_support' => true,
        'focus_management' => true,
    ],

    'validation' => [
        'enable_client_validation' => true,
        'show_validation_feedback' => true,
        'validation_trigger' => 'blur', // blur, change, submit
    ],

    'icons' => [
        'dropdown_arrow' => 'ti ti-chevron-down',
        'remove_choice' => '×',
        'search_icon' => 'ti ti-search',
        'clear_icon' => 'ti ti-x',
        'select_all_icon' => 'ti ti-check-all',
        'no_results_icon' => 'ti ti-search-off',
    ],

    'classes' => [
        'container' => 'select2-style-container',
        'selection' => 'select2-style-selection',
        'dropdown' => 'select2-style-dropdown',
        'option' => 'select2-style-results__option',
        'choice' => 'select2-style-selection__choice',
        'search_field' => 'select2-style-search__field',
        'highlight' => 'search-highlight',
        'no_results' => 'select2-style-results__message',
    ],
];
