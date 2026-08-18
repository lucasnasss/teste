<?php
/**
 * Custom Post Types
 * 
 * Registra os Custom Post Types do tema:
 * - Projeto
 * - Evento
 * - Publicacao
 * - Integrante
 * 
 * @package BioTech_Clube
 * @since 1.0.0
 */

// Evita acesso direto ao arquivo
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Registra Custom Post Type: Projeto
 */
function biotech_register_projeto_cpt() {
    $labels = array(
        'name'                  => _x( 'Projetos', 'Post Type General Name', 'biotech-clube' ),
        'singular_name'         => _x( 'Projeto', 'Post Type Singular Name', 'biotech-clube' ),
        'menu_name'             => __( 'Projetos', 'biotech-clube' ),
        'name_admin_bar'        => __( 'Projeto', 'biotech-clube' ),
        'archives'              => __( 'Arquivo de Projetos', 'biotech-clube' ),
        'add_new_item'          => __( 'Adicionar Novo Projeto', 'biotech-clube' ),
        'add_new'               => __( 'Adicionar Novo', 'biotech-clube' ),
        'new_item'              => __( 'Novo Projeto', 'biotech-clube' ),
        'edit_item'             => __( 'Editar Projeto', 'biotech-clube' ),
        'update_item'           => __( 'Atualizar Projeto', 'biotech-clube' ),
        'view_item'             => __( 'Ver Projeto', 'biotech-clube' ),
        'search_items'          => __( 'Buscar Projetos', 'biotech-clube' ),
        'not_found'             => __( 'Nenhum projeto encontrado.', 'biotech-clube' ),
        'not_found_in_trash'    => __( 'Nenhum projeto encontrado na lixeira.', 'biotech-clube' ),
        'featured_image'        => __( 'Imagem do Projeto', 'biotech-clube' ),
        'set_featured_image'    => __( 'Definir imagem do projeto', 'biotech-clube' ),
        'remove_featured_image' => __( 'Remover imagem do projeto', 'biotech-clube' ),
        'use_featured_image'    => __( 'Usar como imagem do projeto', 'biotech-clube' ),
    );

    $args = array(
        'label'                 => __( 'Projeto', 'biotech-clube' ),
        'description'           => __( 'Projetos de pesquisa do BioTech Clube', 'biotech-clube' ),
        'labels'                => $labels,
        'supports'              => array( 'title', 'editor', 'thumbnail', 'excerpt', 'author', 'revisions' ),
        'taxonomies'            => array( 'categoria_projeto' ),
        'hierarchical'          => false,
        'public'                => true,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'menu_position'         => 20,
        'menu_icon'             => 'dashicons-clipboard',
        'show_in_admin_bar'     => true,
        'show_in_nav_menus'     => true,
        'can_export'            => true,
        'has_archive'           => true,
        'exclude_from_search'   => false,
        'publicly_queryable'    => true,
        'capability_type'       => 'post',
        'show_in_rest'          => true, // Habilita Gutenberg/REST API
        'rewrite'               => array( 'slug' => 'projetos' ),
    );

    register_post_type( 'projeto', $args );
}
add_action( 'init', 'biotech_register_projeto_cpt', 1 );

/**
 * Registra Custom Post Type: Evento
 */
function biotech_register_evento_cpt() {
    $labels = array(
        'name'                  => _x( 'Eventos', 'Post Type General Name', 'biotech-clube' ),
        'singular_name'         => _x( 'Evento', 'Post Type Singular Name', 'biotech-clube' ),
        'menu_name'             => __( 'Eventos', 'biotech-clube' ),
        'name_admin_bar'        => __( 'Evento', 'biotech-clube' ),
        'archives'              => __( 'Arquivo de Eventos', 'biotech-clube' ),
        'add_new_item'          => __( 'Adicionar Novo Evento', 'biotech-clube' ),
        'add_new'               => __( 'Adicionar Novo', 'biotech-clube' ),
        'new_item'              => __( 'Novo Evento', 'biotech-clube' ),
        'edit_item'             => __( 'Editar Evento', 'biotech-clube' ),
        'update_item'           => __( 'Atualizar Evento', 'biotech-clube' ),
        'view_item'             => __( 'Ver Evento', 'biotech-clube' ),
        'search_items'          => __( 'Buscar Eventos', 'biotech-clube' ),
        'not_found'             => __( 'Nenhum evento encontrado.', 'biotech-clube' ),
        'not_found_in_trash'    => __( 'Nenhum evento encontrado na lixeira.', 'biotech-clube' ),
        'featured_image'        => __( 'Imagem do Evento', 'biotech-clube' ),
        'set_featured_image'    => __( 'Definir imagem do evento', 'biotech-clube' ),
        'remove_featured_image' => __( 'Remover imagem do evento', 'biotech-clube' ),
        'use_featured_image'    => __( 'Usar como imagem do evento', 'biotech-clube' ),
    );

    $args = array(
        'label'                 => __( 'Evento', 'biotech-clube' ),
        'description'           => __( 'Eventos e atividades do BioTech Clube', 'biotech-clube' ),
        'labels'                => $labels,
        'supports'              => array( 'title', 'editor', 'thumbnail', 'excerpt', 'author', 'revisions' ),
        'taxonomies'            => array( 'tipo_evento' ),
        'hierarchical'          => false,
        'public'                => true,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'menu_position'         => 21,
        'menu_icon'             => 'dashicons-calendar-alt',
        'show_in_admin_bar'     => true,
        'show_in_nav_menus'     => true,
        'can_export'            => true,
        'has_archive'           => true,
        'exclude_from_search'   => false,
        'publicly_queryable'    => true,
        'capability_type'       => 'post',
        'show_in_rest'          => true,
        'rewrite'               => array( 'slug' => 'eventos' ),
    );

    register_post_type( 'evento', $args );
}
add_action( 'init', 'biotech_register_evento_cpt', 1 );

