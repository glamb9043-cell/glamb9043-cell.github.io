// Función para manejar el scroll del header
class HeaderScrollManager {
    constructor() {
        this.header = document.getElementById('mainHeader');
        this.lastScrollPosition = 0;
        this.scrollThreshold = 50;
        this.isHeaderVisible = true;
        
        this.init();
    }
    
    init() {
        window.addEventListener('scroll', () => this.handleScroll());
        window.addEventListener('wheel', () => this.handleScroll());
    }
    
    handleScroll() {
        const currentScrollPosition = window.pageYOffset;
        const scrollDirection = currentScrollPosition - this.lastScrollPosition;
        
        if (currentScrollPosition > this.scrollThreshold) {
            if (scrollDirection > 0 && this.isHeaderVisible) {
                this.hideHeader();
            } 
            else if (scrollDirection < 0 && !this.isHeaderVisible) {
                this.showHeader();
            }
        } else {
            if (!this.isHeaderVisible) {
                this.showHeader();
            }
        }
        
        this.lastScrollPosition = currentScrollPosition;
    }
    
    hideHeader() {
        this.header.classList.add('hidden');
        this.isHeaderVisible = false;
    }
    
    showHeader() {
        this.header.classList.remove('hidden');
        this.isHeaderVisible = true;
    }
}

// Manejo del carrito
class ShoppingCart {
    constructor() {
        this.cart = [];
        this.loadCart();
        this.init();
        this.loadProductLinks();
    }
    
    init() {
        // Botones de agregar al carrito
        const addButtons = document.querySelectorAll('.btn-add-cart');
        addButtons.forEach(button => {
            button.addEventListener('click', (e) => {
                const product = e.target.getAttribute('data-product');
                const price = parseFloat(e.target.getAttribute('data-price'));
                this.addToCart(product, price);
            });
        });
        
        // Botones de comprar ahora
        const buyButtons = document.querySelectorAll('.btn-buy-now');
        buyButtons.forEach(button => {
            button.addEventListener('click', (e) => {
                const product = e.target.getAttribute('data-product');
                const price = parseFloat(e.target.getAttribute('data-price'));
                this.buyNow(product, price);
            });
        });
        
        // Botones de guardar link
        const saveButtons = document.querySelectorAll('.btn-save-link');
        saveButtons.forEach(button => {
            button.addEventListener('click', (e) => {
                const product = e.target.getAttribute('data-product');
                const input = document.querySelector(`.mp-link-input[data-product="${product}"]`);
                const link = input.value.trim();
                this.saveProductLink(product, link);
            });
        });
        
        // Icono del carrito
        document.getElementById('cartIcon').addEventListener('click', () => {
            this.toggleCart();
        });
        
        // Cerrar carrito
        document.getElementById('cartClose').addEventListener('click', () => {
            this.closeCart();
        });
        
        // Checkout
        document.getElementById('cartCheckout').addEventListener('click', () => {
            this.checkout();
        });
        
        // Cargar links guardados en los inputs
        this.loadLinksToInputs();
        
        // Crear overlay
        this.createOverlay();
    }
    
    saveProductLink(product, link) {
        if (link && (link.includes('mercadopago') || link.includes('link.mercadopago'))) {
            let savedLinks = JSON.parse(localStorage.getItem('glamBeautyLinks') || '{}');
            savedLinks[product] = link;
            localStorage.setItem('glamBeautyLinks', JSON.stringify(savedLinks));
            
            // Actualizar el botón de comprar ahora
            const buyButton = document.querySelector(`.btn-buy-now[data-product="${product}"]`);
            if (buyButton) {
                buyButton.setAttribute('data-has-link', 'true');
                buyButton.setAttribute('data-link', link);
            }
            
            this.showNotification(`✅ Link guardado para ${product}`, '#4CAF50');
        } else if (link) {
            this.showNotification('⚠️ Por favor ingresa un link válido de Mercado Pago', '#ff9800');
        } else {
            this.showNotification('❌ El link no puede estar vacío', '#f44336');
        }
    }
    
    loadProductLinks() {
        const savedLinks = JSON.parse(localStorage.getItem('glamBeautyLinks') || '{}');
        
        for (const [product, link] of Object.entries(savedLinks)) {
            const buyButton = document.querySelector(`.btn-buy-now[data-product="${product}"]`);
            if (buyButton) {
                buyButton.setAttribute('data-has-link', 'true');
                buyButton.setAttribute('data-link', link);
            }
        }
    }
    
