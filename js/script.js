/**
 * Portfolio Website - Main JavaScript
 * Semua fungsi UX telah diperbaiki dan dioptimalkan
 */

// Tunggu hingga DOM siap
document.addEventListener('DOMContentLoaded', function() {
    'use strict';
    
    // ==================== INITIALIZATION ====================
    console.log('DOM loaded - Initializing all features...');
    
    // Inisialisasi AOS (Animate On Scroll)
    initAOS();
    
    // Inisialisasi komponen
    initMobileMenu();
    initNavbarScroll();
    initSmoothScroll();
    initFormValidation();
    initLazyLoading();
    initSkillBars();
    initTypingEffect();
    initActiveMenu();
    initFormInputStyles();
    initHashScroll();
    
    // Refresh AOS setelah semua konten dimuat
    window.addEventListener('load', function() {
        setTimeout(function() {
            AOS.refresh();
            console.log('AOS refreshed');
        }, 200);
    });
});

// ==================== AOS INITIALIZATION ====================
function initAOS() {
    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: 800,
            once: true,
            offset: 50,
            easing: 'ease-in-out',
            disable: window.innerWidth < 768,
            startEvent: 'DOMContentLoaded',
            initClassName: 'aos-init',
            animatedClassName: 'aos-animate',
            useClassNames: false,
            throttleDelay: 99,
            debounceDelay: 50
        });
        console.log('AOS initialized');
    } else {
        console.warn('AOS library not loaded');
    }
}

// ==================== MOBILE MENU ====================
function initMobileMenu() {
    const menuBtn = document.getElementById('menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    
    if (!menuBtn || !mobileMenu) {
        console.warn('Mobile menu elements not found');
        return;
    }
    
    console.log('Mobile menu initialized');
    
    // Toggle menu
    menuBtn.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        const isHidden = mobileMenu.classList.contains('hidden');
        const icon = menuBtn.querySelector('i');
        
        if (isHidden) {
            // Open menu
            mobileMenu.classList.remove('hidden');
            mobileMenu.classList.add('show');
            document.body.style.overflow = 'hidden';
            
            if (icon) {
                icon.classList.remove('fa-bars');
                icon.classList.add('fa-times');
            }
        } else {
            // Close menu
            closeMobileMenu(mobileMenu, menuBtn, icon);
        }
    });
    
    // Close when clicking links
    const mobileLinks = mobileMenu.querySelectorAll('a');
    mobileLinks.forEach(link => {
        link.addEventListener('click', function() {
            const icon = menuBtn.querySelector('i');
            closeMobileMenu(mobileMenu, menuBtn, icon);
        });
    });
    
    // Close when clicking outside
    document.addEventListener('click', function(e) {
        if (!menuBtn.contains(e.target) && !mobileMenu.contains(e.target)) {
            const icon = menuBtn.querySelector('i');
            closeMobileMenu(mobileMenu, menuBtn, icon);
        }
    });
    
    // Handle resize
    window.addEventListener('resize', function() {
        if (window.innerWidth >= 768) {
            const icon = menuBtn.querySelector('i');
            closeMobileMenu(mobileMenu, menuBtn, icon);
        }
    });
}

function closeMobileMenu(menu, btn, icon) {
    if (!menu.classList.contains('hidden')) {
        menu.classList.add('hidden');
        menu.classList.remove('show');
        document.body.style.overflow = 'auto';
        
        if (icon) {
            icon.classList.remove('fa-times');
            icon.classList.add('fa-bars');
        }
    }
}

