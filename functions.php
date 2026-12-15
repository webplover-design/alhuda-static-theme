<?php
/**
 * Al-Huda Static Theme functions.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function alhuda_static_theme_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support(
        'html5',
        array(
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
            'style',
            'script',
        )
    );

    register_nav_menus(
        array(
            'primary' => __( 'Primary Menu', 'alhuda-static' ),
        )
    );
}
add_action( 'after_setup_theme', 'alhuda_static_theme_setup' );

function alhuda_static_enqueue_assets() {
    $main_css_path = get_theme_file_path( '/assets/css/style.css' );
    $main_js_path  = get_theme_file_path( '/assets/js/main.js' );

    wp_enqueue_style(
        'alhuda-static-main',
        get_theme_file_uri( '/assets/css/style.css' ),
        array(),
        file_exists( $main_css_path ) ? filemtime( $main_css_path ) : '1.0.0'
    );

    wp_enqueue_script(
        'alhuda-static-main',
        get_theme_file_uri( '/assets/js/main.js' ),
        array(),
        file_exists( $main_js_path ) ? filemtime( $main_js_path ) : '1.0.0',
        true
    );
}
add_action( 'wp_enqueue_scripts', 'alhuda_static_enqueue_assets' );

/**
 * Create the pages represented by the original static HTML files.
 * Existing pages with matching slugs are left untouched.
 */
function alhuda_static_create_pages_on_theme_activation() {
    $pages = array(
        array( 'slug' => 'home', 'title' => 'Home' ),
        array( 'slug' => 'about', 'title' => 'About' ),
        array( 'slug' => 'courses', 'title' => 'Courses' ),
        array( 'slug' => 'pricing', 'title' => 'Pricing' ),
        array( 'slug' => 'blog', 'title' => 'Blog' ),
        array( 'slug' => 'contact', 'title' => 'Contact' ),
        array( 'slug' => 'noorani-qaida-course', 'title' => 'Noorani Qaida Course' ),
        array( 'slug' => 'quran-reading-course', 'title' => 'Quran Reading Course' ),
        array( 'slug' => 'quran-with-tajweed-course', 'title' => 'Quran with Tajweed Course' ),
        array( 'slug' => 'hifz-ul-quran-course', 'title' => 'Hifz ul Quran Course' ),
        array( 'slug' => 'quran-translation-course', 'title' => 'Quran Translation Course' ),
        array( 'slug' => 'islamic-studies-for-kids', 'title' => 'Islamic Studies for Kids' ),
        array( 'slug' => 'privacy-policy', 'title' => 'Privacy Policy' ),
        array( 'slug' => 'terms-and-conditions', 'title' => 'Terms & Conditions' ),
    );

    $home_page_id = 0;

    foreach ( $pages as $page_data ) {
        $existing_page = get_page_by_path( $page_data['slug'], OBJECT, 'page' );

        if ( $existing_page ) {
            $page_id = (int) $existing_page->ID;
        } else {
            $page_id = wp_insert_post(
                array(
                    'post_type'   => 'page',
                    'post_status' => 'publish',
                    'post_title'  => $page_data['title'],
                    'post_name'   => $page_data['slug'],
                    'post_content'=> '',
                ),
                true
            );

            if ( is_wp_error( $page_id ) ) {
                continue;
            }

            update_post_meta( $page_id, '_alhuda_static_theme_page', '1' );
        }

        if ( 'home' === $page_data['slug'] ) {
            $home_page_id = $page_id;
        }
    }

    // Set Home as the static front page only when the site has no front page set.
    if ( $home_page_id && ! get_option( 'page_on_front' ) ) {
        update_option( 'show_on_front', 'page' );
        update_option( 'page_on_front', $home_page_id );
    }
}
add_action( 'after_switch_theme', 'alhuda_static_create_pages_on_theme_activation' );

/**
 * Explain where page text is stored for this first static-template build.
 */
function alhuda_static_editor_notice( $post ) {
    if ( ! $post || 'page' !== $post->post_type ) {
        return;
    }

    $static_slugs = array(
        'home',
        'about',
        'courses',
        'pricing',
        'blog',
        'contact',
        'noorani-qaida-course',
        'quran-reading-course',
        'quran-with-tajweed-course',
        'hifz-ul-quran-course',
        'quran-translation-course',
        'islamic-studies-for-kids',
        'privacy-policy',
        'terms-and-conditions',
    );

    if ( in_array( $post->post_name, $static_slugs, true ) ) {
        echo '<div class="notice notice-info inline"><p><strong>Al-Huda Static Theme:</strong> This page is currently rendered from its PHP theme template. The Gutenberg content area does not control the visible page body in this initial deployment build. Rank Math SEO fields can still be edited here. To make page text editable in Gutenberg or ACF, the content needs a separate conversion phase.</p></div>';
    }
}
add_action( 'edit_form_after_title', 'alhuda_static_editor_notice' );
