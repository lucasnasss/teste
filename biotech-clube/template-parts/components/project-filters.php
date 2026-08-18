<?php
/**
 * Project Filters Component
 * 
 * Filtros para a página de arquivo de projetos.
 * 
 * @package BioTech_Clube
 * @since 1.0.0
 */

// Evita acesso direto ao arquivo
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

<div class="project-filters">
    <div class="filter-buttons">
        <button class="project-filter-btn active" data-filter="all">
            <?php esc_html_e( 'Todos', 'biotech-clube' ); ?>
        </button>
        
        <?php
        $categorias = get_terms( array(
            'taxonomy'   => 'categoria_projeto',
            'hide_empty' => true,
        ) );

        if ( $categorias && ! is_wp_error( $categorias ) ) :
            foreach ( $categorias as $categoria ) :
                ?>
                <button class="project-filter-btn" data-filter="<?php echo esc_attr( $categoria->slug ); ?>">
                    <?php echo esc_html( $categoria->name ); ?>
                </button>
                <?php
            endforeach;
        endif;
        ?>
    </div>
</div>