// ==================== NAVBAR SCROLL EFFECT ====================
function initNavbarScroll() {
    const navbar = document.querySelector('nav');
    
    if (!navbar) {
        console.warn('Navbar not found');
        return;
    }
    
    console.log('Navbar scroll effect initialized');
    
    let ticking = false;
    
    function updateNavbar() {
        const scrollY = window.scrollY;
        
        if (scrollY > 50) {
            navbar.classList.add('scrolled', 'bg-opacity-95', 'backdrop-blur-md', 'shadow-lg');
        } else {
            navbar.classList.remove('scrolled', 'bg-opacity-95', 'backdrop-blur-md', 'shadow-lg');
        }
        
        ticking = false;
    }
    
    window.addEventListener('scroll', function() {
        if (!ticking) {
            window.requestAnimationFrame(updateNavbar);
            ticking = true;
        }
    });
    
    // Initial check
    updateNavbar();
}

// ==================== SMOOTH SCROLL ====================
function initSmoothScroll() {
    const links = document.querySelectorAll('a[href^="#"]:not([href="#"])');
    
    if (links.length === 0) {
        console.warn('No anchor links found');
        return;
    }
    
    console.log('Smooth scroll initialized');
    
    links.forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            
            const targetId = this.getAttribute('href');
            const targetElement = document.querySelector(targetId);
            
            if (!targetElement) {
                console.warn(`Target element ${targetId} not found`);
                return;
            }
            
            // Close mobile menu if open
            const mobileMenu = document.getElementById('mobile-menu');
            if (mobileMenu && !mobileMenu.classList.contains('hidden')) {
                const menuBtn = document.getElementById('menu-btn');
                const icon = menuBtn?.querySelector('i');
                closeMobileMenu(mobileMenu, menuBtn, icon);
            }
            
            // Calculate scroll position
            const navbarHeight = 80;
            const targetPosition = targetElement.getBoundingClientRect().top + window.pageYOffset - navbarHeight;
            
            // Smooth scroll
            window.scrollTo({
                top: targetPosition,
                behavior: 'smooth'
            });
            
            // Update URL hash (optional)
            history.pushState(null, null, targetId);
        });
    });
}

