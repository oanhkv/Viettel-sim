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

    document.querySelectorAll('[data-contact-toggle]').forEach((toggle) => {
        const form = toggle.closest('form');
        if (!form) return;
        const summaries = [...form.querySelectorAll('[data-contact-summary]')];
        const fieldGroups = [...form.querySelectorAll('[data-contact-fields]')];
        const fields = fieldGroups.flatMap((group) => [...group.querySelectorAll('input, select, textarea')]);

        fields.forEach((field) => {
            field.dataset.savedValue = field.value;
        });

        const setEditing = (editing, reset = false) => {
            fieldGroups.forEach((group) => group.classList.toggle('hidden', !editing));
            summaries.forEach((summary) => summary.classList.toggle('hidden', editing));
            toggle.textContent = editing ? 'Dùng lại thông tin đã lưu' : 'Thay đổi thông tin';

            if (reset) {
                fields.forEach((field) => {
                    field.value = field.dataset.savedValue ?? '';
                    field.dispatchEvent(new Event('change', { bubbles: true }));
                });
            }
        };

        toggle.addEventListener('click', () => {
            const editing = fieldGroups.some((group) => !group.classList.contains('hidden'));
            setEditing(!editing, editing);
        });
    });

    document.querySelectorAll('[data-delivery-section]').forEach((section) => {
        const form = section.closest('form');
        const methodInputs = [...section.querySelectorAll('input[name="delivery_method"]')];
        const shippingFields = section.querySelector('[data-shipping-fields]');
        const pickupFields = section.querySelector('[data-pickup-fields]');
        const shippingRequired = [...section.querySelectorAll('[data-shipping-required]')];
        const pickupInputs = [...section.querySelectorAll('input[name="pickup_warehouse_id"]')];
        const stores = [...section.querySelectorAll('[data-pickup-store]')];
        const storeList = section.querySelector('[data-pickup-store-list]');
        const recommendation = section.querySelector('[data-store-recommendation]');
        const locationButton = section.querySelector('[data-use-location]');
        const feeElement = form?.querySelector('[data-delivery-fee]');
        const feeLabel = form?.querySelector('[data-delivery-fee-label]');
        const totalElement = form?.querySelector('[data-checkout-total]');
        const paymentOptions = [...(form?.querySelectorAll('[data-payment-option]') || [])];
        const paymentInputs = [...(form?.querySelectorAll('input[name="payment_method"]') || [])];
        const paymentHint = form?.querySelector('[data-payment-hint]');
        const submitLabel = form?.querySelector('[data-checkout-submit-label]');
        const onlineOnly = !paymentInputs.some((input) => ['cod', 'store'].includes(input.value));

        const normalize = (value = '') => value
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/đ/g, 'd')
            .toLocaleLowerCase('vi-VN')
            .replace(/^(tp\.?|thanh pho|tinh|quan|huyen|thi xa)\s+/g, '')
            .trim();

        const money = (value) => `${new Intl.NumberFormat('vi-VN').format(value)}₫`;

        const markNearest = (store, message) => {
            stores.forEach((item) => item.querySelector('[data-nearest-badge]')?.classList.add('hidden'));
            store?.querySelector('[data-nearest-badge]')?.classList.remove('hidden');
            if (store && storeList) storeList.prepend(store);
            if (recommendation) recommendation.textContent = message;
        };

        const recommendByAddress = () => {
            if (!stores.length) return;
            const province = normalize(form?.elements.namedItem('province')?.value || '');
            const district = normalize(form?.elements.namedItem('district')?.value || '');
            const ranked = stores.map((store, index) => {
                const storeProvince = normalize(store.dataset.province);
                const storeDistrict = normalize(store.dataset.district);
                let score = 0;
                if (province && storeProvince && (province.includes(storeProvince) || storeProvince.includes(province))) score += 100;
                if (district && storeDistrict && (district.includes(storeDistrict) || storeDistrict.includes(district))) score += 40;
                return { store, score, index };
            }).sort((a, b) => b.score - a.score || a.index - b.index);
            ranked.reverse().forEach(({ store }) => storeList?.prepend(store));
            const nearest = ranked[0]?.store;
            const matched = (ranked[0]?.score || 0) > 0;
            markNearest(
                nearest,
                matched
                    ? `Đề xuất: ${nearest.querySelector('strong')?.textContent?.trim()} phù hợp nhất với địa chỉ của bạn.`
                    : 'Chưa xác định được khu vực chính xác. Hệ thống đang hiển thị các cửa hàng đang phục vụ để bạn lựa chọn.',
            );
            if (!pickupInputs.some((input) => input.checked)) nearest?.querySelector('input[name="pickup_warehouse_id"]')?.click();
        };

        const setMethod = () => {
            const method = methodInputs.find((input) => input.checked)?.value || 'shipping';
            const pickup = method === 'store_pickup';
            shippingFields?.classList.toggle('hidden', pickup);
            pickupFields?.classList.toggle('hidden', !pickup);
            shippingRequired.forEach((field) => {
                field.required = !pickup;
            });
            pickupInputs.forEach((field) => {
                field.required = pickup;
            });

            const shippingFee = pickup ? 0 : Number(feeElement?.dataset.shippingFee || 0);
            if (feeElement) {
                feeElement.textContent = shippingFee ? money(shippingFee) : 'Miễn phí';
                feeElement.classList.toggle('text-emerald-600', shippingFee === 0);
            }
            if (feeLabel) feeLabel.textContent = pickup ? 'Nhận tại cửa hàng' : 'Phí giao SIM vật lý';
            if (totalElement) totalElement.textContent = money(Number(totalElement.dataset.subtotal || 0) + shippingFee);

            paymentOptions.forEach((option) => {
                const availableFor = option.dataset.paymentOption;
                const visible = availableFor === 'all'
                    || availableFor === (pickup ? 'store_pickup' : 'shipping');
                const input = option.querySelector('input[name="payment_method"]');

                option.classList.toggle('hidden', !visible);
                if (input) {
                    input.disabled = !visible;
                    if (!visible) input.checked = false;
                }
            });

            if (!paymentInputs.some((input) => input.checked && !input.disabled)) {
                const preferredValue = pickup ? 'store' : 'cod';
                const preferred = paymentInputs.find((input) => input.value === preferredValue && !input.disabled)
                    || paymentInputs.find((input) => !input.disabled);
                if (preferred) preferred.checked = true;
            }

            const selectedPayment = paymentInputs.find((input) => input.checked && !input.disabled)?.value;
            if (paymentHint) {
                paymentHint.textContent = onlineOnly
                    ? 'Đơn hàng có eSIM cần thanh toán trực tuyến trước khi phát hành mã QR.'
                    : (pickup
                        ? 'Thanh toán tại cửa hàng được chọn mặc định; bạn cũng có thể trả trước qua VNPAY hoặc MoMo.'
                        : 'Chọn thanh toán khi nhận hàng hoặc thanh toán trực tuyến.');
            }
            if (submitLabel) {
                submitLabel.textContent = ['vnpay', 'momo'].includes(selectedPayment)
                    ? 'Đặt hàng và thanh toán'
                    : (pickup ? 'Đặt SIM và nhận tại cửa hàng' : 'Xác nhận đặt hàng');
            }

            if (pickup) recommendByAddress();
        };

        methodInputs.forEach((input) => input.addEventListener('change', setMethod));
        paymentInputs.forEach((input) => input.addEventListener('change', setMethod));
        ['province', 'district', 'address_line'].forEach((name) => {
            form?.elements.namedItem(name)?.addEventListener('input', () => {
                if (methodInputs.find((input) => input.checked)?.value === 'store_pickup') recommendByAddress();
            });
        });

        locationButton?.addEventListener('click', () => {
            if (!navigator.geolocation) {
                if (recommendation) recommendation.textContent = 'Trình duyệt này không hỗ trợ xác định vị trí. Vui lòng chọn cửa hàng theo địa chỉ.';
                return;
            }
            locationButton.disabled = true;
            if (recommendation) recommendation.textContent = 'Đang xác định cửa hàng gần vị trí hiện tại…';
            navigator.geolocation.getCurrentPosition(({ coords }) => {
                const toRadians = (degree) => degree * Math.PI / 180;
                const distance = (lat, lng) => {
                    const dLat = toRadians(lat - coords.latitude);
                    const dLng = toRadians(lng - coords.longitude);
                    const a = Math.sin(dLat / 2) ** 2
                        + Math.cos(toRadians(coords.latitude)) * Math.cos(toRadians(lat)) * Math.sin(dLng / 2) ** 2;
                    return 6371 * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
                };
                const ranked = stores
                    .map((store) => ({
                        store,
                        distance: distance(Number(store.dataset.latitude), Number(store.dataset.longitude)),
                    }))
                    .filter((item) => Number.isFinite(item.distance))
                    .sort((a, b) => a.distance - b.distance);
                ranked.slice().reverse().forEach(({ store }) => storeList?.prepend(store));
                const nearest = ranked[0];
                if (nearest) {
                    markNearest(nearest.store, `Cửa hàng gần vị trí hiện tại nhất, cách khoảng ${nearest.distance.toFixed(1)} km.`);
                    nearest.store.querySelector('input[name="pickup_warehouse_id"]')?.click();
                }
                locationButton.disabled = false;
            }, () => {
                if (recommendation) recommendation.textContent = 'Không thể lấy vị trí. Vui lòng cho phép truy cập vị trí hoặc chọn cửa hàng theo địa chỉ.';
                locationButton.disabled = false;
            }, { enableHighAccuracy: false, timeout: 10000 });
        });

        setMethod();
    });

    const fieldLabels = {
        name: 'họ và tên',
        email: 'địa chỉ email',
        phone: 'số điện thoại',
        password: 'mật khẩu',
        password_confirmation: 'xác nhận mật khẩu',
        current_password: 'mật khẩu hiện tại',
        recipient_name: 'tên người nhận',
        customer_name: 'tên người nhận',
        customer_email: 'email nhận thông báo',
        customer_phone: 'số điện thoại người nhận',
        province: 'tỉnh hoặc thành phố',
        district: 'quận hoặc huyện',
        ward: 'phường hoặc xã',
        address_line: 'địa chỉ chi tiết',
        subject: 'tiêu đề yêu cầu',
        message: 'nội dung',
        terms: 'điều khoản mua hàng',
        payment_method: 'phương thức thanh toán',
        delivery_method: 'hình thức nhận SIM',
        pickup_warehouse_id: 'cửa hàng nhận SIM',
        category_id: 'danh mục SIM',
        warehouse_id: 'kho lưu trữ',
        sku: 'mã sản phẩm',
        phone_number: 'số thuê bao',
        sim_type: 'loại SIM',
        status: 'trạng thái',
        title: 'tiêu đề',
        content: 'nội dung',
        code: 'mã',
        address: 'địa chỉ',
        role: 'vai trò',
        sort_order: 'thứ tự hiển thị',
    };

    const baseFieldName = (name = '') => name.replace(/\[.*$/, '').replace(/\..*$/, '');

    const fieldLabel = (field) => {
        const name = baseFieldName(field.name);
        if (field.dataset.label) return field.dataset.label;
        if (fieldLabels[name]) return fieldLabels[name];
        if (field.id) {
            const label = document.querySelector(`label[for="${CSS.escape(field.id)}"]`);
            if (label) return label.textContent.replace('*', '').trim().toLocaleLowerCase('vi-VN');
        }
        return name.replaceAll('_', ' ') || 'trường này';
    };

    const ensureFieldId = (field) => {
        if (!field.id) {
            field.id = `field-${baseFieldName(field.name)}-${Math.random().toString(36).slice(2, 8)}`;
        }
        return field.id;
    };

    const serverFieldErrors = (field) => {
        if (!field) return [];

        const scope = field.form || document;
        const fieldName = field.name || '';
        if (fieldName) {
            const exactErrors = [...scope.querySelectorAll(
                `[data-field-error][data-error-field="${CSS.escape(fieldName)}"]`,
            )];
            if (exactErrors.length) return exactErrors;
        }

        const type = field.getAttribute('type');
        const anchor = ['checkbox', 'radio'].includes(type) ? (field.closest('label') || field) : field;
        const adjacentError = anchor.nextElementSibling;

        return adjacentError?.matches('[data-field-error], .form-error') ? [adjacentError] : [];
    };

    const clearFieldError = (field) => {
        const id = ensureFieldId(field);
        document.querySelectorAll(`[data-validation-for="${CSS.escape(id)}"]`).forEach((error) => error.remove());
        serverFieldErrors(field).forEach((error) => error.remove());
        field.removeAttribute('aria-invalid');
    };

    const showFieldError = (field, message, source = 'client') => {
        if (!field || !message) return;
        const id = ensureFieldId(field);
        const existing = document.querySelector(`[data-validation-for="${CSS.escape(id)}"]`);
        if (existing) {
            existing.querySelector('span:last-child').textContent = message;
            return;
        }
        if (serverFieldErrors(field).length) {
            field.setAttribute('aria-invalid', 'true');
            return;
        }

        const error = document.createElement('div');
        error.className = 'form-error';
        error.dataset.validationFor = id;
        error.dataset.validationSource = source;
        error.setAttribute('role', 'alert');
        error.innerHTML = '<span aria-hidden="true">!</span><span></span>';
        error.querySelector('span:last-child').textContent = message;

        const type = field.getAttribute('type');
        const anchor = ['checkbox', 'radio'].includes(type) ? (field.closest('label') || field) : field;
        anchor.insertAdjacentElement('afterend', error);
        field.setAttribute('aria-invalid', 'true');
    };

    const requiredMessage = (field, label) => {
        const type = field.getAttribute('type');
        if (field.tagName === 'SELECT' || type === 'radio') return `Vui lòng chọn ${label}.`;
        if (type === 'checkbox') return `Vui lòng xác nhận ${label}.`;
        return `Vui lòng nhập ${label}.`;
    };

    const validationMessage = (field, form) => {
        if (field.disabled || !field.name || ['hidden', 'submit', 'button', 'reset'].includes(field.type)) return '';

        const label = fieldLabel(field);
        const value = typeof field.value === 'string' ? field.value.trim() : field.value;
        const type = field.getAttribute('type');
        const name = baseFieldName(field.name);

        if (field.required) {
            if (type === 'radio') {
                const radios = form.querySelectorAll(`input[type="radio"][name="${CSS.escape(field.name)}"]`);
                if (![...radios].some((radio) => radio.checked)) return requiredMessage(field, label);
            } else if (type === 'checkbox' && !field.checked) {
                return requiredMessage(field, label);
            } else if (!value) {
                return requiredMessage(field, label);
            }
        }

        if (!value && !field.required) return '';

        if (name.endsWith('_confirmation')) {
            const originalName = name.replace(/_confirmation$/, '');
            const original = form.elements.namedItem(originalName);
            if (original && value !== original.value) return `${label.charAt(0).toUpperCase()}${label.slice(1)} chưa khớp. Vui lòng nhập lại.`;
        }

        if (['phone', 'customer_phone'].includes(name) && !/^(0[3-9])[0-9]{8}$/.test(value)) {
            return `${label.charAt(0).toUpperCase()}${label.slice(1)} phải gồm 10 chữ số và bắt đầu bằng số 0.`;
        }

        if (name === 'phone_number' && !/^(03[2-9]|086|09[6-8])[0-9]{7}$/.test(value)) {
            return 'Số thuê bao Viettel phải gồm 10 chữ số và bắt đầu bằng 032–039, 086, 096, 097 hoặc 098.';
        }

        if (name === 'password' && field.autocomplete === 'new-password') {
            if (value.length < 8) return 'Mật khẩu phải có ít nhất 8 ký tự.';
            if (!/[A-Za-zÀ-ỹ]/u.test(value) || !/[0-9]/.test(value)) return 'Mật khẩu phải có ít nhất một chữ cái và một chữ số.';
        }

        if (field.validity.typeMismatch) {
            if (type === 'email') return 'Địa chỉ email chưa đúng định dạng. Ví dụ: ten@example.com.';
            if (type === 'url') return `${label.charAt(0).toUpperCase()}${label.slice(1)} phải là đường dẫn hợp lệ, bắt đầu bằng http:// hoặc https://.`;
        }
        if (field.validity.patternMismatch) return field.dataset.patternMessage || `Định dạng ${label} chưa chính xác.`;
        if (field.validity.tooShort) return `${label.charAt(0).toUpperCase()}${label.slice(1)} phải có ít nhất ${field.minLength} ký tự.`;
        if (field.validity.tooLong) return `${label.charAt(0).toUpperCase()}${label.slice(1)} không được vượt quá ${field.maxLength} ký tự.`;
        if (field.validity.rangeUnderflow) return `${label.charAt(0).toUpperCase()}${label.slice(1)} phải từ ${field.min} trở lên.`;
        if (field.validity.rangeOverflow) return `${label.charAt(0).toUpperCase()}${label.slice(1)} không được lớn hơn ${field.max}.`;
        if (field.validity.badInput) return `${label.charAt(0).toUpperCase()}${label.slice(1)} phải là giá trị hợp lệ.`;
        if (!field.validity.valid) return `Vui lòng kiểm tra lại ${label}.`;

        return '';
    };

    const serverErrorsElement = document.querySelector('[data-server-validation-errors]');
    if (serverErrorsElement) {
        try {
            const serverErrors = JSON.parse(serverErrorsElement.textContent || '{}');
            Object.entries(serverErrors).forEach(([name, messages]) => {
                const htmlName = name.split('.').reduce((result, part, index) => index ? `${result}[${part}]` : part, '');
                let field = document.querySelector(`[name="${CSS.escape(htmlName)}"]`);
                if (!field) {
                    field = document.querySelector(`[name="${CSS.escape(baseFieldName(name))}[]"]`)
                        || document.querySelector(`[name^="${CSS.escape(baseFieldName(name))}["]`);
                }
                if (field) showFieldError(field, Array.isArray(messages) ? messages[0] : messages, 'server');
            });
        } catch {
            // Bản tóm tắt lỗi phía máy chủ vẫn được hiển thị nếu dữ liệu JSON không hợp lệ.
        }
    }

    document.querySelectorAll('form:not([data-native-validation]):not([data-chat-form])').forEach((form) => {
        form.noValidate = true;
        const fields = [...form.elements].filter((field) => field instanceof HTMLInputElement
            || field instanceof HTMLSelectElement
            || field instanceof HTMLTextAreaElement);

        fields.forEach((field) => {
            ['input', 'change'].forEach((eventName) => field.addEventListener(eventName, () => clearFieldError(field)));
        });

        form.addEventListener('submit', (event) => {
            let firstInvalid = null;
            const checkedGroups = new Set();

            fields.forEach((field) => {
                clearFieldError(field);
                if (field.type === 'radio') {
                    if (checkedGroups.has(field.name)) return;
                    checkedGroups.add(field.name);
                }
                const message = validationMessage(field, form);
                if (!message) return;
                showFieldError(field, message);
                firstInvalid ||= field;
            });

            if (firstInvalid) {
                event.preventDefault();
                firstInvalid.focus({ preventScroll: true });
                firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        });
    });

    document.querySelectorAll('[data-notification-dropdown]').forEach((dropdown) => {
        const trigger = dropdown.querySelector('[data-notification-trigger]');
        const panel = dropdown.querySelector('[data-notification-panel]');
        const close = () => {
            panel.classList.remove('is-open');
            panel.setAttribute('aria-hidden', 'true');
            trigger.setAttribute('aria-expanded', 'false');
        };
        const open = () => {
            document.querySelectorAll('[data-notification-panel].is-open').forEach((other) => {
                if (other !== panel) other.classList.remove('is-open');
            });
            panel.classList.add('is-open');
            panel.setAttribute('aria-hidden', 'false');
            trigger.setAttribute('aria-expanded', 'true');
        };

        trigger.addEventListener('click', (event) => {
            event.stopPropagation();
            panel.classList.contains('is-open') ? close() : open();
        });
        dropdown.querySelectorAll('[data-notification-tab]').forEach((tab) => {
            tab.addEventListener('click', () => {
                const selected = tab.dataset.notificationTab;
                dropdown.querySelectorAll('[data-notification-tab]').forEach((item) => {
                    const active = item === tab;
                    item.classList.toggle('is-active', active);
                    item.setAttribute('aria-selected', String(active));
                });
                dropdown.querySelectorAll('[data-notification-pane]').forEach((pane) => {
                    pane.classList.toggle('hidden', pane.dataset.notificationPane !== selected);
                });
            });
        });
        panel.addEventListener('click', (event) => event.stopPropagation());
        document.addEventListener('click', close);
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') close();
        });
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
        const unreadBadge = chat.querySelector('[data-chat-unread]');
        let active = false;
        let initialized = false;
        let sessionPromise;
        let lastId = 0;
        let unreadCount = 0;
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

        const setUnreadCount = (count) => {
            unreadCount = Math.max(0, Number(count) || 0);
            if (!unreadBadge) return;
            unreadBadge.textContent = unreadCount > 99 ? '99+' : String(unreadCount);
            unreadBadge.classList.toggle('hidden', unreadCount === 0);
        };

        const appendLinkedText = (element, value) => {
            const parts = String(value || '').split(/(https?:\/\/[^\s]+)/g);
            parts.forEach((part) => {
                if (!part) return;
                if (/^https?:\/\//.test(part)) {
                    const link = document.createElement('a');
                    link.href = part;
                    link.target = '_blank';
                    link.rel = 'noopener';
                    link.className = 'font-bold underline underline-offset-2';
                    link.textContent = part.includes('/dat-lai-mat-khau/')
                        ? 'Mở liên kết đặt lại mật khẩu'
                        : part;
                    element.appendChild(link);
                    return;
                }
                element.appendChild(document.createTextNode(part));
            });
        };

        const appendMessage = (message) => {
            if (messagesElement.querySelector(`[data-message-id="${message.id}"]`)) return;
            const row = document.createElement('div');
            row.className = `chat-message-row ${message.sender_type === 'customer' ? 'is-customer' : 'is-staff'}`;
            row.dataset.messageId = message.id;
            const bubble = document.createElement('div');
            bubble.className = 'chat-message-bubble';
            const text = document.createElement('p');
            appendLinkedText(text, message.message);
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
            lastId = 0;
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
            setUnreadCount(conversation?.unread_count || 0);
        };

        const showError = (message = '') => {
            errorElement.textContent = message;
            errorElement.classList.toggle('hidden', !message);
        };

        const loadSession = async () => {
            try {
                const data = await request(chat.dataset.sessionUrl);
                renderConversation(data.conversation);
                return data;
            } catch (error) {
                renderConversation(null);
                showError(error.message);
                return null;
            }
        };

        const ensureSession = async () => {
            if (initialized) return null;
            sessionPromise ||= loadSession();
            const data = await sessionPromise;
            initialized = true;
            return data;
        };

        const poll = async () => {
            if (!active) return;
            try {
                const isOpen = panel.getAttribute('aria-hidden') === 'false';
                const data = await request(`${chat.dataset.messagesUrl}?after_id=${lastId}&mark_read=${isOpen ? '1' : '0'}`);
                const messages = data.messages || [];
                messages.forEach(appendMessage);
                if (isOpen) {
                    setUnreadCount(0);
                } else {
                    setUnreadCount(unreadCount + messages.filter((message) => message.sender_type === 'staff').length);
                }
            } catch {
                // Giữ cửa sổ chat hoạt động; lần thăm dò kế tiếp sẽ thử lại.
            }
        };

        const startPolling = () => {
            clearInterval(pollTimer);
            if (active) {
                pollTimer = window.setInterval(poll, 4000);
            }
        };

        const open = async () => {
            panel.classList.add('is-open');
            panel.setAttribute('aria-hidden', 'false');
            await ensureSession();
            await poll();
            setUnreadCount(0);
            startPolling();
            window.setTimeout(() => form.querySelector('textarea')?.focus(), 150);
        };

        const close = () => {
            panel.classList.remove('is-open');
            panel.setAttribute('aria-hidden', 'true');
            startPolling();
        };

        chat.querySelector('[data-chat-open]')?.addEventListener('click', open);
        chat.querySelector('[data-chat-close]')?.addEventListener('click', close);
        document.querySelectorAll('[data-open-chat]').forEach((trigger) => {
            trigger.addEventListener('click', (event) => {
                event.preventDefault();
                const preset = trigger.dataset.chatMessage;
                const textarea = form.querySelector('textarea[name="message"]');
                if (preset && textarea && !textarea.value.trim()) {
                    textarea.value = preset;
                }
                open();
            });
        });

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
                startPolling();
            } catch (error) {
                showError(error.message);
            } finally {
                submit.disabled = false;
            }
        });

        ensureSession().then((data) => {
            startPolling();
            if (data?.conversation?.unread_count > 0 && chat.dataset.autoOpenRecovery === '1') {
                open();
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
