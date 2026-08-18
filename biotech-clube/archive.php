<?php
/**
 * Archive Template
 * 
 * Template para arquivos (categorias, tags, datas, CPTs).
 * 
 * @package BioTech_Clube
 * @since 1.0.0
 */

get_header();
?>

<main id="primary" class="site-main">
    <header class="archive-header section-padding bg-light">
        <div class="container">
            <h1 class="archive-title">
                <?php
                if ( is_category() || is_tag() || is_author() ) {
                    single_term_title();
                } elseif ( is_post_type_archive() ) {
                    post_type_archive_title();
                } elseif ( is_day() ) {
                    printf( esc_html__( 'Dia: %s', 'biotech-clube' ), get_the_date() );
                } elseif ( is_month() ) {
                    printf( esc_html__( 'Mês: %s', 'biotech-clube' ), get_the_date( 'F Y' ) );
                } elseif ( is_year() ) {
                    printf( esc_html__( 'Ano: %s', 'biotech-clube' ), get_the_date( 'Y' ) );
                } else {
                    esc_html_e( 'Arquivos', 'biotech-clube' );
                }
                ?>
            </h1>
            
            <?php
            $term_description = term_description();
            if ( $term_description ) {
                echo '<div class="archive-description">' . wp_kses_post( $term_description ) . '</div>';
            }
            ?>
        </div>
    </header>

    <div class="container section-padding">
        <?php if ( have_posts() ) : ?>
            
            <?php
            // Filtros para Projetos (se for arquivo de projeto)
            if ( is_post_type_archive( 'projeto' ) ) :
                get_template_part( 'template-parts/components/project', 'filters' );
            endif;
            ?>

            <div class="archive-grid">
                <?php
                while ( have_posts() ) :
                    the_post();
                    
                    // Determina qual template part usar baseado no post type
                    $post_type = get_post_type();
                    if ( 'projeto' === $post_type ) {
                        get_template_part( 'template-parts/cards/card', 'projeto' );
                    } elseif ( 'evento' === $post_type ) {
                        get_template_part( 'template-parts/cards/card', 'evento' );
                    } elseif ( 'publicacao' === $post_type ) {
                        get_template_part( 'template-parts/cards/card', 'publicacao' );
                    } else {
                        get_template_part( 'template-parts/content/content', 'excerpt' );
                    }
                endwhile;
                ?>
            </div>

            <?php
            the_posts_pagination( array(
                'mid_size'  => 2,
                'prev_text' => __( 'Anterior', 'biotech-clube' ),
                'next_text' => __( 'Próxima', 'biotech-clube' ),
            ) );
            ?>

        <?php else : ?>
            <?php get_template_part( 'template-parts/content/content', 'none' ); ?>
        <?php endif; ?>
    </div>
</main>

<?php
get_footer();
