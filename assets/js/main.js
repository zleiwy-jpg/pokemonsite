document.addEventListener('DOMContentLoaded', () => {
    initScrollReveal();
    initHeaderScroll();
    initSmoothAnchors();
    initSearch();
});

function initScrollReveal() {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReducedMotion) {
        return;
    }

    const immediateSelectors = [
        '.page-layout',
        '.profile-empty',
    ];

    const staggerGroups = [
        { parent: '.escort-grid', child: '.escort-card' },
        { parent: '.agency-list', child: '.agency-card' },
    ];

    const revealSelectors = [
        '.content-section',
        '.section-bar',
        '.page-sidebar',
        '.profile-detail',
        '.profile-related',
        '.sidebar-widget',
    ];

    document.querySelectorAll(immediateSelectors.join(',')).forEach((el) => {
        el.classList.add('reveal', 'is-visible');
    });

    staggerGroups.forEach(({ parent, child }) => {
        document.querySelectorAll(parent).forEach((grid) => {
            grid.querySelectorAll(child).forEach((item, index) => {
                item.classList.add('reveal');
                item.style.transitionDelay = `${Math.min(index * 0.05, 0.35)}s`;
            });
        });
    });

    document.querySelectorAll(revealSelectors.join(',')).forEach((el) => {
        el.classList.add('reveal');
    });

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) {
                    return;
                }

                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            });
        },
        {
            threshold: 0.12,
            rootMargin: '0px 0px -30px 0px',
        }
    );

    document.querySelectorAll('.reveal:not(.is-visible)').forEach((el) => {
        observer.observe(el);
    });
}

function initHeaderScroll() {
    const header = document.querySelector('.site-header');
    if (!header) {
        return;
    }

    const onScroll = () => {
        header.classList.toggle('is-scrolled', window.scrollY > 12);
    };

    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
}

function initSmoothAnchors() {
    document.querySelectorAll('a[href^="#"]').forEach((link) => {
        link.addEventListener('click', (event) => {
            const targetId = link.getAttribute('href');
            if (!targetId || targetId === '#') {
                return;
            }

            const target = document.querySelector(targetId);
            if (!target) {
                return;
            }

            event.preventDefault();
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });
}

function initSearch() {
    const searchInput = document.getElementById('searchInput');
    const searchBtn = document.getElementById('searchBtn');
    
    if (!searchInput || !searchBtn) {
        return;
    }

    const performSearch = () => {
        const query = searchInput.value.toLowerCase().trim();
        const cards = document.querySelectorAll('.escort-card');
        
        cards.forEach(card => {
            const name = card.querySelector('.escort-card-name')?.textContent.toLowerCase() || '';
            const location = card.querySelector('.escort-card-location')?.textContent.toLowerCase() || '';
            const description = card.dataset.description?.toLowerCase() || '';
            
            const matchesSearch = query === '' || 
                                  name.includes(query) || 
                                  location.includes(query) ||
                                  description.includes(query);
            
            card.style.display = matchesSearch ? 'block' : 'none';
        });
    };

    searchBtn.addEventListener('click', performSearch);
    searchInput.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') {
            performSearch();
        }
    });
    
    // Optional: Real-time search as user types
    searchInput.addEventListener('input', performSearch);
}
