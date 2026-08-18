<?php
/**
 * Content None Template
 * 
 * Template part para quando nenhum conteúdo é encontrado.
 * 
 * @package BioTech_Clube
 * @since 1.0.0
 */

// Evita acesso direto ao arquivo
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

<div class="no-content">
    <h2><?php esc_html_e( 'Nenhum conteúdo encontrado', 'biotech-clube' ); ?></h2>
    
    <?php if ( is_search() ) : ?>
        <p><?php esc_html_e( 'Desculpe, mas nenhum resultado foi encontrado para os critérios de pesquisa especificados. Tente palavras-chave diferentes.', 'biotech-clube' ); ?></p>
        <?php get_search_form(); ?>
        
    <?php elseif ( is_404() ) : ?>
        <p><?php esc_html_e( 'A página que você está procurando não existe ou foi movida.', 'biotech-clube' ); ?></p>
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-primary">
            <?php esc_html_e( 'Voltar ao início', 'biotech-clube' ); ?>
        </a>
        
    <?php else : ?>
        <p><?php esc_html_e( 'Parece que não há conteúdo disponível nesta seção ainda. Volte em breve!', 'biotech-clube' ); ?></p>
        
        <?php if ( is_user_logged_in() && current_user_can( 'publish_posts' ) ) : ?>
            <p>
                <a href="<?php echo esc_url( admin_url( 'post-new.php' ) ); ?>" class="btn btn-primary">
                    <?php esc_html_e( 'Criar novo conteúdo', 'biotech-clube' ); ?>
                </a>
            </p>
        <?php endif; ?>
    <?php endif; ?>
</div>
