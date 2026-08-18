<?php
/**
 * Segurança e Sanitização
 * 
 * Funções de segurança para sanitização de dados,
 * validação e proteção contra ataques comuns.
 * 
 * @package BioTech_Clube
 * @since 1.0.0
 */

// Evita acesso direto ao arquivo
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Sanitiza campos de formulário de contato
 * 
 * @param array $input Dados do formulário
 * @return array Dados sanitizados
 */
function biotech_sanitize_contact_form( $input ) {
    $sanitized = array();
    
    // Nome
    if ( isset( $input['nome'] ) ) {
        $sanitized['nome'] = sanitize_text_field( $input['nome'] );
    }
    
    // E-mail
    if ( isset( $input['email'] ) ) {
        $sanitized['email'] = sanitize_email( $input['email'] );
    }
    
    // Assunto
    if ( isset( $input['assunto'] ) ) {
        $sanitized['assunto'] = sanitize_text_field( $input['assunto'] );
    }
    
    // Mensagem
    if ( isset( $input['mensagem'] ) ) {
        $sanitized['mensagem'] = sanitize_textarea_field( $input['mensagem'] );
    }
    
    return $sanitized;
}

/**
 * Valida nonce para formulários AJAX
 * 
 * @param string $nonce Nonce a ser validado
 * @param string $action Ação do nonce
 * @return bool True se válido, false caso contrário
 */
function biotech_verify_nonce( $nonce, $action = 'biotech-nonce' ) {
    return wp_verify_nonce( $nonce, $action );
}

/**
 * Verifica permissões de usuário
 * 
 * @return bool True se usuário tiver permissão
 */
function biotech_check_permissions() {
    // Para formulários públicos, não requer login
    // Mas verifica nonce e rate limiting se necessário
    return true;
}

/**
 * Escapa output para HTML
 * 
 * @param string $content Conteúdo a ser escapado
 * @return string Conteúdo escapado
 */
function biotech_escape_html( $content ) {
    return esc_html( $content );
}

/**
 * Escapa output para atributos HTML
 * 
 * @param string $content Conteúdo a ser escapado
 * @return string Conteúdo escapado
 */
function biotech_escape_attr( $content ) {
    return esc_attr( $content );
}

/**
 * Escapa output para URLs
 * 
 * @param string $url URL a ser escapada
 * @return string URL escapada
 */
function biotech_escape_url( $url ) {
    return esc_url( $url );
}

/**
 * Adiciona headers de segurança HTTP
 */
function biotech_security_headers() {
    // Previne clickjacking
    header( 'X-Frame-Options: SAMEORIGIN' );
    
    // Previne MIME type sniffing
    header( 'X-Content-Type-Options: nosniff' );
    
    // XSS Protection
    header( 'X-XSS-Protection: 1; mode=block' );
}
add_action( 'send_headers', 'biotech_security_headers' );

/**
 * Remove informações de versão do WordPress
 */
function biotech_remove_wp_version() {
    remove_action( 'wp_head', 'wp_generator' );
}
add_action( 'init', 'biotech_remove_wp_version' );

/**
 * Filtra requisições para proteger dados sensíveis
 */
function biotech_filter_request_data() {
    // Remove caracteres perigosos de parâmetros GET/POST
    if ( ! empty( $_GET ) ) {
        foreach ( $_GET as $key => $value ) {
            $_GET[ $key ] = sanitize_text_field( $value );
        }
    }
}
add_action( 'init', 'biotech_filter_request_data' );
