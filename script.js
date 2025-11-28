let currentUser = null;
let cart = [];
let products = [];
let currentSlide = 0;
let slideInterval;

const DEPOSIT_THRESHOLD = 10000;
const DEPOSIT_PERCENTAGE = 0.30;
const RESERVATION_DAYS = 4;

document.addEventListener('DOMContentLoaded', async function() {
    const savedUser = localStorage.getItem('currentUser');
    if (savedUser) {
        currentUser = JSON.parse(savedUser);
        updateUserDisplay();
    }
    
    const savedCart = localStorage.getItem('cart');
    if (savedCart) {
        cart = JSON.parse(savedCart);
        updateCartDisplay();
    }
    
    await loadProducts();
    initCarousel();
    setupEventListeners();
});

function setupEventListeners() {
    const cartBtn = document.getElementById('cartBtn');
    if (cartBtn) cartBtn.addEventListener('click', toggleCart);
    
    const cartClose = document.getElementById('cartClose');
    if (cartClose) cartClose.addEventListener('click', toggleCart);
    
    const checkoutBtn = document.getElementById('checkoutBtn');
    if (checkoutBtn) checkoutBtn.addEventListener('click', confirmReservation);
    
    const searchInput = document.getElementById('searchInput');
    if (searchInput) searchInput.addEventListener('input', filterProducts);
    
    const categoryFilter = document.getElementById('categoryFilter');
    if (categoryFilter) categoryFilter.addEventListener('change', filterProducts);
    
    const stockFilter = document.getElementById('stockFilter');
    if (stockFilter) stockFilter.addEventListener('change', filterProducts);
    
    const loginForm = document.getElementById('loginForm');
    if (loginForm) loginForm.addEventListener('submit', handleLogin);
    
    const registerForm = document.getElementById('registerForm');
    if (registerForm) registerForm.addEventListener('submit', handleRegister);
    
    const menuToggle = document.getElementById('menuToggle');
    if (menuToggle) menuToggle.addEventListener('click', toggleMobileMenu);
}

function toggleMobileMenu() {
    const nav = document.querySelector('nav');
    if (nav) nav.classList.toggle('open');
}

async function loadProducts() {
    try {
        const response = await fetch('api/products.php?action=list');
        const data = await response.json();
        
        if (data.success) {
            products = data.products;
            displayProducts(products);
            populateCategoryFilter();
        }
    } catch (error) {
        console.error('Error loading products:', error);
    }
}

// Función auxiliar para determinar si es URL o emoji
function getImageHTML(imageValue) {
    if (!imageValue || imageValue === 'null' || imageValue === '') {
        return '<div style="font-size: 4rem;">🌿</div>';
    }
    
    // Si parece una URL completa (contiene http o www)
    if (imageValue.includes('http') || imageValue.includes('www.')) {
        return `<img src="${imageValue}" alt="Planta" style="width: 100%; height: 100%; object-fit: cover;" onerror="this.style.display='none'; this.parentElement.innerHTML='<div style=\\'font-size: 4rem;\\'>🌿</div>';">`;
    }
    
    // Si contiene extensión de imagen (.jpg, .png, .gif, .webp, .jpeg)
    if (imageValue.match(/\.(jpg|jpeg|png|gif|webp)$/i)) {
        return `<img src="${imageValue}" alt="Planta" style="width: 100%; height: 100%; object-fit: cover;" onerror="this.style.display='none'; this.parentElement.innerHTML='<div style=\\'font-size: 4rem;\\'>🌿</div>';">`;
    }
    
    // Si contiene / o \ (es una ruta de archivo)
    if (imageValue.includes('/') || imageValue.includes('\\')) {
        return `<img src="${imageValue}" alt="Planta" style="width: 100%; height: 100%; object-fit: cover;" onerror="this.style.display='none'; this.parentElement.innerHTML='<div style=\\'font-size: 4rem;\\'>🌿</div>';">`;
    }
    
    // Si no, asumimos que es un emoji o texto corto
    return `<div style="font-size: 4rem;">${imageValue}</div>`;
}

