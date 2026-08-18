<?php
/**
 * Card de Projeto
 * 
 * Template part para exibir cards de projetos.
 * 
 * @package BioTech_Clube
 * @since 1.0.0
 */

// Evita acesso direto ao arquivo
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'projeto-card' ); ?>>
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
                    <circle cx="200" cy="150" r="60" fill="#e0e0e0"/>
                </svg>
            </div>
        <?php endif; ?>
        
        <?php
        $status = get_post_meta( get_the_ID(), '_projeto_status', true );
        if ( $status ) :
            $status_class = sanitize_html_class( strtolower( str_replace( ' ', '-', $status ) ) );
            ?>
            <span class="status-badge <?php echo esc_attr( $status_class ); ?>">
                <?php echo esc_html( $status ); ?>
            </span>
        <?php endif; ?>
    </div>

    <div class="card-content">
        <header class="card-header">
            <h3 class="card-title">
                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
            </h3>
            
            <?php
            $ano = get_post_meta( get_the_ID(), '_projeto_ano', true );
            if ( $ano ) :
                ?>
                <span class="card-year"><?php echo esc_html( $ano ); ?></span>
            <?php endif; ?>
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
        $categorias = biotech_get_post_terms( get_the_ID(), 'categoria_projeto' );
        if ( $categorias ) :
            ?>
            <div class="card-tags">
                <span class="tag"><?php echo esc_html( $categorias ); ?></span>
            </div>
        <?php endif; ?>

        <footer class="card-footer">
            <a href="<?php the_permalink(); ?>" class="btn btn-secondary btn-small">
                <?php esc_html_e( 'Saiba mais', 'biotech-clube' ); ?>
            </a>
        </footer>
    </div>
</article>
