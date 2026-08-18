<?php
/**
 * Single Template
 * 
 * Template para posts individuais do blog.
 * 
 * @package BioTech_Clube
 * @since 1.0.0
 */

get_header();
?>

<main id="primary" class="site-main">
    <article id="post-<?php the_ID(); ?>" <?php post_class( 'single-post' ); ?>>
        
        <header class="entry-header section-padding bg-light">
            <div class="container">
                <?php
                $categorias = get_the_category();
                if ( $categorias ) {
                    echo '<div class="entry-categories">';
                    foreach ( $categorias as $categoria ) {
                        echo '<span class="category-link">' . esc_html( $categoria->name ) . '</span>';
                    }
                    echo '</div>';
                }
                ?>
                
                <h1 class="entry-title"><?php the_title(); ?></h1>
                
                <div class="entry-meta">
                    <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
                        <?php echo esc_html( get_the_date() ); ?>
                    </time>
                    <span class="author"><?php esc_html_e( 'por', 'biotech-clube' ); ?> <?php the_author(); ?></span>
                </div>
            </div>
        </header>

        <?php if ( has_post_thumbnail() ) : ?>
        <div class="featured-image">
            <?php the_post_thumbnail( 'biotech-hero', array(
                'alt' => get_the_title(),
            ) ); ?>
        </div>
        <?php endif; ?>

        <div class="entry-content section-padding">
            <div class="container single-container">
                <?php
                the_content();

                wp_link_pages( array(
                    'before' => '<div class="page-links">' . esc_html__( 'Páginas:', 'biotech-clube' ),
                    'after'  => '</div>',
                ) );
                ?>
            </div>
        </div>

        <footer class="entry-footer">
            <div class="container single-container">
                <?php
                $tags = get_the_tags();
                if ( $tags ) {
                    echo '<div class="entry-tags">';
                    echo '<span class="tags-label">' . esc_html__( 'Tags:', 'biotech-clube' ) . '</span>';
                    foreach ( $tags as $tag ) {
                        echo '<a href="' . esc_url( get_tag_link( $tag ) ) . '" class="tag-link">' . esc_html( $tag->name ) . '</a>';
                    }
                    echo '</div>';
                }
                ?>
                
                <div class="post-navigation">
                    <?php
                    the_post_navigation( array(
                        'prev_text' => '<span class="nav-subtitle">' . esc_html__( 'Anterior:', 'biotech-clube' ) . '</span> <span class="nav-title">%title</span>',
                        'next_text' => '<span class="nav-subtitle">' . esc_html__( 'Próximo:', 'biotech-clube' ) . '</span> <span class="nav-title">%title</span>',
                    ) );
                    ?>
                </div>
            </div>
        </footer>

        <?php if ( comments_open() || get_comments_number() ) : ?>
        <div class="comments-section">
            <div class="container single-container">
                <?php comments_template(); ?>
            </div>
        </div>
        <?php endif; ?>
    </article>
</main>

<?php
get_footer();
