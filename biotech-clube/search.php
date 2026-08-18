<?php
/**
 * Search Results Template
 * 
 * Exibe resultados de pesquisa.
 * 
 * @package BioTech_Clube
 * @since 1.0.0
 */

get_header();
?>

<main id="primary" class="site-main">
    <div class="container section-padding">
        <header class="search-header">
            <h1 class="search-title">
                <?php
                printf(
                    /* translators: %s: termo pesquisado */
                    esc_html__( 'Resultados da pesquisa para: %s', 'biotech-clube' ),
                    '<span class="search-term">' . get_search_query() . '</span>'
                );
                ?>
            </h1>
        </header>

        <?php if ( have_posts() ) : ?>
            <div class="search-results">
                <?php
                while ( have_posts() ) :
                    the_post();
                    get_template_part( 'template-parts/content/content', 'excerpt' );
                endwhile;

                the_posts_pagination( array(
                    'mid_size'  => 2,
                    'prev_text' => __( 'Anterior', 'biotech-clube' ),
                    'next_text' => __( 'Próxima', 'biotech-clube' ),
                ) );
                ?>
            </div>
        <?php else : ?>
            <div class="no-results">
                <h2><?php esc_html_e( 'Nenhum resultado encontrado', 'biotech-clube' ); ?></h2>
                <p><?php esc_html_e( 'Não encontramos nenhum conteúdo correspondente à sua pesquisa. Tente outros termos ou navegue pelo site.', 'biotech-clube' ); ?></p>
                
                <?php
                get_search_form();
                ?>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php
get_footer();
