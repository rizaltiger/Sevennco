<?php
function sevenco_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'sevenco'),
    ));
}
add_action('after_setup_theme', 'sevenco_theme_setup');

function sevenco_enqueue_scripts() {
    // Fonts
    wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap', false);
    wp_enqueue_style('material-icons', 'https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap', false);
    
    // Tailwind (using CDN to match exact static design perfectly)
    wp_enqueue_script('tailwind-cdn', 'https://cdn.tailwindcss.com?plugins=forms,container-queries', array(), null, false);
    
    // Theme CSS
    wp_enqueue_style('sevenco-style', get_stylesheet_uri());
}
add_action('wp_enqueue_scripts', 'sevenco_enqueue_scripts');

function sevenco_tailwind_config() {
    ?>
    <script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            "colors": {
              "primary-container": "#292a2d", "surface-variant": "#e3e2e6", "surface-container-lowest": "#ffffff",
              "error": "#ba1a1a", "on-primary": "#ffffff", "on-surface-variant": "#45474a", "surface": "#faf9fd",
              "outline-variant": "#c6c6ca", "outline": "#76777b", "on-surface": "#1a1c1e", "surface-container": "#eeedf1",
              "background": "#faf9fd", "primary": "#151618", "brand-blue": "#0047FF", "brand-indigo": "#5757ed", "secondary": "#805609"
            },
            "fontFamily": {
              "headline": ["Plus Jakarta Sans"], "body": ["Inter"], "label": ["Inter"]
            }
          }
        }
      }
    </script>
    <style>
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        .glass-effect { backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); }
    </style>
    <?php
}
add_action('wp_head', 'sevenco_tailwind_config', 5);
