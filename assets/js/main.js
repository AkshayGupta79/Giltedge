/**
 * GILT EDGE ARCHITECTS — LUXURY ARCHITECTURE & INTERIOR DESIGN
 * Interactive Vanilla JavaScript
 */

document.addEventListener('DOMContentLoaded', () => {
    initStickyHeader();
    initServicesDropdown();
    initScrollReveal();
    initServiceDetailModal();
    initTestimonialSlider();
    initFloatingActionButton();
    initGalleryFilters();
    initProjectDetailModal();
    initTOCScrollSpy();
    initFooterClock();
    initFooterAmbientSpotlight();
    initMagneticSocialIcons();
    initCopyTriggers();
    initCustomCursor();
    initHeroVideo();
    initHeroParallax();
    initHeroVideoControls();
    initHomeGalleryFilters();
});

/**
 * Sticky Header Shrink & Glass Blur on Scroll
 */
function initStickyHeader() {
    const header = document.getElementById('siteHeader');
    if (!header) return;

    const handleScroll = () => {
        if (window.scrollY > 50) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
    };

    window.addEventListener('scroll', handleScroll, { passive: true });
    handleScroll();
}

/**
 * Services Header Dropdown Toggle (Hover & Click Support)
 */
function initServicesDropdown() {
    const dropdownContainer = document.querySelector('.nav-item-dropdown');
    const trigger = document.getElementById('servicesDropdownTrigger');
    const menu = document.querySelector('.nav-dropdown-menu');

    if (!dropdownContainer || !trigger || !menu) return;

    // Toggle dropdown on click
    trigger.addEventListener('click', (e) => {
        e.preventDefault();
        e.stopPropagation();
        menu.classList.toggle('show');
        dropdownContainer.classList.toggle('show');
        const isOpen = menu.classList.contains('show');
        trigger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });

    // Close dropdown when clicking outside
    document.addEventListener('click', (e) => {
        if (!dropdownContainer.contains(e.target)) {
            menu.classList.remove('show');
            dropdownContainer.classList.remove('show');
            trigger.setAttribute('aria-expanded', 'false');
        }
    });

    // Close when ESC key is pressed
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            menu.classList.remove('show');
            dropdownContainer.classList.remove('show');
            trigger.setAttribute('aria-expanded', 'false');
        }
    });
}

/**
 * Scroll Reveal Animations using IntersectionObserver
 */
function initScrollReveal() {
    const revealElements = document.querySelectorAll('.reveal-on-scroll');
    if (!revealElements.length) return;

    const observerOptions = {
        root: null,
        rootMargin: '0px 0px -60px 0px',
        threshold: 0.12
    };

    const observer = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('revealed');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    revealElements.forEach(element => observer.observe(element));
}

/**
 * Service Quick-View Architectural Modal (Pop-up Interface)
 */
function initServiceDetailModal() {
    const modalElement = document.getElementById('serviceDetailModal');
    if (!modalElement) return;

    modalElement.addEventListener('show.bs.modal', (event) => {
        let trigger = event.relatedTarget;
        if (!trigger) return;
        if (!trigger.hasAttribute('data-service-title') && trigger.closest) {
            trigger = trigger.closest('[data-service-title]') || trigger;
        }

        const number = trigger.getAttribute('data-service-number') || '01';
        const title = trigger.getAttribute('data-service-title') || '';
        const category = trigger.getAttribute('data-service-category') || 'PRACTICE DISCIPLINE';
        const desc = trigger.getAttribute('data-service-desc') || '';
        const icon = trigger.getAttribute('data-service-icon') || 'fa-compass-drafting';
        const link = trigger.getAttribute('data-service-link') || 'architecture';

        const modalNumber = document.getElementById('serviceModalNumber');
        const modalTitle = document.getElementById('serviceModalTitle');
        const modalCategory = document.getElementById('serviceModalCategory');
        const modalDesc = document.getElementById('serviceModalDesc');
        const modalIcon = document.getElementById('serviceModalIcon');
        const modalLink = document.getElementById('serviceModalLink');

        if (modalNumber) modalNumber.textContent = number;
        if (modalTitle) modalTitle.textContent = title;
        if (modalCategory) modalCategory.textContent = category;
        if (modalDesc) modalDesc.textContent = desc;
        if (modalIcon) modalIcon.className = 'fa-solid ' + icon;
        if (modalLink) {
            modalLink.setAttribute('href', link);
            modalLink.innerHTML = (link === 'interior-design' ? 'EXPLORE INTERIOR PORTFOLIO' : 'EXPLORE ARCHITECTURE PORTFOLIO') + ' <i class="fa-solid fa-arrow-right btn-icon-arrow ms-2"></i>';
        }
    });
}

