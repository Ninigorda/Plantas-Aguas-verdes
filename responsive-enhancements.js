// ===================================
// RESPONSIVE ENHANCEMENTS - VERSIÓN SIMPLE
// Mejoras para el comportamiento responsive SIN conflictos
// ===================================

(function() {
    'use strict';
    
    // Esperar a que todo esté cargado
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
    
    function init() {
        // Pequeño delay para asegurar que script.js se haya cargado
        setTimeout(function() {
            enhanceMobileMenu();
            setupResponsiveModals();
            setupTouchEnhancements();
            enhanceCarouselForTouch();
            enhanceCartForMobile();
            preventIOSZoom();
            setVHVariable();
            detectDeviceType();
            setupSmoothScroll();
            handleOrientationChange();
        }, 100);
    }
    
    // ===================================
    // MENÚ MÓVIL MEJORADO
    // ===================================
    
    function enhanceMobileMenu() {
        const nav = document.querySelector('nav');
        const menuToggle = document.getElementById('menuToggle');
        
        if (!nav || !menuToggle) return;
        
        // Crear overlay si no existe
        let overlay = document.querySelector('.menu-overlay');
        if (!overlay) {
            overlay = document.createElement('div');
            overlay.className = 'menu-overlay';
            document.body.appendChild(overlay);
        }
        
        // Mejorar la función toggleMobileMenu existente
        const originalToggle = window.toggleMobileMenu;
        window.toggleMobileMenu = function() {
            // Llamar a la función original si existe
            if (originalToggle && typeof originalToggle === 'function') {
                originalToggle();
            } else {
                nav.classList.toggle('open');
            }
            
            // Agregar mejoras
            const isOpen = nav.classList.contains('open');
            overlay.classList.toggle('active', isOpen);
            document.body.classList.toggle('menu-open', isOpen);
            document.body.style.overflow = isOpen ? 'hidden' : '';
        };
        
        // Cerrar al hacer click en el overlay
        overlay.addEventListener('click', function() {
            if (nav.classList.contains('open')) {
                window.toggleMobileMenu();
            }
        });
        
        // Cerrar al hacer click en enlaces
        const navLinks = nav.querySelectorAll('a');
        navLinks.forEach(function(link) {
            link.addEventListener('click', function() {
                if (nav.classList.contains('open')) {
                    setTimeout(function() {
                        window.toggleMobileMenu();
                    }, 200);
                }
            });
        });
        
        // Cerrar con ESC
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && nav.classList.contains('open')) {
                window.toggleMobileMenu();
            }
        });
    }
    
    // ===================================
    // MODALES RESPONSIVOS
    // ===================================
    
    function setupResponsiveModals() {
        const loginModal = document.getElementById('loginModal');
        
        if (loginModal) {
            window.addEventListener('resize', function() {
                if (window.innerWidth <= 480) {
                    const cards = loginModal.querySelectorAll('.card');
                    cards.forEach(function(card) {
                        card.style.maxWidth = '95%';
                        card.style.margin = '1rem';
                    });
                }
            });
        }
    }
    
    // ===================================
    // MEJORAS TÁCTILES
    // ===================================
    
    function setupTouchEnhancements() {
        const touchElements = document.querySelectorAll('.btn, .product-card, .cart-item');
        
        touchElements.forEach(function(element) {
            element.addEventListener('touchstart', function() {
                this.style.opacity = '0.8';
            }, { passive: true });
            
            element.addEventListener('touchend', function() {
                var el = this;
                setTimeout(function() {
                    el.style.opacity = '';
                }, 100);
            }, { passive: true });
        });
    }
    
    // ===================================
    // CARRUSEL RESPONSIVE
    // ===================================
    
    function enhanceCarouselForTouch() {
        const carousel = document.querySelector('.carousel');
        
        if (!carousel) return;
        
        let touchStartX = 0;
        let touchEndX = 0;
        
        carousel.addEventListener('touchstart', function(e) {
            touchStartX = e.changedTouches[0].screenX;
        }, { passive: true });
        
        carousel.addEventListener('touchend', function(e) {
            touchEndX = e.changedTouches[0].screenX;
            handleSwipe();
        }, { passive: true });
        
        function handleSwipe() {
            const swipeThreshold = 50;
            const difference = touchStartX - touchEndX;
            
            if (Math.abs(difference) > swipeThreshold) {
                if (difference > 0) {
                    if (typeof nextSlide === 'function') nextSlide();
                } else {
                    if (typeof previousSlide === 'function') previousSlide();
                }
            }
        }
    }
    
    // ===================================
    // CARRITO MÓVIL MEJORADO
    // ===================================
    
    function enhanceCartForMobile() {
        const cartContainer = document.getElementById('cartContainer');
        
        if (!cartContainer) return;
        
        let cartTouchStartX = 0;
        let cartTouchEndX = 0;
        let cartTouchCurrentX = 0;
        
        cartContainer.addEventListener('touchstart', function(e) {
            cartTouchStartX = e.changedTouches[0].screenX;
            cartTouchCurrentX = cartTouchStartX;
        }, { passive: true });
        
        cartContainer.addEventListener('touchmove', function(e) {
            cartTouchCurrentX = e.changedTouches[0].screenX;
            const difference = cartTouchCurrentX - cartTouchStartX;
            
            if (difference > 0 && difference < 200) {
                cartContainer.style.transform = 'translateX(' + difference + 'px)';
            }
        }, { passive: true });
        
        cartContainer.addEventListener('touchend', function() {
            const difference = cartTouchCurrentX - cartTouchStartX;
            const threshold = 100;
            
            if (difference > threshold) {
                if (typeof toggleCart === 'function') {
                    toggleCart();
                }
            }
            
            cartContainer.style.transform = '';
            cartTouchStartX = 0;
            cartTouchEndX = 0;
            cartTouchCurrentX = 0;
        }, { passive: true });
    }
    
    // ===================================
    // PREVENIR ZOOM EN iOS
    // ===================================
    
    function preventIOSZoom() {
        const inputs = document.querySelectorAll('input, select, textarea');
        
        inputs.forEach(function(input) {
            const currentFontSize = window.getComputedStyle(input).fontSize;
            const fontSize = parseFloat(currentFontSize);
            
            if (fontSize < 16 && /iPhone|iPad|iPod/.test(navigator.userAgent)) {
                input.style.fontSize = '16px';
            }
        });
    }
    
    // ===================================
    // VIEWPORT HEIGHT FIX
    // ===================================
    
    function setVHVariable() {
        const vh = window.innerHeight * 0.01;
        document.documentElement.style.setProperty('--vh', vh + 'px');
    }
    
    // Actualizar en resize con throttle
    let resizeTimer;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(setVHVariable, 200);
    });
    
    // ===================================
    // DETECCIÓN DE DISPOSITIVO
    // ===================================
    
    function detectDeviceType() {
        const isMobile = /iPhone|iPad|iPod|Android/i.test(navigator.userAgent);
        const isTablet = /(tablet|ipad|playbook|silk)|(android(?!.*mobi))/i.test(navigator.userAgent);
        
        if (isMobile && !isTablet) {
            document.body.classList.add('mobile-device');
        } else if (isTablet) {
            document.body.classList.add('tablet-device');
        } else {
            document.body.classList.add('desktop-device');
        }
    }
    
    // ===================================
    // SMOOTH SCROLL
    // ===================================
    
    function setupSmoothScroll() {
        document.querySelectorAll('a[href^="#"]').forEach(function(anchor) {
            anchor.addEventListener('click', function (e) {
                const href = this.getAttribute('href');
                if (href !== '#' && href !== '') {
                    const target = document.querySelector(href);
                    if (target) {
                        e.preventDefault();
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                }
            });
        });
    }
    
    // ===================================
    // ORIENTACIÓN
    // ===================================
    
    function handleOrientationChange() {
        window.addEventListener('orientationchange', function() {
            // Cerrar menú móvil
            const nav = document.querySelector('nav');
            if (nav && nav.classList.contains('open')) {
                if (typeof window.toggleMobileMenu === 'function') {
                    window.toggleMobileMenu();
                }
            }
            
            // Cerrar carrito
            const cartContainer = document.getElementById('cartContainer');
            if (cartContainer && cartContainer.classList.contains('open')) {
                if (typeof toggleCart === 'function') {
                    toggleCart();
                }
            }
            
            // Reajustar viewport
            setTimeout(function() {
                setVHVariable();
            }, 200);
        });
    }
    
    // ===================================
    // DEBOUNCE HELPER
    // ===================================
    
    function debounce(func, wait) {
        let timeout;
        return function executedFunction() {
            const args = arguments;
            const context = this;
            const later = function() {
                clearTimeout(timeout);
                func.apply(context, args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }
    
    // Mejorar búsqueda si existe
    const searchInput = document.getElementById('searchInput');
    if (searchInput && typeof filterProducts === 'function') {
        const debouncedFilter = debounce(filterProducts, 300);
        searchInput.removeEventListener('input', filterProducts);
        searchInput.addEventListener('input', debouncedFilter);
    }
    
    console.log('%c✅ Responsive Enhancements Cargado', 'color: #2F8F4A; font-weight: bold;');
    
})();