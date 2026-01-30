/**
 * Authentication JavaScript
 * Handles login, registration, and session management
 */

// Login Handler
async function handleLogin(event) {
    event.preventDefault();

    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;

    if (!validateEmail(email)) {
        showToast('Please enter a valid email address', 'error');
        return;
    }

    try {
        const response = await API.post('/auth/login.php', { email, password });

        if (response.success) {
            Session.setUser(response.data.user);
            showToast('Login successful!', 'success');

            // Redirect based on role
            const role = response.data.user.role;
            setTimeout(() => {
                switch (role) {
                    case 'admin':
                        redirect('/dashboards/admin/index.html');
                        break;
                    case 'doctor':
                        redirect('/dashboards/doctor/index.html');
                        break;
                    case 'nurse':
                        redirect('/dashboards/nurse/index.html');
                        break;
                    case 'patient':
                        redirect('/dashboards/patient/index.html');
                        break;
                    default:
                        redirect('/index.html');
                }
            }, 1000);
        }
    } catch (error) {
        showToast(error.message || 'Login failed. Please try again.', 'error');
    }
}

// Registration Handler
async function handleRegister(event) {
    event.preventDefault();

    const formData = {
        email: document.getElementById('email').value,
        password: document.getElementById('password').value,
        confirm_password: document.getElementById('confirm_password').value,
        first_name: document.getElementById('first_name').value,
        last_name: document.getElementById('last_name').value,
        phone: document.getElementById('phone').value,
        role: document.getElementById('role')?.value || 'patient'
    };

    // Validation
    if (!validateEmail(formData.email)) {
        showToast('Please enter a valid university email', 'error');
        return;
    }

    if (formData.password !== formData.confirm_password) {
        showToast('Passwords do not match', 'error');
        return;
    }

    if (formData.password.length < 8) {
        showToast('Password must be at least 8 characters', 'error');
        return;
    }

    // Add role-specific fields
    if (formData.role === 'patient') {
        formData.student_id = document.getElementById('student_id')?.value;
        formData.date_of_birth = document.getElementById('date_of_birth')?.value;
        formData.gender = document.getElementById('gender')?.value;
        formData.patient_type = document.getElementById('patient_type')?.value || 'student';
    }

    try {
        const response = await API.post('/auth/register.php', formData);

        if (response.success) {
            showToast('Registration successful! Please check your email to verify your account.', 'success');
            setTimeout(() => {
                redirect('/auth/login.html');
            }, 2000);
        }
    } catch (error) {
        showToast(error.message || 'Registration failed. Please try again.', 'error');
    }
}

// Logout Handler
async function handleLogout() {
    try {
        await API.post('/auth/logout.php');
        Session.clear();
        showToast('Logged out successfully', 'success');
        setTimeout(() => {
            redirect('/auth/login.html');
        }, 1000);
    } catch (error) {
        Session.clear();
        redirect('/auth/login.html');
    }
}

// Password Reset Request
async function handlePasswordResetRequest(event) {
    event.preventDefault();

    const email = document.getElementById('email').value;

    if (!validateEmail(email)) {
        showToast('Please enter a valid email address', 'error');
        return;
    }

    try {
        const response = await API.post('/auth/reset-password.php', { email });

        if (response.success) {
            showToast('Password reset instructions have been sent to your email', 'success');
        }
    } catch (error) {
        showToast('An error occurred. Please try again.', 'error');
    }
}

// Check if user is logged in
function checkAuth() {
    if (!Session.isAuthenticated()) {
        redirect('/auth/login.html');
        return false;
    }
    return true;
}

// Get current user info
function getCurrentUser() {
    return Session.getUser();
}

// Update user display
function updateUserDisplay() {
    const user = getCurrentUser();
    if (user) {
        const userNameElements = document.querySelectorAll('.user-name');
        const userEmailElements = document.querySelectorAll('.user-email');
        const userRoleElements = document.querySelectorAll('.user-role');

        userNameElements.forEach(el => el.textContent = user.email.split('@')[0]);
        userEmailElements.forEach(el => el.textContent = user.email);
        userRoleElements.forEach(el => el.textContent = user.role.charAt(0).toUpperCase() + user.role.slice(1));
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', () => {
    // Update user display if on dashboard
    if (window.location.pathname.includes('/dashboards/')) {
        updateUserDisplay();
    }
});

// Export functions
window.handleLogin = handleLogin;
window.handleRegister = handleRegister;
window.handleLogout = handleLogout;
window.handlePasswordResetRequest = handlePasswordResetRequest;
window.checkAuth = checkAuth;
window.getCurrentUser = getCurrentUser;
window.updateUserDisplay = updateUserDisplay;