/**
 * Testimonial Slider Controls
 */
function initTestimonialSlider() {
    const cards = document.querySelectorAll('.testimonial-card-item');
    const prevBtn = document.getElementById('testimonialPrev');
    const nextBtn = document.getElementById('testimonialNext');
    const counterDisplay = document.getElementById('testimonialCounter');

    if (!cards.length || !prevBtn || !nextBtn) return;

    let currentIndex = 0;
    const total = cards.length;

    const updateSlider = (index) => {
        cards.forEach((card, i) => {
            if (i === index) {
                card.style.display = 'block';
                card.style.opacity = '0';
                card.style.transform = 'translateY(10px)';
                setTimeout(() => {
                    card.style.transition = 'all 0.4s cubic-bezier(0.16, 1, 0.3, 1)';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, 20);
            } else {
                card.style.display = 'none';
            }
        });

        if (counterDisplay) {
            counterDisplay.textContent = `0${index + 1} / 0${total}`;
        }
    };

    prevBtn.addEventListener('click', () => {
        currentIndex = (currentIndex - 1 + total) % total;
        updateSlider(currentIndex);
    });

    nextBtn.addEventListener('click', () => {
        currentIndex = (currentIndex + 1) % total;
        updateSlider(currentIndex);
    });

    // Initialize first slide
    updateSlider(0);
}

/**
 * Floating Action Button (FAB) Click and Smooth Scroll
 */
function initFloatingActionButton() {
    const fab = document.getElementById('floatingActionBtn');
    if (!fab) return;

    fab.addEventListener('click', (e) => {
        if (fab.getAttribute('href') === '#top') {
            e.preventDefault();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    });
}

/**
 * Multi-Faceted Gallery Filters (Search Name/Type, Category, Service, Product)
 */
function initGalleryFilters() {
    const searchInput = document.getElementById('gallerySearchInput');
    const serviceFilter = document.getElementById('galleryServiceFilter');
    const productFilter = document.getElementById('galleryProductFilter');
    const categoryPills = document.querySelectorAll('#galleryCategoryPills .btn-category-pill');
    const resetButton = document.getElementById('resetGalleryFilters');
    const clearEmptyBtn = document.getElementById('clearEmptyFilters');
    const galleryItems = document.querySelectorAll('.gallery-item');
    const counterDisplay = document.getElementById('visibleProjectsCount');
    const emptyState = document.getElementById('galleryEmptyState');

    if (!galleryItems.length) return;

    let selectedCategory = 'all';

    const filterGallery = () => {
        const query = searchInput ? searchInput.value.trim().toLowerCase() : '';
        const serviceVal = serviceFilter ? serviceFilter.value : 'all';
        const productVal = productFilter ? productFilter.value : 'all';

        let visibleCount = 0;

        galleryItems.forEach(item => {
            const title = (item.getAttribute('data-title') || '').toLowerCase();
            const category = item.getAttribute('data-category') || '';
            const service = item.getAttribute('data-service') || '';
            const product = item.getAttribute('data-product') || '';

            // Match conditions
            const matchesSearch = !query || title.includes(query) || category.toLowerCase().includes(query) || service.toLowerCase().includes(query) || product.toLowerCase().includes(query);
            const matchesCategory = (selectedCategory === 'all') || (category.toLowerCase().includes(selectedCategory.toLowerCase()));
            const matchesService = (serviceVal === 'all') || (service === serviceVal);
            const matchesProduct = (productVal === 'all') || (product === productVal);

            if (matchesSearch && matchesCategory && matchesService && matchesProduct) {
                item.style.display = 'block';
                item.classList.remove('d-none');
                visibleCount++;
            } else {
                item.style.display = 'none';
                item.classList.add('d-none');
            }
        });

        if (counterDisplay) counterDisplay.textContent = visibleCount;

        if (emptyState) {
            if (visibleCount === 0) {
                emptyState.classList.remove('d-none');
            } else {
                emptyState.classList.add('d-none');
            }
        }
    };

    // Event Listeners for Filters
    if (searchInput) searchInput.addEventListener('input', filterGallery);
    if (serviceFilter) serviceFilter.addEventListener('change', filterGallery);
    if (productFilter) productFilter.addEventListener('change', filterGallery);

    categoryPills.forEach(pill => {
        pill.addEventListener('click', () => {
            categoryPills.forEach(p => p.classList.remove('active'));
            pill.classList.add('active');
            selectedCategory = pill.getAttribute('data-category') || 'all';
            filterGallery();
        });
    });

    const resetAll = () => {
        if (searchInput) searchInput.value = '';
        if (serviceFilter) serviceFilter.value = 'all';
        if (productFilter) productFilter.value = 'all';
        selectedCategory = 'all';
        categoryPills.forEach(p => {
            if (p.getAttribute('data-category') === 'all') p.classList.add('active');
            else p.classList.remove('active');
        });
        filterGallery();
    };

    if (resetButton) resetButton.addEventListener('click', resetAll);
    if (clearEmptyBtn) clearEmptyBtn.addEventListener('click', resetAll);
}

/**
 * Project Quick View Modal Data Handler
 */
function initProjectDetailModal() {
    const modalElement = document.getElementById('projectDetailModal');
    if (!modalElement) return;

    modalElement.addEventListener('show.bs.modal', (event) => {
        let triggerCard = event.relatedTarget;
        if (!triggerCard) return;
        if (!triggerCard.hasAttribute('data-project-title') && triggerCard.closest) {
            triggerCard = triggerCard.closest('[data-project-title]') || triggerCard;
        }

        const number = triggerCard.getAttribute('data-project-number') || '01';
        const title = triggerCard.getAttribute('data-project-title') || '';
        const category = triggerCard.getAttribute('data-project-category') || '';
        const service = triggerCard.getAttribute('data-project-service') || 'Architecture';
        const product = triggerCard.getAttribute('data-project-product') || 'Bespoke';
        const location = triggerCard.getAttribute('data-project-location') || '';
        const year = triggerCard.getAttribute('data-project-year') || '2025';
        const area = triggerCard.getAttribute('data-project-area') || '';
        const image = triggerCard.getAttribute('data-project-image') || '';
        const alt = triggerCard.getAttribute('data-project-alt') || (title ? (title + ' — ' + category + ' | Gilt Edge Architects') : 'Project Details');
        const desc = triggerCard.getAttribute('data-project-desc') || '';

        const modalNumber = document.getElementById('modalProjectNumber');
        const modalNumberMobile = document.getElementById('modalProjectNumberMobile');
        const modalTitle = document.getElementById('modalProjectTitle');
        const modalCategory = document.getElementById('modalProjectCategory');
        const modalProduct = document.getElementById('modalProjectProduct');
        const modalLocation = document.getElementById('modalProjectLocation');
        const modalYear = document.getElementById('modalProjectYear');
        const modalService = document.getElementById('modalProjectService');
        const modalArea = document.getElementById('modalProjectArea');
        const modalImage = document.getElementById('modalProjectImage');
        const modalDesc = document.getElementById('modalProjectDesc');

        if (modalNumber) modalNumber.textContent = number;
        if (modalNumberMobile) modalNumberMobile.textContent = number;
        if (modalTitle) modalTitle.textContent = title;
        if (modalCategory) modalCategory.textContent = category;
        if (modalProduct) modalProduct.textContent = product;
        if (modalLocation) modalLocation.textContent = location;
        if (modalYear) modalYear.textContent = year;
        if (modalService) modalService.textContent = service;
        if (modalArea) modalArea.textContent = area || 'Bespoke Scale';
        if (modalImage) {
            modalImage.src = image;
            modalImage.alt = alt;
        }
        if (modalDesc) modalDesc.textContent = desc;
    });
}

/**
 * Active Section Highlighting for Table of Clauses (TOC) Navigation
 */
function initTOCScrollSpy() {
    const tocLinks = document.querySelectorAll('.toc-link');
    if (!tocLinks.length) return;

    const sections = [];
    tocLinks.forEach(link => {
        const targetId = link.getAttribute('href');
        if (targetId && targetId.startsWith('#')) {
            const section = document.querySelector(targetId);
            if (section) {
                sections.push({ link, section });
            }
        }
    });

    if (!sections.length) return;

    const handleSpy = () => {
        const scrollPos = window.scrollY + 160;

        let activeFound = false;
        for (let i = sections.length - 1; i >= 0; i--) {
            const { link, section } = sections[i];
            if (section.offsetTop <= scrollPos) {
                tocLinks.forEach(l => l.classList.remove('active'));
                link.classList.add('active');
                activeFound = true;
                break;
            }
        }
        if (!activeFound && sections.length > 0) {
            tocLinks.forEach(l => l.classList.remove('active'));
            sections[0].link.classList.add('active');
        }
    };

    window.addEventListener('scroll', handleSpy, { passive: true });
    handleSpy();
}

/**
 * Realtime Studio Clock for Footer (Jaipur HQ Time IST / UTC+5:30)
 */
function initFooterClock() {
    const clockFooter = document.getElementById('footerStudioClock');
    const clockHeader = document.getElementById('headerStudioClock');
    if (!clockFooter && !clockHeader) return;

    const updateClock = () => {
        const now = new Date();
        const options = {
            timeZone: 'Asia/Kolkata',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: false
        };
        const timeString = new Intl.DateTimeFormat('en-US', options).format(now);
        const formatted = `JAIPUR, IN — ${timeString} IST`;
        if (clockFooter) clockFooter.textContent = formatted;
        if (clockHeader) clockHeader.textContent = formatted;
    };

    updateClock();
    setInterval(updateClock, 1000);
}

/**
 * Footer Ambient Mouse Cursor Spotlight Glow Effect
 */
function initFooterAmbientSpotlight() {
    const footer = document.getElementById('footer');
    const glow = document.getElementById('footerAmbientGlow');
    if (!footer || !glow) return;

    footer.addEventListener('mousemove', (e) => {
        const rect = footer.getBoundingClientRect();
        const x = e.clientX - rect.left;
        const y = e.clientY - rect.top;

        glow.style.left = `${x}px`;
        glow.style.top = `${y}px`;
        glow.style.transform = 'translate(-50%, -50%)';
    });
}

/**
 * Magnetic Hover Micro-Interactions for Social Links & Action Items
 */
function initMagneticSocialIcons() {
    const magneticItems = document.querySelectorAll('.magnetic-item');
    if (!magneticItems.length) return;

    magneticItems.forEach(item => {
        item.addEventListener('mousemove', (e) => {
            const rect = item.getBoundingClientRect();
            const x = e.clientX - (rect.left + rect.width / 2);
            const y = e.clientY - (rect.top + rect.height / 2);

            item.style.transform = `translate(${x * 0.3}px, ${y * 0.3 - 4}px) scale(1.08)`;
        });

        item.addEventListener('mouseleave', () => {
            item.style.transform = 'translate(0px, 0px) scale(1)';
        });
    });
}

/**
 * Click-to-Copy Quick Feedback for Contact Badges
 */
function initCopyTriggers() {
    const copyBadges = document.querySelectorAll('.copy-trigger');
    if (!copyBadges.length) return;

    copyBadges.forEach(badge => {
        badge.addEventListener('click', (e) => {
            e.preventDefault();
            const textToCopy = badge.getAttribute('data-copy');
            if (!textToCopy) return;

            navigator.clipboard.writeText(textToCopy).then(() => {
                const icon = badge.querySelector('.copy-icon');
                if (icon) {
                    const originalClass = icon.className;
                    icon.className = 'fa-solid fa-check copy-icon text-success me-1';
                    setTimeout(() => {
                        icon.className = originalClass;
                    }, 2000);
                }
            }).catch(err => {
                console.error('Failed to copy text: ', err);
            });
        });
    });
}

/**
 * Ultra-Smooth Custom Architectural Follower Cursor (60FPS Lerp)
 */
function initCustomCursor() {
    // Custom JS follower cursor completely disabled to ensure 100% rock-solid display stability,
    // eliminating any screen vibration, jitter, or rendering lag.
    const dot = document.querySelector('.cursor-dot');
    const follower = document.querySelector('.cursor-follower');
    if (dot) dot.remove();
    if (follower) follower.remove();
}

/**
 * Hero Banner Interactive Motion & Parallax (Disabled to maintain rock-solid font stability)
 */
function initHeroParallax() {
    // Parallax motion disabled for static, rock-solid font & video presentation
}

/**
 * Hero Banner Background Video Continuous Playback Enforcer (Bulletproof Zero-Stall)
 */
function initHeroVideo() {
    const heroVideo = document.getElementById('heroBgVideo') || document.querySelector('.hero-bg-video');
    if (!heroVideo) return;

    // Enforce HTML5 autoplay policy attributes programmatically
    heroVideo.muted = true;
    heroVideo.defaultMuted = true;
    heroVideo.playsInline = true;
    heroVideo.setAttribute('muted', '');
    heroVideo.setAttribute('playsinline', '');

    let lastTime = -1;
    let freezeCount = 0;

    const forcePlay = () => {
        if (window.heroVideoManualPause) return;
        heroVideo.muted = true;
        if (heroVideo.paused || heroVideo.ended) {
            if (heroVideo.ended || (heroVideo.duration && heroVideo.currentTime >= heroVideo.duration - 0.2)) {
                heroVideo.currentTime = 0;
            }
            const promise = heroVideo.play();
            if (promise !== undefined && promise.catch) {
                promise.catch(() => {});
            }
        }
    };

    // Immediate initial play attempt
    forcePlay();

    // Event-driven continuous play enforcers
    ['pause', 'ended', 'waiting', 'stalled', 'suspend', 'emptied', 'canplay'].forEach(evtName => {
        heroVideo.addEventListener(evtName, forcePlay);
    });

    // Seamless loop restart boundary guard
    heroVideo.addEventListener('timeupdate', () => {
        if (heroVideo.duration && heroVideo.currentTime >= heroVideo.duration - 0.2) {
            heroVideo.currentTime = 0;
            forcePlay();
        }
    });

    // Global user interaction unlocking across window
    const unlockAndPlay = () => { forcePlay(); };
    ['click', 'touchstart', 'pointerdown', 'mousemove', 'scroll', 'wheel', 'keydown'].forEach(evtName => {
        window.addEventListener(evtName, unlockAndPlay, { passive: true });
    });

    // Tab visibility and window focus handlers
    document.addEventListener('visibilitychange', () => {
        if (!document.hidden) forcePlay();
    });
    window.addEventListener('focus', forcePlay);
    window.addEventListener('pageshow', forcePlay);

    // Continuous Heartbeat Monitor (Runs check every 1.5s to ensure zero video stalling/freezing)
    setInterval(() => {
        if (window.heroVideoManualPause) return;
        if (heroVideo.paused || heroVideo.ended) {
            forcePlay();
        } else {
            // Detect frozen frame state
            if (heroVideo.currentTime === lastTime && heroVideo.currentTime > 0) {
                freezeCount++;
                if (freezeCount >= 2) { // Stalled/frozen frame > 3s
                    heroVideo.currentTime = 0;
                    forcePlay();
                    freezeCount = 0;
                }
            } else {
                lastTime = heroVideo.currentTime;
                freezeCount = 0;
            }
        }
    }, 1500);
}

/**
 * Ambient Hero Video Play/Pause Controller
 */
function initHeroVideoControls() {
    const toggleBtn = document.getElementById('heroVideoToggleBtn');
    const heroVideo = document.getElementById('heroBgVideo');
    const icon = document.getElementById('heroVideoToggleIcon');
    const text = document.getElementById('heroVideoToggleText');

    if (!toggleBtn || !heroVideo) return;

    toggleBtn.addEventListener('click', (e) => {
        e.preventDefault();
        e.stopPropagation();

        if (heroVideo.paused) {
            window.heroVideoManualPause = false;
            heroVideo.play().catch(() => {});
            if (icon) icon.className = 'fa-solid fa-pause';
            if (text) text.textContent = 'PAUSE VIDEO';
        } else {
            window.heroVideoManualPause = true;
            heroVideo.pause();
            if (icon) icon.className = 'fa-solid fa-play';
            if (text) text.textContent = 'PLAY VIDEO';
        }
    });
}

/**
 * Homepage Curated Works Category Filter
 */
function initHomeGalleryFilters() {
    const filterBtns = document.querySelectorAll('.gallery-filter-btn');
    const projectCols = document.querySelectorAll('.gallery-project-col');

    if (!filterBtns.length || !projectCols.length) return;

    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const filter = btn.getAttribute('data-filter') || 'all';

            // Update active pill button state
            filterBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            // Filter project cards with smooth fade/slide transitions
            projectCols.forEach(col => {
                const category = col.getAttribute('data-category') || '';
                if (filter === 'all' || category === filter) {
                    col.classList.remove('filter-hidden');
                    col.style.opacity = '0';
                    col.style.transform = 'translateY(10px)';
                    requestAnimationFrame(() => {
                        col.style.transition = 'opacity 0.3s cubic-bezier(0.2, 0.8, 0.2, 1), transform 0.3s cubic-bezier(0.2, 0.8, 0.2, 1)';
                        col.style.opacity = '1';
                        col.style.transform = 'translateY(0)';
                    });
                } else {
                    col.classList.add('filter-hidden');
                }
            });
        });
    });
}


