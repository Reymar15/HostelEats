document.addEventListener('DOMContentLoaded', () => {
    const tooltips = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    tooltips.forEach((el) => {
        if (window.bootstrap?.Tooltip) {
            new window.bootstrap.Tooltip(el);
        }
    });

    const token = document.querySelector('meta[name="csrf-token"]')?.content;
    const body = document.body;
    const sidebar = document.querySelector('.cart-sidebar');
    const cartItems = document.querySelector('[data-cart-items]');
    const template = document.querySelector('#cartItemTemplate');
    const badge = document.querySelector('[data-cart-count]');
    const subtotalEl = document.querySelector('[data-cart-subtotal]');
    const deliveryEl = document.querySelector('[data-cart-delivery]');
    const totalEl = document.querySelector('[data-cart-total]');
    const checkoutLink = document.querySelector('[data-cart-checkout]');

    const formatMoney = (value) => `PHP ${Number(value || 0).toFixed(2)}`;

    const openCart = () => body.classList.add('cart-open');
    const closeCart = () => body.classList.remove('cart-open');

    document.querySelectorAll('[data-cart-open]').forEach((button) => {
        button.addEventListener('click', openCart);
    });

    document.querySelectorAll('[data-cart-close]').forEach((button) => {
        button.addEventListener('click', closeCart);
    });

    const requestCart = async (url, options = {}) => {
        const response = await fetch(url, {
            headers: {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                ...(options.body instanceof FormData ? {} : { 'Content-Type': 'application/json' }),
                ...(token ? { 'X-CSRF-TOKEN': token } : {}),
            },
            ...options,
        });

        if (response.redirected) {
            window.location.href = response.url;
            return null;
        }

        const payload = await response.json();

        if (!response.ok) {
            throw new Error(payload.message || 'Cart request failed.');
        }

        return payload;
    };

    const renderCart = (payload) => {
        if (!payload || !cartItems || !template) {
            return;
        }

        cartItems.innerHTML = '';

        if (!payload.items.length) {
            cartItems.innerHTML = `
                <div class="empty-state m-3">
                    <h3 class="h6 mb-2">Your cart is empty</h3>
                    <p class="mb-0">Add a meal and it will appear here instantly.</p>
                </div>
            `;
        }

        payload.items.forEach((item) => {
            const node = template.content.firstElementChild.cloneNode(true);
            node.dataset.cartLine = item.id;
            node.querySelector('.cart-line-image').src = item.image;
            node.querySelector('.cart-line-image').alt = item.name;
            node.querySelector('[data-name]').textContent = item.name;
            node.querySelector('[data-branch]').textContent = item.branch_name;
            node.querySelector('[data-quantity]').textContent = item.quantity;
            node.querySelector('[data-line-total]').textContent = formatMoney(Number(item.price) * Number(item.quantity));

            node.querySelector('[data-remove]').dataset.cartRemove = item.id;
            node.querySelector('[data-increase]').dataset.cartIncrease = item.id;
            node.querySelector('[data-decrease]').dataset.cartDecrease = item.id;

            cartItems.appendChild(node);
        });

        if (badge) {
            badge.textContent = payload.count;
            badge.classList.toggle('is-empty', payload.count === 0);
            badge.classList.remove('bump');
            window.requestAnimationFrame(() => badge.classList.add('bump'));
        }

        if (subtotalEl) subtotalEl.textContent = payload.formatted?.subtotal || formatMoney(payload.subtotal);
        if (deliveryEl) deliveryEl.textContent = payload.formatted?.delivery_fee || formatMoney(payload.delivery_fee);
        if (totalEl) totalEl.textContent = payload.formatted?.grand_total || formatMoney(payload.grand_total);
        if (checkoutLink) checkoutLink.classList.toggle('disabled', payload.count === 0);
    };

    document.querySelectorAll('.js-add-to-cart').forEach((form) => {
        form.addEventListener('submit', async (event) => {
            event.preventDefault();

            try {
                const payload = await requestCart(form.action, {
                    method: 'POST',
                    body: new FormData(form),
                });

                renderCart(payload);
                openCart();
            } catch (error) {
                form.submit();
            }
        });
    });

    const findQuantity = (id) => {
        const line = document.querySelector(`[data-cart-line="${CSS.escape(id)}"]`);
        return Number(line?.querySelector('.cart-qty span')?.textContent || 1);
    };

    const updateQuantity = async (id, quantity) => {
        const payload = await requestCart(`/cart/${id}`, {
            method: 'PATCH',
            body: JSON.stringify({ quantity }),
        });
        renderCart(payload);
    };

    document.addEventListener('click', async (event) => {
        const increase = event.target.closest('[data-cart-increase]');
        const decrease = event.target.closest('[data-cart-decrease]');
        const remove = event.target.closest('[data-cart-remove]');

        try {
            if (increase) {
                const id = increase.dataset.cartIncrease;
                await updateQuantity(id, Math.min(99, findQuantity(id) + 1));
            }

            if (decrease) {
                const id = decrease.dataset.cartDecrease;
                await updateQuantity(id, Math.max(0, findQuantity(id) - 1));
            }

            if (remove) {
                const id = remove.dataset.cartRemove;
                const payload = await requestCart(`/cart/${id}`, { method: 'DELETE' });
                renderCart(payload);
            }
        } catch (error) {
            window.location.reload();
        }
    });

    if (sidebar && window.location.hash === '#cart') {
        openCart();
    }
});
