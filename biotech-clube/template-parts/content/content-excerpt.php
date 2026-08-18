<?php
/**
 * Content Excerpt Template
 * 
 * Template part para exibir resumo de posts.
 * 
 * @package BioTech_Clube
 * @since 1.0.0
 */

// Evita acesso direto ao arquivo
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>
    <div class="card-content">
        <header class="card-header">
            <h2 class="card-title">
                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
            </h2>
            
            <div class="card-meta">
                <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
                    <?php echo esc_html( get_the_date() ); ?>
                </time>
                <span class="card-author"><?php the_author(); ?></span>
            </div>
        </header>

        <div class="card-excerpt">
            <?php the_excerpt(); ?>
        </div>

        <footer class="card-footer">
            <a href="<?php the_permalink(); ?>" class="btn btn-secondary btn-small">
                <?php esc_html_e( 'Ler mais', 'biotech-clube' ); ?>
            </a>
        </footer>
    </div>
</article>
