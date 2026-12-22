document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-flash]').forEach((element) => {
        window.setTimeout(() => element.remove(), 5000);
    });

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px' });

    document.querySelectorAll('.reveal').forEach((element) => observer.observe(element));

    document.querySelectorAll('[data-counter]').forEach((counter) => {
        const target = Number(counter.dataset.counter || 0);
        const suffix = counter.dataset.suffix || '';
        const duration = 1200;
        let started = false;

        const counterObserver = new IntersectionObserver(([entry]) => {
            if (!entry.isIntersecting || started) return;
            started = true;
            const start = performance.now();
            const tick = (now) => {
                const progress = Math.min((now - start) / duration, 1);
                const eased = 1 - Math.pow(1 - progress, 3);
                counter.textContent = `${Math.floor(target * eased).toLocaleString('vi-VN')}${suffix}`;
                if (progress < 1) requestAnimationFrame(tick);
            };
            requestAnimationFrame(tick);
            counterObserver.disconnect();
        }, { threshold: 0.5 });
        counterObserver.observe(counter);
    });

    const progress = document.querySelector('[data-reading-progress]');
    const article = document.querySelector('[data-article]');
    if (progress && article) {
        const updateProgress = () => {
            const start = article.offsetTop;
            const distance = Math.max(article.offsetHeight - window.innerHeight, 1);
            const value = Math.min(Math.max((window.scrollY - start) / distance, 0), 1) * 100;
            progress.style.setProperty('--reading-progress', `${value}%`);
        };
        updateProgress();
        window.addEventListener('scroll', updateProgress, { passive: true });
    }

    document.querySelectorAll('[data-copy]').forEach((button) => {
        button.addEventListener('click', async () => {
            const value = button.dataset.copy;
            if (!value) return;
            await navigator.clipboard.writeText(value);
            const original = button.textContent;
            button.textContent = 'Đã sao chép ✓';
            button.classList.add('copied');
            window.setTimeout(() => {
                button.textContent = original;
                button.classList.remove('copied');
            }, 1800);
        });
    });

    document.querySelectorAll('[data-countdown]').forEach((element) => {
        const end = new Date(element.dataset.countdown).getTime();
        if (Number.isNaN(end)) return;
        const render = () => {
            const remaining = Math.max(end - Date.now(), 0);
            const days = Math.floor(remaining / 86400000);
            const hours = Math.floor((remaining % 86400000) / 3600000);
            const minutes = Math.floor((remaining % 3600000) / 60000);
            element.textContent = remaining ? `${days} ngày ${hours} giờ ${minutes} phút` : 'Đã kết thúc';
        };
        render();
        window.setInterval(render, 60000);
    });
});