/**
 * Registra Custom Post Type: Publicação
 */
function biotech_register_publicacao_cpt() {
    $labels = array(
        'name'                  => _x( 'Publicações', 'Post Type General Name', 'biotech-clube' ),
        'singular_name'         => _x( 'Publicação', 'Post Type Singular Name', 'biotech-clube' ),
        'menu_name'             => __( 'Publicações', 'biotech-clube' ),
        'name_admin_bar'        => __( 'Publicação', 'biotech-clube' ),
        'archives'              => __( 'Arquivo de Publicações', 'biotech-clube' ),
        'add_new_item'          => __( 'Adicionar Nova Publicação', 'biotech-clube' ),
        'add_new'               => __( 'Adicionar Nova', 'biotech-clube' ),
        'new_item'              => __( 'Nova Publicação', 'biotech-clube' ),
        'edit_item'             => __( 'Editar Publicação', 'biotech-clube' ),
        'update_item'           => __( 'Atualizar Publicação', 'biotech-clube' ),
        'view_item'             => __( 'Ver Publicação', 'biotech-clube' ),
        'search_items'          => __( 'Buscar Publicações', 'biotech-clube' ),
        'not_found'             => __( 'Nenhuma publicação encontrada.', 'biotech-clube' ),
        'not_found_in_trash'    => __( 'Nenhuma publicação encontrada na lixeira.', 'biotech-clube' ),
        'featured_image'        => __( 'Imagem da Publicação', 'biotech-clube' ),
        'set_featured_image'    => __( 'Definir imagem da publicação', 'biotech-clube' ),
        'remove_featured_image' => __( 'Remover imagem da publicação', 'biotech-clube' ),
        'use_featured_image'    => __( 'Usar como imagem da publicação', 'biotech-clube' ),
    );

    $args = array(
        'label'                 => __( 'Publicação', 'biotech-clube' ),
        'description'           => __( 'Artigos, notícias e trabalhos científicos', 'biotech-clube' ),
        'labels'                => $labels,
        'supports'              => array( 'title', 'editor', 'thumbnail', 'excerpt', 'author', 'revisions', 'comments' ),
        'taxonomies'            => array( 'categoria_publicacao' ),
        'hierarchical'          => false,
        'public'                => true,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'menu_position'         => 22,
        'menu_icon'             => 'dashicons-document',
        'show_in_admin_bar'     => true,
        'show_in_nav_menus'     => true,
        'can_export'            => true,
        'has_archive'           => true,
        'exclude_from_search'   => false,
        'publicly_queryable'    => true,
        'capability_type'       => 'post',
        'show_in_rest'          => true,
        'rewrite'               => array( 'slug' => 'publicacoes' ),
    );

    register_post_type( 'publicacao', $args );
}
add_action( 'init', 'biotech_register_publicacao_cpt', 1 );

/**
 * Registra Custom Post Type: Integrante
 */
function biotech_register_integrante_cpt() {
    $labels = array(
        'name'                  => _x( 'Integrantes', 'Post Type General Name', 'biotech-clube' ),
        'singular_name'         => _x( 'Integrante', 'Post Type Singular Name', 'biotech-clube' ),
        'menu_name'             => __( 'Integrantes', 'biotech-clube' ),
        'name_admin_bar'        => __( 'Integrante', 'biotech-clube' ),
        'archives'              => __( 'Arquivo de Integrantes', 'biotech-clube' ),
        'add_new_item'          => __( 'Adicionar Novo Integrante', 'biotech-clube' ),
        'add_new'               => __( 'Adicionar Novo', 'biotech-clube' ),
        'new_item'              => __( 'Novo Integrante', 'biotech-clube' ),
        'edit_item'             => __( 'Editar Integrante', 'biotech-clube' ),
        'update_item'           => __( 'Atualizar Integrante', 'biotech-clube' ),
        'view_item'             => __( 'Ver Integrante', 'biotech-clube' ),
        'search_items'          => __( 'Buscar Integrantes', 'biotech-clube' ),
        'not_found'             => __( 'Nenhum integrante encontrado.', 'biotech-clube' ),
        'not_found_in_trash'    => __( 'Nenhum integrante encontrado na lixeira.', 'biotech-clube' ),
        'featured_image'        => __( 'Foto do Integrante', 'biotech-clube' ),
        'set_featured_image'    => __( 'Definir foto do integrante', 'biotech-clube' ),
        'remove_featured_image' => __( 'Remover foto do integrante', 'biotech-clube' ),
        'use_featured_image'    => __( 'Usar como foto do integrante', 'biotech-clube' ),
    );

    $args = array(
        'label'                 => __( 'Integrante', 'biotech-clube' ),
        'description'           => __( 'Membros do BioTech Clube', 'biotech-clube' ),
        'labels'                => $labels,
        'supports'              => array( 'title', 'editor', 'thumbnail', 'author' ),
        'hierarchical'          => false,
        'public'                => true,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'menu_position'         => 23,
        'menu_icon'             => 'dashicons-groups',
        'show_in_admin_bar'     => true,
        'show_in_nav_menus'     => true,
        'can_export'            => true,
        'has_archive'           => false,
        'exclude_from_search'   => true,
        'publicly_queryable'    => false,
        'capability_type'       => 'post',
        'show_in_rest'          => true,
        'rewrite'               => false,
    );

    register_post_type( 'integrante', $args );
}
add_action( 'init', 'biotech_register_integrante_cpt', 1 );
