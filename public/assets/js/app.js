'use strict';

document.addEventListener('DOMContentLoaded', () => {
    // Show/hide password
    document.querySelectorAll('[data-toggle-password]').forEach((button) => {
        button.addEventListener('click', () => {
            const input = document.getElementById(button.getAttribute('data-toggle-password'));
            if (!input) return;
            const showing = input.type === 'text';
            input.type = showing ? 'password' : 'text';
            button.textContent = showing ? 'Lihat' : 'Sembunyikan';
        });
    });

    // Mobile navigation
    const sidebar = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const scrim = document.getElementById('sidebarScrim');
    const closeSidebar = () => {
        sidebar?.classList.remove('sidebar-open');
        scrim?.classList.remove('is-visible');
    };
    sidebarToggle?.addEventListener('click', () => {
        sidebar?.classList.toggle('sidebar-open');
        scrim?.classList.toggle('is-visible');
    });
    scrim?.addEventListener('click', closeSidebar);

    // Flash messages and confirmations
    document.querySelectorAll('.flash-close').forEach((button) => button.addEventListener('click', () => button.closest('.flash')?.remove()));
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            const message = form.getAttribute('data-confirm') || 'Lanjutkan tindakan ini?';
            if (!window.confirm(message)) event.preventDefault();
        });
    });

    // Modal dialogs
    document.querySelectorAll('[data-modal-open]').forEach((button) => {
        button.addEventListener('click', () => {
            const modal = document.getElementById(button.getAttribute('data-modal-open'));
            modal?.classList.add('is-open');
            modal?.setAttribute('aria-hidden', 'false');
        });
    });
    document.querySelectorAll('[data-modal-close]').forEach((button) => {
        button.addEventListener('click', () => {
            const modal = button.closest('.modal');
            modal?.classList.remove('is-open');
            modal?.setAttribute('aria-hidden', 'true');
        });
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') document.querySelectorAll('.modal.is-open').forEach((modal) => {
            modal.classList.remove('is-open');
            modal.setAttribute('aria-hidden', 'true');
        });
    });

    // Point of sale cart: prices are recalculated again by the server from MySQL.
    const pos = document.getElementById('posApp');
    if (pos) {
        const products = JSON.parse(pos.dataset.products || '[]');
        const cart = new Map();
        const grid = document.getElementById('productGrid');
        const search = document.getElementById('productSearch');
        const cartItems = document.getElementById('cartItems');
        const cartJson = document.getElementById('cartJson');
        const totalQty = document.getElementById('totalQty');
        const grandTotal = document.getElementById('grandTotal');
        const paymentSelect = document.getElementById('pembayaran');
        const cashInput = document.getElementById('cash');
        const cashValue = document.getElementById('cashValue');
        const cashField = document.getElementById('cashField');
        const changeAmount = document.getElementById('changeAmount');
        const checkoutButton = document.getElementById('checkoutButton');
        const checkoutForm = document.getElementById('checkoutForm');
        const noResults = document.getElementById('noProductResults');
        const clearButton = document.getElementById('clearCart');
        const currency = (value) => 'Rp ' + new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(value || 0);
        const methodIsCash = () => paymentSelect.value === 'Tunai';
        const getCashValue = () => Number(String(cashInput.value || '').replace(/\D/g, '') || 0);
        const formatCashInput = () => {
            const cursor = cashInput.selectionStart ?? cashInput.value.length;
            const digitsBeforeCursor = (cashInput.value.slice(0, cursor).match(/\d/g) || []).length;
            const digits = cashInput.value.replace(/\D/g, '');
            const formatted = digits ? new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(Number(digits)) : '';
            cashInput.value = formatted;
            cashValue.value = digits || '0';

            // Keep the caret near the same digit while the thousands separators are added.
            let newCursor = 0;
            let digitCount = 0;
            while (newCursor < formatted.length && digitCount < digitsBeforeCursor) {
                if (/\d/.test(formatted[newCursor])) digitCount++;
                newCursor++;
            }
            cashInput.setSelectionRange(newCursor, newCursor);
        };
        const getTotal = () => Array.from(cart.values()).reduce((sum, item) => sum + (item.price * item.qty), 0);
        const getQty = () => Array.from(cart.values()).reduce((sum, item) => sum + item.qty, 0);

        const renderCart = () => {
            const items = Array.from(cart.values());
            const qty = getQty();
            const total = getTotal();
            totalQty.textContent = String(qty);
            grandTotal.textContent = currency(total);
            cartJson.value = JSON.stringify(items.map((item) => ({ code: item.code, qty: item.qty })));
            checkoutButton.disabled = items.length === 0;
            if (items.length === 0) {
                cartItems.innerHTML = '<div class="cart-empty"><div>＋</div><b>Belum ada barang</b><span>Pilih produk dari katalog untuk mulai.</span></div>';
            } else {
                cartItems.innerHTML = items.map((item) => `
                    <article class="cart-row" data-cart-row="${escapeHtml(item.code)}">
                        <div class="cart-row-info"><b>${escapeHtml(item.name)}</b><small>${escapeHtml(item.code)} · ${currency(item.price)}</small>
                            <div class="cart-row-controls"><button class="qty-control" type="button" data-qty-change="-1" data-code="${escapeHtml(item.code)}" aria-label="Kurangi jumlah">−</button><span class="qty-number">${item.qty}</span><button class="qty-control" type="button" data-qty-change="1" data-code="${escapeHtml(item.code)}" aria-label="Tambah jumlah">+</button><button class="remove-item" type="button" data-remove-code="${escapeHtml(item.code)}">Hapus</button></div>
                        </div><div class="cart-row-price">${currency(item.price * item.qty)}</div>
                    </article>`).join('');
            }
            updatePayment();
        };

        const escapeHtml = (value) => String(value).replace(/[&<>"']/g, (char) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[char]));
        const updatePayment = () => {
            const total = getTotal();
            const cashMode = methodIsCash();
            cashField.hidden = !cashMode;
            cashInput.required = cashMode;
            cashInput.disabled = !cashMode;
            const received = cashMode ? Math.max(0, getCashValue()) : total;
            cashValue.value = String(getCashValue());
            const change = cashMode ? Math.max(0, received - total) : 0;
            changeAmount.textContent = currency(change);
            changeAmount.style.color = cashMode && received < total ? '#bd3737' : '#21814a';
            checkoutButton.disabled = cart.size === 0 || (cashMode && received < total);
        };

        grid?.addEventListener('click', (event) => {
            const button = event.target.closest('[data-add-product]');
            if (!button) return;
            const code = button.dataset.code;
            const existing = cart.get(code);
            if (existing) existing.qty = Math.min(999, existing.qty + 1);
            else cart.set(code, { code, name: button.dataset.name, price: Number(button.dataset.price), qty: 1 });
            renderCart();
        });

        cartItems?.addEventListener('click', (event) => {
            const changeButton = event.target.closest('[data-qty-change]');
            const removeButton = event.target.closest('[data-remove-code]');
            if (changeButton) {
                const item = cart.get(changeButton.dataset.code);
                if (item) {
                    item.qty += Number(changeButton.dataset.qtyChange);
                    if (item.qty <= 0) cart.delete(item.code);
                    else item.qty = Math.min(999, item.qty);
                    renderCart();
                }
            }
            if (removeButton) {
                cart.delete(removeButton.dataset.removeCode);
                renderCart();
            }
        });

        search?.addEventListener('input', () => {
            const query = search.value.trim().toLowerCase();
            let visible = 0;
            grid.querySelectorAll('[data-add-product]').forEach((button) => {
                const text = `${button.dataset.code} ${button.dataset.name} ${button.dataset.category}`.toLowerCase();
                const show = text.includes(query);
                button.hidden = !show;
                if (show) visible++;
            });
            noResults.hidden = visible > 0;
        });
        search?.addEventListener('keydown', (event) => {
            if (event.key !== 'Enter') return;
            const code = search.value.trim().toLowerCase();
            if (!code) return;
            const exact = Array.from(grid.querySelectorAll('[data-add-product]')).find((button) => button.dataset.code.toLowerCase() === code);
            if (exact) {
                event.preventDefault();
                exact.click();
                search.value = '';
                search.dispatchEvent(new Event('input'));
            }
        });
        document.addEventListener('keydown', (event) => {
            if (event.key === '/' && !['INPUT', 'TEXTAREA'].includes(document.activeElement.tagName)) {
                event.preventDefault();
                search?.focus();
            }
        });
        clearButton?.addEventListener('click', () => {
            if (cart.size && window.confirm('Kosongkan seluruh keranjang?')) {
                cart.clear();
                renderCart();
            }
        });
        paymentSelect?.addEventListener('change', updatePayment);
        cashInput?.addEventListener('input', () => {
            formatCashInput();
            updatePayment();
        });
        checkoutForm?.addEventListener('submit', (event) => {
            if (cart.size === 0) {
                event.preventDefault();
                window.alert('Keranjang masih kosong.');
                return;
            }
            if (methodIsCash() && getCashValue() < getTotal()) {
                event.preventDefault();
                window.alert('Uang diterima belum cukup.');
                cashInput.focus();
                return;
            }
            if (!window.confirm(`Simpan transaksi sebesar ${currency(getTotal())}?`)) event.preventDefault();
        });
        renderCart();
    }
});
