import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    /**
     * 1. Key Operational Statistics Counter Module
     * Target elements configured in the home.blade.php layout (Page 1)
     */
    const counters = document.querySelectorAll('[data-counter]');

    if (counters.length > 0) {
        const runCounterAnimation = (counter) => {
            const target = +counter.getAttribute('data-counter');
            const duration = 2000; // 2 seconds animation window
            const stepTime = Math.max(Math.floor(duration / target), 15);
            let current = 0;

            const timer = setInterval(() => {
                current += Math.ceil(target / (duration / stepTime));
                if (current >= target) {
                    counter.textContent = target.toLocaleString() + (target === 250 ? '+' : '+');
                    clearInterval(timer);
                } else {
                    counter.textContent = current.toLocaleString();
                }
            }, stepTime);
        };

        // Intersection Observer to fire animations gracefully when scrolled into view
        const statsObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    runCounterAnimation(entry.target);
                    observer.unobserve(entry.target); // Fire only once
                }
            });
        }, { threshold: 0.5 });

        counters.forEach(counter => statsObserver.observe(counter));
    }

    /**
     * 2. Localization Integration Hook (EN / KH)
     * Handles the client-side interaction for switching languages seamlessly
     */
    const langSelectors = document.querySelectorAll('.lang-selector');
    if (langSelectors.length > 0) {
        langSelectors.forEach(selector => {
            selector.addEventListener('click', (e) => {
                e.preventDefault();
                const locale = selector.getAttribute('data-locale');

                // Routes to a backend language swapper (e.g., /lang/{locale})
                window.location.href = `/lang/${locale}`;
            });
        });
    }

    /**
     * 3. Services Portfolio Component Tabs (Page 3)
     * Manages vehicle structural layouts (Curtains, Flatbed, Open-Wing)
     */
    const tabButtons = document.querySelectorAll('[data-tab-target]');
    const tabPanels = document.querySelectorAll('[data-tab-panel]');

    if (tabButtons.length > 0) {
        tabButtons.forEach(button => {
            button.addEventListener('click', () => {
                const target = button.getAttribute('data-tab-target');

                // Toggle active button UI states
                tabButtons.forEach(btn => btn.classList.remove('border-brandBlue', 'text-brandBlue'));
                button.classList.add('border-brandBlue', 'text-brandBlue');

                // Toggle visibility matrices of target panels
                tabPanels.forEach(panel => {
                    if (panel.getAttribute('id') === target) {
                        panel.classList.remove('hidden');
                    } else {
                        panel.classList.add('hidden');
                    }
                });
            });
        });
    }
});
