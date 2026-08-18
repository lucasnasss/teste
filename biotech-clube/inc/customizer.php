<?php
/**
 * Customizer - Personalização do Tema
 * 
 * Adiciona opções de personalização no painel do WordPress
 * para configuração de cores, textos, imagens e informações do site.
 * 
 * @package BioTech_Clube
 * @since 1.0.0
 */

// Evita acesso direto ao arquivo
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Registra configurações e controles do Customizer
 */
function biotech_customize_register( $wp_customize ) {
    
    // ==========================================
    // SEÇÃO: Informações do Clube
    // ==========================================
    $wp_customize->add_section( 'biotech_info_clube', array(
        'title'    => __( 'Informações do Clube', 'biotech-clube' ),
        'priority' => 30,
    ) );

    // Nome do Clube
    $wp_customize->add_setting( 'biotech_clube_nome', array(
        'default'           => 'BioTech Clube',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ) );

    $wp_customize->add_control( 'biotech_clube_nome', array(
        'label'   => __( 'Nome do Clube', 'biotech-clube' ),
        'section' => 'biotech_info_clube',
        'type'    => 'text',
    ) );

    // Descrição curta
    $wp_customize->add_setting( 'biotech_clube_descricao', array(
        'default'           => __( 'Ciência, tecnologia e inovação transformando ideias em conhecimento.', 'biotech-clube' ),
        'sanitize_callback' => 'sanitize_textarea_field',
        'transport'         => 'refresh',
    ) );

    $wp_customize->add_control( 'biotech_clube_descricao', array(
        'label'   => __( 'Descrição Curta', 'biotech-clube' ),
        'section' => 'biotech_info_clube',
        'type'    => 'textarea',
    ) );

    // Texto sobre o clube
    $wp_customize->add_setting( 'biotech_sobre_texto', array(
        'default'           => __( 'O BioTech Clube é um grupo de pesquisa escolar dedicado à investigação científica, à educação ambiental, à biologia e à utilização da tecnologia como ferramenta para transformar ideias em projetos.', 'biotech-clube' ),
        'sanitize_callback' => 'sanitize_textarea_field',
        'transport'         => 'refresh',
    ) );

    $wp_customize->add_control( 'biotech_sobre_texto', array(
        'label'   => __( 'Texto "Sobre o Clube"', 'biotech-clube' ),
        'section' => 'biotech_info_clube',
        'type'    => 'textarea',
    ) );

    // ==========================================
    // SEÇÃO: Contato e Redes Sociais
    // ==========================================
    $wp_customize->add_section( 'biotech_contato', array(
        'title'    => __( 'Contato e Redes Sociais', 'biotech-clube' ),
        'priority' => 31,
    ) );

    // E-mail
    $wp_customize->add_setting( 'biotech_email', array(
        'default'           => 'contato@biotechclube.com.br',
        'sanitize_callback' => 'sanitize_email',
        'transport'         => 'refresh',
    ) );

    $wp_customize->add_control( 'biotech_email', array(
        'label'   => __( 'E-mail de Contato', 'biotech-clube' ),
        'section' => 'biotech_contato',
        'type'    => 'email',
    ) );

    // Telefone
    $wp_customize->add_setting( 'biotech_telefone', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ) );

    $wp_customize->add_control( 'biotech_telefone', array(
        'label'   => __( 'Telefone', 'biotech-clube' ),
        'section' => 'biotech_contato',
        'type'    => 'text',
    ) );

    // Endereço
    $wp_customize->add_setting( 'biotech_endereco', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ) );

    $wp_customize->add_control( 'biotech_endereco', array(
        'label'   => __( 'Endereço da Escola', 'biotech-clube' ),
        'section' => 'biotech_contato',
        'type'    => 'text',
    ) );

    // Facebook
    $wp_customize->add_setting( 'biotech_facebook', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
        'transport'         => 'refresh',
    ) );

    $wp_customize->add_control( 'biotech_facebook', array(
        'label'   => __( 'URL do Facebook', 'biotech-clube' ),
        'section' => 'biotech_contato',
        'type'    => 'url',
    ) );

    // Instagram
    $wp_customize->add_setting( 'biotech_instagram', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
        'transport'         => 'refresh',
    ) );

    $wp_customize->add_control( 'biotech_instagram', array(
        'label'   => __( 'URL do Instagram', 'biotech-clube' ),
        'section' => 'biotech_contato',
        'type'    => 'url',
    ) );

    // YouTube
    $wp_customize->add_setting( 'biotech_youtube', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
        'transport'         => 'refresh',
    ) );

    $wp_customize->add_control( 'biotech_youtube', array(
        'label'   => __( 'URL do YouTube', 'biotech-clube' ),
        'section' => 'biotech_contato',
        'type'    => 'url',
    ) );

    // ==========================================
    // SEÇÃO: Estatísticas
    // ==========================================
    $wp_customize->add_section( 'biotech_estatisticas', array(
        'title'    => __( 'Estatísticas', 'biotech-clube' ),
        'priority' => 32,
    ) );

    // Número de Projetos
    $wp_customize->add_setting( 'biotech_stats_projetos', array(
        'default'           => '10+',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ) );

    $wp_customize->add_control( 'biotech_stats_projetos', array(
        'label'   => __( 'Projetos Realizados', 'biotech-clube' ),
        'section' => 'biotech_estatisticas',
        'type'    => 'text',
    ) );

    // Número de Alunos
    $wp_customize->add_setting( 'biotech_stats_alunos', array(
        'default'           => '50+',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ) );

    $wp_customize->add_control( 'biotech_stats_alunos', array(
        'label'   => __( 'Alunos Envolvidos', 'biotech-clube' ),
        'section' => 'biotech_estatisticas',
        'type'    => 'text',
    ) );

    // Número de Eventos
    $wp_customize->add_setting( 'biotech_stats_eventos', array(
        'default'           => '15+',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ) );

    $wp_customize->add_control( 'biotech_stats_eventos', array(
        'label'   => __( 'Eventos Realizados', 'biotech-clube' ),
        'section' => 'biotech_estatisticas',
        'type'    => 'text',
    ) );

    // Áreas de Pesquisa
    $wp_customize->add_setting( 'biotech_stats_areas', array(
        'default'           => '5+',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ) );

    $wp_customize->add_control( 'biotech_stats_areas', array(
        'label'   => __( 'Áreas de Pesquisa', 'biotech-clube' ),
        'section' => 'biotech_estatisticas',
        'type'    => 'text',
    ) );

    // ==========================================
    // SEÇÃO: Rodapé
    // ==========================================
    $wp_customize->add_section( 'biotech_footer', array(
        'title'    => __( 'Configurações do Rodapé', 'biotech-clube' ),
        'priority' => 33,
    ) );

    // Texto de copyright
    $wp_customize->add_setting( 'biotech_footer_copyright', array(
        'default'           => sprintf(
            /* translators: %s: ano atual */
            __( '&copy; %s BioTech Clube. Todos os direitos reservados.', 'biotech-clube' ),
            date( 'Y' )
        ),
        'sanitize_callback' => 'wp_kses_post',
        'transport'         => 'refresh',
    ) );

    $wp_customize->add_control( 'biotech_footer_copyright', array(
        'label'   => __( 'Texto de Copyright', 'biotech-clube' ),
        'section' => 'biotech_footer',
        'type'    => 'text',
    ) );

    // Texto descritivo do rodapé
    $wp_customize->add_setting( 'biotech_footer_descricao', array(
        'default'           => __( 'Grupo de pesquisa escolar dedicado à ciência, biologia e tecnologia.', 'biotech-clube' ),
        'sanitize_callback' => 'sanitize_textarea_field',
        'transport'         => 'refresh',
    ) );

    $wp_customize->add_control( 'biotech_footer_descricao', array(
        'label'   => __( 'Descrição do Rodapé', 'biotech-clube' ),
        'section' => 'biotech_footer',
        'type'    => 'textarea',
    ) );
}
add_action( 'customize_register', 'biotech_customize_register' );
