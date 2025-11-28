// ==========================================
// VARIABLES GLOBALES
// ==========================================

let currentReservationId = null;
let currentProductId = null;
let allReservations = [];
let allProducts = [];
let allUsers = [];

// CONSTANTES
const DEPOSIT_THRESHOLD = 10000;
const RESERVATION_DAYS = 4;

// ==========================================
// INICIALIZACIÓN
// ==========================================

document.addEventListener('DOMContentLoaded', async function() {
    await checkAdminSession();
    await loadAdminStats();
    await loadAdminReservations();
    
    // Event listeners para filtros
    const searchReservation = document.getElementById('searchReservation');
    const filterReservationStatus = document.getElementById('filterReservationStatus');
    const filterReservationDate = document.getElementById('filterReservationDate');
    
    if (searchReservation) searchReservation.addEventListener('input', filterReservations);
    if (filterReservationStatus) filterReservationStatus.addEventListener('change', filterReservations);
    if (filterReservationDate) filterReservationDate.addEventListener('change', filterReservations);
    
    // Event listeners para productos
    const searchProduct = document.getElementById('searchProduct');
    const filterProductCategory = document.getElementById('filterProductCategory');
    
    if (searchProduct) searchProduct.addEventListener('input', filterProducts);
    if (filterProductCategory) filterProductCategory.addEventListener('change', filterProducts);
    
    // Auto-refresh cada 30 segundos
    setInterval(() => {
        loadAdminStats();
        loadAdminReservations();
    }, 30000);
});

// ==========================================
// AUTENTICACIÓN
// ==========================================

async function checkAdminSession() {
    try {
        const response = await fetch('api/auth.php?action=check_session');
        const data = await response.json();
        
        if (!data.logged_in || data.user.role !== 'admin') {
            window.location.href = 'admin_login.html';
            return;
        }
        
        const adminNameEl = document.getElementById('adminName');
        if (adminNameEl) {
            adminNameEl.textContent = '👤 ' + data.user.name;
        }
    } catch (error) {
        console.error('Error checking session:', error);
        window.location.href = 'admin_login.html';
    }
}

async function adminLogout() {
    if (confirm('¿Cerrar sesión?')) {
        try {
            await fetch('api/auth.php?action=logout', { method: 'POST' });
            window.location.href = 'admin_login.html';
        } catch (error) {
            console.error('Error logging out:', error);
        }
    }
}

// ==========================================
// ESTADÍSTICAS
// ==========================================

async function loadAdminStats() {
    try {
        const response = await fetch('api/admin.php?action=stats');
        const data = await response.json();
        
        if (data.success) {
            const pendingApprovalEl = document.getElementById('pendingApprovalCount');
            const confirmedEl = document.getElementById('confirmedCount');
            const expiringEl = document.getElementById('expiringCount');
            const completedEl = document.getElementById('completedCount');
            
            if (pendingApprovalEl) pendingApprovalEl.textContent = data.stats.pending_approval || 0;
            if (confirmedEl) confirmedEl.textContent = data.stats.confirmed || 0;
            if (expiringEl) expiringEl.textContent = data.stats.expiring || 0;
            if (completedEl) completedEl.textContent = data.stats.completed || 0;
        }
    } catch (error) {
        console.error('Error loading stats:', error);
    }
}

// ==========================================
// RESERVAS
// ==========================================

async function loadAdminReservations() {
    try {
        const response = await fetch('api/admin.php?action=reservations');
        const data = await response.json();
        
        if (data.success) {
            allReservations = data.reservations;
            filterReservations();
        }
    } catch (error) {
        console.error('Error loading reservations:', error);
    }
}

