import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    // 1. Desktop Navbar Dropdown: tutup segera saat item diklik & cegah tersangkut focus
    document.querySelectorAll('#nav-container .group').forEach(group => {
        group.addEventListener('mouseleave', () => {
            group.classList.remove('dropdown-closed');
        });

        group.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                group.classList.add('dropdown-closed');
                link.blur();
            });
        });
    });

    // 2. Mobile / Tablet Public Navbar Drawer & Accordions
    const mobileToggle = document.getElementById('mobile-menu-toggle');
    const mobileMenu = document.getElementById('mobile-public-menu');
    const iconOpen = document.getElementById('mobile-icon-open');
    const iconClose = document.getElementById('mobile-icon-close');

    function closeMobileMenu() {
        if (!mobileMenu || !mobileToggle) return;
        mobileMenu.classList.add('hidden');
        mobileToggle.setAttribute('aria-expanded', 'false');
        iconOpen?.classList.remove('hidden');
        iconClose?.classList.add('hidden');
    }

    if (mobileToggle && mobileMenu) {
        mobileToggle.addEventListener('click', () => {
            const isHidden = mobileMenu.classList.toggle('hidden');
            mobileToggle.setAttribute('aria-expanded', isHidden ? 'false' : 'true');
            iconOpen?.classList.toggle('hidden', !isHidden);
            iconClose?.classList.toggle('hidden', isHidden);
        });

        mobileMenu.querySelectorAll('[data-mobile-accordion]').forEach(btn => {
            btn.addEventListener('click', () => {
                const panel = btn.nextElementSibling;
                const chevron = btn.querySelector('svg');
                if (!panel) return;
                const hidden = panel.classList.toggle('hidden');
                btn.setAttribute('aria-expanded', hidden ? 'false' : 'true');
                chevron?.classList.toggle('rotate-180', !hidden);
            });
        });

        mobileMenu.querySelectorAll('[data-mobile-link]').forEach(link => {
            link.addEventListener('click', () => closeMobileMenu());
        });

        window.addEventListener('resize', () => {
            if (window.innerWidth >= 1024) closeMobileMenu();
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeMobileMenu();
        });
    }

    // 3. ScrollSpy & Smooth Scroll (Hanya aktif di halaman Beranda yang memiliki section terkait)
    const navLinks = document.querySelectorAll('#nav-container > .nav-menu-link, #nav-container > .group > .nav-menu-link');
    const sectionIds = ['#beranda', '#tentang', '#program', '#kegiatan', '#berita', '#pendaftaran'];
    const sections = sectionIds
        .map(id => document.querySelector(id))
        .filter(Boolean);

    const activeClasses = ['bg-blue-50', 'text-blue-700', 'font-bold'];
    const inactiveClasses = ['text-blue-950', 'font-semibold'];

    function setActive(targetHref) {
        if (!targetHref || sections.length === 0) return;

        navLinks.forEach(link => {
            const href = link.getAttribute('href');
            if (href === targetHref) {
                link.classList.remove(...inactiveClasses);
                link.classList.add(...activeClasses);
            } else if (href && href.startsWith('#')) {
                link.classList.remove(...activeClasses);
                link.classList.add(...inactiveClasses);
            }
        });
    }

    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const targetId = this.getAttribute('href');
            if (targetId && targetId.length > 1) {
                const targetEl = document.querySelector(targetId);
                if (targetEl) {
                    e.preventDefault();
                    setActive(targetId);
                    targetEl.scrollIntoView({ behavior: 'smooth' });
                    history.pushState(null, '', targetId);
                }
            }
        });
    });

    if (sections.length > 0) {
        function onScroll() {
            if (window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 70) {
                setActive('#pendaftaran');
                return;
            }

            const scrollPosition = window.scrollY + 180;
            let currentSection = null;

            sections.forEach(section => {
                const top = section.offsetTop;
                const height = section.offsetHeight;
                if (scrollPosition >= top && scrollPosition < top + height) {
                    currentSection = '#' + section.id;
                }
            });

            if (currentSection) {
                setActive(currentSection);
            } else if (window.scrollY < 200) {
                setActive('#beranda');
            }
        }

        window.addEventListener('scroll', onScroll, { passive: true });

        if (window.location.hash && sectionIds.includes(window.location.hash)) {
            setActive(window.location.hash);
        } else {
            onScroll();
        }
    }
});
