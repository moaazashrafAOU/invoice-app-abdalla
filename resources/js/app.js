import './bootstrap';
import Alpine from 'alpinejs';

// Chart.js for advanced charts
import Chart from 'chart.js/auto';

// Advanced Animation Libraries
import AOS from 'aos';
import 'aos/dist/aos.css';

import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

// Interactive Libraries
import Typed from 'typed.js';
import { CountUp } from 'countup.js';

// Swiper for carousels
import Swiper from 'swiper';
import { Navigation, Pagination, Autoplay, EffectFade } from 'swiper/modules';
import 'swiper/css';
import 'swiper/css/navigation';
import 'swiper/css/pagination';
import 'swiper/css/effect-fade';

// Register GSAP plugins
gsap.registerPlugin(ScrollTrigger);

// Initialize Alpine.js
window.Alpine = Alpine;
Alpine.start();

// Make libraries globally available
window.Chart = Chart;
window.AOS = AOS;
window.gsap = gsap;
window.Typed = Typed;
window.CountUp = CountUp;
window.Swiper = Swiper;

// Initialize AOS (Animate On Scroll)
document.addEventListener('DOMContentLoaded', function() {
    AOS.init({
        duration: 800,
        easing: 'ease-in-out',
        once: true,
        mirror: false,
        offset: 100,
    });
    
    // Initialize advanced interactions
    initAdvancedFeatures();
    initCounters();
    initTypedText();
    initSmoothScrolling();
    initParallaxEffects();
    initCardAnimations();
    initFormEnhancements();
    initTooltips();
    initModals();
    initDropdowns();
});

// Advanced Features Initialization
function initAdvancedFeatures() {
    // Floating Action Button Animation
    const fab = document.querySelector('.fab');
    if (fab) {
        fab.addEventListener('mouseenter', () => {
            gsap.to(fab, { scale: 1.1, duration: 0.3, ease: 'power2.out' });
        });
        
        fab.addEventListener('mouseleave', () => {
            gsap.to(fab, { scale: 1, duration: 0.3, ease: 'power2.out' });
        });
    }
    
    // Loading Animation
    const loadingElements = document.querySelectorAll('.loading');
    loadingElements.forEach(element => {
        gsap.from(element, {
            opacity: 0,
            y: 50,
            duration: 0.8,
            ease: 'power3.out',
            delay: Math.random() * 0.5
        });
    });
}

// Counter Animation
function initCounters() {
    const counters = document.querySelectorAll('[data-counter]');
    
    counters.forEach(counter => {
        const target = parseInt(counter.getAttribute('data-counter'));
        const duration = parseInt(counter.getAttribute('data-duration')) || 2;
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const countUp = new CountUp(counter, target, {
                        duration: duration,
                        useEasing: true,
                        useGrouping: true,
                        separator: ',',
                        decimal: '.',
                    });
                    
                    if (!countUp.error) {
                        countUp.start();
                    }
                    
                    observer.unobserve(counter);
                }
            });
        });
        
        observer.observe(counter);
    });
}

// Typed Text Animation
function initTypedText() {
    const typedElements = document.querySelectorAll('[data-typed]');
    
    typedElements.forEach(element => {
        const strings = element.getAttribute('data-typed').split('|');
        
        new Typed(element, {
            strings: strings,
            typeSpeed: 50,
            backSpeed: 30,
            backDelay: 2000,
            loop: true,
            showCursor: true,
            cursorChar: '|',
        });
    });
}

// Smooth Scrolling
function initSmoothScrolling() {
    const smoothLinks = document.querySelectorAll('a[href^="#"]');
    
    smoothLinks.forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            const target = document.querySelector(link.getAttribute('href'));
            
            if (target) {
                gsap.to(window, {
                    duration: 1,
                    scrollTo: target,
                    ease: 'power2.inOut'
                });
            }
        });
    });
}

