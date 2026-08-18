<?php
/**
 * Front Page Template
 * 
 * Template personalizado para a página inicial do site.
 * Deve ser configurado como "Página estática" nas configurações de leitura.
 * 
 * @package BioTech_Clube
 * @since 1.0.0
 */

get_header();
?>

<main id="primary" class="site-main">

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">
                    <?php echo esc_html( biotech_get_clube_descricao() ); ?>
                </h1>
                <p class="hero-text">
                    <?php esc_html_e( 'Somos um grupo de pesquisa escolar dedicado à ciência, biologia, tecnologia e sustentabilidade. Transformamos ideias em conhecimento através da investigação científica e da inovação.', 'biotech-clube' ); ?>
                </p>
                <div class="hero-buttons">
                    <a href="<?php echo esc_url( get_permalink( get_page_by_path( 'sobre' ) ) ); ?>" class="btn btn-primary">
                        <?php esc_html_e( 'Conheça o Clube', 'biotech-clube' ); ?>
                    </a>
                    <a href="<?php echo esc_url( get_post_type_archive_link( 'projeto' ) ); ?>" class="btn btn-secondary">
                        <?php esc_html_e( 'Veja nossos projetos', 'biotech-clube' ); ?>
                    </a>
                </div>
            </div>
            <div class="hero-image">
                <?php
                $hero_image_id = get_theme_mod( 'biotech_hero_image' );
                if ( $hero_image_id ) {
                    echo wp_get_attachment_image( $hero_image_id, 'biotech-hero', false, array(
                        'alt' => __( 'Ciência e pesquisa no BioTech Clube', 'biotech-clube' ),
                        'loading' => 'eager',
                    ) );
                } else {
                    // Imagem placeholder SVG como fallback
                    ?>
                    <svg viewBox="0 0 800 600" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <defs>
                            <linearGradient id="heroGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" style="stop-color:#00897B;stop-opacity:1" />
                                <stop offset="100%" style="stop-color:#1976D2;stop-opacity:1" />
                            </linearGradient>
                        </defs>
                        <circle cx="400" cy="300" r="250" fill="url(#heroGradient)" opacity="0.1"/>
                        <path d="M300 350 Q400 250 500 350 T700 350" stroke="#00897B" stroke-width="3" fill="none"/>
                        <path d="M300 300 Q400 200 500 300 T700 300" stroke="#1976D2" stroke-width="3" fill="none"/>
                        <circle cx="350" cy="280" r="8" fill="#00897B"/>
                        <circle cx="450" cy="320" r="8" fill="#1976D2"/>
                        <circle cx="550" cy="290" r="8" fill="#00897B"/>
                    </svg>
                    <?php
                }
                ?>
            </div>
        </div>
        <div class="hero-pattern" aria-hidden="true"></div>
    </section>

    <!-- Sobre Section -->
    <section class="about-section section-padding">
        <div class="container">
            <div class="section-header text-center">
                <h2><?php esc_html_e( 'Sobre o BioTech Clube', 'biotech-clube' ); ?></h2>
                <div class="section-divider"></div>
            </div>
            
            <div class="about-content">
                <div class="about-text">
                    <p class="lead">
                        <?php echo esc_html( biotech_get_sobre_texto() ); ?>
                    </p>
                    <p>
                        <?php esc_html_e( 'Nosso objetivo é promover a educação científica através de projetos práticos, experimentação e pesquisa. Acreditamos que a ciência deve ser acessível, divertida e transformadora.', 'biotech-clube' ); ?>
                    </p>
                    <a href="<?php echo esc_url( get_permalink( get_page_by_path( 'sobre' ) ) ); ?>" class="btn btn-primary">
                        <?php esc_html_e( 'Saiba mais sobre o clube', 'biotech-clube' ); ?>
                        <?php biotech_display_icon( 'arrow-right' ); ?>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Áreas de Atuação -->
    <section class="areas-section section-padding bg-light">
        <div class="container">
            <div class="section-header text-center">
                <h2><?php esc_html_e( 'Áreas de Atuação', 'biotech-clube' ); ?></h2>
                <p class="section-subtitle"><?php esc_html_e( 'Exploramos diversas áreas do conhecimento científico', 'biotech-clube' ); ?></p>
                <div class="section-divider"></div>
            </div>

            <div class="areas-grid">
                <div class="area-card">
                    <div class="area-icon">
                        <?php biotech_display_icon( 'dna' ); ?>
                    </div>
                    <h3><?php esc_html_e( 'Biologia', 'biotech-clube' ); ?></h3>
                    <p><?php esc_html_e( 'Estudo da vida e dos organismos vivos, desde células até ecossistemas.', 'biotech-clube' ); ?></p>
                </div>

                <div class="area-card">
                    <div class="area-icon">
                        <?php biotech_display_icon( 'microscope' ); ?>
                    </div>
                    <h3><?php esc_html_e( 'Pesquisa Científica', 'biotech-clube' ); ?></h3>
                    <p><?php esc_html_e( 'Investigação sistemática para descoberta de novos conhecimentos.', 'biotech-clube' ); ?></p>
                </div>

                <div class="area-card">
                    <div class="area-icon">
                        <?php biotech_display_icon( 'leaf' ); ?>
                    </div>
                    <h3><?php esc_html_e( 'Meio Ambiente', 'biotech-clube' ); ?></h3>
                    <p><?php esc_html_e( 'Preservação e estudo dos ecossistemas e sustentabilidade.', 'biotech-clube' ); ?></p>
                </div>

                <div class="area-card">
                    <div class="area-icon">
                        <?php biotech_display_icon( 'tech' ); ?>
                    </div>
                    <h3><?php esc_html_e( 'Tecnologia', 'biotech-clube' ); ?></h3>
                    <p><?php esc_html_e( 'Uso de ferramentas tecnológicas para inovação científica.', 'biotech-clube' ); ?></p>
                </div>

                <div class="area-card">
                    <div class="area-icon">
                        <?php biotech_display_icon( 'recycle' ); ?>
                    </div>
                    <h3><?php esc_html_e( 'Sustentabilidade', 'biotech-clube' ); ?></h3>
                    <p><?php esc_html_e( 'Desenvolvimento de práticas sustentáveis e conscientes.', 'biotech-clube' ); ?></p>
                </div>

                <div class="area-card">
                    <div class="area-icon">
                        <?php biotech_display_icon( 'beaker' ); ?>
                    </div>
                    <h3><?php esc_html_e( 'Experimentação', 'biotech-clube' ); ?></h3>
                    <p><?php esc_html_e( 'Práticas laboratoriais e testes científicos hands-on.', 'biotech-clube' ); ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- Projetos em Destaque -->
    <section class="projects-section section-padding">
        <div class="container">
            <div class="section-header text-center">
                <h2><?php esc_html_e( 'Projetos em Destaque', 'biotech-clube' ); ?></h2>
                <p class="section-subtitle"><?php esc_html_e( 'Conheça algumas de nossas pesquisas', 'biotech-clube' ); ?></p>
                <div class="section-divider"></div>
            </div>

            <div class="projects-grid">
                <?php
                $args = array(
                    'post_type'      => 'projeto',
                    'posts_per_page' => 3,
                    'orderby'        => 'date',
                    'order'          => 'DESC',
                );

                $projetos_query = new WP_Query( $args );

                if ( $projetos_query->have_posts() ) :
                    while ( $projetos_query->have_posts() ) :
                        $projetos_query->the_post();
                        get_template_part( 'template-parts/cards/card', 'projeto' );
                    endwhile;
                    wp_reset_postdata();
                else :
                    ?>
                    <div class="no-content">
                        <p><?php esc_html_e( 'Nenhum projeto encontrado.', 'biotech-clube' ); ?></p>
                    </div>
                    <?php
                endif;
                ?>
            </div>

            <div class="text-center mt-large">
                <a href="<?php echo esc_url( get_post_type_archive_link( 'projeto' ) ); ?>" class="btn btn-secondary">
                    <?php esc_html_e( 'Ver todos os projetos', 'biotech-clube' ); ?>
                </a>
            </div>
        </div>
    </section>

    <!-- Estatísticas -->
    <section class="stats-section section-padding bg-primary">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-number" data-count="<?php echo esc_attr( str_replace( '+', '', biotech_get_stats_projetos() ) ); ?>">
                        <?php echo esc_html( biotech_get_stats_projetos() ); ?>
                    </div>
                    <div class="stat-label"><?php esc_html_e( 'Projetos', 'biotech-clube' ); ?></div>
                </div>

                <div class="stat-item">
                    <div class="stat-number" data-count="<?php echo esc_attr( str_replace( '+', '', biotech_get_stats_alunos() ) ); ?>">
                        <?php echo esc_html( biotech_get_stats_alunos() ); ?>
                    </div>
                    <div class="stat-label"><?php esc_html_e( 'Alunos Envolvidos', 'biotech-clube' ); ?></div>
                </div>

                <div class="stat-item">
                    <div class="stat-number" data-count="<?php echo esc_attr( str_replace( '+', '', biotech_get_stats_eventos() ) ); ?>">
                        <?php echo esc_html( biotech_get_stats_eventos() ); ?>
                    </div>
                    <div class="stat-label"><?php esc_html_e( 'Eventos', 'biotech-clube' ); ?></div>
                </div>

                <div class="stat-item">
                    <div class="stat-number" data-count="<?php echo esc_attr( str_replace( '+', '', biotech_get_stats_areas() ) ); ?>">
                        <?php echo esc_html( biotech_get_stats_areas() ); ?>
                    </div>
                    <div class="stat-label"><?php esc_html_e( 'Áreas de Pesquisa', 'biotech-clube' ); ?></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="cta-section section-padding">
        <div class="container text-center">
            <h2><?php esc_html_e( 'Descubra o que estamos pesquisando', 'biotech-clube' ); ?></h2>
            <p class="cta-text">
                <?php esc_html_e( 'Explore nossos projetos e conheça as descobertas que estamos fazendo.', 'biotech-clube' ); ?>
            </p>
            <a href="<?php echo esc_url( get_post_type_archive_link( 'projeto' ) ); ?>" class="btn btn-primary btn-large">
                <?php esc_html_e( 'Explorar projetos', 'biotech-clube' ); ?>
            </a>
        </div>
    </section>

    <!-- Últimas Publicações -->
    <section class="publicacoes-section section-padding bg-light">
        <div class="container">
            <div class="section-header text-center">
                <h2><?php esc_html_e( 'Últimas Publicações', 'biotech-clube' ); ?></h2>
                <p class="section-subtitle"><?php esc_html_e( 'Notícias, artigos e trabalhos científicos', 'biotech-clube' ); ?></p>
                <div class="section-divider"></div>
            </div>

            <div class="publicacoes-grid">
                <?php
                $args = array(
                    'post_type'      => 'publicacao',
                    'posts_per_page' => 3,
                    'orderby'        => 'date',
                    'order'          => 'DESC',
                );

                $publicacoes_query = new WP_Query( $args );

                if ( $publicacoes_query->have_posts() ) :
                    while ( $publicacoes_query->have_posts() ) :
                        $publicacoes_query->the_post();
                        get_template_part( 'template-parts/cards/card', 'publicacao' );
                    endwhile;
                    wp_reset_postdata();
                else :
                    ?>
                    <div class="no-content">
                        <p><?php esc_html_e( 'Nenhuma publicação encontrada.', 'biotech-clube' ); ?></p>
                    </div>
                    <?php
                endif;
                ?>
            </div>

            <div class="text-center mt-large">
                <a href="<?php echo esc_url( get_post_type_archive_link( 'publicacao' ) ); ?>" class="btn btn-secondary">
                    <?php esc_html_e( 'Ver todas as publicações', 'biotech-clube' ); ?>
                </a>
            </div>
        </div>
    </section>

</main>

<?php
get_footer();
