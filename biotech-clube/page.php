<?php
/**
 * Page Template
 * 
 * Template padrão para páginas.
 * Utilizado para páginas como Sobre, Contato, etc.
 * 
 * @package BioTech_Clube
 * @since 1.0.0
 */

get_header();
?>

<main id="primary" class="site-main">
    <article id="post-<?php the_ID(); ?>" <?php post_class( 'page-content' ); ?>>
        
        <?php if ( ! is_front_page() ) : ?>
        <header class="entry-header section-padding bg-light">
            <div class="container">
                <h1 class="entry-title"><?php the_title(); ?></h1>
            </div>
        </header>
        <?php endif; ?>

        <div class="entry-content section-padding">
            <div class="container">
                <?php
                the_content();

                wp_link_pages( array(
                    'before' => '<div class="page-links">' . esc_html__( 'Páginas:', 'biotech-clube' ),
                    'after'  => '</div>',
                ) );
                ?>
            </div>
        </div>

        <?php if ( comments_open() || get_comments_number() ) : ?>
        <div class="comments-section">
            <div class="container">
                <?php comments_template(); ?>
            </div>
        </div>
        <?php endif; ?>
    </article>
</main>

<?php
get_footer();
