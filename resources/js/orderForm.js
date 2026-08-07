document.addEventListener('alpine:init', () => {
    Alpine.data('createOrderForm', (serverData = {}) => ({
        // Dữ liệu từ server (truyền qua x-data="createOrderForm({...})" trong Blade)
        isEdit: false,
        isVat: false,
        shippingFee: 0,
        discountAmount: 0,
        selectedCouponCode: '',
        products: [],
        users: [],
        coupons: [],
        selectedUserId: '',
        customerName: '',
        customerPhone: '',
        customerAddress: '',
        items: [],
        ...serverData,

        stockErrorMessage: '',
        userQuery: '',
        showUserDrop: false,
        productQuery: '',
        showProductDrop: false,
        couponQuery: '',
        showCouponDrop: false,

        init() {
            if (this.selectedUserId) {
                const u = this.users.find(u => u.id == this.selectedUserId);
                if (u) this.userQuery = u.name + (u.phone ? ' — ' + u.phone : '');
            }
            if (this.selectedCouponCode) {
                const c = this.coupons.find(c => c.code === this.selectedCouponCode);
                if (c) {
                    this.couponQuery = c.code + ' - ' + c.name;
                } else {
                    this.couponQuery = this.selectedCouponCode;
                }
            }
            if (this.items.length) {
                this.items = this.items.map((it, idx) => ({
                    uid: 'item_' + idx + '_' + Date.now(),
                    product_id: String(it.product_id || ''),
                    price: parseFloat(it.price || 0),
                    quantity: parseInt(it.quantity || 1)
                }));
            }
        },

        filteredUsers() {
            if (!this.userQuery.trim()) return this.users.slice(0, 10);
            const q = this.userQuery.toLowerCase();
            return this.users.filter(u =>
                (u.name || '').toLowerCase().includes(q) ||
                (u.phone || '').toLowerCase().includes(q) ||
                (u.email || '').toLowerCase().includes(q)
            ).slice(0, 10);
        },

        selectUser(u) {
            this.selectedUserId = u.id;
            this.userQuery = u.name + (u.phone ? ' — ' + u.phone : '');
            this.customerName = u.name || '';
            this.customerPhone = u.phone || '';
            this.customerAddress = u.address || '';
            this.showUserDrop = false;
            this.onCouponChange();
            if (document.activeElement && typeof document.activeElement.blur === 'function') {
                document.activeElement.blur();
            }
        },

        clearUser() {
            this.selectedUserId = '';
            this.userQuery = '';
            this.customerName = '';
            this.customerPhone = '';
            this.customerAddress = '';
            this.showUserDrop = false;
            this.onCouponChange();
            if (document.activeElement && typeof document.activeElement.blur === 'function') {
                document.activeElement.blur();
            }
        },

        filteredProducts() {
            const selectedIds = new Set(this.items.map(i => String(i.product_id)));
            const availableProducts = this.products.filter(p =>
                parseInt(p.stock || 0) >= 1 && !selectedIds.has(String(p.id))
            );
            if (!this.productQuery.trim()) return availableProducts.slice(0, 10);
            const q = this.productQuery.toLowerCase();
            return availableProducts.filter(p =>
                (p.name || '').toLowerCase().includes(q) ||
                (p.sku || '').toLowerCase().includes(q)
            ).slice(0, 10);
        },

        selectProduct(p) {
            this.addProductById(p.id);
            this.productQuery = '';
            this.showProductDrop = false;
            if (document.activeElement && typeof document.activeElement.blur === 'function') {
                document.activeElement.blur();
            }
        },

        addProductById(productId) {
            if (!productId) return;
            const p = this.getProduct(productId);
            if (!p) return;
            const price = parseFloat(p.final_price || p.sale_price || p.price || 0);
            const existing = this.items.find(i => i.product_id == productId);
            if (existing) {
                existing.quantity = (parseInt(existing.quantity) || 1) + 1;
                this.validateQuantity(existing);
            } else {
                this.items.push({
                    uid: 'item_' + Date.now() + '_' + Math.floor(Math.random() * 1000),
                    product_id: p.id,
                    price,
                    quantity: 1
                });
            }
            this.onCouponChange();
        },

        removeItem(index) {
            if (this.isEdit && this.items.length <= 1) {
                alert('Đơn hàng phải giữ lại ít nhất một sản phẩm!');
                return;
            }
            this.items.splice(index, 1);
            this.onCouponChange();
        },

        getProduct(productId) {
            return this.products.find(p => p.id == productId) || null;
        },

        getStock(productId) {
            const p = this.getProduct(productId);
            return p ? parseInt(p.stock || 0) : 0;
        },

        validateQuantity(item) {
            if (!item.product_id) return;
            const maxStock = this.getStock(item.product_id);
            let val = parseInt(item.quantity);
            if (isNaN(val) || val < 1) {
                item.quantity = 1;
            } else if (maxStock > 0 && val > maxStock) {
                item.quantity = maxStock;
                const p = this.getProduct(item.product_id);
                this.stockErrorMessage = 'Số lượng của "' + (p?.name || 'sản phẩm') + '" vượt quá tồn kho (' + maxStock + ')!';
                setTimeout(() => { this.stockErrorMessage = ''; }, 4000);
            }
        },

        hasCustomer() {
            return !!(this.customerName?.trim() && this.customerPhone?.trim() && this.customerAddress?.trim());
        },

        hasProducts() {
            return this.items.length > 0 && this.subtotal() > 0;
        },

        isReadyForCoupon() {
            return this.hasCustomer() && this.hasProducts();
        },

        availableCoupons() {
            if (!this.isEdit && !this.isReadyForCoupon()) return [];
            const sub = this.subtotal();
            return this.coupons.filter(c => sub >= parseFloat(c.min_order_amount || 0));
        },

        filteredCoupons() {
            const avail = this.availableCoupons();
            if (!this.couponQuery.trim()) return avail.slice(0, 10);
            const q = this.couponQuery.toLowerCase();
            return avail.filter(c =>
                (c.code || '').toLowerCase().includes(q) ||
                (c.name || '').toLowerCase().includes(q)
            ).slice(0, 10);
        },

        selectCoupon(c) {
            this.selectedCouponCode = c.code;
            this.couponQuery = c.code + ' - ' + c.name;
            this.showCouponDrop = false;
            this.onCouponChange();
            if (document.activeElement && typeof document.activeElement.blur === 'function') {
                document.activeElement.blur();
            }
        },

        clearCoupon() {
            this.selectedCouponCode = '';
            this.couponQuery = '';
            this.showCouponDrop = false;
            this.onCouponChange();
            if (document.activeElement && typeof document.activeElement.blur === 'function') {
                document.activeElement.blur();
            }
        },

        subtotal() {
            return this.items.reduce((sum, i) => sum + ((parseFloat(i.price) || 0) * (parseInt(i.quantity) || 1)), 0);
        },

        onCouponChange() {
            if (!this.selectedCouponCode) {
                this.discountAmount = 0;
                return;
            }
            if (!this.isEdit && !this.isReadyForCoupon()) {
                this.selectedCouponCode = '';
                this.couponQuery = '';
                this.discountAmount = 0;
                return;
            }
            const sub = this.subtotal();
            const c = this.coupons.find(c => c.code === this.selectedCouponCode);
            if (!c || (c.min_order_amount && sub < parseFloat(c.min_order_amount))) {
                this.selectedCouponCode = '';
                this.couponQuery = '';
                this.discountAmount = 0;
                return;
            }
            let disc = c.type === 'percent'
                ? (sub * parseFloat(c.value)) / 100
                : parseFloat(c.value);
            if (c.max_discount_amount && disc > parseFloat(c.max_discount_amount)) {
                disc = parseFloat(c.max_discount_amount);
            }
            this.discountAmount = Math.min(disc, sub);
        },

        grandTotal() {
            return Math.max(0, this.subtotal() + (parseFloat(this.shippingFee) || 0) - (parseFloat(this.discountAmount) || 0));
        },

        formatVND(val) {
            return new Intl.NumberFormat('vi-VN').format(val || 0) + 'đ';
        }
    }));
});
