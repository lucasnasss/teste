<?php
/**
 * BioTech Clube - Functions and Definitions
 * 
 * @package BioTech_Clube
 * @since 1.0.0
 */

// Evita acesso direto ao arquivo
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Define constantes do tema
 */
define( 'BIOTECH_VERSION', '1.0.0' );
define( 'BIOTECH_DIR', get_template_directory() );
define( 'BIOTECH_URI', get_template_directory_uri() );

/**
 * Carrega arquivos de configuração do tema
 */
require_once BIOTECH_DIR . '/inc/setup.php';
require_once BIOTECH_DIR . '/inc/enqueue.php';
require_once BIOTECH_DIR . '/inc/custom-post-types.php';
require_once BIOTECH_DIR . '/inc/taxonomies.php';
require_once BIOTECH_DIR . '/inc/customizer.php';
require_once BIOTECH_DIR . '/inc/template-functions.php';
require_once BIOTECH_DIR . '/inc/security.php';
