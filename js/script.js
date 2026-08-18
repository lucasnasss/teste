// ========================================
// BioTech Clube - JavaScript Principal
// ========================================

document.addEventListener('DOMContentLoaded', function() {
    
    // ========================================
    // Menu Mobile
    // ========================================
    const hamburger = document.querySelector('.hamburger');
    const navMenu = document.querySelector('.nav-menu');
    
    if (hamburger && navMenu) {
        hamburger.addEventListener('click', function() {
            hamburger.classList.toggle('active');
            navMenu.classList.toggle('active');
        });
        
        // Fechar menu ao clicar em um link
        document.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', function() {
                hamburger.classList.remove('active');
                navMenu.classList.remove('active');
            });
        });
    }
    
    // ========================================
    // Header com Scroll
    // ========================================
    const header = document.querySelector('.header');
    
    if (header) {
        window.addEventListener('scroll', function() {
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });
    }
    
    // ========================================
    // Tema Claro/Escuro
    // ========================================
    const themeToggle = document.querySelector('.theme-toggle');
    const currentTheme = localStorage.getItem('theme') || 'light';
    
    document.documentElement.setAttribute('data-theme', currentTheme);
    
    if (themeToggle) {
        updateThemeIcon(currentTheme);
        
        themeToggle.addEventListener('click', function() {
            const currentTheme = document.documentElement.getAttribute('data-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            
            document.documentElement.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            updateThemeIcon(newTheme);
        });
    }
    
    function updateThemeIcon(theme) {
        if (themeToggle) {
            themeToggle.textContent = theme === 'dark' ? '☀️' : '🌙';
        }
    }
    
    // ========================================
    // Botão Voltar ao Topo
    // ========================================
    const backToTop = document.querySelector('.back-to-top');
    
    if (backToTop) {
        window.addEventListener('scroll', function() {
            if (window.scrollY > 300) {
                backToTop.classList.add('visible');
            } else {
                backToTop.classList.remove('visible');
            }
        });
        
        backToTop.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }
    
    // ========================================
    // Animações ao Aparecer (Fade In)
    // ========================================
    const fadeElements = document.querySelectorAll('.fade-in');
    
    if (fadeElements.length > 0) {
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };
        
        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);
        
        fadeElements.forEach(element => {
            observer.observe(element);
        });
    }
    
    // ========================================
    // Contadores Animados (Estatísticas)
    // ========================================
    const statNumbers = document.querySelectorAll('.stat-number');
    
    if (statNumbers.length > 0) {
        const animateCounter = (element) => {
            const target = parseInt(element.getAttribute('data-target'));
            const duration = 2000;
            const increment = target / (duration / 16);
            let current = 0;
            
            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    element.textContent = target + '+';
                    clearInterval(timer);
                } else {
                    element.textContent = Math.floor(current) + '+';
                }
            }, 16);
        };
        
        const observerOptions = {
            threshold: 0.5
        };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateCounter(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);
        
        statNumbers.forEach(stat => {
            observer.observe(stat);
        });
    }
    
    // ========================================
    // Filtros de Projetos
    // ========================================
    const filterButtons = document.querySelectorAll('.filter-btn');
    const projectCards = document.querySelectorAll('.project-card');
    
    if (filterButtons.length > 0 && projectCards.length > 0) {
        filterButtons.forEach(button => {
            button.addEventListener('click', function() {
                // Remove active class from all buttons
                filterButtons.forEach(btn => btn.classList.remove('active'));
                // Add active class to clicked button
                this.classList.add('active');
                
                const filterValue = this.getAttribute('data-filter');
                
                projectCards.forEach(card => {
                    if (filterValue === 'all' || card.getAttribute('data-category') === filterValue) {
                        card.style.display = 'block';
                        setTimeout(() => {
                            card.style.opacity = '1';
                            card.style.transform = 'scale(1)';
                        }, 50);
                    } else {
                        card.style.opacity = '0';
                        card.style.transform = 'scale(0.8)';
                        setTimeout(() => {
                            card.style.display = 'none';
                        }, 300);
                    }
                });
            });
        });
    }
    
    // ========================================
    // Modal de Projetos
    // ========================================
    const modalOverlay = document.querySelector('.modal-overlay');
    const modalClose = document.querySelector('.modal-close');
    const viewProjectButtons = document.querySelectorAll('.view-project-btn');
    
    if (modalOverlay && modalClose) {
        const closeModal = () => {
            modalOverlay.classList.remove('active');
            document.body.style.overflow = '';
        };
        
        modalClose.addEventListener('click', closeModal);
        
        modalOverlay.addEventListener('click', function(e) {
            if (e.target === modalOverlay) {
                closeModal();
            }
        });
        
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && modalOverlay.classList.contains('active')) {
                closeModal();
            }
        });
    }
    
    if (viewProjectButtons.length > 0) {
        viewProjectButtons.forEach(button => {
            button.addEventListener('click', function() {
                const projectInfo = this.closest('.card-content');
                const title = projectInfo.querySelector('.card-title').textContent;
                const description = projectInfo.querySelector('.card-text').textContent;
                const category = projectInfo.querySelector('.project-category')?.textContent || '';
                const year = projectInfo.querySelector('.project-year')?.textContent || '';
                const status = projectInfo.querySelector('.project-status')?.textContent || '';
                
                const modalTitle = document.getElementById('modal-title');
                const modalDescription = document.getElementById('modal-description');
                const modalCategory = document.getElementById('modal-category');
                const modalYear = document.getElementById('modal-year');
                const modalStatus = document.getElementById('modal-status');
                
                if (modalTitle) modalTitle.textContent = title;
                if (modalDescription) modalDescription.textContent = description;
                if (modalCategory) modalCategory.textContent = category;
                if (modalYear) modalYear.textContent = year;
                if (modalStatus) modalStatus.textContent = status;
                
                modalOverlay.classList.add('active');
                document.body.style.overflow = 'hidden';
            });
        });
    }
    
    // ========================================
    // Validação do Formulário de Contato
    // ========================================
    const contactForm = document.getElementById('contact-form');
    
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const name = document.getElementById('name');
            const email = document.getElementById('email');
            const subject = document.getElementById('subject');
            const message = document.getElementById('message');
            
            let isValid = true;
            
            // Validar nome
            if (!name.value.trim()) {
                showError(name, 'Nome é obrigatório');
                isValid = false;
            } else {
                clearError(name);
            }
            
            // Validar email
            if (!email.value.trim()) {
                showError(email, 'E-mail é obrigatório');
                isValid = false;
            } else if (!isValidEmail(email.value)) {
                showError(email, 'E-mail inválido');
                isValid = false;
            } else {
                clearError(email);
            }
            
            // Validar assunto
            if (!subject.value.trim()) {
                showError(subject, 'Assunto é obrigatório');
                isValid = false;
            } else {
                clearError(subject);
            }
            
            // Validar mensagem
            if (!message.value.trim()) {
                showError(message, 'Mensagem é obrigatória');
                isValid = false;
            } else {
                clearError(message);
            }
            
            if (isValid) {
                // NOTA PARA DESENVOLVEDOR:
                // Aqui você pode integrar com um serviço de backend ou API
                // Exemplos: Formspree, EmailJS, SendGrid, etc.
                
                alert('Obrigado pelo contato! Sua mensagem foi enviada com sucesso.\n\nNota: Este é um formulário de demonstração. Para receber mensagens reais, integre com um serviço de backend.');
                
                contactForm.reset();
            }
        });
    }
    
    function showError(input, errorMessage) {
        const formGroup = input.closest('.form-group');
        if (formGroup) {
            let errorDisplay = formGroup.querySelector('.error-message');
            
            if (!errorDisplay) {
                errorDisplay = document.createElement('small');
                errorDisplay.className = 'error-message';
                errorDisplay.style.color = '#f44336';
                errorDisplay.style.fontSize = '0.875rem';
                errorDisplay.style.marginTop = '0.25rem';
                errorDisplay.style.display = 'block';
                formGroup.appendChild(errorDisplay);
            }
            
            errorDisplay.textContent = errorMessage;
            input.style.borderColor = '#f44336';
        }
    }
    
    function clearError(input) {
        const formGroup = input.closest('.form-group');
        if (formGroup) {
            const errorDisplay = formGroup.querySelector('.error-message');
            if (errorDisplay) {
                errorDisplay.remove();
            }
            input.style.borderColor = '';
        }
    }
    
    function isValidEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }
    
    // ========================================
    // Smooth Scroll para Links Internos
    // ========================================
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            
            if (href !== '#' && href.length > 1) {
                const target = document.querySelector(href);
                
                if (target) {
                    e.preventDefault();
                    
                    const headerHeight = document.querySelector('.header')?.offsetHeight || 0;
                    
                    window.scrollTo({
                        top: target.offsetTop - headerHeight,
                        behavior: 'smooth'
                    });
                }
            }
        });
    });
    
});

// ========================================
// Funções Globais (para acesso no HTML)
// ========================================

function openProjectModal(projectId) {
    // Esta função pode ser usada para abrir modais com dados específicos
    console.log('Opening project:', projectId);
}
