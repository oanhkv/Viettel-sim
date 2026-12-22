document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const dark = !document.documentElement.classList.contains('dark');
            document.documentElement.classList.toggle('dark', dark);
            localStorage.setItem('viettel-theme', dark ? 'dark' : 'light');
        });
    });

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

    const chat = document.querySelector('[data-chat-widget]');
    if (chat) {
        const panel = chat.querySelector('[data-chat-panel]');
        const messagesElement = chat.querySelector('[data-chat-messages]');
        const form = chat.querySelector('[data-chat-form]');
        const contact = chat.querySelector('[data-chat-contact]');
        const errorElement = chat.querySelector('[data-chat-error]');
        const submit = form.querySelector('button[type="submit"]');
        let active = false;
        let initialized = false;
        let lastId = 0;
        let pollTimer;

        const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
        const request = async (url, options = {}) => {
            const response = await fetch(url, {
                headers: {
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                    ...options.headers,
                },
                credentials: 'same-origin',
                ...options,
            });
            const body = await response.json().catch(() => ({}));
            if (!response.ok) {
                const message = Object.values(body.errors || {}).flat()[0] || body.message || 'Không thể kết nối. Vui lòng thử lại.';
                throw new Error(message);
            }
            return body;
        };

        const appendMessage = (message) => {
            if (messagesElement.querySelector(`[data-message-id="${message.id}"]`)) return;
            const row = document.createElement('div');
            row.className = `chat-message-row ${message.sender_type === 'customer' ? 'is-customer' : 'is-staff'}`;
            row.dataset.messageId = message.id;
            const bubble = document.createElement('div');
            bubble.className = 'chat-message-bubble';
            const text = document.createElement('p');
            text.textContent = message.message;
            const time = document.createElement('small');
            time.textContent = message.time || '';
            bubble.append(text, time);
            row.appendChild(bubble);
            messagesElement.appendChild(row);
            lastId = Math.max(lastId, Number(message.id) || 0);
            messagesElement.scrollTop = messagesElement.scrollHeight;
        };

        const renderConversation = (conversation) => {
            messagesElement.innerHTML = '';
            const greeting = {
                id: 'welcome',
                sender_type: 'staff',
                message: 'Xin chào! Bạn cần tư vấn chọn SIM số đẹp, gói cước hay hỗ trợ đơn hàng?',
                time: 'Bây giờ',
            };
            appendMessage(greeting);
            (conversation?.messages || []).forEach(appendMessage);
            active = Boolean(conversation);
            contact?.classList.toggle('hidden', active);
        };

        const showError = (message = '') => {
            errorElement.textContent = message;
            errorElement.classList.toggle('hidden', !message);
        };

        const loadSession = async () => {
            try {
                const data = await request(chat.dataset.sessionUrl);
                renderConversation(data.conversation);
            } catch (error) {
                renderConversation(null);
                showError(error.message);
            }
        };

        const poll = async () => {
            if (!active || panel.getAttribute('aria-hidden') === 'true') return;
            try {
                const data = await request(`${chat.dataset.messagesUrl}?after_id=${lastId}`);
                (data.messages || []).forEach(appendMessage);
            } catch {
                // Giữ cửa sổ chat hoạt động; lần thăm dò kế tiếp sẽ thử lại.
            }
        };

        const open = async () => {
            panel.classList.add('is-open');
            panel.setAttribute('aria-hidden', 'false');
            if (!initialized) {
                initialized = true;
                await loadSession();
            }
            clearInterval(pollTimer);
            pollTimer = window.setInterval(poll, 4000);
            window.setTimeout(() => form.querySelector('textarea')?.focus(), 150);
        };

        const close = () => {
            panel.classList.remove('is-open');
            panel.setAttribute('aria-hidden', 'true');
            clearInterval(pollTimer);
        };

        chat.querySelector('[data-chat-open]')?.addEventListener('click', open);
        chat.querySelector('[data-chat-close]')?.addEventListener('click', close);

        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            showError();
            const formData = new FormData(form);
            const payload = Object.fromEntries(formData.entries());
            if (!payload.message?.trim()) {
                showError('Vui lòng nhập nội dung cần hỗ trợ.');
                return;
            }
            submit.disabled = true;
            try {
                const url = active ? chat.dataset.sendUrl : chat.dataset.startUrl;
                const data = await request(url, { method: 'POST', body: JSON.stringify(payload) });
                if (data.conversation) {
                    renderConversation(data.conversation);
                } else {
                    (data.messages || []).forEach(appendMessage);
                }
                active = true;
                contact?.classList.add('hidden');
                form.querySelector('textarea').value = '';
                await poll();
            } catch (error) {
                showError(error.message);
            } finally {
                submit.disabled = false;
            }
        });
    }

    document.querySelectorAll('[data-admin-chat]').forEach((container) => {
        const url = container.dataset.messagesUrl;
        let lastId = Number(container.dataset.lastId || 0);
        const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
        const appendAdminMessage = (message) => {
            if (container.querySelector(`[data-message-id="${message.id}"]`)) return;
            const row = document.createElement('div');
            row.dataset.messageId = message.id;
            row.className = `max-w-[85%] rounded-2xl p-4 ${
                message.is_internal
                    ? 'border border-amber-300 bg-amber-50'
                    : message.sender_type === 'staff'
                        ? 'ml-auto bg-brand-600 text-white'
                        : 'bg-slate-100'
            }`;
            const label = document.createElement('p');
            label.className = 'text-xs font-bold opacity-70';
            label.textContent = message.is_internal ? 'Ghi chú nội bộ' : (message.sender_name || (message.sender_type === 'staff' ? 'Nhân viên' : 'Khách hàng'));
            const text = document.createElement('p');
            text.className = 'mt-1 whitespace-pre-line text-sm';
            text.textContent = message.message;
            const time = document.createElement('small');
            time.className = 'mt-2 block opacity-60';
            time.textContent = message.time;
            row.append(label, text, time);
            container.appendChild(row);
            lastId = Math.max(lastId, Number(message.id));
            container.scrollTop = container.scrollHeight;
        };
        window.setInterval(async () => {
            try {
                const response = await fetch(`${url}?after_id=${lastId}`, {
                    headers: { Accept: 'application/json', 'X-CSRF-TOKEN': csrf },
                    credentials: 'same-origin',
                });
                if (!response.ok) return;
                const data = await response.json();
                (data.messages || []).forEach(appendAdminMessage);
            } catch {
                // Tự động thử lại ở chu kỳ tiếp theo.
            }
        }, 4000);
    });
});