function renderReservations(reservations) {
    const tbody = document.getElementById('reservationsTableBody');
    if (!tbody) return;
    
    if (reservations.length === 0) {
        tbody.innerHTML = '<tr><td colspan="8" style="text-align: center; padding: 3rem; color: #999;">No hay reservas que coincidan con los filtros</td></tr>';
        return;
    }
    
    tbody.innerHTML = reservations.map(r => {
        const statusMap = {
            'pending_payment': { text: '⏳ Pendiente de Pago', color: '#ffc107' },
            'pending_approval': { text: '⏳ Pendiente Aprobación', color: '#ff9800' },
            'confirmed': { text: '✅ Confirmada', color: '#4caf50' },
            'rejected': { text: '❌ Rechazada', color: '#f44336' },
            'expired': { text: '⏰ Vencida', color: '#9e9e9e' },
            'completed': { text: '🎉 Completada', color: '#2196f3' },
            'cancelled': { text: '🚫 Cancelada', color: '#607d8b' }
        };
        const status = statusMap[r.status] || { text: r.status, color: '#999' };
        
        const expiryDate = new Date(r.expiry_date);
        const now = new Date();
        const daysLeft = Math.ceil((expiryDate - now) / (1000 * 60 * 60 * 24));
        
        const hasReceipt = r.receipt_path ? '📎' : '';
        
        return `
            <tr style="background: ${r.status === 'pending_approval' ? '#fff3e0' : 'white'}">
                <td><strong>#${r.id}</strong> ${hasReceipt}</td>
                <td>
                    <strong>${r.client_name}</strong><br>
                    <small style="color: #666;">${r.email}</small>
                </td>
                <td>${new Date(r.created_at).toLocaleDateString('es-AR')}<br>
                    <small style="color: #666;">${new Date(r.created_at).toLocaleTimeString('es-AR', {hour: '2-digit', minute: '2-digit'})}</small>
                </td>
                <td><strong>$${parseFloat(r.total).toLocaleString('es-AR')}</strong></td>
                <td>${r.deposit > 0 ? '<strong style="color: #f57c00;">$' + parseFloat(r.deposit).toLocaleString('es-AR') + '</strong>' : '<span style="color: #999;">Sin seña</span>'}</td>
                <td><span class="status-badge" style="background: ${status.color}20; color: ${status.color}; padding: 0.5rem; border-radius: 8px; font-weight: 600; display: inline-block;">${status.text}</span></td>
                <td>
                    ${r.status === 'expired' || r.status === 'completed' || r.status === 'cancelled' ? 
                        new Date(r.expiry_date).toLocaleDateString('es-AR') : 
                        new Date(r.expiry_date).toLocaleDateString('es-AR') + '<br><small style="color: ' + 
                        (daysLeft <= 1 ? '#f44336' : daysLeft <= 2 ? '#ff9800' : '#4caf50') + '; font-weight: bold;">(' + daysLeft + ' días)</small>'}
                </td>
                <td>
                    <div class="action-buttons">
                        <button class="btn-icon" onclick="viewReservationDetail(${r.id})" title="Ver Detalle">👁️</button>
                        ${(r.status === 'confirmed' || r.status === 'pending_approval') ? 
                            '<button class="btn-icon" onclick="openExtendModal(' + r.id + ')" title="Extender Plazo">⏰</button>' : ''}
                    </div>
                </td>
            </tr>
        `;
    }).join('');
}

function filterReservations() {
    const searchEl = document.getElementById('searchReservation');
    const statusEl = document.getElementById('filterReservationStatus');
    const dateEl = document.getElementById('filterReservationDate');
    
    const search = searchEl ? searchEl.value.toLowerCase() : '';
    const status = statusEl ? statusEl.value : 'all';
    const date = dateEl ? dateEl.value : '';
    
    const filtered = allReservations.filter(r => {
        const matchesSearch = r.client_name.toLowerCase().includes(search) || 
                             r.email.toLowerCase().includes(search) || 
                             r.phone.includes(search) ||
                             r.id.toString().includes(search);
        const matchesStatus = status === 'all' || r.status === status;
        const matchesDate = !date || r.created_at.startsWith(date);
        
        return matchesSearch && matchesStatus && matchesDate;
    });
    
    renderReservations(filtered);
}

function clearReservationFilters() {
    const searchEl = document.getElementById('searchReservation');
    const statusEl = document.getElementById('filterReservationStatus');
    const dateEl = document.getElementById('filterReservationDate');
    
    if (searchEl) searchEl.value = '';
    if (statusEl) statusEl.value = 'all';
    if (dateEl) dateEl.value = '';
    
    renderReservations(allReservations);
}