// ==================== FORM VALIDATION ====================
function initFormValidation() {
    const contactForm = document.getElementById('contactForm');
    
    if (!contactForm) {
        console.warn('Contact form not found');
        return;
    }
    
    console.log('Form validation initialized');
    
    // Hapus event listener lama
    const newForm = contactForm.cloneNode(true);
    contactForm.parentNode.replaceChild(newForm, contactForm);
    
    // Tambah event listener baru
    newForm.addEventListener('submit', function(e) {
        // Ambil data form
        const name = document.getElementById('name')?.value.trim() || '';
        const email = document.getElementById('email')?.value.trim() || '';
        const message = document.getElementById('message')?.value.trim() || '';
        
        // Reset previous errors
        clearFormErrors(this);
        
        // Validasi
        let isValid = true;
        let errorMessage = '';
        
        // Validasi Name
        if (!name) {
            showFieldError('name', 'Name is required');
            isValid = false;
        } else if (name.length < 2) {
            showFieldError('name', 'Name must be at least 2 characters');
            isValid = false;
        }
        
        // Validasi Email
        if (!email) {
            showFieldError('email', 'Email is required');
            isValid = false;
        } else if (!isValidEmail(email)) {
            showFieldError('email', 'Please enter a valid email address');
            isValid = false;
        }
        
        // Validasi Message
        if (!message) {
            showFieldError('message', 'Message is required');
            isValid = false;
        } else if (message.length < 10) {
            showFieldError('message', 'Message must be at least 10 characters');
            isValid = false;
        }
        
        // Jika tidak valid, cegah submit
        if (!isValid) {
            e.preventDefault();
            
            // Scroll ke form
            const firstError = document.querySelector('.error');
            if (firstError) {
                firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
            
            // Tampilkan notifikasi
            showNotification('Please fix the errors in the form', 'error');
            return false;
        }
        
        // Jika valid, tampilkan loading
        const submitBtn = this.querySelector('button[type="submit"]');
        if (submitBtn) {
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Sending...';
            submitBtn.disabled = true;
        }
        
        // Form akan submit secara normal ke koneksi.php
        return true;
    });
    
    // Real-time validation
    const inputs = newForm.querySelectorAll('input, textarea');
    inputs.forEach(input => {
        input.addEventListener('input', function() {
            if (this.classList.contains('error')) {
                validateField(this);
            }
        });
        
        input.addEventListener('blur', function() {
            validateField(this);
        });
    });
}

// Helper functions untuk form
function showFieldError(fieldId, message) {
    const field = document.getElementById(fieldId);
    if (!field) return;
    
    field.classList.add('error', 'border-red-500');
    field.classList.remove('border-green-500');
    
    // Hapus error message lama jika ada
    const oldError = field.parentNode.querySelector('.error-message');
    if (oldError) oldError.remove();
    
    // Tambah error message baru
    const errorDiv = document.createElement('div');
    errorDiv.className = 'error-message text-red-500 text-sm mt-1';
    errorDiv.innerHTML = `<i class="fas fa-exclamation-circle mr-1"></i>${message}`;
    field.parentNode.appendChild(errorDiv);
}

function clearFormErrors(form) {
    form.querySelectorAll('.error').forEach(el => {
        el.classList.remove('error', 'border-red-500');
    });
    
    form.querySelectorAll('.error-message').forEach(el => {
        el.remove();
    });
}

function validateField(field) {
    const value = field.value.trim();
    let isValid = true;
    
    if (field.id === 'name') {
        isValid = value.length >= 2;
    } else if (field.id === 'email') {
        isValid = isValidEmail(value);
    } else if (field.id === 'message') {
        isValid = value.length >= 10;
    }
    
    if (isValid) {
        field.classList.remove('error', 'border-red-500');
        field.classList.add('border-green-500');
        const errorMsg = field.parentNode.querySelector('.error-message');
        if (errorMsg) errorMsg.remove();
    }
}

function isValidEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

function showNotification(message, type = 'info') {
    // Cek apakah notifikasi sudah ada
    const existing = document.querySelector('.notification');
    if (existing) existing.remove();
    
    // Buat notifikasi
    const notification = document.createElement('div');
    notification.className = `notification fixed top-24 right-4 p-4 rounded-lg shadow-xl z-50 max-w-md transform transition-all duration-300 ${
        type === 'error' ? 'bg-red-500' : 
        type === 'success' ? 'bg-green-500' : 
        'bg-blue-500'
    } text-white`;
    
    notification.innerHTML = `
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <i class="fas ${type === 'error' ? 'fa-exclamation-circle' : 
                                 type === 'success' ? 'fa-check-circle' : 
                                 'fa-info-circle'} mr-3 text-xl"></i>
                <span>${message}</span>
            </div>
            <button class="ml-4 hover:text-gray-200" onclick="this.parentElement.parentElement.remove()">
                <i class="fas fa-times"></i>
            </button>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    // Auto remove
    setTimeout(() => {
        if (notification.parentNode) {
            notification.style.opacity = '0';
            setTimeout(() => notification.remove(), 300);
        }
    }, 5000);
}

// ==================== NOTIFICATION SYSTEM ====================
function showNotification(message, type = 'info') {
    // Remove existing notification
    const existing = document.querySelector('.notification');
    if (existing) {
        existing.remove();
    }
    
    // Create notification
    const notification = document.createElement('div');
    notification.className = `notification fixed top-24 right-4 p-4 rounded-lg shadow-xl z-50 max-w-md transform transition-all duration-300 ${
        type === 'error' ? 'bg-red-500' : 
        type === 'success' ? 'bg-green-500' : 
        'bg-blue-500'
    } text-white`;
    
    notification.innerHTML = `
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <i class="fas ${type === 'error' ? 'fa-exclamation-circle' : 
                                 type === 'success' ? 'fa-check-circle' : 
                                 'fa-info-circle'} mr-3 text-xl"></i>
                <span>${message}</span>
            </div>
            <button class="ml-4 hover:text-gray-200" onclick="this.parentElement.parentElement.remove()">
                <i class="fas fa-times"></i>
            </button>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        if (notification.parentNode) {
            notification.style.opacity = '0';
            setTimeout(() => notification.remove(), 300);
        }
    }, 5000);
}

