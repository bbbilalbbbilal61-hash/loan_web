/**
 * Hero Slider JavaScript - Auto Slide with Controls
 */

class HeroSlider {
    constructor(container) {
        this.container = container;
        this.slides = container.querySelectorAll('.hero-slide');
        this.dots = container.querySelectorAll('.hero-slider-dot');
        this.prevBtn = container.querySelector('.hero-slider-arrow.prev');
        this.nextBtn = container.querySelector('.hero-slider-arrow.next');

        this.currentSlide = 0;
        this.totalSlides = this.slides.length;
        this.autoSlideInterval = null;
        this.autoSlideDelay = 5000; // 5 seconds

        this.init();
    }

    init() {
        if (this.totalSlides === 0) return;

        // Show first slide
        this.showSlide(0);

        // Set up event listeners
        this.setupEventListeners();

        // Start auto slide
        this.startAutoSlide();

        // Pause on hover
        this.setupHoverPause();
    }

    setupEventListeners() {
        // Next button
        if (this.nextBtn) {
            this.nextBtn.addEventListener('click', () => {
                this.nextSlide();
                this.resetAutoSlide();
            });
        }

        // Previous button
        if (this.prevBtn) {
            this.prevBtn.addEventListener('click', () => {
                this.prevSlide();
                this.resetAutoSlide();
            });
        }

        // Dots
        this.dots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                this.goToSlide(index);
                this.resetAutoSlide();
            });
        });

        // Keyboard navigation
        document.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowLeft') {
                this.prevSlide();
                this.resetAutoSlide();
            } else if (e.key === 'ArrowRight') {
                this.nextSlide();
                this.resetAutoSlide();
            }
        });

        // Touch swipe support
        this.setupTouchSwipe();
    }

    setupTouchSwipe() {
        let touchStartX = 0;
        let touchEndX = 0;

        this.container.addEventListener('touchstart', (e) => {
            touchStartX = e.changedTouches[0].screenX;
        });

        this.container.addEventListener('touchend', (e) => {
            touchEndX = e.changedTouches[0].screenX;
            this.handleSwipe(touchStartX, touchEndX);
        });
    }

    handleSwipe(startX, endX) {
        const swipeThreshold = 50;
        const diff = startX - endX;

        if (Math.abs(diff) > swipeThreshold) {
            if (diff > 0) {
                // Swipe left - next slide
                this.nextSlide();
            } else {
                // Swipe right - previous slide
                this.prevSlide();
            }
            this.resetAutoSlide();
        }
    }

    setupHoverPause() {
        this.container.addEventListener('mouseenter', () => {
            this.stopAutoSlide();
        });

        this.container.addEventListener('mouseleave', () => {
            this.startAutoSlide();
        });
    }

    showSlide(index) {
        // Remove active class from all slides
        this.slides.forEach(slide => {
            slide.classList.remove('active');
        });

        // Remove active class from all dots
        this.dots.forEach(dot => {
            dot.classList.remove('active');
        });

        // Add active class to current slide
        if (this.slides[index]) {
            this.slides[index].classList.add('active');
        }

        // Add active class to current dot
        if (this.dots[index]) {
            this.dots[index].classList.add('active');
        }

        this.currentSlide = index;
    }

    nextSlide() {
        let next = this.currentSlide + 1;
        if (next >= this.totalSlides) {
            next = 0;
        }
        this.showSlide(next);
    }

    prevSlide() {
        let prev = this.currentSlide - 1;
        if (prev < 0) {
            prev = this.totalSlides - 1;
        }
        this.showSlide(prev);
    }

    goToSlide(index) {
        if (index >= 0 && index < this.totalSlides) {
            this.showSlide(index);
        }
    }

    startAutoSlide() {
        this.stopAutoSlide(); // Clear any existing interval
        this.autoSlideInterval = setInterval(() => {
            this.nextSlide();
        }, this.autoSlideDelay);
    }

    stopAutoSlide() {
        if (this.autoSlideInterval) {
            clearInterval(this.autoSlideInterval);
            this.autoSlideInterval = null;
        }
    }

    resetAutoSlide() {
        this.stopAutoSlide();
        this.startAutoSlide();
    }
}

// Initialize slider when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    const sliderContainer = document.querySelector('.hero-slider');
    if (sliderContainer) {
        new HeroSlider(sliderContainer);
        console.log('Hero slider initialized');
    }
});

// Pause slider when page is not visible
document.addEventListener('visibilitychange', function() {
    const sliderContainer = document.querySelector('.hero-slider');
    if (sliderContainer && sliderContainer.heroSlider) {
        if (document.hidden) {
            sliderContainer.heroSlider.stopAutoSlide();
        } else {
            sliderContainer.heroSlider.startAutoSlide();
        }
    }
});