async function viewReservationDetail(id) {
    const reservation = allReservations.find(r => r.id === id);
    if (!reservation) return;
    
    const statusMap = {
        'pending_payment': '⏳ Pendiente de Pago',
        'pending_approval': '⏳ Pendiente de Aprobación',
        'confirmed': '✅ Confirmada',
        'rejected': '❌ Rechazada',
        'expired': '⏰ Vencida',
        'completed': '🎉 Completada',
        'cancelled': '🚫 Cancelada'
    };
    
    let content = `
        <div class="detail-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 1.5rem;">
            <div style="padding: 1rem; background: #f5f5f5; border-radius: 8px;">
                <small style="color: #666; text-transform: uppercase; font-size: 0.75rem;">Reserva ID</small><br>
                <strong style="font-size: 1.2rem;">#${reservation.id}</strong>
            </div>
            <div style="padding: 1rem; background: #f5f5f5; border-radius: 8px;">
                <small style="color: #666; text-transform: uppercase; font-size: 0.75rem;">Estado</small><br>
                <strong>${statusMap[reservation.status]}</strong>
            </div>
            <div style="padding: 1rem; background: #f5f5f5; border-radius: 8px;">
                <small style="color: #666; text-transform: uppercase; font-size: 0.75rem;">Total</small><br>
                <strong style="font-size: 1.2rem; color: #2e7d32;">$${parseFloat(reservation.total).toLocaleString('es-AR')}</strong>
            </div>
            <div style="padding: 1rem; background: #f5f5f5; border-radius: 8px;">
                <small style="color: #666; text-transform: uppercase; font-size: 0.75rem;">Seña</small><br>
                <strong style="font-size: 1.2rem; color: #f57c00;">${reservation.deposit > 0 ? '$' + parseFloat(reservation.deposit).toLocaleString('es-AR') : 'No requiere'}</strong>
            </div>
        </div>
        
        <div style="padding: 1rem; background: #f5f5f5; border-radius: 8px; margin-bottom: 1.5rem;">
            <h3 style="margin-bottom: 0.5rem; color: #2e7d32;">👤 Información del Cliente</h3>
            <p><strong>Nombre:</strong> ${reservation.client_name}</p>
            <p><strong>Email:</strong> ${reservation.email}</p>
            <p><strong>Teléfono:</strong> ${reservation.phone}</p>
        </div>
        
        <div style="padding: 1rem; background: #f5f5f5; border-radius: 8px; margin-bottom: 1.5rem;">
            <h3 style="margin-bottom: 0.5rem; color: #2e7d32;">📅 Fechas</h3>
            <p><strong>Creada:</strong> ${new Date(reservation.created_at).toLocaleString('es-AR')}</p>
            <p><strong>Vence:</strong> ${new Date(reservation.expiry_date).toLocaleString('es-AR')} (${RESERVATION_DAYS} días)</p>
            ${reservation.reviewed_at ? `<p><strong>Revisada:</strong> ${new Date(reservation.reviewed_at).toLocaleString('es-AR')}</p>` : ''}
            ${reservation.completed_at ? `<p><strong>Completada:</strong> ${new Date(reservation.completed_at).toLocaleString('es-AR')}</p>` : ''}
        </div>
        
        <div style="padding: 1rem; background: #f5f5f5; border-radius: 8px; margin-bottom: 1.5rem;">
            <h3 style="margin-bottom: 0.5rem; color: #2e7d32;">🌿 Productos Reservados</h3>
            ${reservation.items.map(item => `
                <div style="padding: 0.5rem 0; border-bottom: 1px solid #ddd;">
                    <strong>${item.product_name}</strong> - 
                    Cantidad: ${item.quantity} - 
                    Precio: $${parseFloat(item.unit_price).toLocaleString('es-AR')}
                </div>
            `).join('')}
        </div>
    `;
    
    if (reservation.receipt_path) {
        content += `
            <div style="padding: 1rem; background: #e3f2fd; border-radius: 8px; margin-bottom: 1.5rem;">
                <h3 style="margin-bottom: 0.5rem; color: #1976d2;">📎 Comprobante de Pago</h3>
                <p style="margin-bottom: 1rem;"><small>Subido el: ${new Date(reservation.receipt_uploaded_at).toLocaleString('es-AR')}</small></p>
                <img src="api/uploads/receipts/${reservation.receipt_path}" alt="Comprobante" 
                     style="max-width: 100%; border-radius: 8px; border: 2px solid #e0e0e0; cursor: pointer;"
                     onclick="window.open('api/uploads/receipts/${reservation.receipt_path}', '_blank')">
                <p style="margin-top: 0.5rem;"><small style="color: #666;">Clic en la imagen para ampliar</small></p>
            </div>
        `;
    }
    
    if (reservation.admin_notes) {
        content += `
            <div style="padding: 1rem; background: #fff3cd; border-radius: 8px; margin-bottom: 1.5rem;">
                <h3 style="margin-bottom: 0.5rem; color: #856404;">📝 Notas del Administrador</h3>
                <p>${reservation.admin_notes}</p>
            </div>
        `;
    }
    
    content += '<div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">';
    
    if (reservation.status === 'pending_approval') {
        content += `
            <button class="btn" style="background: #4caf50;" onclick="approvePayment(${reservation.id})">✅ Aprobar Pago</button>
            <button class="btn" style="background: #f44336;" onclick="rejectPayment(${reservation.id})">❌ Rechazar</button>
        `;
    }
    
    if (reservation.status === 'confirmed') {
        content += `
            <button class="btn" style="background: #2196f3;" onclick="markReservationCompleted(${reservation.id})">🎉 Marcar como Retirada</button>
        `;
    }
    
    if (['confirmed', 'pending_approval'].includes(reservation.status)) {
        content += `
            <button class="btn" style="background: #ff9800;" onclick="openExtendModal(${reservation.id})">⏰ Extender Plazo</button>
        `;
    }
    
    if (!['completed', 'cancelled'].includes(reservation.status)) {
        content += `
            <button class="btn" style="background: #607d8b;" onclick="cancelReservation(${reservation.id})">🚫 Cancelar Reserva</button>
        `;
    }
    
    content += '</div>';
    
    document.getElementById('reservationDetailContent').innerHTML = content;
    document.getElementById('reservationDetailModal').classList.add('active');
}