// ==================== LAZY LOADING ====================
function initLazyLoading() {
    const images = document.querySelectorAll('img[data-src]');
    
    if (images.length === 0) {
        console.log('No lazy images found');
        return;
    }
    
    console.log(`Lazy loading initialized for ${images.length} images`);
    
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    loadImage(img);
                    observer.unobserve(img);
                }
            });
        }, {
            rootMargin: '50px 0px',
            threshold: 0.01
        });
        
        images.forEach(img => imageObserver.observe(img));
    } else {
        // Fallback for older browsers
        images.forEach(img => loadImage(img));
    }
}

function loadImage(img) {
    const src = img.dataset.src;
    if (src) {
        img.src = src;
        img.removeAttribute('data-src');
        img.classList.add('loaded');
        
        // Add fade effect
        img.style.opacity = '0';
        img.style.transition = 'opacity 0.3s';
        
        img.onload = function() {
            this.style.opacity = '1';
        };
    }
}

// ==================== SKILL BARS ====================
function initSkillBars() {
    const skillBars = document.querySelectorAll('.skill-bar');
    
    if (skillBars.length === 0) {
        console.log('No skill bars found');
        return;
    }
    
    console.log('Skill bars animation initialized');
    
    if ('IntersectionObserver' in window) {
        const barObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const bar = entry.target;
                    animateSkillBar(bar);
                    observer.unobserve(bar);
                }
            });
        }, {
            threshold: 0.5,
            rootMargin: '0px'
        });
        
        skillBars.forEach(bar => barObserver.observe(bar));
    } else {
        // Fallback
        skillBars.forEach(bar => animateSkillBar(bar));
    }
}

function animateSkillBar(bar) {
    const width = bar.dataset.width || bar.style.width;
    if (width && !bar.classList.contains('animated')) {
        bar.style.width = '0%';
        bar.classList.add('animated');
        
        // Force reflow
        void bar.offsetWidth;
        
        setTimeout(() => {
            bar.style.width = width;
        }, 100);
    }
}

// ==================== TYPING EFFECT ====================
function initTypingEffect() {
    const heroTitle = document.querySelector('#home h1 .typed-text');
    
    if (!heroTitle || window.innerWidth < 768) {
        return;
    }
    
    console.log('Typing effect initialized');
    
    const words = JSON.parse(heroTitle.dataset.words || '["John Doe"]');
    const typingDelay = 100;
    const erasingDelay = 50;
    const newWordDelay = 2000;
    
    let wordIndex = 0;
    let charIndex = 0;
    let isDeleting = false;
    
    function type() {
        const currentWord = words[wordIndex];
        
        if (isDeleting) {
            heroTitle.textContent = currentWord.substring(0, charIndex - 1);
            charIndex--;
        } else {
            heroTitle.textContent = currentWord.substring(0, charIndex + 1);
            charIndex++;
        }
        
        if (!isDeleting && charIndex === currentWord.length) {
            isDeleting = true;
            setTimeout(type, newWordDelay);
        } else if (isDeleting && charIndex === 0) {
            isDeleting = false;
            wordIndex = (wordIndex + 1) % words.length;
            setTimeout(type, typingDelay);
        } else {
            setTimeout(type, isDeleting ? erasingDelay : typingDelay);
        }
    }
    
    // Start typing after page load
    setTimeout(type, 1000);
}