function displayProducts(productsToShow) {
    const grid = document.getElementById('productsGrid');
    const featuredGrid = document.getElementById('featuredProducts');
    
    if (grid) {
        if (productsToShow.length === 0) {
            grid.innerHTML = '<p style="text-align: center; padding: 2rem; grid-column: 1/-1;">No hay productos disponibles</p>';
            return;
        }
        
        grid.innerHTML = productsToShow.map(p => `
            <div class="product-card">
                <div class="product-image" style="display: flex; align-items: center; justify-content: center; background: #f0f0f0; overflow: hidden;">
                    ${getImageHTML(p.image)}
                </div>
                <div class="product-info">
                    <h3 class="product-name">${p.name}</h3>
                    <p class="product-description">${p.description || ''}</p>
                    <div class="product-price">$${parseFloat(p.price).toLocaleString('es-AR')}</div>
                    <div class="product-actions">
                        ${p.stock_available ? 
                            `<button class="btn" onclick="addToCart(${p.id})">Agregar al carrito</button>` :
                            `<button class="btn" disabled>Sin stock</button>`
                        }
                    </div>
                </div>
            </div>
        `).join('');
    }
    
    if (featuredGrid) {
        const featured = productsToShow.filter(p => p.stock_available).slice(0, 4);
        featuredGrid.innerHTML = featured.map(p => `
            <div class="product-card">
                <div class="product-image" style="display: flex; align-items: center; justify-content: center; background: #f0f0f0; overflow: hidden;">
                    ${getImageHTML(p.image)}
                </div>
                <div class="product-info">
                    <h3 class="product-name">${p.name}</h3>
                    <p class="product-description">${p.description || ''}</p>
                    <div class="product-price">$${parseFloat(p.price).toLocaleString('es-AR')}</div>
                    <div class="product-actions">
                        <button class="btn" onclick="addToCart(${p.id})">Agregar al carrito</button>
                    </div>
                </div>
            </div>
        `).join('');
    }
}

// Función para filtrar productos
function filterProducts() {
    const searchInput = document.getElementById('searchInput');
    const categoryFilter = document.getElementById('categoryFilter');
    const stockFilter = document.getElementById('stockFilter');
    
    const search = searchInput ? searchInput.value.toLowerCase() : '';
    const category = categoryFilter ? categoryFilter.value : '';
    const stock = stockFilter ? stockFilter.value : '';
    
    let filtered = products;
    
    if (search) {
        filtered = filtered.filter(p => 
            p.name.toLowerCase().includes(search) ||
            (p.description && p.description.toLowerCase().includes(search))
        );
    }
    
    if (category) {
        filtered = filtered.filter(p => p.category === category);
    }
    
    if (stock === 'disponible') {
        filtered = filtered.filter(p => p.stock_available);
    } else if (stock === 'sin_stock') {
        filtered = filtered.filter(p => !p.stock_available);
    }
    
    displayProducts(filtered);
}

// Función para popular el filtro de categorías
function populateCategoryFilter() {
    const categoryFilter = document.getElementById('categoryFilter');
    if (!categoryFilter) return;
    
    const categories = [...new Set(products.map(p => p.category).filter(c => c))];
    
    categoryFilter.innerHTML = '<option value="">Todas las categorías</option>';
    
    categories.forEach(category => {
        const option = document.createElement('option');
        option.value = category;
        option.textContent = category;
        categoryFilter.appendChild(option);
    });
}


async function handleLogin(event) {
    event.preventDefault();
    
    const email = document.getElementById('loginEmail').value.trim();
    const password = document.getElementById('loginPassword').value;
    
    try {
        const response = await fetch('api/auth.php?action=login', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ email, password })
        });
        
        const data = await response.json();
        
        if (data.success) {
            currentUser = data.user;
            localStorage.setItem('currentUser', JSON.stringify(currentUser));
            updateUserDisplay();
            closeLoginModal();
            alert('¡Bienvenido de nuevo!');
        } else {
            alert(data.message || 'Credenciales incorrectas');
        }
    } catch (error) {
        console.error('Error en login:', error);
        alert('Error de conexión');
    }
}

async function handleRegister(event) {
    event.preventDefault();
    
    const name = document.getElementById('registerName').value.trim();
    const email = document.getElementById('registerEmail').value.trim();
    const phone = document.getElementById('registerPhone').value.trim();
    const password = document.getElementById('registerPassword').value;
    const passwordConfirm = document.getElementById('registerPasswordConfirm')?.value;
    
    if (passwordConfirm && password !== passwordConfirm) {
        alert('Las contraseñas no coinciden');
        return;
    }
    
    try {
        const response = await fetch('api/auth.php?action=register', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ name, email, phone, password })
        });
        
        const data = await response.json();
        
        if (data.success) {
            currentUser = data.user;
            localStorage.setItem('currentUser', JSON.stringify(currentUser));
            updateUserDisplay();
            closeLoginModal();
            alert('¡Cuenta creada exitosamente!');
        } else {
            alert(data.message || 'Error al crear la cuenta');
        }
    } catch (error) {
        console.error('Error en registro:', error);
        alert('Error de conexión');
    }
}

function logout() {
    if (confirm('¿Cerrar sesión?')) {
        currentUser = null;
        localStorage.removeItem('currentUser');
        cart = [];
        localStorage.removeItem('cart');
        updateUserDisplay();
        updateCartDisplay();
        alert('Sesión cerrada');
        window.location.href = 'index.html';
    }
}

function updateUserDisplay() {
    const userNav = document.getElementById('userNav');
    
    if (userNav) {
        if (currentUser) {
            userNav.innerHTML = `
                <a href="mis_reservas.html">Mis Reservas</a>
                <a href="#" onclick="logout()">Cerrar Sesión (${currentUser.name.split(' ')[0]})</a>
            `;
        } else {
            userNav.innerHTML = '<a href="#" onclick="showLoginModal()">Iniciar Sesión</a>';
        }
    }
}