function closeReservationDetailModal() {
    const modal = document.getElementById('reservationDetailModal');
    if (modal) {
        modal.style.display = 'none';
        modal.classList.remove('active');
    }
}

async function approvePayment(id) {
    const notes = prompt('Notas adicionales (opcional):');
    if (notes === null) return;
    
    try {
        const response = await fetch('api/admin.php?action=approve_payment', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id, notes })
        });
        
        const data = await response.json();
        
        if (data.success) {
            alert('✅ Pago aprobado exitosamente.');
            closeReservationDetailModal();
            await loadAdminStats();
            await loadAdminReservations();
        } else {
            alert('❌ Error: ' + data.message);
        }
    } catch (error) {
        console.error(error);
        alert('❌ Error de conexión');
    }
}

async function rejectPayment(id) {
    const reason = prompt('Motivo del rechazo (será enviado al usuario):');
    if (!reason) {
        alert('Debes indicar un motivo');
        return;
    }
    
    if (!confirm('¿Confirmar rechazo del comprobante?')) return;
    
    try {
        const response = await fetch('api/admin.php?action=reject_payment', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id, reason })
        });
        
        const data = await response.json();
        
        if (data.success) {
            alert('❌ Comprobante rechazado.');
            closeReservationDetailModal();
            await loadAdminStats();
            await loadAdminReservations();
        } else {
            alert('❌ Error: ' + data.message);
        }
    } catch (error) {
        console.error(error);
        alert('❌ Error de conexión');
    }
}

async function markReservationCompleted(id) {
    if (!confirm('¿Confirmar que la reserva fue retirada exitosamente?')) return;
    
    try {
        const response = await fetch('api/admin.php?action=update_reservation_status', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ 
                id, 
                status: 'completed',
                notes: 'Retirada en vivero'
            })
        });
        
        const data = await response.json();
        
        if (data.success) {
            alert('✅ Reserva marcada como completada');
            closeReservationDetailModal();
            await loadAdminStats();
            await loadAdminReservations();
        } else {
            alert('❌ Error: ' + data.message);
        }
    } catch (error) {
        console.error(error);
        alert('❌ Error de conexión');
    }
}

async function cancelReservation(id) {
    const reason = prompt('Motivo de cancelación (opcional):');
    if (reason === null) return;
    
    if (!confirm('¿Confirmar cancelación de la reserva?')) return;
    
    try {
        const response = await fetch('api/admin.php?action=update_reservation_status', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ 
                id, 
                status: 'cancelled',
                notes: reason || 'Cancelada por administrador'
            })
        });
        
        const data = await response.json();
        
        if (data.success) {
            alert('🚫 Reserva cancelada');
            closeReservationDetailModal();
            await loadAdminStats();
            await loadAdminReservations();
        } else {
            alert('❌ Error: ' + data.message);
        }
    } catch (error) {
        console.error(error);
        alert('❌ Error de conexión');
    }
}

