// ========================================
// HECHAM CONSULTING - JavaScript Amélioré
// Animations et Interactivité
// ========================================

document.addEventListener("DOMContentLoaded", () => {

    // ==========================================
    // 1. SMOOTH SCROLL POUR NAVIGATION
    // ==========================================
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener("click", function(e) {
            const target = document.querySelector(this.getAttribute("href"));
            if(target) {
                e.preventDefault();
                window.scrollTo({ 
                    top: target.offsetTop - 80, 
                    behavior: "smooth" 
                });
            }
        });
    });

    // ==========================================
    // 2. HEADER DYNAMIQUE AU SCROLL
    // ==========================================
    const header = document.querySelector(".header-fixed");
    let lastScroll = 0;
    
    window.addEventListener("scroll", () => {
        const currentScroll = window.pageYOffset;
        
        // Ajouter ombre au header
        if(currentScroll > 50) {
            header.style.boxShadow = "0 4px 25px rgba(0,0,0,0.12)";
            header.style.padding = "8px 5%";
        } else {
            header.style.boxShadow = "0 2px 20px rgba(0,0,0,0.05)";
            header.style.padding = "12px 5%";
        }
        
        lastScroll = currentScroll;
    });

    // ==========================================
    // 3. INTERSECTION OBSERVER POUR ANIMATIONS
    // ==========================================
    const observerOptions = {
        threshold: 0.15,
        rootMargin: '0px 0px -100px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
                
                // Ajouter classe active
                entry.target.classList.add('animated');
            }
        });
    }, observerOptions);

    // Observer tous les éléments animables
    const animatedElements = document.querySelectorAll(`
        .dual-row-modern,
        .foundation-card-modern,
        .service-row-modern,
        .info-card-modern,
        .engagement-grid,
        .facilitator-grid-modern
    `);

    animatedElements.forEach(el => {
        observer.observe(el);
    });

    // ==========================================
    // 4. PARALLAX EFFECT SUR HERO
    // ==========================================
    const heroSection = document.querySelector('.hero-section');
    if(heroSection) {
        window.addEventListener('scroll', () => {
            const scrolled = window.pageYOffset;
            const parallaxSpeed = 0.5;
            heroSection.style.backgroundPositionY = `${scrolled * parallaxSpeed}px`;
        });
    }

    // ==========================================
    // 5. ANIMATION DES CARTES AU HOVER
    // ==========================================
    const cards = document.querySelectorAll(`
        .info-card-modern,
        .foundation-card-modern,
        .service-image-modern
    `);

    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transition = 'all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1)';
        });
    });

    // ==========================================
    // 6. EFFET TYPING SUR LE TITRE HERO
    // ==========================================
    const heroTitle = document.querySelector('.hero-title-modern');
    if(heroTitle) {
        const text = heroTitle.textContent;
        heroTitle.textContent = '';
        heroTitle.style.opacity = '1';
        
        let index = 0;
        const typingSpeed = 50;
        
        function typeWriter() {
            if (index < text.length) {
                heroTitle.textContent += text.charAt(index);
                index++;
                setTimeout(typeWriter, typingSpeed);
            }
        }
        
        // Démarrer après un court délai
        setTimeout(typeWriter, 500);
    }

    // ==========================================
    // 7. COMPTEUR ANIMÉ (si vous ajoutez des stats)
    // ==========================================
    function animateCounter(element, target, duration) {
        let start = 0;
        const increment = target / (duration / 16);
        
        const timer = setInterval(() => {
            start += increment;
            if(start >= target) {
                element.textContent = target;
                clearInterval(timer);
            } else {
                element.textContent = Math.floor(start);
            }
        }, 16);
    }

    // Observer pour les compteurs
    const counters = document.querySelectorAll('.counter');
    const counterObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if(entry.isIntersecting) {
                const target = parseInt(entry.target.dataset.target);
                animateCounter(entry.target, target, 2000);
                counterObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });

    counters.forEach(counter => counterObserver.observe(counter));

    // ==========================================
    // 8. GESTION MENU MOBILE
    // ==========================================
    const navbarToggler = document.querySelector('.navbar-toggler');
    const navbarCollapse = document.querySelector('.navbar-collapse');

    if(navbarToggler && navbarCollapse) {
        navbarToggler.addEventListener('click', () => {
            navbarCollapse.classList.toggle('show');
        });

        // Fermer le menu en cliquant sur un lien
        document.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', () => {
                navbarCollapse.classList.remove('show');
            });
        });

        // Fermer le menu en cliquant à l'extérieur
        document.addEventListener('click', (e) => {
            if (!navbarToggler.contains(e.target) && 
                !navbarCollapse.contains(e.target)) {
                navbarCollapse.classList.remove('show');
            }
        });
    }

    // ==========================================
    // 9. LAZY LOADING DES IMAGES
    // ==========================================
    const images = document.querySelectorAll('img[data-src]');
    const imageObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if(entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.removeAttribute('data-src');
                imageObserver.unobserve(img);
            }
        });
    });

    images.forEach(img => imageObserver.observe(img));

    // ==========================================
    // 10. EFFET DE VAGUE SUR LES BOUTONS
    // ==========================================
    const buttons = document.querySelectorAll(`
        .cta-button-modern,
        .contact-btn,
        .dual-link-modern
    `);

    buttons.forEach(button => {
        button.addEventListener('click', function(e) {
            const ripple = document.createElement('span');
            const rect = this.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            
            ripple.style.cssText = `
                position: absolute;
                width: 20px;
                height: 20px;
                border-radius: 50%;
                background: rgba(255, 255, 255, 0.6);
                transform: translate(-50%, -50%) scale(0);
                animation: ripple 0.6s ease-out;
                pointer-events: none;
                left: ${x}px;
                top: ${y}px;
            `;
            
            this.style.position = 'relative';
            this.style.overflow = 'hidden';
            this.appendChild(ripple);
            
            setTimeout(() => ripple.remove(), 600);
        });
    });

    // Animation CSS pour l'effet ripple
    const style = document.createElement('style');
    style.textContent = `
        @keyframes ripple {
            to {
                transform: translate(-50%, -50%) scale(20);
                opacity: 0;
            }
        }
    `;
    document.head.appendChild(style);

    // ==========================================
    // 11. EFFET CURSOR PERSONNALISÉ
    // ==========================================
    let cursorDot = document.createElement('div');
    cursorDot.className = 'cursor-dot';
    cursorDot.style.cssText = `
        position: fixed;
        width: 8px;
        height: 8px;
        background: #0aa6b4;
        border-radius: 50%;
        pointer-events: none;
        z-index: 10000;
        transition: transform 0.15s ease;
        transform: translate(-50%, -50%);
    `;
    document.body.appendChild(cursorDot);

    let cursorOutline = document.createElement('div');
    cursorOutline.className = 'cursor-outline';
    cursorOutline.style.cssText = `
        position: fixed;
        width: 30px;
        height: 30px;
        border: 2px solid rgba(10, 166, 180, 0.5);
        border-radius: 50%;
        pointer-events: none;
        z-index: 10000;
        transition: all 0.2s ease;
        transform: translate(-50%, -50%);
    `;
    document.body.appendChild(cursorOutline);

    document.addEventListener('mousemove', (e) => {
        cursorDot.style.left = e.clientX + 'px';
        cursorDot.style.top = e.clientY + 'px';
        
        setTimeout(() => {
            cursorOutline.style.left = e.clientX + 'px';
            cursorOutline.style.top = e.clientY + 'px';
        }, 50);
    });

    // Agrandir le cursor sur les éléments interactifs
    const interactiveElements = document.querySelectorAll('a, button, .info-card-modern, .foundation-card-modern');
    interactiveElements.forEach(el => {
        el.addEventListener('mouseenter', () => {
            cursorDot.style.transform = 'translate(-50%, -50%) scale(2)';
            cursorOutline.style.transform = 'translate(-50%, -50%) scale(1.5)';
        });
        
        el.addEventListener('mouseleave', () => {
            cursorDot.style.transform = 'translate(-50%, -50%) scale(1)';
            cursorOutline.style.transform = 'translate(-50%, -50%) scale(1)';
        });
    });

    // ==========================================
    // 12. PRÉCHARGEMENT DES IMAGES
    // ==========================================
    function preloadImages() {
        const imageUrls = [
            '../assets/images/talent-it.jpg',
            '../assets/images/entreprise-esn.jpg',
            '../assets/images/engagement.jpg',
            '../assets/images/service-digital.jpg',
            '../assets/images/service-cloud.jpg',
            '../assets/images/service-data.jpg',
            '../assets/images/facilitator-tech.jpg',
            '../assets/images/facilitator-consultant.jpg'
        ];

        imageUrls.forEach(url => {
            const img = new Image();
            img.src = url;
        });
    }

    preloadImages();

    // ==========================================
    // 13. ANIMATION D'ENTRÉE DE PAGE
    // ==========================================
    document.body.style.opacity = '0';
    document.body.style.transition = 'opacity 0.5s ease';
    
    setTimeout(() => {
        document.body.style.opacity = '1';
    }, 100);

    // ==========================================
    // 14. GESTION DES TRANSITIONS ENTRE PAGES
    // ==========================================
    document.querySelectorAll('a[href^="../"]').forEach(link => {
        link.addEventListener('click', function(e) {
            // Ne pas intercepter les liens externes
            if (this.target === '_blank' || 
                this.href.includes('mailto:') || 
                this.href.includes('tel:')) {
                return;
            }
            
            e.preventDefault();
            const href = this.getAttribute('href');
            
            // Animation de sortie
            document.body.style.opacity = '0.5';
            document.body.style.transition = 'opacity 0.3s ease';
            
            setTimeout(() => {
                window.location.href = href;
            }, 300);
        });
    });

    // ==========================================
    // 15. INITIALISER BOOTSTRAP TOOLTIPS
    // ==========================================
    const tooltipTriggerList = [].slice.call(
        document.querySelectorAll('[data-bs-toggle="tooltip"]')
    );
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // ==========================================
    // 16. INITIALISER BOOTSTRAP POPOVERS
    // ==========================================
    const popoverTriggerList = [].slice.call(
        document.querySelectorAll('[data-bs-toggle="popover"]')
    );
    popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });

    // ==========================================
    // 17. GESTION FORMULAIRES (si présents)
    // ==========================================
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            
            // Afficher un spinner
            submitBtn.innerHTML = `
                <span class="spinner-border spinner-border-sm me-2"></span>
                Envoi en cours...
            `;
            submitBtn.disabled = true;
            
            // Simuler l'envoi (remplacer par une vraie requête AJAX)
            setTimeout(() => {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
                
                // Afficher message de succès
                const alert = document.createElement('div');
                alert.className = 'alert alert-success alert-dismissible fade show mt-3';
                alert.innerHTML = `
                    <i class="bi bi-check-circle-fill me-2"></i>
                    Message envoyé avec succès !
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                `;
                form.appendChild(alert);
                
                // Réinitialiser le formulaire
                form.reset();
                
                // Supprimer l'alerte après 5 secondes
                setTimeout(() => {
                    alert.remove();
                }, 5000);
            }, 2000);
        });
    });

    // ==========================================
    // 18. DÉTECTION DE L'ACTIVITÉ DE LA PAGE
    // ==========================================
    const currentPage = window.location.pathname;
    document.querySelectorAll('.nav-link').forEach(link => {
        if(link.getAttribute('href') && 
           currentPage.includes(link.getAttribute('href'))) {
            link.classList.add('active');
        }
    });

    // ==========================================
    // 19. ANIMATION DE RÉVÉLATION PROGRESSIVE
    // ==========================================
    function revealElements() {
        const reveals = document.querySelectorAll('.reveal');
        const windowHeight = window.innerHeight;

        reveals.forEach(el => {
            const elementTop = el.getBoundingClientRect().top;
            if (elementTop < windowHeight - 100) {
                el.classList.add('active');
            }
        });
    }

    window.addEventListener('scroll', revealElements);
    revealElements(); // Appel initial

    // ==========================================
    // 20. PERFORMANCE: DEBOUNCE SCROLL
    // ==========================================
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    // Appliquer debounce aux événements scroll coûteux
    window.addEventListener('scroll', debounce(() => {
        // Événements optimisés ici
    }, 10));

    console.log('🚀 HECHAM CONSULTING - Tous les scripts sont chargés !');
});