function showLoginModal() {
    const modal = document.getElementById('loginModal');
    if (modal) {
        modal.style.display = 'flex';
        showLoginForm();
    }
}

function closeLoginModal() {
    const modal = document.getElementById('loginModal');
    if (modal) modal.style.display = 'none';
}

function showLoginForm() {
    const loginForm = document.getElementById('loginForm');
    const registerForm = document.getElementById('registerForm');
    if (loginForm) loginForm.style.display = 'block';
    if (registerForm) registerForm.style.display = 'none';
}

function showRegisterForm() {
    const loginForm = document.getElementById('loginForm');
    const registerForm = document.getElementById('registerForm');
    if (loginForm) loginForm.style.display = 'none';
    if (registerForm) registerForm.style.display = 'block';
}

function updateCartDisplay() {
    const cartCount = document.getElementById('cartCount');
    const cartItems = document.getElementById('cartItems');
    const cartTotal = document.getElementById('cartTotal');
    const cartSenaInfo = document.getElementById('cartSenaInfo');
    
    if (cartCount) {
        const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
        cartCount.textContent = totalItems;
        cartCount.style.display = totalItems > 0 ? 'inline-block' : 'none';
    }
    
    if (!cartItems) return;
    
    if (cart.length === 0) {
        cartItems.innerHTML = '<p style="text-align: center; padding: 2rem; color: #999;">El carrito está vacío</p>';
        if (cartTotal) cartTotal.textContent = '$0';
        if (cartSenaInfo) cartSenaInfo.style.display = 'none';
        return;
    }
    
    cartItems.innerHTML = cart.map(item => `
        <div class="cart-item" style="display: flex; justify-content: space-between; align-items: center; padding: 1rem; border-bottom: 1px solid #e0e0e0;">
            <div>
                <strong>${item.name}</strong>
                <div style="color: #666;">$${item.price.toLocaleString('es-AR')} x ${item.quantity}</div>
            </div>
            <div style="display: flex; gap: 0.5rem; align-items: center;">
                <button onclick="updateCartQuantity(${item.id}, -1)" style="padding: 0.25rem 0.5rem;">-</button>
                <span style="min-width: 2rem; text-align: center;">${item.quantity}</span>
                <button onclick="updateCartQuantity(${item.id}, 1)" style="padding: 0.25rem 0.5rem;">+</button>
                <button onclick="removeFromCart(${item.id})" style="color: #dc3545; margin-left: 0.5rem;">🗑️</button>
            </div>
        </div>
    `).join('');
    
    const total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    if (cartTotal) cartTotal.textContent = `$${total.toLocaleString('es-AR')}`;
    
    if (cartSenaInfo) {
        if (total > DEPOSIT_THRESHOLD) {
            const deposit = total * DEPOSIT_PERCENTAGE;
            cartSenaInfo.innerHTML = `
                <strong>⚠️ Seña requerida: $${deposit.toLocaleString('es-AR')}</strong>
                <p style="margin: 0.5rem 0 0; font-size: 0.875rem;">Deberás subir el comprobante después de confirmar.</p>
            `;
            cartSenaInfo.style.display = 'block';
        } else {
            cartSenaInfo.style.display = 'none';
        }
    }
    
    localStorage.setItem('cart', JSON.stringify(cart));
}

function addToCart(productId) {
    const product = products.find(p => p.id === productId);
    if (!product) return;
    
    const cartItem = cart.find(item => item.id === productId);
    
    if (cartItem) {
        cartItem.quantity++;
    } else {
        cart.push({
            id: product.id,
            name: product.name,
            price: parseFloat(product.price),
            quantity: 1
        });
    }
    
    updateCartDisplay();
    alert(`${product.name} agregado al carrito`);
}

function updateCartQuantity(productId, change) {
    const cartItem = cart.find(item => item.id === productId);
    if (!cartItem) return;
    
    cartItem.quantity += change;
    
    if (cartItem.quantity <= 0) {
        removeFromCart(productId);
    } else {
        updateCartDisplay();
    }
}

function removeFromCart(productId) {
    cart = cart.filter(item => item.id !== productId);
    updateCartDisplay();
}

function toggleCart() {
    const sidebar = document.getElementById('cartContainer');
    if (sidebar) {
        if (sidebar.classList.contains('open')) {
            sidebar.classList.remove('open');
        } else {
            sidebar.classList.add('open');
        }
    }
}

function confirmReservation() {
    if (cart.length === 0) {
        alert('El carrito está vacío');
        return;
    }
    
    if (!currentUser) {
        toggleCart();
        showLoginModal();
        return;
    }
    
    processReservation();
}