let extendReservationId = null;

function openExtendModal(id) {
    extendReservationId = id;
    document.getElementById('extendModal').classList.add('active');
}

function closeExtendModal() {
    extendReservationId = null;
    document.getElementById('extendModal').classList.remove('active');
}

async function confirmExtend() {
    if (!extendReservationId) return;
    
    const days = parseInt(document.getElementById('extendDays').value);
    
    try {
        const response = await fetch('api/admin.php?action=extend_reservation', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id: extendReservationId, days })
        });
        
        const data = await response.json();
        
        if (data.success) {
            alert('✅ Plazo extendido por ' + days + ' día(s)');
            closeExtendModal();
            closeReservationDetailModal();
            await loadAdminReservations();
        } else {
            alert('❌ Error: ' + data.message);
        }
    } catch (error) {
        console.error(error);
        alert('❌ Error de conexión');
    }
}

// ==========================================
// PRODUCTOS
// ==========================================

async function loadAdminProducts() {
    try {
        const response = await fetch('api/products.php?action=list&include_out_of_stock=true');
        const data = await response.json();
        
        if (data.success) {
            allProducts = data.products;
            populateProductCategories();
            filterProducts();
        }
    } catch (error) {
        console.error('Error loading products:', error);
    }
}

function populateProductCategories() {
    const categoryFilter = document.getElementById('filterProductCategory');
    if (!categoryFilter) return;
    
    const categories = [...new Set(allProducts.map(p => p.category))].filter(c => c);
    
    categoryFilter.innerHTML = '<option value="all">Todas las categorías</option>' +
        categories.map(cat => `<option value="${cat}">${cat}</option>`).join('');
}

function renderProducts(products) {
    const tbody = document.getElementById('productsTableBody');
    if (!tbody) return;
    
    if (products.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" style="text-align: center; padding: 3rem; color: #999;">No hay productos</td></tr>';
        return;
    }
    
    tbody.innerHTML = products.map(p => `
        <tr>
            <td><strong>${p.id}</strong></td>
            <td>${p.image} <strong>${p.name}</strong></td>
            <td>${p.category}</td>
            <td><strong>$${parseFloat(p.price).toLocaleString('es-AR')}</strong></td>
            <td>
                <span onclick="toggleProductStock(${p.id})" class="stock-toggle ${p.stock_available ? 'stock-available' : 'stock-unavailable'}" style="cursor: pointer;">
                    ${p.stock_available ? '✅ Disponible' : '❌ Sin stock'}
                </span>
            </td>
            <td>
                <div class="action-buttons">
                    <button class="btn-icon" onclick="editProduct(${p.id})" title="Editar">✏️</button>
                    <button class="btn-icon" onclick="deleteProduct(${p.id})" title="Eliminar" style="color: #f44336;">🗑️</button>
                </div>
            </td>
        </tr>
    `).join('');
}

function filterProducts() {
    const searchEl = document.getElementById('searchProduct');
    const categoryEl = document.getElementById('filterProductCategory');
    
    const search = searchEl ? searchEl.value.toLowerCase() : '';
    const category = categoryEl ? categoryEl.value : 'all';
    
    const filtered = allProducts.filter(p => {
        const matchesSearch = p.name.toLowerCase().includes(search) || 
                             (p.description && p.description.toLowerCase().includes(search));
        const matchesCategory = category === 'all' || p.category === category;
        
        return matchesSearch && matchesCategory;
    });
    
    renderProducts(filtered);
}

function clearProductFilters() {
    const searchEl = document.getElementById('searchProduct');
    const categoryEl = document.getElementById('filterProductCategory');
    
    if (searchEl) searchEl.value = '';
    if (categoryEl) categoryEl.value = 'all';
    
    renderProducts(allProducts);
}

