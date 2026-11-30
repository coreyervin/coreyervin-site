<?php
// Site title + meta description (2026-11-30, LinkedIn refresh). Kept out of the theme on purpose.

// Tab title uses a plain hyphen: "Corey Ervin - Director of Engineering", "About - Corey Ervin".
add_filter('document_title', function ($title) {
    return str_replace(' &#8211; ', ' - ', $title);
}, 99);

// Meta description on the homepage (no SEO plugin on this site).
add_action('wp_head', function () {
    if (is_front_page()) {
        echo '<meta name="description" content="' . esc_attr('Corey Ervin, Director of Engineering at PocketHealth. I lead the products that help patients access their medical imaging and move imaging studies between hospitals and clinics.') . '">' . "\n";
    }
}, 1);

// Show text exactly as written: no automatic en/em dashes, curly quotes or ellipsis characters (Corey's voice rules use " - ").
add_filter('run_wptexturize', '__return_false');
