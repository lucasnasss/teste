<?php
/**
 * Header Template
 * 
 * Exibe o cabeçalho do site com logo, menu e navegação.
 * 
 * @package BioTech_Clube
 * @since 1.0.0
 */

// Evita acesso direto ao arquivo
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#primary">
    <?php esc_html_e( 'Pular para o conteúdo', 'biotech-clube' ); ?>
</a>

<header id="masthead" class="site-header">
    <div class="container header-container">
        <div class="site-branding">
            <?php if ( has_custom_logo() ) : ?>
                <div class="custom-logo-wrapper">
                    <?php the_custom_logo(); ?>
                </div>
            <?php else : ?>
                <div class="site-branding-text">
                    <h1 class="site-title">
                        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
                            <?php echo esc_html( biotech_get_clube_nome() ); ?>
                        </a>
                    </h1>
                    <?php $description = get_bloginfo( 'description', 'display' ); ?>
                    <?php if ( $description || is_customize_preview() ) : ?>
                        <p class="site-description"><?php echo esc_html( $description ); ?></p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>

        <nav id="site-navigation" class="main-navigation" aria-label="<?php esc_attr_e( 'Menu Principal', 'biotech-clube' ); ?>">
            <button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false">
                <span class="screen-reader-text"><?php esc_html_e( 'Menu', 'biotech-clube' ); ?></span>
                <?php biotech_display_icon( 'menu' ); ?>
                <?php biotech_display_icon( 'close' ); ?>
            </button>

            <?php
            wp_nav_menu(
                array(
                    'theme_location' => 'primary',
                    'menu_id'        => 'primary-menu',
                    'menu_class'     => 'primary-menu',
                    'container'      => false,
                    'fallback_cb'    => 'biotech_fallback_menu',
                )
            );
            ?>
        </nav>
    </div>
</header>