function openProductModal(productId = null) {
    currentProductId = productId;
    const modal = document.getElementById('productModal');
    const title = document.getElementById('productModalTitle');
    const form = document.getElementById('productForm');
    
    console.log('Opening product modal, productId:', productId);
    
    if (!modal) {
        console.error('Modal element not found!');
        return;
    }
    
    if (productId) {
        // Editar producto existente
        const product = allProducts.find(p => p.id === productId);
        if (!product) {
            console.error('Product not found:', productId);
            return;
        }
        
        console.log('Editing product:', product);
        
        title.textContent = 'Editar Planta';
        document.getElementById('productId').value = product.id;
        document.getElementById('productName').value = product.name;
        document.getElementById('productPrice').value = product.price;
        document.getElementById('productCategory').value = product.category;
        document.getElementById('productImage').value = product.image;
        document.getElementById('productDescription').value = product.description || '';
        document.getElementById('productStock').checked = Boolean(product.stock_available);
    } else {
        // Nuevo producto
        console.log('Creating new product');
        title.textContent = 'Nueva Planta';
        form.reset();
        document.getElementById('productId').value = '';
        document.getElementById('productStock').checked = true;
    }
    
    // Asegurar que el modal se muestre
    modal.style.display = 'flex';
    modal.classList.add('active');
}

function closeProductModal() {
    const modal = document.getElementById('productModal');
    if (modal) {
        modal.style.display = 'none';
        modal.classList.remove('active');
    }
    currentProductId = null;
}

async function handleProductSubmit(event) {
    event.preventDefault();
    
    const id = document.getElementById('productId').value;
    const fileInput = document.getElementById('productImageInput');
    
    // Obtener o subir la imagen
    let imagePath = document.getElementById('productImage')?.value || null;
    
    // Si hay una nueva imagen seleccionada, subirla PRIMERO
    if (fileInput && fileInput.files.length > 0) {
        const uploadedPath = await uploadProductImage();
        
        if (uploadedPath) {
            imagePath = uploadedPath;
        } else {
            // Si falló la subida y es un producto nuevo sin imagen previa
            if (!id) {
                alert('❌ Error al subir la imagen. Por favor intenta nuevamente.');
                return;
            }
        }
    } else {
        // Si es un producto nuevo y no hay imagen
        if (!id && (!imagePath || imagePath === 'null' || imagePath === '')) {
            alert('⚠️ Por favor selecciona una imagen para la planta');
            return;
        }
    }
    
    const productData = {
        name: document.getElementById('productName').value.trim(),
        price: parseFloat(document.getElementById('productPrice').value),
        category: document.getElementById('productCategory').value,
        image: imagePath || null,
        description: document.getElementById('productDescription').value.trim(),
        stock_available: document.getElementById('productStock').checked
    };
    
    if (!productData.name || !productData.price || !productData.category) {
        alert('Por favor completa todos los campos obligatorios');
        return;
    }
    
    try {
        const action = id ? 'update' : 'create';
        if (id) productData.id = parseInt(id);
        
        const response = await fetch(`api/products.php?action=${action}`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(productData)
        });
        
        const data = await response.json();
        
        if (data.success) {
            alert(id ? '✅ Producto actualizado' : '✅ Producto creado');
            closeProductModal();
            await loadAdminProducts();
        } else {
            alert('❌ Error: ' + data.message);
        }
    } catch (error) {
        console.error(error);
        alert('❌ Error de conexión');
    }
}

function editProduct(id) {
    openProductModal(id);
}

async function deleteProduct(id) {
    if (!confirm('¿Confirmar eliminación del producto?')) return;
    
    try {
        const response = await fetch('api/products.php?action=delete', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id })
        });
        
        const data = await response.json();
        
        if (data.success) {
            alert('✅ Producto eliminado');
            await loadAdminProducts();
        } else {
            alert('❌ Error: ' + data.message);
        }
    } catch (error) {
        console.error(error);
        alert('❌ Error de conexión');
    }
}

async function toggleProductStock(id) {
    try {
        const response = await fetch('api/products.php?action=toggle_stock', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id })
        });
        
        const data = await response.json();
        
        if (data.success) {
            await loadAdminProducts();
        } else {
            alert('❌ Error: ' + data.message);
        }
    } catch (error) {
        console.error(error);
        alert('❌ Error de conexión');
    }
}

// ==========================================
// USUARIOS
// ==========================================

async function loadAdminUsers() {
    try {
        const response = await fetch('api/admin.php?action=users');
        const data = await response.json();
        
        if (data.success) {
            allUsers = data.users;
            renderUsers(allUsers);
        }
    } catch (error) {
        console.error('Error loading users:', error);
    }
}

