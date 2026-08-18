<?php
/**
 * Funções de Template
 * 
 * Funções auxiliares utilizadas nos templates do tema.
 * 
 * @package BioTech_Clube
 * @since 1.0.0
 */

// Evita acesso direto ao arquivo
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Obtém nome do clube configurado no Customizer
 * 
 * @return string Nome do clube
 */
function biotech_get_clube_nome() {
    return get_theme_mod( 'biotech_clube_nome', 'BioTech Clube' );
}

/**
 * Obtém descrição do clube configurada no Customizer
 * 
 * @return string Descrição do clube
 */
function biotech_get_clube_descricao() {
    return get_theme_mod( 'biotech_clube_descricao', __( 'Ciência, tecnologia e inovação transformando ideias em conhecimento.', 'biotech-clube' ) );
}

/**
 * Obtém texto "Sobre" configurado no Customizer
 * 
 * @return string Texto sobre o clube
 */
function biotech_get_sobre_texto() {
    return get_theme_mod( 'biotech_sobre_texto', __( 'O BioTech Clube é um grupo de pesquisa escolar dedicado à investigação científica, à educação ambiental, à biologia e à utilização da tecnologia como ferramenta para transformar ideias em projetos.', 'biotech-clube' ) );
}

/**
 * Obtém e-mail de contato configurado no Customizer
 * 
 * @return string E-mail de contato
 */
function biotech_get_email() {
    return get_theme_mod( 'biotech_email', 'contato@biotechclube.com.br' );
}

/**
 * Obtém telefone configurado no Customizer
 * 
 * @return string Telefone
 */
function biotech_get_telefone() {
    return get_theme_mod( 'biotech_telefone', '' );
}

/**
 * Obtém endereço configurado no Customizer
 * 
 * @return string Endereço
 */
function biotech_get_endereco() {
    return get_theme_mod( 'biotech_endereco', '' );
}

/**
 * Obtém URL do Facebook configurada no Customizer
 * 
 * @return string URL do Facebook
 */
function biotech_get_facebook() {
    return get_theme_mod( 'biotech_facebook', '' );
}

/**
 * Obtém URL do Instagram configurada no Customizer
 * 
 * @return string URL do Instagram
 */
function biotech_get_instagram() {
    return get_theme_mod( 'biotech_instagram', '' );
}

/**
 * Obtém URL do YouTube configurada no Customizer
 * 
 * @return string URL do YouTube
 */
function biotech_get_youtube() {
    return get_theme_mod( 'biotech_youtube', '' );
}

/**
 * Obtém estatística de projetos
 * 
 * @return string Número de projetos
 */
function biotech_get_stats_projetos() {
    return get_theme_mod( 'biotech_stats_projetos', '10+' );
}

/**
 * Obtém estatística de alunos
 * 
 * @return string Número de alunos
 */
function biotech_get_stats_alunos() {
    return get_theme_mod( 'biotech_stats_alunos', '50+' );
}

/**
 * Obtém estatística de eventos
 * 
 * @return string Número de eventos
 */
function biotech_get_stats_eventos() {
    return get_theme_mod( 'biotech_stats_eventos', '15+' );
}

/**
 * Obtém estatística de áreas
 * 
 * @return string Número de áreas
 */
function biotech_get_stats_areas() {
    return get_theme_mod( 'biotech_stats_areas', '5+' );
}

/**
 * Obtém texto de copyright do rodapé
 * 
 * @return string Texto de copyright
 */
function biotech_get_footer_copyright() {
    return get_theme_mod( 'biotech_footer_copyright', sprintf( '&copy; %s BioTech Clube. Todos os direitos reservados.', date( 'Y' ) ) );
}

/**
 * Obtém descrição do rodapé
 * 
 * @return string Descrição do rodapé
 */
function biotech_get_footer_descricao() {
    return get_theme_mod( 'biotech_footer_descricao', __( 'Grupo de pesquisa escolar dedicado à ciência, biologia e tecnologia.', 'biotech-clube' ) );
}

