<?php
/**
 * 404 Error Template
 * 
 * Página de erro 404 - Conteúdo não encontrado.
 * 
 * @package BioTech_Clube
 * @since 1.0.0
 */

get_header();
?>

<main id="primary" class="site-main">
    <div class="container section-padding">
        <div class="error-404 text-center">
            <div class="error-icon">
                <svg viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <circle cx="100" cy="100" r="90" fill="#f0f0f0"/>
                    <circle cx="70" cy="80" r="10" fill="#00897B"/>
                    <circle cx="130" cy="80" r="10" fill="#00897B"/>
                    <path d="M60 130 Q100 160 140 130" stroke="#00897B" stroke-width="5" fill="none" stroke-linecap="round"/>
                    <path d="M40 40 L70 60" stroke="#1976D2" stroke-width="3" stroke-linecap="round"/>
                    <path d="M160 40 L130 60" stroke="#1976D2" stroke-width="3" stroke-linecap="round"/>
                    <circle cx="50" cy="30" r="5" fill="#1976D2"/>
                    <circle cx="150" cy="30" r="5" fill="#1976D2"/>
                </svg>
            </div>

            <h1 class="error-title"><?php esc_html_e( '404', 'biotech-clube' ); ?></h1>
            
            <h2 class="error-subtitle"><?php esc_html_e( 'Página não encontrada', 'biotech-clube' ); ?></h2>
            
            <p class="error-message">
                <?php esc_html_e( 'Ops! A página que você está procurando não existe ou foi movida. Que tal explorar nossos projetos e publicações?', 'biotech-clube' ); ?>
            </p>

            <div class="error-actions">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-primary">
                    <?php esc_html_e( 'Voltar ao início', 'biotech-clube' ); ?>
                </a>
                <a href="<?php echo esc_url( get_post_type_archive_link( 'projeto' ) ); ?>" class="btn btn-secondary">
                    <?php esc_html_e( 'Ver projetos', 'biotech-clube' ); ?>
                </a>
            </div>

            <div class="error-search">
                <h3><?php esc_html_e( 'Ou faça uma busca:', 'biotech-clube' ); ?></h3>
                <?php get_search_form(); ?>
            </div>
        </div>
    </div>
</main>

<?php
get_footer();
