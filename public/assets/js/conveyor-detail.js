// Initialize page
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Page loaded successfully');

            // Add smooth transitions
            document.body.style.opacity = '0';
            document.body.style.transition = 'opacity 0.5s ease';
            setTimeout(() => {
                document.body.style.opacity = '1';
            }, 100);
        });

        // Image hover effects
        document.querySelectorAll('.image-container').forEach(container => {
            container.addEventListener('mouseenter', function() {
                this.querySelector('img').style.transform = 'scale(1.05)';
            });

            container.addEventListener('mouseleave', function() {
                this.querySelector('img').style.transform = 'scale(1)';
            });
        });

        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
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

        // Add loading animation to buttons
        // document.querySelectorAll('.btn').forEach(btn => {
        //     btn.addEventListener('click', function() {
        //         if (!this.classList.contains('btn-close')) {
        //             const originalText = this.innerHTML;
        //             this.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Loading...';
        //             setTimeout(() => {
        //                 this.innerHTML = originalText;
        //             }, 1000);
        //         }
        //     });
        // });

        // Parallax effect for floating circles
        window.addEventListener('scroll', function() {
            const scrolled = window.pageYOffset;
            const parallax1 = document.querySelector('.floating-circle-1');
            const parallax2 = document.querySelector('.floating-circle-2');

            if (parallax1) {
                const speed1 = scrolled * 0.5;
                parallax1.style.transform = `translateY(${speed1}px)`;
            }

            if (parallax2) {
                const speed2 = scrolled * 0.3;
                parallax2.style.transform = `translateY(-${speed2}px)`;
            }
        });

        // Intersection Observer for animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe all cards for animation
        document.querySelectorAll('.custom-card, .spec-card').forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
            card.style.transition = 'all 0.6s ease';
            observer.observe(card);
        });

        // Add ripple effect to buttons
        document.querySelectorAll('.btn').forEach(button => {
            button.addEventListener('click', function(e) {
                const ripple = document.createElement('span');
                const rect = this.getBoundingClientRect();
                const size = Math.max(rect.width, rect.height);
                const x = e.clientX - rect.left - size / 2;
                const y = e.clientY - rect.top - size / 2;

                ripple.style.width = ripple.style.height = size + 'px';
                ripple.style.left = x + 'px';
                ripple.style.top = y + 'px';
                ripple.classList.add('ripple');

                this.appendChild(ripple);

                setTimeout(() => {
                    ripple.remove();
                }, 600);
            });
        });

        // WhatsApp click tracking
        document.querySelector('.btn-whatsapp').addEventListener('click', function() {
            console.log('WhatsApp button clicked');
            // Add analytics tracking here if needed
        });

        // Modal event handlers
        document.getElementById('quoteModal').addEventListener('shown.bs.modal', function() {
            this.querySelector('input[type="text"]').focus();
        });

        document.getElementById('contactModal').addEventListener('shown.bs.modal', function() {
            console.log('Contact modal opened');
        });

        // Add custom CSS for ripple effect
        const style = document.createElement('style');
        style.textContent = `
            .btn {
                position: relative;
                overflow: hidden;
            }
            .ripple {
                position: absolute;
                border-radius: 50%;
                background: rgba(255, 255, 255, 0.6);
                transform: scale(0);
                animation: ripple 0.6s linear;
                pointer-events: none;
            }
            @keyframes ripple {
                to {
                    transform: scale(4);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(style);

        document.addEventListener("DOMContentLoaded", function () {
    const imageContainers = document.querySelectorAll('.image-container');
    const modalImage = document.getElementById('modalImage');

    imageContainers.forEach(container => {
        container.addEventListener('click', function () {
            modalImage.src = this.dataset.image;
        });
    });
});