async function processReservation() {
    const total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    const requiresDeposit = total > DEPOSIT_THRESHOLD;
    const deposit = requiresDeposit ? total * DEPOSIT_PERCENTAGE : 0;
    
    const reservationData = {
        client_name: currentUser.name,
        email: currentUser.email,
        phone: currentUser.phone,
        total: total,
        deposit: deposit,
        requires_deposit: requiresDeposit,
        payment_method: 'transferencia',
        items: cart.map(item => ({
            product_id: item.id,
            product_name: item.name,
            quantity: item.quantity,
            price: item.price
        }))
    };
    
    try {
        const response = await fetch('api/reservations.php?action=create', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(reservationData)
        });
        
        // Obtener el texto de la respuesta primero
        const responseText = await response.text();
        console.log('Respuesta del servidor:', responseText);
        
        // Intentar parsear como JSON
        let data;
        try {
            data = JSON.parse(responseText);
        } catch (e) {
            console.error('Error parseando JSON:', e);
            console.error('Respuesta recibida:', responseText);
            alert('Error del servidor. Abrí la consola (F12) para ver más detalles.');
            return;
        }
        
        if (data.success) {
            cart = [];
            localStorage.removeItem('cart');
            updateCartDisplay();
            toggleCart();
            
            // Mostrar modal de confirmación con opciones de pago
            showPaymentModal(data.reservation, total, deposit, requiresDeposit);
        } else {
            alert('Error: ' + data.message);
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Error al crear la reserva');
    }
}