// Parallax Effects
function initParallaxEffects() {
    const parallaxElements = document.querySelectorAll('[data-parallax]');
    
    parallaxElements.forEach(element => {
        const speed = element.getAttribute('data-parallax') || 0.5;
        
        gsap.to(element, {
            yPercent: -50 * speed,
            ease: 'none',
            scrollTrigger: {
                trigger: element,
                start: 'top bottom',
                end: 'bottom top',
                scrub: true
            }
        });
    });
}

// Card Animations
function initCardAnimations() {
    const cards = document.querySelectorAll('.card-hover');
    
    cards.forEach(card => {
        card.addEventListener('mouseenter', () => {
            gsap.to(card, {
                y: -10,
                scale: 1.02,
                duration: 0.3,
                ease: 'power2.out'
            });
        });
        
        card.addEventListener('mouseleave', () => {
            gsap.to(card, {
                y: 0,
                scale: 1,
                duration: 0.3,
                ease: 'power2.out'
            });
        });
    });
}

// Form Enhancements
function initFormEnhancements() {
    const formInputs = document.querySelectorAll('.form-input');
    
    formInputs.forEach(input => {
        // Floating label effect
        input.addEventListener('focus', () => {
            const label = input.previousElementSibling;
            if (label && label.classList.contains('form-label')) {
                gsap.to(label, {
                    scale: 0.85,
                    y: -10,
                    duration: 0.2,
                    ease: 'power2.out'
                });
            }
        });
        
        input.addEventListener('blur', () => {
            if (!input.value) {
                const label = input.previousElementSibling;
                if (label && label.classList.contains('form-label')) {
                    gsap.to(label, {
                        scale: 1,
                        y: 0,
                        duration: 0.2,
                        ease: 'power2.out'
                    });
                }
            }
        });
        
        // Input validation animation
        input.addEventListener('invalid', () => {
            gsap.to(input, {
                x: [-10, 10, -10, 10, 0],
                duration: 0.4,
                ease: 'power2.out'
            });
        });
    });
}

// Tooltips
function initTooltips() {
    const tooltipElements = document.querySelectorAll('[data-tooltip]');
    
    tooltipElements.forEach(element => {
        let tooltip;
        
        element.addEventListener('mouseenter', () => {
            const text = element.getAttribute('data-tooltip');
            tooltip = document.createElement('div');
            tooltip.className = 'absolute z-50 px-3 py-2 text-sm text-white bg-neutral-900 rounded-lg shadow-lg pointer-events-none';
            tooltip.textContent = text;
            
            document.body.appendChild(tooltip);
            
            const rect = element.getBoundingClientRect();
            tooltip.style.left = rect.left + (rect.width / 2) - (tooltip.offsetWidth / 2) + 'px';
            tooltip.style.top = rect.top - tooltip.offsetHeight - 10 + 'px';
            
            gsap.from(tooltip, {
                opacity: 0,
                y: 10,
                duration: 0.2,
                ease: 'power2.out'
            });
        });
        
        element.addEventListener('mouseleave', () => {
            if (tooltip) {
                gsap.to(tooltip, {
                    opacity: 0,
                    y: 10,
                    duration: 0.2,
                    ease: 'power2.out',
                    onComplete: () => {
                        tooltip.remove();
                    }
                });
            }
        });
    });
}

// Modal System
function initModals() {
    const modalTriggers = document.querySelectorAll('[data-modal]');
    const modals = document.querySelectorAll('.modal-overlay');
    
    modalTriggers.forEach(trigger => {
        trigger.addEventListener('click', (e) => {
            e.preventDefault();
            const modalId = trigger.getAttribute('data-modal');
            const modal = document.getElementById(modalId);
            
            if (modal) {
                modal.classList.remove('hidden');
                gsap.from(modal.querySelector('.modal'), {
                    scale: 0.8,
                    opacity: 0,
                    duration: 0.3,
                    ease: 'power2.out'
                });
            }
        });
    });
    
    modals.forEach(modal => {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                gsap.to(modal.querySelector('.modal'), {
                    scale: 0.8,
                    opacity: 0,
                    duration: 0.3,
                    ease: 'power2.out',
                    onComplete: () => {
                        modal.classList.add('hidden');
                    }
                });
            }
        });
    });
}

