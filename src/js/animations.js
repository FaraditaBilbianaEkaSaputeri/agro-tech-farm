// AgroTech Farm - Animations JavaScript

class AgroTechAnimations {
    constructor() {
        this.initializeAnimations();
    }
    
    initializeAnimations() {
        this.initFloatingElements();
        this.initTypewriterEffect();
        this.initParallaxEffect();
        this.initScrollProgress();
    }
    
    // Floating animation for elements
    initFloatingElements() {
        const floatingElements = document.querySelectorAll('.float-animation');
        
        floatingElements.forEach((element, index) => {
            // Add delay for staggered animation
            element.style.animationDelay = `${index * 0.2}s`;
        });
    }
    
    // Typewriter effect for hero section
    initTypewriterEffect() {
        const typewriterElement = document.querySelector('.typewriter');
        
        if (typewriterElement) {
            const texts = JSON.parse(typewriterElement.dataset.texts || '["Teknologi", "Inovasi", "Masa Depan"]');
            let textIndex = 0;
            let charIndex = 0;
            let isDeleting = false;
            let typingSpeed = 100;
            
            function type() {
                const currentText = texts[textIndex];
                
                if (isDeleting) {
                    typewriterElement.textContent = currentText.substring(0, charIndex - 1);
                    charIndex--;
                    typingSpeed = 50;
                } else {
                    typewriterElement.textContent = currentText.substring(0, charIndex + 1);
                    charIndex++;
                    typingSpeed = 100;
                }
                
                if (!isDeleting && charIndex === currentText.length) {
                    isDeleting = true;
                    typingSpeed = 1000; // Pause at end
                } else if (isDeleting && charIndex === 0) {
                    isDeleting = false;
                    textIndex = (textIndex + 1) % texts.length;
                    typingSpeed = 500; // Pause before next word
                }
                
                setTimeout(type, typingSpeed);
            }
            
            // Start typing effect
            setTimeout(type, 1000);
        }
    }
    
    // Parallax effect for hero section
    initParallaxEffect() {
        const heroSection = document.querySelector('.hero-parallax');
        
        if (heroSection) {
            window.addEventListener('scroll', () => {
                const scrolled = window.pageYOffset;
                const parallaxSpeed = 0.5;
                heroSection.style.transform = `translateY(${scrolled * parallaxSpeed}px)`;
            });
        }
    }
    
    // Scroll progress indicator
    initScrollProgress() {
        const progressBar = document.querySelector('.scroll-progress');
        
        if (progressBar) {
            window.addEventListener('scroll', () => {
                const windowHeight = window.innerHeight;
                const documentHeight = document.documentElement.scrollHeight - windowHeight;
                const scrollTop = window.pageYOffset;
                const progress = (scrollTop / documentHeight) * 100;
                
                progressBar.style.width = `${progress}%`;
            });
        }
    }
    
    // Animate numbers with counting effect
    animateValue(element, start, end, duration) {
        let startTimestamp = null;
        const step = (timestamp) => {
            if (!startTimestamp) startTimestamp = timestamp;
            const progress = Math.min((timestamp - startTimestamp) / duration, 1);
            const value = Math.floor(progress * (end - start) + start);
            element.textContent = value.toLocaleString();
            if (progress < 1) {
                window.requestAnimationFrame(step);
            }
        };
        window.requestAnimationFrame(step);
    }
}

// Initialize animations when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    new AgroTechAnimations();
});