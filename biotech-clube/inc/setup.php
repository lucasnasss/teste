<?php
/**
 * Setup do Tema
 * 
 * Configurações básicas, suporte a recursos do WordPress,
 * registro de menus e imagens destacadas.
 * 
 * @package BioTech_Clube
 * @since 1.0.0
 */

// Evita acesso direto ao arquivo
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Configura o tema
 */
function biotech_setup() {
    // Suporte a tradução/text domain
    load_theme_textdomain( 'biotech-clube', BIOTECH_DIR . '/languages' );

    // Suporte a tags <title> automáticas
    add_theme_support( 'title-tag' );

    // Suporte a RSS feeds
    add_theme_support( 'automatic-feed-links' );

    // Suporte a imagens destacadas
    add_theme_support( 'post-thumbnails' );

    // Define tamanhos de imagem personalizados
    add_image_size( 'biotech-card', 400, 300, true );
    add_image_size( 'biotech-hero', 1920, 800, true );
    add_image_size( 'biotech-thumbnail', 300, 200, true );

    // Registra locais de menu
    register_nav_menus( array(
        'primary'   => esc_html__( 'Menu Principal', 'biotech-clube' ),
        'footer'    => esc_html__( 'Menu Rodapé', 'biotech-clube' ),
        'mobile'    => esc_html__( 'Menu Mobile', 'biotech-clube' ),
    ) );

    // Suporte a HTML5
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ) );

    // Suporte a Custom Logo
    add_theme_support( 'custom-logo', array(
        'height'      => 80,
        'width'       => 250,
        'flex-height' => true,
        'flex-width'  => true,
    ) );

    // Suporte a Custom Background
    add_theme_support( 'custom-background' );

    // Suporte a Site Icon (Favicon)
    add_theme_support( 'site-icon', array(
        'size' => 512,
    ) );

    // Suporte a Align Wide para editor de blocos
    add_theme_support( 'align-wide' );

    // Suporte a Responsive Embeds
    add_theme_support( 'responsive-embeds' );

    // Suporte a Editor Styles
    add_theme_support( 'editor-styles' );
    add_editor_style( 'assets/css/editor-style.css' );
}
add_action( 'after_setup_theme', 'biotech_setup' );

/**
 * Define largura do conteúdo global
 */
function biotech_content_width() {
    $GLOBALS['content_width'] = apply_filters( 'biotech_content_width', 1200 );
}
add_action( 'after_setup_theme', 'biotech_content_width', 0 );

/**
 * Registra áreas de widgets
 */
function biotech_widgets_init() {
    register_sidebar( array(
        'name'          => esc_html__( 'Barra Lateral', 'biotech-clube' ),
        'id'            => 'sidebar-1',
        'description'   => esc_html__( 'Adicione widgets aqui para aparecer na barra lateral.', 'biotech-clube' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );

    register_sidebar( array(
        'name'          => esc_html__( 'Rodapé - Coluna 1', 'biotech-clube' ),
        'id'            => 'footer-1',
        'description'   => esc_html__( 'Primeira coluna do rodapé.', 'biotech-clube' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ) );

    register_sidebar( array(
        'name'          => esc_html__( 'Rodapé - Coluna 2', 'biotech-clube' ),
        'id'            => 'footer-2',
        'description'   => esc_html__( 'Segunda coluna do rodapé.', 'biotech-clube' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ) );

    register_sidebar( array(
        'name'          => esc_html__( 'Rodapé - Coluna 3', 'biotech-clube' ),
        'id'            => 'footer-3',
        'description'   => esc_html__( 'Terceira coluna do rodapé.', 'biotech-clube' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ) );
}
add_action( 'widgets_init', 'biotech_widgets_init' );
