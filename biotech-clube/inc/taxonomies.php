<?php
/**
 * Taxonomias Personalizadas
 * 
 * Registra as taxonomias para os Custom Post Types:
 * - Categoria Projeto (para Projetos)
 * - Tipo Evento (para Eventos)
 * - Categoria Publicação (para Publicações)
 * 
 * @package BioTech_Clube
 * @since 1.0.0
 */

// Evita acesso direto ao arquivo
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Registra Taxonomia: Categoria de Projeto
 */
function biotech_register_categoria_projeto_taxonomy() {
    $labels = array(
        'name'                       => _x( 'Categorias de Projeto', 'Taxonomy General Name', 'biotech-clube' ),
        'singular_name'              => _x( 'Categoria de Projeto', 'Taxonomy Singular Name', 'biotech-clube' ),
        'menu_name'                  => __( 'Categorias', 'biotech-clube' ),
        'all_items'                  => __( 'Todas as Categorias', 'biotech-clube' ),
        'parent_item'                => __( 'Categoria Pai', 'biotech-clube' ),
        'parent_item_colon'          => __( 'Categoria Pai:', 'biotech-clube' ),
        'new_item_name'              => __( 'Nova Categoria', 'biotech-clube' ),
        'add_new_item'               => __( 'Adicionar Nova Categoria', 'biotech-clube' ),
        'edit_item'                  => __( 'Editar Categoria', 'biotech-clube' ),
        'update_item'                => __( 'Atualizar Categoria', 'biotech-clube' ),
        'view_item'                  => __( 'Ver Categoria', 'biotech-clube' ),
        'separate_items_with_commas' => __( 'Separe categorias com vírgulas', 'biotech-clube' ),
        'add_or_remove_items'        => __( 'Adicionar ou remover categorias', 'biotech-clube' ),
        'choose_from_most_used'      => __( 'Escolha entre as mais usadas', 'biotech-clube' ),
        'popular_items'              => __( 'Categorias Populares', 'biotech-clube' ),
        'search_items'               => __( 'Buscar Categorias', 'biotech-clube' ),
        'not_found'                  => __( 'Nenhuma categoria encontrada.', 'biotech-clube' ),
        'no_terms'                   => __( 'Nenhuma categoria', 'biotech-clube' ),
        'items_list'                 => __( 'Lista de categorias', 'biotech-clube' ),
        'items_list_navigation'      => __( 'Navegação da lista de categorias', 'biotech-clube' ),
    );

    $args = array(
        'labels'                     => $labels,
        'hierarchical'               => true,
        'public'                     => true,
        'show_ui'                    => true,
        'show_admin_column'          => true,
        'show_in_nav_menus'          => true,
        'show_tagcloud'              => false,
        'show_in_rest'               => true,
        'rewrite'                    => array( 'slug' => 'categoria-projeto' ),
    );

    register_taxonomy( 'categoria_projeto', array( 'projeto' ), $args );
}
add_action( 'init', 'biotech_register_categoria_projeto_taxonomy', 1 );

/**
 * Registra Taxonomia: Tipo de Evento
 */