/**
 * Exibe ícone SVG inline
 * 
 * @param string $icon_name Nome do ícone
 * @return void
 */
function biotech_display_icon( $icon_name ) {
    $icons = array(
        'dna' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 15c6.667-6 13.333 0 20-6"/><path d="M9 22c1.798-1.998 2.518-3.995 2.807-5.993"/><path d="M15 2c-1.798 1.998-2.518 3.995-2.807 5.993"/><path d="M17 6l-2.5-2.5"/><path d="M14 8l-1-1"/><path d="M7 18l2.5 2.5"/><path d="M3.5 14.5l-1 1"/><path d="M22 9c-6.667 6-13.333 0-20 6"/><path d="M20 15.5c-1.798 1.998-2.518 3.995-2.807 5.993"/><path d="M9 2l-1 1"/></svg>',
        'microscope' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 18h8"/><path d="M3 22h18"/><path d="M14 22a7 7 0 1 0 0-14h-1"/><path d="M9 14h2"/><path d="M9 12a2 2 0 0 1-2-2V6h6v4a2 2 0 0 1-2 2Z"/><path d="M12 6V3a1 1 0 0 0-1-1H9a1 1 0 0 0-1 1v3"/></svg>',
        'leaf' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/></svg>',
        'tech' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="2"/><path d="M12 8v8"/><path d="M8 12h8"/></svg>',
        'recycle' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 19H4.815a1.83 1.83 0 0 1-1.57-.884 1.785 1.785 0 0 1-.004-1.784L7.196 9.5"/><path d="M11 19h8.203a1.83 1.83 0 0 0 1.556-.89 1.784 1.784 0 0 0 0-1.775l-1.226-2.12"/><path d="m14 16-3 3 3 3"/><path d="M8.293 7.148 7.196 9.5l-2.71-4.695a1.785 1.785 0 0 1 .004-1.784A1.83 1.83 0 0 1 6.056 2h8.203a1.83 1.83 0 0 1 1.57.884 1.785 1.785 0 0 1 .004 1.784l-1.226 2.12"/><path d="m10 8 3-3-3-3"/><path d="M16.707 16.852 17.804 14.5l2.71 4.695a1.784 1.784 0 0 1-.004 1.775 1.83 1.83 0 0 1-1.566.884H8.741"/></svg>',
        'beaker' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4.5 3h15"/><path d="M6 3v16a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V3"/><path d="M6 14h12"/></svg>',
        'menu' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="18" y2="18"/></svg>',
        'close' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>',
        'arrow-right' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>',
        'facebook' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>',
        'instagram' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="20" x="2" y="2" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/></svg>',
        'youtube' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2.5 17a24.12 24.12 0 0 1 0-10 2 2 0 0 1 1.4-1.4 49.56 49.56 0 0 1 16.2 0A2 2 0 0 1 21.5 7a24.12 24.12 0 0 1 0 10 2 2 0 0 1-1.4 1.4 49.55 49.55 0 0 1-16.2 0A2 2 0 0 1 2.5 17"/><path d="m10 15 5-3-5-3z"/></svg>',
        'mail' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>',
        'phone' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>',
        'location' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>',
    );

    if ( isset( $icons[ $icon_name ] ) ) {
        echo $icons[ $icon_name ];
    }
}

/**
 * Verifica se há redes sociais configuradas
 * 
 * @return bool True se houver pelo menos uma rede social
 */
function biotech_has_social_links() {
    return (
        biotech_get_facebook() ||
        biotech_get_instagram() ||
        biotech_get_youtube()
    );
}

/**
 * Obtém termos de uma taxonomia para um post
 * 
 * @param int    $post_id ID do post
 * @param string $taxonomy Nome da taxonomia
 * @return string Lista de termos separados por vírgula
 */
function biotech_get_post_terms( $post_id, $taxonomy ) {
    $terms = get_the_terms( $post_id, $taxonomy );
    
    if ( $terms && ! is_wp_error( $terms ) ) {
        $term_names = wp_list_pluck( $terms, 'name' );
        return implode( ', ', $term_names );
    }
    
    return '';
}