    loadLinksToInputs() {
        const savedLinks = JSON.parse(localStorage.getItem('glamBeautyLinks') || '{}');
        
        for (const [product, link] of Object.entries(savedLinks)) {
            const input = document.querySelector(`.mp-link-input[data-product="${product}"]`);
            if (input) {
                input.value = link;
            }
        }
    }
    
    createOverlay() {
        const overlay = document.createElement('div');
        overlay.className = 'cart-overlay';
        overlay.id = 'cartOverlay';
        overlay.addEventListener('click', () => this.closeCart());
        document.body.appendChild(overlay);
    }
    
    toggleCart() {
        const sidebar = document.getElementById('cartSidebar');
        const overlay = document.getElementById('cartOverlay');
        sidebar.classList.toggle('open');
        overlay.classList.toggle('active');
    }
    
    closeCart() {
        const sidebar = document.getElementById('cartSidebar');
        const overlay = document.getElementById('cartOverlay');
        sidebar.classList.remove('open');
        overlay.classList.remove('active');
    }
    
    addToCart(product, price) {
        const existingItem = this.cart.find(item => item.product === product);
        
        if (existingItem) {
            existingItem.quantity++;
        } else {
            this.cart.push({ product, price, quantity: 1 });
        }
        
        this.saveCart();
        this.updateCartUI();
        this.showNotification(`✨ ${product} agregado al carrito`, '#d4a5a5');
        this.updateCartCount();
    }
    
    removeFromCart(index) {
        this.cart.splice(index, 1);
        this.saveCart();
        this.updateCartUI();
        this.updateCartCount();
        this.showNotification('🗑️ Producto eliminado del carrito', '#ff6b6b');
    }
    
    updateQuantity(index, change) {
        const item = this.cart[index];
        item.quantity += change;
        
        if (item.quantity <= 0) {
            this.removeFromCart(index);
        } else {
            this.saveCart();
            this.updateCartUI();
            this.updateCartCount();
        }
    }
    
    updateCartUI() {
        const cartItems = document.getElementById('cartItems');
        const cartTotal = document.getElementById('cartTotal');
        
        if (this.cart.length === 0) {
            cartItems.innerHTML = `
                <div class="cart-empty">
                    <p>✨ Tu carrito está vacío</p>
                    <p>¡Agrega algunos productos!</p>
                </div>
            `;
            cartTotal.textContent = '$0.00';
            return;
        }
        
        let html = '';
        let total = 0;
        
        this.cart.forEach((item, index) => {
            const itemTotal = item.price * item.quantity;
            total += itemTotal;
            
            html += `
                <div class="cart-item">
                    <div class="cart-item-info">
                        <div class="cart-item-name">${item.product}</div>
                        <div class="cart-item-price">$${item.price.toFixed(2)}</div>
                    </div>
                    <div class="cart-item-quantity">
                        <button class="quantity-btn" onclick="shoppingCart.updateQuantity(${index}, -1)">-</button>
                        <span>${item.quantity}</span>
                        <button class="quantity-btn" onclick="shoppingCart.updateQuantity(${index}, 1)">+</button>
                        <button class="cart-item-remove" onclick="shoppingCart.removeFromCart(${index})">🗑️</button>
                    </div>
                </div>
            `;
        });
        
        cartItems.innerHTML = html;
        cartTotal.textContent = `$${total.toFixed(2)}`;
    }
    
    updateCartCount() {
        const cartCount = document.getElementById('cartCount');
        const totalItems = this.cart.reduce((sum, item) => sum + item.quantity, 0);
        cartCount.textContent = totalItems;
        
        // Animación del contador
        cartCount.style.transform = 'scale(1.2)';
        setTimeout(() => {
            cartCount.style.transform = 'scale(1)';
        }, 200);
    }
    
    saveCart() {
        localStorage.setItem('glamBeautyCart', JSON.stringify(this.cart));
    }
    
    loadCart() {
        const savedCart = localStorage.getItem('glamBeautyCart');
        if (savedCart) {
            this.cart = JSON.parse(savedCart);
            this.updateCartUI();
            this.updateCartCount();
        }
    }
    
