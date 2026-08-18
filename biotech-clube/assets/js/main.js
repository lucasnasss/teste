/**
 * JavaScript Principal - BioTech Clube
 * 
 * Funcionalidades de interação do usuário:
 * - Menu mobile
 * - Botão voltar ao topo
 * - Header com scroll
 * - Contadores animados
 * - Filtros de projetos
 * - Validação de formulários
 * 
 * @package BioTech_Clube
 * @since 1.0.0
 */

(function() {
    'use strict';

    /**
     * DOM Ready
     */
    document.addEventListener('DOMContentLoaded', function() {
        initMobileMenu();
        initBackToTop();
        initHeaderScroll();
        initStatCounters();
        initProjectFilters();
        initFormValidation();
        initSmoothScroll();
    });

    /**
     * Menu Mobile Toggle
     */
    function initMobileMenu() {
        const menuToggle = document.querySelector('.menu-toggle');
        const primaryMenu = document.querySelector('.primary-menu');
        const body = document.body;

        if (!menuToggle || !primaryMenu) return;

        menuToggle.addEventListener('click', function() {
            const isExpanded = menuToggle.getAttribute('aria-expanded') === 'true';
            
            menuToggle.setAttribute('aria-expanded', !isExpanded);
            menuToggle.classList.toggle('active', !isExpanded);
            primaryMenu.classList.toggle('active', !isExpanded);
            
            // Toggle icon visibility
            const menuIcon = menuToggle.querySelector('.biotech-icon-menu');
            const closeIcon = menuToggle.querySelector('.biotech-icon-close');
            
            if (menuIcon && closeIcon) {
                menuIcon.style.display = isExpanded ? 'block' : 'none';
                closeIcon.style.display = isExpanded ? 'none' : 'block';
            }
        });

        // Fechar menu ao clicar em link
        const menuLinks = primaryMenu.querySelectorAll('a');
        menuLinks.forEach(function(link) {
            link.addEventListener('click', function() {
                menuToggle.setAttribute('aria-expanded', 'false');
                menuToggle.classList.remove('active');
                primaryMenu.classList.remove('active');
            });
        });

        // Fechar menu ao clicar fora
        document.addEventListener('click', function(event) {
            if (!menuToggle.contains(event.target) && !primaryMenu.contains(event.target)) {
                menuToggle.setAttribute('aria-expanded', 'false');
                menuToggle.classList.remove('active');
                primaryMenu.classList.remove('active');
            }
        });
    }

    /**
     * Botão Voltar ao Topo
     */
    function initBackToTop() {
        const backToTop = document.getElementById('back-to-top');
        
        if (!backToTop) return;

        // Mostrar/esconder botão baseado no scroll
        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 300) {
                backToTop.classList.add('visible');
            } else {
                backToTop.classList.remove('visible');
            }
        });

        // Scroll suave ao topo
        backToTop.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }

    /**
     * Header com efeito de scroll
     */
    function initHeaderScroll() {
        const header = document.getElementById('masthead');
        
        if (!header) return;

        let lastScroll = 0;

        window.addEventListener('scroll', function() {
            const currentScroll = window.pageYOffset;

            if (currentScroll > 100) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }

            lastScroll = currentScroll;
        });
    }

    /**
     * Contadores Animados para Estatísticas
     */
    function initStatCounters() {
        const statNumbers = document.querySelectorAll('.stat-number[data-count]');
        
        if (!statNumbers.length) return;

        const observerOptions = {
            root: null,
            rootMargin: '0px',
            threshold: 0.5
        };

        const animateCounter = function(element) {
            const target = parseInt(element.getAttribute('data-count'), 10);
            const duration = 2000; // 2 segundos
            const step = target / (duration / 16); // 60fps
            let current = 0;

            const timer = setInterval(function() {
                current += step;
                if (current >= target) {
                    element.textContent = target + '+';
                    clearInterval(timer);
                } else {
                    element.textContent = Math.floor(current) + '+';
                }
            }, 16);
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    animateCounter(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        statNumbers.forEach(function(stat) {
            observer.observe(stat);
        });
    }

    /**
     * Filtros de Projetos (JavaScript puro)
     */
    function initProjectFilters() {
        const filterButtons = document.querySelectorAll('.project-filter-btn');
        const projectCards = document.querySelectorAll('.projeto-card, .project-item');

        if (!filterButtons.length || !projectCards.length) return;

        filterButtons.forEach(function(button) {
            button.addEventListener('click', function() {
                // Remove active class from all buttons
                filterButtons.forEach(function(btn) {
                    btn.classList.remove('active');
                });

                // Add active class to clicked button
                button.classList.add('active');

                const filter = button.getAttribute('data-filter');

                // Filter projects
                projectCards.forEach(function(card) {
                    if (filter === 'all') {
                        card.style.display = 'block';
                        setTimeout(function() {
                            card.style.opacity = '1';
                            card.style.transform = 'translateY(0)';
                        }, 50);
                    } else {
                        const cardCategory = card.getAttribute('data-category');
                        if (cardCategory && cardCategory.includes(filter)) {
                            card.style.display = 'block';
                            setTimeout(function() {
                                card.style.opacity = '1';
                                card.style.transform = 'translateY(0)';
                            }, 50);
                        } else {
                            card.style.opacity = '0';
                            card.style.transform = 'translateY(20px)';
                            setTimeout(function() {
                                card.style.display = 'none';
                            }, 300);
                        }
                    }
                });
            });
        });
    }

    /**
     * Validação de Formulários
     */
    function initFormValidation() {
        const forms = document.querySelectorAll('form[data-validate]');

        forms.forEach(function(form) {
            form.addEventListener('submit', function(event) {
                let isValid = true;
                const requiredFields = form.querySelectorAll('[required]');

                requiredFields.forEach(function(field) {
                    if (!field.value.trim()) {
                        isValid = false;
                        field.classList.add('error');
                        
                        // Show error message
                        showError(field, 'Este campo é obrigatório');
                    } else {
                        field.classList.remove('error');
                        removeError(field);
                    }

                    // Validate email
                    if (field.type === 'email' && field.value) {
                        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                        if (!emailRegex.test(field.value)) {
                            isValid = false;
                            field.classList.add('error');
                            showError(field, 'Por favor, insira um e-mail válido');
                        }
                    }
                });

                if (!isValid) {
                    event.preventDefault();
                    // Focus first error field
                    const firstError = form.querySelector('.error');
                    if (firstError) {
                        firstError.focus();
                    }
                }
            });

            // Remove error on input
            const inputs = form.querySelectorAll('input, textarea');
            inputs.forEach(function(input) {
                input.addEventListener('input', function() {
                    this.classList.remove('error');
                    removeError(this);
                });
            });
        });
    }

    /**
     * Mostra mensagem de erro
     */
    function showError(field, message) {
        removeError(field);
        
        const errorDiv = document.createElement('div');
        errorDiv.className = 'field-error';
        errorDiv.textContent = message;
        
        field.parentNode.appendChild(errorDiv);
    }

    /**
     * Remove mensagem de erro
     */
    function removeError(field) {
        const existingError = field.parentNode.querySelector('.field-error');
        if (existingError) {
            existingError.remove();
        }
    }

    /**
     * Smooth Scroll para links internos
     */
    function initSmoothScroll() {
        const links = document.querySelectorAll('a[href^="#"]:not([href="#"])');

        links.forEach(function(link) {
            link.addEventListener('click', function(event) {
                const targetId = this.getAttribute('href');
                const targetElement = document.querySelector(targetId);

                if (targetElement) {
                    event.preventDefault();
                    
                    const headerHeight = document.getElementById('masthead')?.offsetHeight || 0;
                    const targetPosition = targetElement.offsetTop - headerHeight;

                    window.scrollTo({
                        top: targetPosition,
                        behavior: 'smooth'
                    });
                }
            });
        });
    }

})();
