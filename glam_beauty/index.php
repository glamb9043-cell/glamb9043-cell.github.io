<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Glam Beauty - Productos de Maquillaje</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Header con imagen de fondo -->
    <header class="hero-header" id="mainHeader">
        <div class="header-overlay"></div>
        <div class="header-content">
            <h1 class="site-title">✨ Glam Beauty ✨</h1>
            <p class="site-tagline">Donde la belleza encuentra su esencia</p>
        </div>
    </header>

    <!-- Icono del carrito flotante -->
    <div class="cart-icon" id="cartIcon">
        <div class="cart-icon-inner">
            🛒
            <span class="cart-count" id="cartCount">0</span>
        </div>
        <span class="cart-tooltip">Ver carrito</span>
    </div>

    <!-- Sidebar del carrito -->
    <div class="cart-sidebar" id="cartSidebar">
        <div class="cart-header">
            <h3>🛒 Mi Carrito</h3>
            <button class="cart-close" id="cartClose">&times;</button>
        </div>
        <div class="cart-items" id="cartItems">
            <div class="cart-empty">
                <p>✨ Tu carrito está vacío</p>
                <p>¡Agrega algunos productos!</p>
            </div>
        </div>
        <div class="cart-footer">
            <div class="cart-total">
                <span>Total:</span>
                <span class="total-amount" id="cartTotal">$0.00</span>
            </div>
            <button class="cart-checkout" id="cartCheckout">Comprar ahora</button>
        </div>
    </div>

    <!-- Botón flotante de WhatsApp -->
    <a href="https://wa.me/5215521006445?text=Hola%20Glam%20Beauty%2C%20me%20interesa%20un%20producto" 
       class="whatsapp-float" 
       target="_blank"
       aria-label="Contactar por WhatsApp">
        <img src="img/whatsapp-icon.png" alt="WhatsApp" class="whatsapp-icon">
        <span class="whatsapp-tooltip">¡Contáctanos!</span>
    </a>

    <!-- Contenido principal -->
    <main class="main-content">
        <section class="products-section">
            <h2>✨ Nuestros Productos ✨</h2>
            <div class="products-grid">
                
                <!-- Producto 1 - CAMBIA EL # POR TU LINK DE MERCADO PAGO -->
                <div class="product-card">
                    <div class="product-image">
                        <img src="img/paleta-3-en-1.jpeg" alt="Paleta de maquillaje 3 en 1">
                    </div>
                    <h3>Paleta de maquillaje 3 en 1</h3>
                    <p>Versátil paleta que combina sombras, rubor y iluminador</p>
                    <span class="price">$80.00</span>
                    <div class="product-buttons">
                        <button class="btn-add-cart" data-product="Paleta de maquillaje 3 en 1" data-price="80">Agregar al carrito</button>
                        <a href="https://mpago.la/1KgpHAY" target="_blank" class="btn-buy-now-link">Comprar ahora</a>
                    </div>
                </div>

                <!-- Producto 2 - CAMBIA EL # POR TU LINK DE MERCADO PAGO -->
                <div class="product-card">
                    <div class="product-image">
                        <img src="img/sombras-saniye.jpg" alt="Sombras Saniye para ojos">
                    </div>
                    <h3>Sombras Saniye para ojos</h3>
                    <p>Pigmentación intensa y larga duración</p>
                    <span class="price">$50.00</span>
                    <div class="product-buttons">
                        <button class="btn-add-cart" data-product="Sombras Saniye para ojos" data-price="50">Agregar al carrito</button>
                        <a href="https://mpago.la/2AhBX4b" target="_blank" class="btn-buy-now-link">Comprar ahora</a>
                    </div>
                </div>

                <!-- Producto 3 - CAMBIA EL # POR TU LINK DE MERCADO PAGO -->
                <div class="product-card">
                    <div class="product-image">
                        <img src="img/paleta-bob-esponja.webp" alt="Paleta FavorBeauty Bob Esponja">
                    </div>
                    <h3>Paleta FavorBeauty Bob Esponja</h3>
                    <p>Edición limitada con colores divertidos</p>
                    <span class="price">$100.00</span>
                    <div class="product-buttons">
                        <button class="btn-add-cart" data-product="Paleta FavorBeauty Bob Esponja" data-price="100">Agregar al carrito</button>
                        <a href="https://mpago.la/2VMeKU4" target="_blank" class="btn-buy-now-link">Comprar ahora</a>
                    </div>
                </div>

                <!-- Producto 4 - CAMBIA EL # POR TU LINK DE MERCADO PAGO -->
                <div class="product-card">
                    <div class="product-image">
                        <img src="img/paleta-calamardo.webp" alt="Paleta FavorBeauty Calamardo">
                    </div>
                    <h3>Paleta FavorBeauty Calamardo</h3>
                    <p>Tonos únicos inspirados en el personaje</p>
                    <span class="price">$100.00</span>
                    <div class="product-buttons">
                        <button class="btn-add-cart" data-product="Paleta FavorBeauty Calamardo" data-price="65">Agregar al carrito</button>
                        <a href="https://mpago.la/2VMeKU4" target="_blank" class="btn-buy-now-link">Comprar ahora</a>
                    </div>
                </div>

                <!-- Producto 5 - CAMBIA EL # POR TU LINK DE MERCADO PAGO -->
                <div class="product-card">
                    <div class="product-image">
                        <img src="img/tinta-labios-saniye.jpg" alt="Tinta de labios Saniye color waterproof">
                    </div>
                    <h3>Tinta de labios Saniye waterproof</h3>
                    <p>Color duradero y resistente al agua</p>
                    <span class="price">$35.00</span>
                    <div class="product-buttons">
                        <button class="btn-add-cart" data-product="Tinta de labios Saniye waterproof" data-price="35">Agregar al carrito</button>
                        <a href="https://mpago.la/2DEm8A5" target="_blank" class="btn-buy-now-link">Comprar ahora</a>
                    </div>
                </div>

                <!-- Producto 6 - CAMBIA EL # POR TU LINK DE MERCADO PAGO -->
                <div class="product-card">
                    <div class="product-image">
                        <img src="img/labial-liquido-saniye.webp" alt="Super stay Labial liquido Saniye">
                    </div>
                    <h3>Super stay Labial líquido Saniye</h3>
                    <p>Larga duración, hasta 12 horas</p>
                    <span class="price">$45.00</span>
                    <div class="product-buttons">
                        <button class="btn-add-cart" data-product="Super stay Labial líquido Saniye" data-price="45">Agregar al carrito</button>
                        <a href="https://mpago.la/2BMe7TP" target="_blank" class="btn-buy-now-link">Comprar ahora</a>
                    </div>
                </div>

                <!-- Producto 7 - CAMBIA EL # POR TU LINK DE MERCADO PAGO -->
                <div class="product-card">
                    <div class="product-image">
                        <img src="img/lapiz-labial-saniye.jpg" alt="Lapiz labial matte Saniye">
                    </div>
                    <h3>Lápiz labial matte Saniye</h3>
                    <p>Acabado mate y textura cremosa</p>
                    <span class="price">$30.00</span>
                    <div class="product-buttons">
                        <button class="btn-add-cart" data-product="Lápiz labial matte Saniye" data-price="30">Agregar al carrito</button>
                        <a href="https://mpago.la/2zcqvTy" target="_blank" class="btn-buy-now-link">Comprar ahora</a>
                    </div>
                </div>

                <!-- Producto 8 - CAMBIA EL # POR TU LINK DE MERCADO PAGO -->
                <div class="product-card">
                    <div class="product-image">
                        <img src="img/paleta-rubor-saniye.jpg" alt="Paleta de rubor Saniye">
                    </div>
                    <h3>Paleta de rubor Saniye</h3>
                    <p>Múltiples tonos para un acabado natural</p>
                    <span class="price">$50.00</span>
                    <div class="product-buttons">
                        <button class="btn-add-cart" data-product="Paleta de rubor Saniye" data-price="50">Agregar al carrito</button>
                        <a href="https://mpago.la/1sewMFb" target="_blank" class="btn-buy-now-link">Comprar ahora</a>
                    </div>
                </div>

                <!-- Producto 9 - CAMBIA EL # POR TU LINK DE MERCADO PAGO -->
                <div class="product-card">
                    <div class="product-image">
                        <img src="img/rubor-barra-saniye.jpg" alt="Saniye pH Cheek Balm Stick">
                    </div>
                    <h3>Saniye pH Cheek Balm Stick</h3>
                    <p>Rubor en barra que se adapta a tu pH</p>
                    <span class="price">$85.00</span>
                    <div class="product-buttons">
                        <button class="btn-add-cart" data-product="Saniye pH Cheek Balm Stick" data-price="85">Agregar al carrito</button>
                        <a href="https://mpago.la/2jgtczU" target="_blank" class="btn-buy-now-link">Comprar ahora</a>
                    </div>
                </div>

                <!-- Producto 10 - CAMBIA EL # POR TU LINK DE MERCADO PAGO -->
                <div class="product-card">
                    <div class="product-image">
                        <img src="img/delineador-matte-saniye.webp" alt="Delineador liquido Saniye Matte">
                    </div>
                    <h3>Delineador líquido Saniye Matte</h3>
                    <p>Trazo preciso y acabado mate</p>
                    <span class="price">$30.00</span>
                    <div class="product-buttons">
                        <button class="btn-add-cart" data-product="Delineador líquido Saniye Matte" data-price="30">Agregar al carrito</button>
                        <a href="https://mpago.la/2pt2zec" target="_blank" class="btn-buy-now-link">Comprar ahora</a>
                    </div>
                </div>

                <!-- Producto 11 - CAMBIA EL # POR TU LINK DE MERCADO PAGO -->
                <div class="product-card">
                    <div class="product-image">
                        <img src="img/delineador-hyper-saniye.jpg" alt="Delineador liquido Saniye Hyper">
                    </div>
                    <h3>Delineador líquido Saniye Hyper</h3>
                    <p>Color intenso y ultra pigmentado</p>
                    <span class="price">$50.00</span>
                    <div class="product-buttons">
                        <button class="btn-add-cart" data-product="Delineador líquido Saniye Hyper" data-price="50">Agregar al carrito</button>
                        <a href="#" target="_blank" class="btn-buy-now-link">Comprar ahora</a>
                    </div>
                </div>

                <!-- Producto 12 - CAMBIA EL # POR TU LINK DE MERCADO PAGO -->
                <div class="product-card">
                    <div class="product-image">
                        <img src="img/gel-cejas-saniye.jpg" alt="Gel para cejas Saniye Fix gel">
                    </div>
                    <h3>Gel para cejas Saniye Fix gel</h3>
                    <p>Fija y peina las cejas todo el día</p>
                    <span class="price">$30.00</span>
                    <div class="product-buttons">
                        <button class="btn-add-cart" data-product="Gel para cejas Saniye Fix gel" data-price="30">Agregar al carrito</button>
                        <a href="https://mpago.la/2JHXW51" target="_blank" class="btn-buy-now-link">Comprar ahora</a>
                    </div>
                </div>

            </div>
        </section>

        <!-- Nueva sección simbólica sobre belleza -->
        <section class="beauty-message">
            <div class="beauty-content">
                <span class="beauty-icon">💖</span>
                <h2>La belleza no tiene reglas</h2>
                <p>Es la luz que brilla desde tu interior, la confianza que te hace única,<br>
                el arte de ser tú misma sin miedo a brillar.</p>
                <div class="beauty-decoration">
                    <span>✨</span> <span>🌸</span> <span>💫</span>
                </div>
            </div>
        </section>
    </main>

    <footer class="main-footer">
        <div class="footer-content">
            <div class="footer-section">
                <h4>✨ Glam Beauty ✨</h4>
                <p>Tu belleza es nuestra inspiración</p>
            </div>
            <div class="footer-section">
                <h4>Enlaces</h4>
                <ul class="footer-links">
                    <li><a href="#" id="termsLink">Términos y Condiciones</a></li>
                    <li><a href="#" id="privacyLink">Política de Privacidad</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h4>Contacto</h4>
                <a href="https://wa.me/5215610420787?text=Hola%20Glam%20Beauty%2C%20me%20interesa%20un%20producto" 
                   class="footer-whatsapp" 
                   target="_blank">
                    <img src="img/whatsapp-icon.png" alt="WhatsApp" class="footer-whatsapp-icon">
                    +52 1 55 2100 6445
                </a>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2024 Glam Beauty - Donde la belleza encuentra su esencia</p>
        </div>
    </footer>

    <!-- Modal de Términos y Condiciones -->
    <div id="termsModal" class="modal">
        <div class="modal-content">
            <span class="close-modal">&times;</span>
            <h2>Términos y Condiciones</h2>
            <div class="modal-body">
                <h3>1. Aceptación de los términos</h3>
                <p>Al acceder y utilizar este sitio web, aceptas cumplir con estos términos y condiciones.</p>
                
                <h3>2. Productos</h3>
                <p>Los productos mostrados en Glam Beauty son originales y están sujetos a disponibilidad. Los precios pueden cambiar sin previo aviso.</p>
                
                <h3>3. Envíos</h3>
                <p>Los tiempos de envío varían según la ubicación. El costo de envío se calculará al momento de la compra.</p>
                
                <h3>4. Devoluciones</h3>
                <p>Aceptamos devoluciones dentro de los 15 días posteriores a la compra, siempre que el producto esté en su empaque original.</p>
                
                <h3>5. Privacidad</h3>
                <p>Tus datos personales serán tratados con confidencialidad y no serán compartidos con terceros.</p>
                
                <h3>6. Contacto</h3>
                <p>Para cualquier duda, contáctanos a través de nuestro WhatsApp: +52 1 55 2100 6445</p>
            </div>
        </div>
    </div>

    <!-- Modal de Política de Privacidad -->
    <div id="privacyModal" class="modal">
        <div class="modal-content">
            <span class="close-modal">&times;</span>
            <h2>Política de Privacidad</h2>
            <div class="modal-body">
                <h3>Recopilación de información</h3>
                <p>Recopilamos información personal como nombre, correo electrónico y dirección de envío para procesar tus pedidos.</p>
                
                <h3>Uso de la información</h3>
                <p>Utilizamos tu información para procesar pedidos, mejorar nuestros servicios y comunicarnos contigo.</p>
                
                <h3>Protección de datos</h3>
                <p>Implementamos medidas de seguridad para proteger tu información personal contra accesos no autorizados.</p>
                
                <h3>Cookies</h3>
                <p>Utilizamos cookies para mejorar tu experiencia de navegación en nuestro sitio.</p>
                
                <h3>Tus derechos</h3>
                <p>Tienes derecho a acceder, modificar o eliminar tus datos personales en cualquier momento.</p>
            </div>
        </div>
    </div>

    <script src="js/main.js"></script>
</body>
</html>