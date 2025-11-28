// ==========================================
// ADMIN LOGIN - Script
// ==========================================

document.addEventListener('DOMContentLoaded', function() {
    // Verificar si ya hay sesión activa
    checkExistingSession();
    
    // Manejar el formulario de login
    const loginForm = document.getElementById('adminLoginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', handleAdminLogin);
    }
});

async function checkExistingSession() {
    try {
        const response = await fetch('api/auth.php?action=check_session');
        const data = await response.json();
        
        if (data.logged_in && data.user.role === 'admin') {
            window.location.href = 'admin_panel.html';
        }
    } catch (error) {
        console.error('Error checking session:', error);
    }
}

async function handleAdminLogin(event) {
    event.preventDefault();
    
    const email = document.getElementById('adminEmail').value.trim();
    const password = document.getElementById('adminPassword').value;
    const errorDiv = document.getElementById('loginError');
    const submitBtn = event.target.querySelector('button[type="submit"]');
    
    // Validaciones básicas
    if (!email || !password) {
        showError('Por favor completa todos los campos');
        return;
    }
    
    // Deshabilitar botón durante la petición
    submitBtn.disabled = true;
    submitBtn.textContent = 'Iniciando sesión...';
    
    try {
        const response = await fetch('api/auth.php?action=admin_login', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                email: email,
                password: password
            })
        });
        
        const data = await response.json();
        
        console.log('Respuesta del servidor:', data); // Para debugging
        
        if (data.success) {
            // Login exitoso
            showSuccess('✅ Inicio de sesión exitoso. Redirigiendo...');
            
            setTimeout(() => {
                window.location.href = 'admin_panel.html';
            }, 1000);
        } else {
            // Login fallido
            showError(data.message || 'Credenciales incorrectas');
            submitBtn.disabled = false;
            submitBtn.textContent = 'Iniciar Sesión';
        }
        
    } catch (error) {
        console.error('Error de conexión:', error);
        showError('❌ Error de conexión con el servidor. Verifica tu conexión.');
        submitBtn.disabled = false;
        submitBtn.textContent = 'Iniciar Sesión';
    }
}

function showError(message) {
    const errorDiv = document.getElementById('loginError');
    if (errorDiv) {
        errorDiv.textContent = message;
        errorDiv.style.display = 'block';
        errorDiv.className = 'alert alert-error';
        
        setTimeout(() => {
            errorDiv.style.display = 'none';
        }, 5000);
    } else {
        alert(message);
    }
}

function showSuccess(message) {
    const errorDiv = document.getElementById('loginError');
    if (errorDiv) {
        errorDiv.textContent = message;
        errorDiv.style.display = 'block';
        errorDiv.className = 'alert alert-success';
    } else {
        alert(message);
    }
}