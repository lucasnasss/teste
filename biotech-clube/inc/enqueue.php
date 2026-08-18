<?php
/**
 * Enqueue de Scripts e Styles
 * 
 * Carrega CSS e JavaScript de forma otimizada seguindo
 * as melhores práticas do WordPress.
 * 
 * @package BioTech_Clube
 * @since 1.0.0
 */

// Evita acesso direto ao arquivo
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Carrega scripts e styles do tema
 */
function biotech_enqueue_scripts() {
    // Google Fonts - Montserrat e Open Sans
    wp_enqueue_style(
        'biotech-google-fonts',
        'https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&family=Open+Sans:wght@400;600&display=swap',
        array(),
        null
    );

    // Style principal do tema (style.css)
    wp_enqueue_style(
        'biotech-style',
        get_stylesheet_uri(),
        array( 'biotech-google-fonts' ),
        BIOTECH_VERSION
    );

    // CSS customizado do tema
    wp_enqueue_style(
        'biotech-main',
        BIOTECH_URI . '/assets/css/main.css',
        array( 'biotech-style' ),
        BIOTECH_VERSION
    );

    // JavaScript principal
    wp_enqueue_script(
        'biotech-main',
        BIOTECH_URI . '/assets/js/main.js',
        array(),
        BIOTECH_VERSION,
        true // Carrega no footer
    );

    // Localiza script para variáveis dinâmicas
    wp_localize_script( 'biotech-main', 'biotechAjax', array(
        'ajaxurl' => admin_url( 'admin-ajax.php' ),
        'nonce'   => wp_create_nonce( 'biotech-nonce' ),
        'homeUrl' => home_url( '/' ),
    ) );

    // Comentário: Se precisar de formulários com reply
    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'biotech_enqueue_scripts' );
