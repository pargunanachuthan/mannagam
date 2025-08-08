// Smooth Transitions JavaScript - Similar to mypandawoods.com

document.addEventListener('DOMContentLoaded', function() {
    

    
    // Intersection Observer for animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                
                // Counter animation
                if (entry.target.classList.contains('counter')) {
                    animateCounter(entry.target);
                }
                
                // Text reveal animation
                if (entry.target.classList.contains('text-reveal')) {
                    animateTextReveal(entry.target);
                }
            }
        });
    }, observerOptions);
    
    // Add animation classes to elements
    function initAnimations() {
        // Add fade-in to main sections
        const sections = document.querySelectorAll('.reson_area, .popular_causes_area, .counter_area, .news__area');
        sections.forEach(section => {
            section.classList.add('fade-in');
            observer.observe(section);
        });
        
        // Add slide animations to cards
        const cards = document.querySelectorAll('.single_cause, .single_reson, .single__blog');
        cards.forEach((card, index) => {
            if (index % 2 === 0) {
                card.classList.add('slide-in-left');
            } else {
                card.classList.add('slide-in-right');
            }
            card.classList.add('hover-lift', 'card-smooth');
            observer.observe(card);
        });
        
        // Add stagger animation to initiative cards
        const initiativeCards = document.querySelectorAll('.popular_causes_area .single_cause');
        initiativeCards.forEach(card => {
            card.classList.add('stagger-item');
            observer.observe(card);
        });
        
        // Add scale animation to images
        const images = document.querySelectorAll('.thumb img, .about_thumb img');
        images.forEach(img => {
            img.classList.add('scale-in', 'parallax-img');
            observer.observe(img);
        });
        
        // Add counter animation to counter elements
        const counters = document.querySelectorAll('.events h3');
        counters.forEach(counter => {
            counter.classList.add('counter');
            observer.observe(counter);
        });
        
        // Add text reveal to headings
        const headings = document.querySelectorAll('.section_title h3');
        headings.forEach(heading => {
            heading.classList.add('text-reveal');
            wrapTextInSpans(heading);
            observer.observe(heading);
        });
        
        // Add button animations
        const buttons = document.querySelectorAll('.boxed-btn, .boxed-btn3, .boxed-btn4, .read_more');
        buttons.forEach(btn => {
            btn.classList.add('btn-animated', 'hover-scale');
        });
        
        // Add progress bar animations
        const progressBars = document.querySelectorAll('.custom_progress_bar');
        progressBars.forEach(bar => {
            bar.classList.add('progress-animated');
            observer.observe(bar);
        });
    }
    
    // Counter animation function
    function animateCounter(element) {
        const target = parseInt(element.textContent);
        const duration = 2000;
        const step = target / (duration / 16);
        let current = 0;
        
        const timer = setInterval(() => {
            current += step;
            if (current >= target) {
                current = target;
                clearInterval(timer);
            }
            element.textContent = Math.floor(current);
        }, 16);
    }
    
    // Text reveal animation
    function wrapTextInSpans(element) {
        const text = element.textContent;
        element.innerHTML = '';
        text.split('').forEach(char => {
            const span = document.createElement('span');
            span.textContent = char === ' ' ? '\u00A0' : char;
            span.style.transitionDelay = Math.random() * 0.5 + 's';
            element.appendChild(span);
        });
    }
    
    function animateTextReveal(element) {
        const spans = element.querySelectorAll('span');
        spans.forEach((span, index) => {
            setTimeout(() => {
                span.style.opacity = '1';
                span.style.transform = 'translateY(0)';
            }, index * 50);
        });
    }
    
    // Navbar scroll effect
    function initNavbarScroll() {
        const navbar = document.querySelector('.header-area .main-header-area');
        if (navbar) {
            navbar.classList.add('navbar-scroll');
            
            window.addEventListener('scroll', () => {
                if (window.scrollY > 100) {
                    navbar.classList.add('scrolled');
                } else {
                    navbar.classList.remove('scrolled');
                }
            });
        }
    }
    
    // Smooth scroll for anchor links
    function initSmoothScroll() {
        const links = document.querySelectorAll('a[href^="#"]');
        links.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    }
    

    
    // Parallax effect for hero section
    function initParallax() {
        const heroSection = document.querySelector('.slider_area');
        if (heroSection) {
            window.addEventListener('scroll', () => {
                const scrolled = window.pageYOffset;
                const rate = scrolled * -0.5;
                heroSection.style.transform = `translateY(${rate}px)`;
            });
        }
    }
    

    
    // Initialize all animations and effects
    initAnimations();
    initNavbarScroll();
    initSmoothScroll();

    initParallax();
    

    
    // Lazy loading for images
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src;
                    img.classList.remove('lazy');
                    imageObserver.unobserve(img);
                }
            });
        });
        
        const lazyImages = document.querySelectorAll('img[data-src]');
        lazyImages.forEach(img => imageObserver.observe(img));
    }
    

});

// Utility function to add stagger delay
function addStaggerDelay(elements, baseDelay = 100) {
    elements.forEach((el, index) => {
        el.style.transitionDelay = (index * baseDelay) + 'ms';
    });
}