// Dropdown System
function initDropdowns() {
    const dropdownTriggers = document.querySelectorAll('[data-dropdown]');
    
    dropdownTriggers.forEach(trigger => {
        const dropdown = trigger.nextElementSibling;
        
        if (dropdown && dropdown.classList.contains('dropdown')) {
            trigger.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                
                // Close other dropdowns
                document.querySelectorAll('.dropdown').forEach(d => {
                    if (d !== dropdown) {
                        d.classList.add('hidden');
                    }
                });
                
                // Toggle current dropdown
                if (dropdown.classList.contains('hidden')) {
                    dropdown.classList.remove('hidden');
                    gsap.from(dropdown, {
                        opacity: 0,
                        y: -10,
                        duration: 0.2,
                        ease: 'power2.out'
                    });
                } else {
                    gsap.to(dropdown, {
                        opacity: 0,
                        y: -10,
                        duration: 0.2,
                        ease: 'power2.out',
                        onComplete: () => {
                            dropdown.classList.add('hidden');
                        }
                    });
                }
            });
        }
    });
    
    // Close dropdowns when clicking outside
    document.addEventListener('click', () => {
        document.querySelectorAll('.dropdown').forEach(dropdown => {
            if (!dropdown.classList.contains('hidden')) {
                gsap.to(dropdown, {
                    opacity: 0,
                    y: -10,
                    duration: 0.2,
                    ease: 'power2.out',
                    onComplete: () => {
                        dropdown.classList.add('hidden');
                    }
                });
            }
        });
    });
}

// Page Transition Effects
function initPageTransitions() {
    const links = document.querySelectorAll('a:not([target="_blank"]):not([href^="#"]):not([href^="mailto:"]):not([href^="tel:"])');
    
    links.forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            const href = link.getAttribute('href');
            
            gsap.to('body', {
                opacity: 0,
                duration: 0.3,
                ease: 'power2.out',
                onComplete: () => {
                    window.location.href = href;
                }
            });
        });
    });
}

// Initialize Swiper Carousels
function initSwipers() {
    const swiperElements = document.querySelectorAll('.swiper');
    
    swiperElements.forEach(element => {
        new Swiper(element, {
            modules: [Navigation, Pagination, Autoplay, EffectFade],
            slidesPerView: 1,
            spaceBetween: 30,
            loop: true,
            autoplay: {
                delay: 5000,
                disableOnInteraction: false,
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            breakpoints: {
                640: {
                    slidesPerView: 2,
                },
                768: {
                    slidesPerView: 3,
                },
                1024: {
                    slidesPerView: 4,
                },
            },
        });
    });
}

// Performance Optimization
function optimizePerformance() {
    // Lazy loading for images
    const images = document.querySelectorAll('img[data-src]');
    const imageObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.getAttribute('data-src');
                img.removeAttribute('data-src');
                imageObserver.unobserve(img);
            }
        });
    });
    
    images.forEach(img => imageObserver.observe(img));
    
    // Preload critical resources
    const criticalResources = [
        '/css/app.css',
        '/js/app.js'
    ];
    
    criticalResources.forEach(resource => {
        const link = document.createElement('link');
        link.rel = 'preload';
        link.href = resource;
        link.as = resource.endsWith('.css') ? 'style' : 'script';
        document.head.appendChild(link);
    });
}

// Initialize all features when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    initSwipers();
    initPageTransitions();
    optimizePerformance();
});

// Export for global use
export {
    initAdvancedFeatures,
    initCounters,
    initTypedText,
    initSmoothScrolling,
    initParallaxEffects,
    initCardAnimations,
    initFormEnhancements,
    initTooltips,
    initModals,
    initDropdowns,
    initSwipers,
    optimizePerformance
};