function renderUsers(users) {
    const tbody = document.getElementById('usersTableBody');
    if (!tbody) return;
    
    if (users.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" style="text-align: center; padding: 3rem; color: #999;">No hay usuarios</td></tr>';
        return;
    }
    
    tbody.innerHTML = users.map(u => `
        <tr>
            <td><strong>${u.id}</strong></td>
            <td>${u.name}</td>
            <td>${u.email}</td>
            <td>${u.phone}</td>
            <td>${new Date(u.created_at).toLocaleDateString('es-AR')}</td>
            <td><strong>${u.total_reservations || 0}</strong> 
                <small style="color: #4caf50;">(${u.completed_reservations || 0} completadas)</small>
            </td>
        </tr>
    `).join('');
}

// ==========================================
// TABS
// ==========================================

function showAdminTab(tab) {
    const reservationsTab = document.getElementById('reservationsTab');
    const productsTab = document.getElementById('productsTab');
    const usersTab = document.getElementById('usersTab');
    
    // Ocultar todos
    [reservationsTab, productsTab, usersTab].forEach(t => {
        if (t) t.classList.add('hidden');
    });
    
    // Remover active de botones
    document.querySelectorAll('.tab-button').forEach(btn => {
        btn.classList.remove('active');
    });
    
    // Mostrar tab seleccionado
    if (tab === 'reservations' && reservationsTab) {
        reservationsTab.classList.remove('hidden');
        const btn = document.querySelector('[onclick="showAdminTab(\'reservations\')"]');
        if (btn) btn.classList.add('active');
        loadAdminReservations();
    } else if (tab === 'products' && productsTab) {
        productsTab.classList.remove('hidden');
        const btn = document.querySelector('[onclick="showAdminTab(\'products\')"]');
        if (btn) btn.classList.add('active');
        loadAdminProducts();
    } else if (tab === 'users' && usersTab) {
        usersTab.classList.remove('hidden');
        const btn = document.querySelector('[onclick="showAdminTab(\'users\')"]');
        if (btn) btn.classList.add('active');
        loadAdminUsers();
    }
}

// ==========================================
// UTILIDADES
// ==========================================

// Cerrar modales al hacer clic fuera
window.addEventListener('click', function(event) {
    if (event.target.classList.contains('modal')) {
        event.target.classList.remove('active');
    }
});// ==========================================
// BÚSQUEDA AUTOMÁTICA DE IMÁGENES
// ==========================================
// Agregar este código al final de admin.js

/**
 * Busca automáticamente una imagen para la planta
 */
async function autoSearchPlantImage() {
    const plantName = document.getElementById('productName').value.trim();
    const imageInput = document.getElementById('productImage');
    const previewDiv = document.getElementById('imagePreview');
    const previewImg = document.getElementById('previewImg');
    
    if (!plantName) {
        alert('⚠️ Primero ingresá el nombre de la planta');
        document.getElementById('productName').focus();
        return;
    }
    
    // Mostrar loading
    imageInput.value = '⏳ Buscando imagen...';
    imageInput.disabled = true;
    
    try {
        // Usar Unsplash Source (sin API key required)
        const searchTerm = `${plantName} plant`;
        const imageUrl = `https://source.unsplash.com/800x800/?${encodeURIComponent(searchTerm)}`;
        
        // Verificar que la imagen existe
        const img = new Image();
        img.onload = function() {
            imageInput.value = imageUrl;
            imageInput.disabled = false;
            
            // Mostrar preview
            previewImg.src = imageUrl;
            previewDiv.style.display = 'block';
            
            // Mensaje de éxito
            showTempMessage('✅ Imagen encontrada y cargada', 'success');
        };
        
        img.onerror = function() {
            // Si falla, usar placeholder
            const fallbackUrl = `https://via.placeholder.com/800x800/4caf50/ffffff?text=${encodeURIComponent(plantName)}`;
            imageInput.value = fallbackUrl;
            imageInput.disabled = false;
            
            previewImg.src = fallbackUrl;
            previewDiv.style.display = 'block';
            
            showTempMessage('⚠️ No se encontró imagen, usando placeholder', 'warning');
        };
        
        img.src = imageUrl;
        
    } catch (error) {
        console.error('Error buscando imagen:', error);
        imageInput.value = '';
        imageInput.disabled = false;
        alert('❌ Error al buscar imagen. Por favor ingresá una URL manualmente.');
    }
}

/**
 * Muestra un mensaje temporal
 */
