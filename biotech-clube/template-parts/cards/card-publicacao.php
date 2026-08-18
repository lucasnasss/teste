<?php
/**
 * Card de Publicação
 * 
 * Template part para exibir cards de publicações.
 * 
 * @package BioTech_Clube
 * @since 1.0.0
 */

// Evita acesso direto ao arquivo
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'publicacao-card' ); ?>>
    <div class="card-image">
        <?php if ( has_post_thumbnail() ) : ?>
            <a href="<?php the_permalink(); ?>" aria-label="<?php the_title_attribute(); ?>">
                <?php the_post_thumbnail( 'biotech-card', array(
                    'alt' => get_the_title(),
                    'loading' => 'lazy',
                ) ); ?>
            </a>
        <?php else : ?>
            <div class="card-image-placeholder" aria-hidden="true">
                <svg viewBox="0 0 400 300" xmlns="http://www.w3.org/2000/svg">
                    <rect width="400" height="300" fill="#f0f0f0"/>
                    <path d="M80 60 L320 60 L320 240 L80 240 Z" fill="#e0e0e0"/>
                    <line x1="100" y1="100" x2="300" y2="100" stroke="#d0d0d0" stroke-width="2"/>
                    <line x1="100" y1="130" x2="280" y2="130" stroke="#d0d0d0" stroke-width="2"/>
                    <line x1="100" y1="160" x2="260" y2="160" stroke="#d0d0d0" stroke-width="2"/>
                </svg>
            </div>
        <?php endif; ?>
    </div>

    <div class="card-content">
        <header class="card-header">
            <h3 class="card-title">
                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
            </h3>
            
            <div class="card-meta">
                <time class="card-date" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
                    <?php echo esc_html( get_the_date() ); ?>
                </time>
                
                <?php $autor = get_the_author(); ?>
                <?php if ( $autor ) : ?>
                    <span class="card-author"><?php echo esc_html( $autor ); ?></span>
                <?php endif; ?>
            </div>
        </header>

        <div class="card-excerpt">
            <?php
            $excerpt = get_the_excerpt();
            if ( $excerpt ) :
                echo wp_kses_post( $excerpt );
            else :
                echo wp_kses_post( wp_trim_words( get_the_content(), 20 ) );
            endif;
            ?>
        </div>

        <?php
        $categorias = biotech_get_post_terms( get_the_ID(), 'categoria_publicacao' );
        if ( $categorias ) :
            ?>
            <div class="card-tags">
                <span class="tag"><?php echo esc_html( $categorias ); ?></span>
            </div>
        <?php endif; ?>

        <footer class="card-footer">
            <a href="<?php the_permalink(); ?>" class="btn btn-secondary btn-small">
                <?php esc_html_e( 'Ler mais', 'biotech-clube' ); ?>
            </a>
        </footer>
    </div>
</article>