function biotech_register_tipo_evento_taxonomy() {
    $labels = array(
        'name'                       => _x( 'Tipos de Evento', 'Taxonomy General Name', 'biotech-clube' ),
        'singular_name'              => _x( 'Tipo de Evento', 'Taxonomy Singular Name', 'biotech-clube' ),
        'menu_name'                  => __( 'Tipos', 'biotech-clube' ),
        'all_items'                  => __( 'Todos os Tipos', 'biotech-clube' ),
        'parent_item'                => __( 'Tipo Pai', 'biotech-clube' ),
        'parent_item_colon'          => __( 'Tipo Pai:', 'biotech-clube' ),
        'new_item_name'              => __( 'Novo Tipo', 'biotech-clube' ),
        'add_new_item'               => __( 'Adicionar Novo Tipo', 'biotech-clube' ),
        'edit_item'                  => __( 'Editar Tipo', 'biotech-clube' ),
        'update_item'                => __( 'Atualizar Tipo', 'biotech-clube' ),
        'view_item'                  => __( 'Ver Tipo', 'biotech-clube' ),
        'separate_items_with_commas' => __( 'Separe tipos com vírgulas', 'biotech-clube' ),
        'add_or_remove_items'        => __( 'Adicionar ou remover tipos', 'biotech-clube' ),
        'choose_from_most_used'      => __( 'Escolha entre os mais usados', 'biotech-clube' ),
        'popular_items'              => __( 'Tipos Populares', 'biotech-clube' ),
        'search_items'               => __( 'Buscar Tipos', 'biotech-clube' ),
        'not_found'                  => __( 'Nenhum tipo encontrado.', 'biotech-clube' ),
        'no_terms'                   => __( 'Nenhum tipo', 'biotech-clube' ),
        'items_list'                 => __( 'Lista de tipos', 'biotech-clube' ),
        'items_list_navigation'      => __( 'Navegação da lista de tipos', 'biotech-clube' ),
    );

    $args = array(
        'labels'                     => $labels,
        'hierarchical'               => true,
        'public'                     => true,
        'show_ui'                    => true,
        'show_admin_column'          => true,
        'show_in_nav_menus'          => true,
        'show_tagcloud'              => false,
        'show_in_rest'               => true,
        'rewrite'                    => array( 'slug' => 'tipo-evento' ),
    );

    register_taxonomy( 'tipo_evento', array( 'evento' ), $args );
}
add_action( 'init', 'biotech_register_tipo_evento_taxonomy', 1 );

/**
 * Registra Taxonomia: Categoria de Publicação
 */
function biotech_register_categoria_publicacao_taxonomy() {
    $labels = array(
        'name'                       => _x( 'Categorias de Publicação', 'Taxonomy General Name', 'biotech-clube' ),
        'singular_name'              => _x( 'Categoria de Publicação', 'Taxonomy Singular Name', 'biotech-clube' ),
        'menu_name'                  => __( 'Categorias', 'biotech-clube' ),
        'all_items'                  => __( 'Todas as Categorias', 'biotech-clube' ),
        'parent_item'                => __( 'Categoria Pai', 'biotech-clube' ),
        'parent_item_colon'          => __( 'Categoria Pai:', 'biotech-clube' ),
        'new_item_name'              => __( 'Nova Categoria', 'biotech-clube' ),
        'add_new_item'               => __( 'Adicionar Nova Categoria', 'biotech-clube' ),
        'edit_item'                  => __( 'Editar Categoria', 'biotech-clube' ),
        'update_item'                => __( 'Atualizar Categoria', 'biotech-clube' ),
        'view_item'                  => __( 'Ver Categoria', 'biotech-clube' ),
        'separate_items_with_commas' => __( 'Separe categorias com vírgulas', 'biotech-clube' ),
        'add_or_remove_items'        => __( 'Adicionar ou remover categorias', 'biotech-clube' ),
        'choose_from_most_used'      => __( 'Escolha entre as mais usadas', 'biotech-clube' ),
        'popular_items'              => __( 'Categorias Populares', 'biotech-clube' ),
        'search_items'               => __( 'Buscar Categorias', 'biotech-clube' ),
        'not_found'                  => __( 'Nenhuma categoria encontrada.', 'biotech-clube' ),
        'no_terms'                   => __( 'Nenhuma categoria', 'biotech-clube' ),
        'items_list'                 => __( 'Lista de categorias', 'biotech-clube' ),
        'items_list_navigation'      => __( 'Navegação da lista de categorias', 'biotech-clube' ),
    );

    $args = array(
        'labels'                     => $labels,
        'hierarchical'               => true,
        'public'                     => true,
        'show_ui'                    => true,
        'show_admin_column'          => true,
        'show_in_nav_menus'          => true,
        'show_tagcloud'              => false,
        'show_in_rest'               => true,
        'rewrite'                    => array( 'slug' => 'categoria-publicacao' ),
    );

    register_taxonomy( 'categoria_publicacao', array( 'publicacao' ), $args );
}
add_action( 'init', 'biotech_register_categoria_publicacao_taxonomy', 1 );
