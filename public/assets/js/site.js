document.addEventListener('DOMContentLoaded', function () {
    const forms = document.querySelectorAll('form[data-validate]');
    forms.forEach(function (form) {
        form.addEventListener('submit', function (event) {
            const checkboxes = form.querySelectorAll('input[type="checkbox"][required]');
            checkboxes.forEach(function (checkbox) {
                if (!checkbox.checked) {
                    checkbox.setCustomValidity('Please confirm this requirement.');
                } else {
                    checkbox.setCustomValidity('');
                }
            });
        });
    });

    const menuButton = document.querySelector('[data-nav-toggle]');
    const menu = document.getElementById('mainNav');

    if (menuButton && menu) {
        function setMenuOpen(open) {
            menu.classList.toggle('is-open', open);
            menuButton.setAttribute('aria-expanded', String(open));
            menuButton.setAttribute('aria-label', open ? 'Close navigation menu' : 'Open navigation menu');
        }

        menuButton.addEventListener('click', function () {
            setMenuOpen(menuButton.getAttribute('aria-expanded') !== 'true');
        });

        menu.addEventListener('click', function (event) {
            if (event.target.closest('a')) {
                setMenuOpen(false);
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && menuButton.getAttribute('aria-expanded') === 'true') {
                setMenuOpen(false);
                menuButton.focus();
            }
        });

        window.addEventListener('resize', function () {
            if (window.matchMedia('(min-width: 1200px)').matches) {
                setMenuOpen(false);
            }
        });
    }

    document.querySelectorAll('[data-copy-wallet]').forEach(function (button) {
        button.addEventListener('click', async function () {
            const input = document.getElementById(button.getAttribute('data-copy-wallet'));
            const status = document.querySelector('[data-copy-status="' + button.getAttribute('data-copy-wallet') + '"]');

            if (!input || !status) {
                return;
            }

            try {
                if (!navigator.clipboard || !window.isSecureContext) {
                    throw new Error('Clipboard access is unavailable.');
                }
                await navigator.clipboard.writeText(input.value);
                status.textContent = 'Wallet address copied.';
            } catch (error) {
                try {
                    input.focus();
                    input.select();
                    if (document.execCommand('copy')) {
                        status.textContent = 'Wallet address copied.';
                    } else {
                        status.textContent = 'Copy was blocked. Select the address and copy it manually.';
                    }
                } catch (fallbackError) {
                    status.textContent = 'Copy was unavailable. Select the address and copy it manually.';
                }
            }
        });
    });

    const revealItems = document.querySelectorAll('[data-reveal]');
    if (revealItems.length && 'IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        document.body.classList.add('motion-ready');
        const revealObserver = new IntersectionObserver(function (entries, observer) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });
        revealItems.forEach(function (item) {
            revealObserver.observe(item);
        });
    } else {
        revealItems.forEach(function (item) {
            item.classList.add('is-visible');
        });
    }
});