// ==================== ACTIVE MENU HIGHLIGHT ====================
function initActiveMenu() {
    const sections = document.querySelectorAll('section[id]');
    const navLinks = document.querySelectorAll('nav a[href^="#"]');
    
    if (sections.length === 0 || navLinks.length === 0) {
        console.warn('Sections or nav links not found for active menu');
        return;
    }
    
    console.log('Active menu highlighting initialized');
    
    let ticking = false;
    
    function updateActiveMenu() {
        const scrollPosition = window.scrollY + 100;
        
        sections.forEach(section => {
            const sectionTop = section.offsetTop - 100;
            const sectionBottom = sectionTop + section.offsetHeight;
            const sectionId = section.getAttribute('id');
            
            if (scrollPosition >= sectionTop && scrollPosition < sectionBottom) {
                navLinks.forEach(link => {
                    link.classList.remove('active', 'text-yellow-500', 'font-bold');
                    if (link.getAttribute('href') === `#${sectionId}`) {
                        link.classList.add('active', 'text-yellow-500', 'font-bold');
                    }
                });
            }
        });
        
        ticking = false;
    }
    
    window.addEventListener('scroll', function() {
        if (!ticking) {
            window.requestAnimationFrame(updateActiveMenu);
            ticking = true;
        }
    });
    
    // Initial update
    updateActiveMenu();
}

// ==================== FORM INPUT STYLES ====================
function initFormInputStyles() {
    const inputs = document.querySelectorAll('input, textarea');
    
    inputs.forEach(input => {
        // Add focus effects
        input.addEventListener('focus', function() {
            this.parentNode.classList.add('focused');
        });
        
        input.addEventListener('blur', function() {
            this.parentNode.classList.remove('focused');
        });
    });
}

// ==================== HASH SCROLL ====================
function initHashScroll() {
    if (window.location.hash) {
        const targetId = window.location.hash;
        const target = document.querySelector(targetId);
        
        if (target) {
            setTimeout(() => {
                const navbarHeight = 80;
                const targetPosition = target.getBoundingClientRect().top + window.pageYOffset - navbarHeight;
                
                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth'
                });
            }, 300);
        }
    }
}

// ==================== EXPOSE FUNCTIONS GLOBALLY ====================
window.showNotification = showNotification;
// ==================== PROJECT DETAILS MODAL ====================
function showProjectDetails(projectId) {
    // Fetch project details via AJAX
    fetch(`get-project.php?id=${projectId}`)
        .then(response => response.json())
        .then(project => {
            // Create modal
            const modal = document.createElement('div');
            modal.className = 'fixed inset-0 bg-black bg-opacity-75 flex items-center justify-center z-50 p-4';
            modal.innerHTML = `
                <div class="bg-white rounded-lg max-w-2xl w-full max-h-[90vh] overflow-y-auto">
                    <div class="relative">
                        <img src="${project.image_url}" alt="${project.title}" class="w-full h-64 object-cover">
                        <button onclick="this.closest('.fixed').remove()" class="absolute top-4 right-4 bg-black bg-opacity-50 text-white w-10 h-10 rounded-full hover:bg-opacity-75 transition">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="p-6">
                        <h3 class="text-2xl font-bold mb-4">${project.title}</h3>
                        <p class="text-gray-600 mb-6">${project.description}</p>
                        <div class="flex gap-4">
                            <a href="${project.link}" target="_blank" class="flex-1 bg-yellow-500 text-black px-4 py-2 rounded hover:bg-yellow-400 transition text-center">
                                <i class="fas fa-external-link-alt mr-2"></i>Visit Project
                            </a>
                            <button onclick="this.closest('.fixed').remove()" class="flex-1 border-2 border-gray-300 px-4 py-2 rounded hover:bg-gray-100 transition">
                                Close
                            </button>
                        </div>
                    </div>
                </div>
            `;
            
            document.body.appendChild(modal);
            
            // Prevent body scroll
            document.body.style.overflow = 'hidden';
            
            // Close on click outside
            modal.addEventListener('click', function(e) {
                if (e.target === this) {
                    this.remove();
                    document.body.style.overflow = 'auto';
                }
            });
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Failed to load project details', 'error');
        });
}

// Export function to global
window.showProjectDetails = showProjectDetails;