function showTempMessage(message, type = 'info') {
    // Crear elemento de mensaje
    const messageDiv = document.createElement('div');
    messageDiv.textContent = message;
    messageDiv.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 1rem 1.5rem;
        background: ${type === 'success' ? '#4caf50' : type === 'warning' ? '#ff9800' : '#2196f3'};
        color: white;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        z-index: 10000;
        animation: slideIn 0.3s ease;
    `;
    
    document.body.appendChild(messageDiv);
    
    // Remover después de 3 segundos
    setTimeout(() => {
        messageDiv.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => messageDiv.remove(), 300);
    }, 3000);
}

/**
 * Preview de imagen cuando se escribe URL manualmente
 */
function updateImagePreview() {
    const imageUrl = document.getElementById('productImage').value.trim();
    const previewDiv = document.getElementById('imagePreview');
    const previewImg = document.getElementById('previewImg');
    
    if (imageUrl && (imageUrl.startsWith('http') || imageUrl.startsWith('https'))) {
        previewImg.src = imageUrl;
        previewDiv.style.display = 'block';
        
        previewImg.onerror = function() {
            previewDiv.style.display = 'none';
        };
    } else {
        previewDiv.style.display = 'none';
    }
}

// Event listener para preview automático al escribir
document.addEventListener('DOMContentLoaded', function() {
    const imageInput = document.getElementById('productImage');
    if (imageInput) {
        imageInput.addEventListener('input', updateImagePreview);
    }
});

// Agregar estilos para animaciones
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from {
            transform: translateX(400px);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes slideOut {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(400px);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);
// ==========================================
// CARGA DE IMÁGENES
// ==========================================

/**
 * Preview de la imagen antes de subir
 */
function previewProductImage(input) {
    const placeholder = document.getElementById('imagePlaceholder');
    const preview = document.getElementById('imagePreview');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
            placeholder.style.display = 'none';
        };
        
        reader.readAsDataURL(input.files[0]);
    }
}

/**
 * Subir imagen al servidor
 */
async function uploadProductImage() {
    const fileInput = document.getElementById('productImageInput');
    const file = fileInput.files[0];
    
    if (!file) {
        return null; // No hay archivo seleccionado
    }
    
    // Validar tamaño (5MB)
    if (file.size > 5 * 1024 * 1024) {
        alert('La imagen es muy grande. Máximo 5MB');
        return null;
    }
    
    // Crear FormData
    const formData = new FormData();
    formData.append('image', file);
    
    try {
        // Subir imagen
        const response = await fetch('api/upload_product_image.php?action=upload', {
            method: 'POST',
            body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
            return data.image_path; // Retornar la ruta de la imagen
        } else {
            alert('Error al subir imagen: ' + data.message);
            return null;
        }
        
    } catch (error) {
        console.error('Error:', error);
        alert('Error al subir la imagen');
        return null;
    }
}

/**
 * Resetear el formulario de producto
 */
function resetProductFormImages() {
    const fileInput = document.getElementById('productImageInput');
    const imageField = document.getElementById('productImage');
    const preview = document.getElementById('imagePreview');
    const placeholder = document.getElementById('imagePlaceholder');
    
    if (fileInput) fileInput.value = '';
    if (imageField) imageField.value = '';
    if (preview) {
        preview.src = '';
        preview.style.display = 'none';
    }
    if (placeholder) {
        placeholder.textContent = '🌿';
        placeholder.style.display = 'flex';
    }
}

/**
 * Cargar imagen actual cuando se edita un producto
 */
function loadProductImageForEdit(product) {
    const preview = document.getElementById('imagePreview');
    const placeholder = document.getElementById('imagePlaceholder');
    const imageField = document.getElementById('productImage');
    
    if (product.image && product.image !== 'null' && product.image !== '') {
        if (imageField) imageField.value = product.image;
        
        // Si es una ruta de imagen (no un emoji)
        if (product.image.includes('/') || product.image.includes('\\')) {
            if (preview) {
                preview.src = product.image;
                preview.style.display = 'block';
            }
            if (placeholder) placeholder.style.display = 'none';
        } else {
            // Es un emoji viejo, mostrar placeholder
            if (placeholder) {
                placeholder.textContent = product.image;
                placeholder.style.display = 'flex';
            }
            if (preview) preview.style.display = 'none';
        }
    } else {
        // Sin imagen, mostrar placeholder
        if (placeholder) {
            placeholder.textContent = '🌿';
            placeholder.style.display = 'flex';
        }
        if (preview) preview.style.display = 'none';
    }
}