    // Comprar ahora desde el botón del producto
    buyNow(product, price) {
        // Buscar si el producto tiene un link guardado
        const savedLinks = JSON.parse(localStorage.getItem('glamBeautyLinks') || '{}');
        const productLink = savedLinks[product];
        
        if (productLink && productLink !== '#') {
            // Si tiene link de Mercado Pago, abrirlo
            window.open(productLink, '_blank');
        } else {
            // Si no tiene link, enviar por WhatsApp con el NUEVO NÚMERO
            const message = `Hola Glam Beauty, me interesa comprar: ${product} - $${price}. ¿Podrían darme más información?`;
            const whatsappUrl = `https://wa.me/5215521006445?text=${encodeURIComponent(message)}`;
            window.open(whatsappUrl, '_blank');
        }
    }
    
    // Checkout desde el carrito
    checkout() {
        if (this.cart.length === 0) {
            this.showNotification('🛒 Tu carrito está vacío', '#ff6b6b');
            return;
        }
        
        let message = 'Hola Glam Beauty, me interesa hacer el siguiente pedido:%0A%0A';
        let total = 0;
        
        this.cart.forEach(item => {
            message += `✨ ${item.product} x${item.quantity} = $${(item.price * item.quantity).toFixed(2)}%0A`;
            total += item.price * item.quantity;
        });
        
        message += `%0A💰 TOTAL: $${total.toFixed(2)}%0A%0A`;
        message += `📦 ¿Podrían darme información sobre el envío y formas de pago?%0A%0A`;
        message += `¡Gracias! 💖`;
        
        // WhatsApp con el NUEVO NÚMERO
        const whatsappUrl = `https://wa.me/5215521006445?text=${message}`;
        window.open(whatsappUrl, '_blank');
        this.closeCart();
    }
    
    showNotification(message, color) {
        const notification = document.createElement('div');
        notification.textContent = message;
        notification.style.cssText = `
            position: fixed;
            bottom: 100px;
            right: 30px;
            background: ${color};
            color: white;
            padding: 12px 20px;
            border-radius: 25px;
            z-index: 1000;
            animation: slideInRight 0.3s ease;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            font-family: 'Poppins', sans-serif;
        `;
        
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.style.animation = 'slideOutRight 0.3s ease';
            setTimeout(() => {
                notification.remove();
            }, 300);
        }, 2000);
    }
}

// Manejo de modales
class ModalManager {
    constructor() {
        this.termsModal = document.getElementById('termsModal');
        this.privacyModal = document.getElementById('privacyModal');
        this.init();
    }
    
    init() {
        if (document.getElementById('termsLink')) {
            document.getElementById('termsLink').addEventListener('click', (e) => {
                e.preventDefault();
                this.openModal(this.termsModal);
            });
        }
        
        if (document.getElementById('privacyLink')) {
            document.getElementById('privacyLink').addEventListener('click', (e) => {
                e.preventDefault();
                this.openModal(this.privacyModal);
            });
        }
        
        const closeButtons = document.querySelectorAll('.close-modal');
        closeButtons.forEach(button => {
            button.addEventListener('click', () => {
                this.closeModal(this.termsModal);
                this.closeModal(this.privacyModal);
            });
        });
        
        window.addEventListener('click', (e) => {
            if (e.target === this.termsModal) {
                this.closeModal(this.termsModal);
            }
            if (e.target === this.privacyModal) {
                this.closeModal(this.privacyModal);
            }
        });
    }
    
    openModal(modal) {
        if (modal) {
            modal.style.display = 'block';
            document.body.style.overflow = 'hidden';
        }
    }
    
    closeModal(modal) {
        if (modal) {
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
    }
}

// Animaciones CSS adicionales
const styleSheet = document.createElement('style');
styleSheet.textContent = `
    @keyframes slideInRight {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes slideOutRight {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }
`;
document.head.appendChild(styleSheet);

// Variable global para el carrito
let shoppingCart;

// Inicializar todo cuando el DOM esté listo
document.addEventListener('DOMContentLoaded', () => {
    new HeaderScrollManager();
    shoppingCart = new ShoppingCart();
    new ModalManager();
    window.shoppingCart = shoppingCart; // Para acceso desde onclick
});

// Optimización para dispositivos táctiles
let touchStartY = 0;
document.addEventListener('touchstart', (e) => {
    touchStartY = e.touches[0].clientY;
});

document.addEventListener('touchmove', (e) => {
    const touchEndY = e.touches[0].clientY;
    const scrollDirection = touchStartY - touchEndY;
    
    if (Math.abs(scrollDirection) > 10) {
        window.dispatchEvent(new Event('scroll'));
    }
});
