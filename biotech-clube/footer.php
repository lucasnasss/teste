<?php
/**
 * Footer Template
 * 
 * Exibe o rodapé do site com informações de contato,
 * redes sociais, menu e copyright.
 * 
 * @package BioTech_Clube
 * @since 1.0.0
 */

// Evita acesso direto ao arquivo
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

<footer id="colophon" class="site-footer">
    <div class="container">
        <div class="footer-widgets">
            <div class="footer-column">
                <div class="footer-branding">
                    <?php if ( has_custom_logo() ) : ?>
                        <div class="custom-logo-wrapper footer-logo">
                            <?php the_custom_logo(); ?>
                        </div>
                    <?php else : ?>
                        <h3 class="footer-title"><?php echo esc_html( biotech_get_clube_nome() ); ?></h3>
                    <?php endif; ?>
                    <p class="footer-description">
                        <?php echo esc_html( biotech_get_footer_descricao() ); ?>
                    </p>
                </div>
            </div>

            <div class="footer-column">
                <?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
                    <?php dynamic_sidebar( 'footer-1' ); ?>
                <?php else : ?>
                    <h4 class="widget-title"><?php esc_html_e( 'Links Rápidos', 'biotech-clube' ); ?></h4>
                    <?php
                    wp_nav_menu(
                        array(
                            'theme_location' => 'footer',
                            'menu_class'     => 'footer-menu',
                            'container'      => false,
                            'depth'          => 1,
                        )
                    );
                    ?>
                <?php endif; ?>
            </div>

            <div class="footer-column">
                <?php if ( is_active_sidebar( 'footer-2' ) ) : ?>
                    <?php dynamic_sidebar( 'footer-2' ); ?>
                <?php else : ?>
                    <h4 class="widget-title"><?php esc_html_e( 'Contato', 'biotech-clube' ); ?></h4>
                    <ul class="contact-info">
                        <?php $email = biotech_get_email(); ?>
                        <?php if ( $email ) : ?>
                            <li>
                                <?php biotech_display_icon( 'mail' ); ?>
                                <a href="mailto:<?php echo esc_attr( $email ); ?>">
                                    <?php echo esc_html( $email ); ?>
                                </a>
                            </li>
                        <?php endif; ?>

                        <?php $telefone = biotech_get_telefone(); ?>
                        <?php if ( $telefone ) : ?>
                            <li>
                                <?php biotech_display_icon( 'phone' ); ?>
                                <a href="tel:<?php echo esc_attr( $telefone ); ?>">
                                    <?php echo esc_html( $telefone ); ?>
                                </a>
                            </li>
                        <?php endif; ?>

                        <?php $endereco = biotech_get_endereco(); ?>
                        <?php if ( $endereco ) : ?>
                            <li>
                                <?php biotech_display_icon( 'location' ); ?>
                                <span><?php echo esc_html( $endereco ); ?></span>
                            </li>
                        <?php endif; ?>
                    </ul>
                <?php endif; ?>
            </div>

            <div class="footer-column">
                <?php if ( is_active_sidebar( 'footer-3' ) ) : ?>
                    <?php dynamic_sidebar( 'footer-3' ); ?>
                <?php elseif ( biotech_has_social_links() ) : ?>
                    <h4 class="widget-title"><?php esc_html_e( 'Redes Sociais', 'biotech-clube' ); ?></h4>
                    <div class="social-links">
                        <?php $facebook = biotech_get_facebook(); ?>
                        <?php if ( $facebook ) : ?>
                            <a href="<?php echo esc_url( $facebook ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
                                <?php biotech_display_icon( 'facebook' ); ?>
                            </a>
                        <?php endif; ?>

                        <?php $instagram = biotech_get_instagram(); ?>
                        <?php if ( $instagram ) : ?>
                            <a href="<?php echo esc_url( $instagram ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                                <?php biotech_display_icon( 'instagram' ); ?>
                            </a>
                        <?php endif; ?>

                        <?php $youtube = biotech_get_youtube(); ?>
                        <?php if ( $youtube ) : ?>
                            <a href="<?php echo esc_url( $youtube ); ?>" target="_blank" rel="noopener noreferrer" aria-label="YouTube">
                                <?php biotech_display_icon( 'youtube' ); ?>
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="copyright">
                <?php echo wp_kses_post( biotech_get_footer_copyright() ); ?>
            </div>
            <div class="footer-credits">
                <span><?php esc_html_e( 'Desenvolvido com', 'biotech-clube' ); ?> ❤️ <?php esc_html_e( 'para a ciência', 'biotech-clube' ); ?></span>
            </div>
        </div>
    </div>
</footer>

<div id="back-to-top" class="back-to-top" title="<?php esc_attr_e( 'Voltar ao topo', 'biotech-clube' ); ?>">
    <?php biotech_display_icon( 'arrow-right' ); ?>
</div>

<?php wp_footer(); ?>

</body>
</html>
