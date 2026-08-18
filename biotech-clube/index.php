<?php
/**
 * Index Template
 * 
 * Template principal para listagem de posts (blog).
 * Utilizado quando home.php não existe ou para arquivos de blog.
 * 
 * @package BioTech_Clube
 * @since 1.0.0
 */

get_header();
?>

<main id="primary" class="site-main">
    <div class="container section-padding">
        <header class="page-header">
            <h1 class="page-title">
                <?php
                if ( is_home() && ! is_front_page() ) {
                    single_post_title();
                } elseif ( is_category() ) {
                    single_cat_title();
                } elseif ( is_tag() ) {
                    single_tag_title();
                } elseif ( is_author() ) {
                    the_author();
                } elseif ( is_day() ) {
                    printf( esc_html__( 'Dia: %s', 'biotech-clube' ), get_the_date() );
                } elseif ( is_month() ) {
                    printf( esc_html__( 'Mês: %s', 'biotech-clube' ), get_the_date( 'F Y' ) );
                } elseif ( is_year() ) {
                    printf( esc_html__( 'Ano: %s', 'biotech-clube' ), get_the_date( 'Y' ) );
                } else {
                    esc_html_e( 'Blog', 'biotech-clube' );
                }
                ?>
            </h1>
        </header>

        <div class="posts-grid">
            <?php
            if ( have_posts() ) :
                while ( have_posts() ) :
                    the_post();
                    get_template_part( 'template-parts/content/content', 'excerpt' );
                endwhile;

                // Paginação
                the_posts_pagination( array(
                    'mid_size'  => 2,
                    'prev_text' => __( 'Anterior', 'biotech-clube' ),
                    'next_text' => __( 'Próxima', 'biotech-clube' ),
                ) );
            else :
                get_template_part( 'template-parts/content/content', 'none' );
            endif;
            ?>
        </div>
    </div>
</main>

<?php
get_footer();