function showPaymentModal(reservation, total, deposit, requiresDeposit) {
    const reservationId = reservation.id;
    const balance = total - deposit;
    
    // Crear modal
    const modal = document.createElement('div');
    modal.id = 'paymentModal';
    modal.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0,0,0,0.7);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 10000;
        padding: 1rem;
    `;
    
    const itemsList = cart.map(item => `<li>• ${item.quantity}x ${item.name}</li>`).join('');
    
    if (requiresDeposit) {
        // Modal para reservas que requieren seña
        modal.innerHTML = `
            <div style="
                background: white;
                border-radius: 16px;
                max-width: 500px;
                width: 100%;
                max-height: 90vh;
                overflow-y: auto;
                box-shadow: 0 8px 32px rgba(0,0,0,0.3);
            ">
                <div style="padding: 2rem; text-align: center;">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">✅</div>
                    <h2 style="color: #2e7d32; margin-bottom: 0.5rem;">¡Reserva Creada con Éxito!</h2>
                    <p style="color: #666; margin-bottom: 2rem;">Número de Reserva: <strong>#${reservationId}</strong></p>
                    
                    <div style="background: #f5f5f5; padding: 1.5rem; border-radius: 12px; margin-bottom: 2rem; text-align: left;">
                        <h3 style="margin-bottom: 1rem; font-size: 1.1rem;">📦 Resumen:</h3>
                        <ul style="margin-bottom: 1rem; padding-left: 1.5rem; line-height: 1.8;">
                            ${itemsList}
                        </ul>
                        <hr style="border: none; border-top: 1px solid #ddd; margin: 1rem 0;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                            <span><strong>Total de compra:</strong></span>
                            <span style="font-size: 1.1rem; color: #2e7d32;"><strong>$${total.toLocaleString('es-AR')}</strong></span>
                        </div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                            <span><strong>Seña requerida (30%):</strong></span>
                            <span style="font-size: 1.3rem; color: #ff9800;"><strong>$${deposit.toLocaleString('es-AR')}</strong></span>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                            <span>Saldo al retirar:</span>
                            <span>$${balance.toLocaleString('es-AR')}</span>
                        </div>
                    </div>
                    
                    <h3 style="margin-bottom: 1.5rem; font-size: 1.1rem;">📋 Elegí cómo pagar la seña:</h3>
                    
                    <div style="display: flex; flex-direction: column; gap: 1rem; margin-bottom: 2rem;">
                        <button onclick="openMercadoPago(${deposit})" style="
                            background: linear-gradient(135deg, #00b0f0 0%, #0099cc 100%);
                            color: white;
                            border: none;
                            padding: 1rem;
                            border-radius: 12px;
                            font-size: 1rem;
                            font-weight: 600;
                            cursor: pointer;
                            transition: transform 0.2s;
                        " onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
                            💳 Pagar con Mercado Pago
                            <div style="font-size: 0.85rem; font-weight: 400; margin-top: 0.25rem; opacity: 0.9;">Rápido y seguro</div>
                        </button>
                        
                        <button onclick="openWhatsAppPayment(${reservationId}, ${deposit}, ${total})" style="
                            background: linear-gradient(135deg, #25D366 0%, #128C7E 100%);
                            color: white;
                            border: none;
                            padding: 1rem;
                            border-radius: 12px;
                            font-size: 1rem;
                            font-weight: 600;
                            cursor: pointer;
                            transition: transform 0.2s;
                        " onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
                            💬 Coordinar por WhatsApp
                            <div style="font-size: 0.85rem; font-weight: 400; margin-top: 0.25rem; opacity: 0.9;">Transferencia o efectivo</div>
                        </button>
                    </div>
                    
                    <div style="background: #fff3cd; padding: 1rem; border-radius: 8px; border-left: 4px solid #ffc107; text-align: left; margin-bottom: 1.5rem;">
                        <p style="margin: 0; font-size: 0.9rem; color: #856404;">
                            <strong>⏰ Importante:</strong><br>
                            • Tenés <strong>48 horas</strong> para pagar la seña<br>
                            • Después de pagar, subí el comprobante en "Mis Reservas"<br>
                            • Una vez aprobado, tenés <strong>4 días</strong> para retirar tus plantas
                        </p>
                    </div>
                    
                    <div style="display: flex; gap: 1rem;">
                        <button onclick="window.location.href='mis_reservas.html'" style="
                            flex: 1;
                            background: #2e7d32;
                            color: white;
                            border: none;
                            padding: 0.75rem;
                            border-radius: 8px;
                            font-weight: 600;
                            cursor: pointer;
                        ">Ver Mis Reservas</button>
                        <button onclick="closePaymentModal()" style="
                            flex: 1;
                            background: #f5f5f5;
                            color: #666;
                            border: none;
                            padding: 0.75rem;
                            border-radius: 8px;
                            font-weight: 600;
                            cursor: pointer;
                        ">Cerrar</button>
                    </div>
                </div>
            </div>
        `;
    } else {
        // Modal para reservas sin seña (< $10,000)
        modal.innerHTML = `
            <div style="
                background: white;
                border-radius: 16px;
                max-width: 500px;
                width: 100%;
                max-height: 90vh;
                overflow-y: auto;
                box-shadow: 0 8px 32px rgba(0,0,0,0.3);
            ">
                <div style="padding: 2rem; text-align: center;">
                    <div style="font-size: 3rem; margin-bottom: 1rem;">✅</div>
                    <h2 style="color: #2e7d32; margin-bottom: 0.5rem;">¡Reserva Confirmada!</h2>
                    <p style="color: #666; margin-bottom: 2rem;">Número de Reserva: <strong>#${reservationId}</strong></p>
                    
                    <div style="background: #f5f5f5; padding: 1.5rem; border-radius: 12px; margin-bottom: 2rem; text-align: left;">
                        <h3 style="margin-bottom: 1rem; font-size: 1.1rem;">📦 Resumen:</h3>
                        <ul style="margin-bottom: 1rem; padding-left: 1.5rem; line-height: 1.8;">
                            ${itemsList}
                        </ul>
                        <hr style="border: none; border-top: 1px solid #ddd; margin: 1rem 0;">
                        <div style="display: flex; justify-content: space-between;">
                            <span><strong>Total a pagar:</strong></span>
                            <span style="font-size: 1.3rem; color: #2e7d32;"><strong>$${total.toLocaleString('es-AR')}</strong></span>
                        </div>
                    </div>
                    
                    <div style="background: #e8f5e9; padding: 1.5rem; border-radius: 12px; border-left: 4px solid #2e7d32; text-align: left; margin-bottom: 1.5rem;">
                        <h3 style="color: #2e7d32; margin-bottom: 1rem; font-size: 1.1rem;">🎉 Tu reserva está lista!</h3>
                        <p style="margin-bottom: 0.5rem; color: #1b5e20;">
                            <strong>📍 Retirá en:</strong><br>
                            Crisólogo Larralde 4300, CABA
                        </p>
                        <p style="margin-bottom: 0.5rem; color: #1b5e20;">
                            <strong>⏰ Horarios:</strong><br>
                            Lun-Vie 9:00-18:00 / Sáb 9:00-13:00
                        </p>
                        <p style="margin: 0; color: #1b5e20;">
                            <strong>📅 Tenés hasta:</strong><br>
                            4 días para retirar
                        </p>
                    </div>
                    
                    <p style="margin-bottom: 1.5rem; color: #666; font-size: 0.95rem;">
                        💰 <strong>Pagás en efectivo al retirar</strong>
                    </p>
                    
                    <div style="display: flex; gap: 1rem;">
                        <button onclick="openWhatsAppCoordinate(${reservationId})" style="
                            flex: 1;
                            background: #25D366;
                            color: white;
                            border: none;
                            padding: 0.75rem;
                            border-radius: 8px;
                            font-weight: 600;
                            cursor: pointer;
                        ">💬 Coordinar Retiro</button>
                        <button onclick="window.location.href='mis_reservas.html'" style="
                            flex: 1;
                            background: #2e7d32;
                            color: white;
                            border: none;
                            padding: 0.75rem;
                            border-radius: 8px;
                            font-weight: 600;
                            cursor: pointer;
                        ">Ver Mis Reservas</button>
                    </div>
                </div>
            </div>
        `;
    }
    
    document.body.appendChild(modal);
}

function closePaymentModal() {
    const modal = document.getElementById('paymentModal');
    if (modal) modal.remove();
}

function openMercadoPago(amount) {
    // Construir link de MP con el monto
    const mpLink = 'https://link.mercadopago.com.ar/prueba1293'; // Este viene de config.php
    window.open(mpLink, '_blank');
    closePaymentModal();
    window.location.href = 'mis_reservas.html';
}

function openWhatsAppPayment(reservationId, deposit, total) {
    const message = `Hola! Quiero coordinar el pago de mi reserva:%0A%0A📋 Reserva #${reservationId}%0A💰 Seña a pagar: $${deposit.toLocaleString('es-AR')}%0A📦 Total compra: $${total.toLocaleString('es-AR')}%0A%0A¿Cómo puedo realizar el pago?%0A(Transferencia o efectivo en el local)`;
    window.open(`https://wa.me/5491170603043?text=${message}`, '_blank');
    closePaymentModal();
    window.location.href = 'mis_reservas.html';
}

function openWhatsAppCoordinate(reservationId) {
    const message = `Hola! Quiero coordinar el retiro de mi reserva:%0A%0A📋 Reserva #${reservationId}%0A%0A¿Cuándo puedo pasar a retirar?`;
    window.open(`https://wa.me/5491170603043?text=${message}`, '_blank');
    closePaymentModal();
    window.location.href = 'mis_reservas.html';
}

// También para la versión desde Mis Reservas
function openMercadoPagoFromReservation(amount) {
    const mpLink = 'https://link.mercadopago.com.ar/prueba1293';
    window.open(mpLink, '_blank');
}

async function loadUserReservations() {
    if (!currentUser) {
        console.log('No hay usuario logueado, redirigiendo...');
        window.location.href = 'index.html';
        return;
    }
    
    console.log('Cargando reservas para usuario:', currentUser);
    
    try {
        const url = `api/reservations.php?action=user_reservations&user_id=${currentUser.id}`;
        console.log('Fetching:', url);
        
        const response = await fetch(url);
        const data = await response.json();
        
        console.log('Respuesta de reservas:', data);
        
        if (data.success) {
            console.log('Reservas encontradas:', data.reservations.length);
            renderUserReservations(data.reservations);
        } else {
            console.error('Error en respuesta:', data.message);
        }
    } catch (error) {
        console.error('Error loading reservations:', error);
    }
}

function renderUserReservations(reservations) {
    const list = document.getElementById('reservationsList');
    if (!list) return;
    
    if (reservations.length === 0) {
        list.innerHTML = '<p style="text-align: center; padding: 2rem;">No tenés reservas activas</p>';
        return;
    }
    
    list.innerHTML = reservations.map(r => {
        const statusMap = {
            'pending_payment': { text: '⏳ Pendiente de Pago', color: '#ffc107' },
            'pending_approval': { text: '⏳ Verificando Pago', color: '#ff9800' },
            'confirmed': { text: '✅ Confirmada', color: '#4caf50' },
            'rejected': { text: '❌ Rechazada', color: '#f44336' },
            'expired': { text: '⏰ Vencida', color: '#9e9e9e' },
            'completed': { text: '🎉 Completada', color: '#2196f3' },
            'cancelled': { text: '🚫 Cancelada', color: '#607d8b' }
        };
        const status = statusMap[r.status] || { text: r.status, color: '#999' };
        const deposit = parseFloat(r.deposit);
        const total = parseFloat(r.total);
        const balance = total - deposit;
        
        // Calcular días restantes
        const expiryDate = new Date(r.expiry_date);
        const today = new Date();
        const daysLeft = Math.ceil((expiryDate - today) / (1000 * 60 * 60 * 24));
        
        let paymentButtons = '';
        let additionalInfo = '';
        
        // Botones según el estado
        if (r.status === 'pending_payment') {
            paymentButtons = `
                <div style="background: #fff3cd; padding: 1rem; border-radius: 8px; border-left: 4px solid #ffc107; margin-top: 1rem;">
                    <p style="margin: 0 0 1rem 0; color: #856404; font-weight: 600;">
                        ⏰ Pagá la seña de $${deposit.toLocaleString('es-AR')} en las próximas 48 horas
                    </p>
                    <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                        <button onclick="openMercadoPagoFromReservation(${deposit})" class="btn btn-small" style="background: #00b0f0; flex: 1; min-width: 140px;">
                            💳 Pagar con MP
                        </button>
                        <button onclick="openWhatsAppPaymentFromReservation(${r.id}, ${deposit}, ${total})" class="btn btn-small" style="background: #25D366; flex: 1; min-width: 140px;">
                            💬 WhatsApp
                        </button>
                    </div>
                    <button onclick="showUploadReceipt(${r.id})" class="btn btn-secondary" style="width: 100%; margin-top: 0.5rem; font-size: 0.9rem;">
                        📎 Subir Comprobante
                    </button>
                </div>
            `;
        } else if (r.status === 'pending_approval') {
            additionalInfo = `
                <div style="background: #e8f5e9; padding: 1rem; border-radius: 8px; border-left: 4px solid #4caf50; margin-top: 1rem;">
                    <p style="margin: 0; color: #2e7d32;">
                        ✅ <strong>Comprobante recibido</strong><br>
                        Estamos verificando tu pago. Te notificaremos cuando esté aprobado.
                    </p>
                </div>
            `;
        } else if (r.status === 'confirmed') {
            additionalInfo = `
                <div style="background: #e8f5e9; padding: 1rem; border-radius: 8px; border-left: 4px solid #2e7d32; margin-top: 1rem;">
                    <p style="margin: 0 0 0.5rem 0; color: #1b5e20; font-weight: 600;">
                        🎉 ¡Pago aprobado! Podés retirar tus plantas
                    </p>
                    <p style="margin: 0 0 0.5rem 0; color: #2e7d32; font-size: 0.9rem;">
                        <strong>📍 Dirección:</strong> Crisólogo Larralde 4300, CABA<br>
                        <strong>⏰ Horarios:</strong> Lun-Vie 9:00-18:00 / Sáb 9:00-13:00<br>
                        <strong>📅 Retirá antes de:</strong> ${expiryDate.toLocaleDateString('es-AR')} (${daysLeft} días)
                    </p>
                    ${deposit > 0 ? `<p style="margin: 0.5rem 0 0 0; color: #2e7d32; font-size: 0.9rem;"><strong>💰 Saldo a pagar:</strong> $${balance.toLocaleString('es-AR')}</p>` : `<p style="margin: 0.5rem 0 0 0; color: #2e7d32; font-size: 0.9rem;"><strong>💰 Total a pagar:</strong> $${total.toLocaleString('es-AR')}</p>`}
                    <button onclick="openWhatsAppCoordinatePickup(${r.id})" class="btn" style="background: #25D366; width: 100%; margin-top: 0.75rem;">
                        💬 Coordinar Retiro
                    </button>
                </div>
            `;
        } else if (r.status === 'rejected') {
            additionalInfo = `
                <div style="background: #ffebee; padding: 1rem; border-radius: 8px; border-left: 4px solid #f44336; margin-top: 1rem;">
                    <p style="margin: 0 0 0.5rem 0; color: #c62828; font-weight: 600;">
                        ❌ Comprobante rechazado
                    </p>
                    ${r.admin_notes ? `<p style="margin: 0 0 0.75rem 0; color: #d32f2f; font-size: 0.9rem;"><strong>Motivo:</strong> ${r.admin_notes}</p>` : ''}
                    <button onclick="showUploadReceipt(${r.id})" class="btn" style="background: #f44336; width: 100%;">
                        📎 Subir Nuevo Comprobante
                    </button>
                </div>
            `;
        } else if (r.status === 'cancelled') {
            additionalInfo = `
                <div style="background: #f5f5f5; padding: 1rem; border-radius: 8px; border-left: 4px solid #757575; margin-top: 1rem;">
                    <p style="margin: 0 0 0.5rem 0; color: #424242; font-weight: 600;">
                        🚫 Reserva cancelada
                    </p>
                    ${r.admin_notes ? `<p style="margin: 0; color: #616161; font-size: 0.9rem;"><strong>Motivo:</strong> ${r.admin_notes}</p>` : ''}
                </div>
            `;
        } else if (r.status === 'expired') {
            additionalInfo = `
                <div style="background: #fff3e0; padding: 1rem; border-radius: 8px; border-left: 4px solid #ff9800; margin-top: 1rem;">
                    <p style="margin: 0; color: #e65100; font-weight: 600;">
                        ⏰ Esta reserva venció
                    </p>
                    ${r.admin_notes ? `<p style="margin: 0.5rem 0 0 0; color: #ef6c00; font-size: 0.9rem;">${r.admin_notes}</p>` : ''}
                </div>
            `;
        }
        
        return `
            <div class="card" style="margin-bottom: 1.5rem;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; flex-wrap: wrap; gap: 0.5rem;">
                    <h3 style="margin: 0;">Reserva #${r.id}</h3>
                    <span class="badge" style="background: ${status.color}; color: white; padding: 0.5rem 1rem; border-radius: 20px; font-weight: 600;">${status.text}</span>
                </div>
                
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 0.75rem; margin-bottom: 1rem;">
                    <div>
                        <p style="margin: 0; color: #666; font-size: 0.9rem;">Fecha</p>
                        <p style="margin: 0; font-weight: 600;">${new Date(r.created_at).toLocaleDateString('es-AR')}</p>
                    </div>
                    <div>
                        <p style="margin: 0; color: #666; font-size: 0.9rem;">Total</p>
                        <p style="margin: 0; font-weight: 600; color: #2e7d32;">$${total.toLocaleString('es-AR')}</p>
                    </div>
                    ${deposit > 0 ? `
                    <div>
                        <p style="margin: 0; color: #666; font-size: 0.9rem;">Seña (30%)</p>
                        <p style="margin: 0; font-weight: 600; color: #ff9800;">$${deposit.toLocaleString('es-AR')}</p>
                    </div>
                    ` : ''}
                    <div>
                        <p style="margin: 0; color: #666; font-size: 0.9rem;">Vencimiento</p>
                        <p style="margin: 0; font-weight: 600;">${expiryDate.toLocaleDateString('es-AR')}</p>
                    </div>
                </div>
                
                <div style="padding-top: 1rem; border-top: 1px solid #e0e0e0;">
                    <p style="margin: 0 0 0.5rem 0; font-weight: 600; color: #666;">📦 Productos:</p>
                    <div style="display: flex; flex-direction: column; gap: 0.25rem;">
                        ${r.items.map(item => `<p style="margin: 0; padding-left: 1rem; color: #444;">• ${item.product_name} x${item.quantity} ($${parseFloat(item.unit_price).toLocaleString('es-AR')} c/u)</p>`).join('')}
                    </div>
                </div>
                
                ${paymentButtons}
                ${additionalInfo}
            </div>
        `;
    }).join('');
}

// Funciones para las acciones desde Mis Reservas
function openMercadoPagoFromReservation(amount) {
    window.open('https://link.mercadopago.com.ar/prueba1293', '_blank');
}

function openWhatsAppPaymentFromReservation(reservationId, deposit, total) {
    const message = `Hola! Quiero coordinar el pago de mi reserva:%0A%0A📋 Reserva #${reservationId}%0A💰 Seña a pagar: $${deposit.toLocaleString('es-AR')}%0A📦 Total compra: $${total.toLocaleString('es-AR')}%0A%0A¿Cómo puedo realizar el pago?%0A(Transferencia o efectivo en el local)`;
    window.open(`https://wa.me/5491170603043?text=${message}`, '_blank');
}

function openWhatsAppCoordinatePickup(reservationId) {
    const message = `Hola! Quiero coordinar el retiro de mi reserva:%0A%0A📋 Reserva #${reservationId}%0A%0A¿Cuándo puedo pasar a retirar mis plantas?`;
    window.open(`https://wa.me/5491170603043?text=${message}`, '_blank');
}

function showUploadReceipt(reservationId) {
    const modal = document.createElement('div');
    modal.id = 'uploadReceiptModal';
    modal.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0,0,0,0.7);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 10000;
        padding: 1rem;
    `;
    
    modal.innerHTML = `
        <div style="background: white; border-radius: 16px; max-width: 450px; width: 100%; padding: 2rem;">
            <h2 style="margin-bottom: 1rem;">📎 Subir Comprobante</h2>
            <p style="color: #666; margin-bottom: 1.5rem;">
                Subí una foto o PDF de tu comprobante de pago (transferencia, depósito, etc.)
            </p>
            
            <form id="uploadReceiptForm" onsubmit="uploadReceipt(event, ${reservationId})" enctype="multipart/form-data">
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Archivo:</label>
                    <input type="file" name="receipt" accept="image/*,.pdf" required style="
                        width: 100%;
                        padding: 0.75rem;
                        border: 2px dashed #ddd;
                        border-radius: 8px;
                        cursor: pointer;
                    ">
                    <p style="margin-top: 0.5rem; font-size: 0.85rem; color: #666;">
                        Formatos: JPG, PNG, PDF (máx. 5MB)
                    </p>
                </div>
                
                <div style="display: flex; gap: 0.5rem;">
                    <button type="submit" class="btn" style="flex: 1;">
                        Subir Comprobante
                    </button>
                    <button type="button" onclick="closeUploadModal()" class="btn btn-secondary" style="flex: 1;">
                        Cancelar
                    </button>
                </div>
            </form>
        </div>
    `;
    
    document.body.appendChild(modal);
}

function closeUploadModal() {
    const modal = document.getElementById('uploadReceiptModal');
    if (modal) modal.remove();
}

async function uploadReceipt(event, reservationId) {
    event.preventDefault();
    
    const form = event.target;
    const formData = new FormData(form);
    formData.append('reservation_id', reservationId);
    
    const submitBtn = form.querySelector('button[type="submit"]');
    submitBtn.disabled = true;
    submitBtn.textContent = 'Subiendo...';
    
    try {
        const response = await fetch('api/reservations.php?action=upload_receipt', {
            method: 'POST',
            body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
            closeUploadModal();
            alert('✅ Comprobante subido exitosamente! Lo verificaremos pronto.');
            loadUserReservations(); // Recargar las reservas
        } else {
            alert('Error: ' + data.message);
            submitBtn.disabled = false;
            submitBtn.textContent = 'Subir Comprobante';
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Error al subir el comprobante');
        submitBtn.disabled = false;
        submitBtn.textContent = 'Subir Comprobante';
    }
}

function initCarousel() {
    const slides = document.querySelectorAll('.carousel-slide');
    if (slides.length === 0) return;
    
    slides[0].classList.add('active');
    
    setInterval(() => {
        const activeSlide = document.querySelector('.carousel-slide.active');
        if (!activeSlide) return;
        
        activeSlide.classList.remove('active');
        
        const nextSlide = activeSlide.nextElementSibling || slides[0];
        nextSlide.classList.add('active');
    }, 5000);
}

if (window.location.pathname.includes('mis_reservas.html')) {
    document.addEventListener('DOMContentLoaded', loadUserReservations);
}