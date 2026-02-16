<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minimal Music Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <div class="logo">
                    <svg width="32" height="32" viewBox="0 0 32 32" fill="none">
                        <circle cx="16" cy="16" r="16" fill="#1DB954"/>
                        <path d="M12 10l8 6-8 6V10z" fill="white"/>
                    </svg>
                </div>
                <h1>Welcome Back</h1>
                <p>Enter Your Credentials</p>
            </div>
            
            <form class="login-form" id="loginForm" novalidate>
                <div class="form-group">
                    <label for="email">Email address</label>
                    <input type="email" id="email" name="email" required autocomplete="email">
                    <span class="error-message" id="emailError"></span>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="password-wrapper">
                        <input type="password" id="password" name="password" required autocomplete="current-password">
                        <button type="button" class="password-toggle" id="passwordToggle" aria-label="Toggle password visibility">
                            <svg class="eye-icon" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M10 3C5 3 1.73 7.11 1 10c.73 2.89 4 7 9 7s8.27-4.11 9-7c-.73-2.89-4-7-9-7zm0 12a5 5 0 110-10 5 5 0 010 10zm0-8a3 3 0 100 6 3 3 0 000-6z" fill="currentColor"/>
                            </svg>
                        </button>
                    </div>
                    <span class="error-message" id="passwordError"></span>
                </div>

                <div class="form-options">
                    <label class="checkbox-wrapper">
                        <input type="checkbox" id="remember" name="remember">
                        <span class="checkmark"></span>
                        Remember me
                    </label>
                    <a href="#" class="forgot-link">Forgot password?</a>
                </div>

                <button type="submit" class="login-btn">
                    <span class="btn-text">Sign In</span>
                    <div class="btn-loader">
                        <div class="loader-dot"></div>
                        <div class="loader-dot"></div>
                        <div class="loader-dot"></div>
                    </div>
                </button>
            </form>

            <div class="divider">
                <span>or</span>
            </div>

            <div class="social-login">
                <button type="button" class="social-btn google-btn">
                    <svg width="18" height="18" viewBox="0 0 18 18">
                        <path fill="#4285F4" d="M16.51 8H8.98v3h4.3c-.18 1-.74 1.48-1.6 2.04v2.01h2.6a7.8 7.8 0 002.38-5.88c0-.57-.05-.66-.15-1.18z"/>
                        <path fill="#34A853" d="M8.98 17c2.16 0 3.97-.72 5.3-1.94l-2.6-2.04a4.8 4.8 0 01-2.7.75 4.8 4.8 0 01-4.52-3.36H1.83v2.07A8 8 0 008.98 17z"/>
                        <path fill="#FBBC05" d="M4.46 10.41a4.8 4.8 0 010-2.82V5.52H1.83a8 8 0 000 7.16l2.63-2.07z"/>
                        <path fill="#EA4335" d="M8.98 3.58c1.32 0 2.5.45 3.44 1.35l2.54-2.59A8 8 0 001.83 5.52l2.63 2.07c.7-2.07 2.67-3.36 4.52-3.36z"/>
                    </svg>
                    Continue with Google
                </button>
                
                <button type="button" class="social-btn apple-btn">
                    <svg width="18" height="18" viewBox="0 0 18 18" fill="currentColor">
                        <path d="M15.3 7.2c0-1.8 1.5-2.7 1.6-2.8-1-1.4-2.5-1.6-3-1.6-1.2-.1-2.4.7-3 .7s-1.6-.7-2.7-.7c-1.4 0-2.7.8-3.4 2-.7 1.2-1.3 3.5.2 6.3.7 1.4 1.7 2.9 3 2.9 1.1 0 1.5-.7 2.8-.7s1.6.7 2.8.7c1.2 0 2.2-1.4 3-2.8.9-1.6.9-3.2.9-3.3-.1 0-2.8-1.1-2.8-4.2zm-2.8-8.3c.6-.7 1-1.7.9-2.7-.9 0-2 .6-2.7 1.3-.6.7-1.1 1.8-1 2.8 1.1.1 2.2-.5 2.8-1.4z"/>
                    </svg>
                    Continue with Apple
                </button>
            </div>

            <div class="signup-link">
                <p>Don't have an account? <a href="#">Sign up free</a></p>
            </div>

            <div class="success-message" id="successMessage">
                <div class="success-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <circle cx="12" cy="12" r="12" fill="#1DB954"/>
                        <path d="M9 12l2 2 4-4" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <h3>Welcome back!</h3>
                <p>Redirecting to your music...</p>
            </div>
        </div>
    </div>


<style>
    /* Minimal Music Login Form - Complete & Self-Contained */

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
        background: linear-gradient(135deg, #191414 0%, #1DB954 100%);
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        line-height: 1.6;
    }

    .login-container {
        width: 100%;
        max-width: 400px;
    }

    .login-card {
        background: #ffffff;
        border-radius: 16px;
        padding: 48px 40px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.12);
        position: relative;
        overflow: hidden;
    }

    .login-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #1DB954, #1ed760);
    }

    .login-header {
        text-align: center;
        margin-bottom: 32px;
    }

    .logo {
        margin-bottom: 20px;
        display: flex;
        justify-content: center;
    }

    .login-header h1 {
        color: #191414;
        font-size: 1.75rem;
        font-weight: 700;
        margin-bottom: 8px;
        letter-spacing: -0.02em;
    }

    .login-header p {
        color: #727272;
        font-size: 15px;
        font-weight: 400;
    }

    /* Form Styles */
    .form-group {
        margin-bottom: 20px;
        position: relative;
    }

    .form-group label {
        display: block;
        font-size: 14px;
        font-weight: 600;
        color: #191414;
        margin-bottom: 8px;
    }

    .form-group input {
        width: 100%;
        background: #f6f6f6;
        border: 2px solid transparent;
        border-radius: 8px;
        padding: 14px 16px;
        color: #191414;
        font-size: 16px;
        font-weight: 400;
        outline: none;
        transition: all 0.2s ease;
        font-family: inherit;
    }

    .form-group input:focus {
        background: #ffffff;
        border-color: #1DB954;
        box-shadow: 0 0 0 3px rgba(29, 185, 84, 0.1);
    }

    .form-group input::placeholder {
        color: #a7a7a7;
    }

    /* Password Field */
    .password-wrapper {
        position: relative;
    }

    .password-toggle {
        position: absolute;
        right: 16px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        cursor: pointer;
        color: #727272;
        padding: 4px;
        border-radius: 4px;
        transition: color 0.2s ease;
    }

    .password-toggle:hover {
        color: #191414;
    }

    /* Form Options */
    .form-options {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 28px;
        flex-wrap: wrap;
        gap: 12px;
    }

    .checkbox-wrapper {
        display: flex;
        align-items: center;
        cursor: pointer;
        font-size: 14px;
        color: #191414;
        font-weight: 500;
    }

    .checkbox-wrapper input[type="checkbox"] {
        display: none;
    }

    .checkmark {
        width: 18px;
        height: 18px;
        border: 2px solid #d9d9d9;
        border-radius: 4px;
        margin-right: 8px;
        position: relative;
        transition: all 0.2s ease;
    }

    .checkbox-wrapper input[type="checkbox"]:checked + .checkmark {
        background: #1DB954;
        border-color: #1DB954;
    }

    .checkmark::after {
        content: '';
        position: absolute;
        left: 5px;
        top: 2px;
        width: 4px;
        height: 8px;
        border: solid white;
        border-width: 0 2px 2px 0;
        transform: rotate(45deg);
        opacity: 0;
        transition: opacity 0.2s ease;
    }

    .checkbox-wrapper input[type="checkbox"]:checked + .checkmark::after {
        opacity: 1;
    }

    .forgot-link {
        color: #1DB954;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        transition: color 0.2s ease;
    }

    .forgot-link:hover {
        color: #1ed760;
    }

    /* Login Button */
    .login-btn {
        width: 100%;
        background: #1DB954;
        color: #ffffff;
        border: none;
        border-radius: 50px;
        padding: 14px 24px;
        cursor: pointer;
        font-family: inherit;
        font-size: 16px;
        font-weight: 700;
        position: relative;
        margin-bottom: 24px;
        transition: all 0.2s ease;
        overflow: hidden;
        min-height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .login-btn:hover {
        background: #1ed760;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(29, 185, 84, 0.3);
    }

    .login-btn:active {
        transform: translateY(0);
    }

    .login-btn:disabled {
        background: #a7a7a7;
        cursor: not-allowed;
        transform: none;
        box-shadow: none;
    }

    .btn-text {
        transition: opacity 0.2s ease;
    }

    .btn-loader {
        position: absolute;
        display: flex;
        gap: 4px;
        opacity: 0;
        transition: opacity 0.2s ease;
    }

    .loader-dot {
        width: 6px;
        height: 6px;
        background: #ffffff;
        border-radius: 50%;
        animation: dotPulse 1.4s ease-in-out infinite both;
    }

    .loader-dot:nth-child(2) { animation-delay: 0.16s; }
    .loader-dot:nth-child(3) { animation-delay: 0.32s; }

    @keyframes dotPulse {
        0%, 80%, 100% { transform: scale(0.8); opacity: 0.5; }
        40% { transform: scale(1); opacity: 1; }
    }

    .login-btn.loading .btn-text {
        opacity: 0;
    }

    .login-btn.loading .btn-loader {
        opacity: 1;
    }

    /* Divider */
    .divider {
        text-align: center;
        margin: 24px 0;
        position: relative;
    }

    .divider::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 0;
        right: 0;
        height: 1px;
        background: #e1e1e1;
    }

    .divider span {
        background: #ffffff;
        color: #727272;
        padding: 0 16px;
        font-size: 14px;
        font-weight: 500;
        position: relative;
    }

    /* Social Login */
    .social-login {
        /* display: flex; */
        display: none;
        flex-direction: column;
        gap: 12px;
        margin-bottom: 24px;
    }

    .social-btn {
        width: 100%;
        background: #ffffff;
        color: #191414;
        border: 1px solid #d9d9d9;
        border-radius: 50px;
        padding: 12px 20px;
        cursor: pointer;
        font-family: inherit;
        font-size: 14px;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        transition: all 0.2s ease;
        min-height: 44px;
    }

    .social-btn:hover {
        border-color: #191414;
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .social-btn:active {
        transform: translateY(0);
    }

    .apple-btn {
        background: #000000;
        color: #ffffff;
        border-color: #000000;
    }

    .apple-btn:hover {
        background: #333333;
        border-color: #333333;
    }

    /* Signup Link */
    .signup-link {
        text-align: center;
    }

    .signup-link p {
        color: #727272;
        font-size: 14px;
    }

    .signup-link a {
        color: #1DB954;
        text-decoration: none;
        font-weight: 600;
        transition: color 0.2s ease;
    }

    .signup-link a:hover {
        color: #1ed760;
        text-decoration: underline;
    }

    /* Error States */
    .error-message {
        color: #e22134;
        font-size: 12px;
        font-weight: 500;
        margin-top: 6px;
        opacity: 0;
        transform: translateY(-4px);
        transition: all 0.2s ease;
    }

    .error-message.show {
        opacity: 1;
        transform: translateY(0);
    }

    .form-group.error input {
        border-color: #e22134;
        background: #fef7f7;
    }

    .form-group.error input:focus {
        box-shadow: 0 0 0 3px rgba(226, 33, 52, 0.1);
    }

    /* Success Message */
    .success-message {
        display: none;
        text-align: center;
        padding: 32px 20px;
        opacity: 0;
        transform: translateY(16px);
        transition: all 0.3s ease;
    }

    .success-message.show {
        display: block;
        opacity: 1;
        transform: translateY(0);
    }

    .success-icon {
        margin: 0 auto 16px;
        animation: successScale 0.5s ease-out;
    }

    @keyframes successScale {
        0% { transform: scale(0); }
        50% { transform: scale(1.1); }
        100% { transform: scale(1); }
    }

    .success-message h3 {
        color: #191414;
        font-size: 1.25rem;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .success-message p {
        color: #727272;
        font-size: 14px;
    }

    /* Mobile Responsive */
    @media (max-width: 480px) {
        body {
            padding: 16px;
        }
        
        .login-card {
            padding: 32px 24px;
            border-radius: 12px;
        }
        
        .login-header h1 {
            font-size: 1.5rem;
        }
        
        .form-options {
            flex-direction: column;
            align-items: flex-start;
            gap: 16px;
        }
    }
</style>


<script>
    // Minimal Music Login Form JavaScript
    class MinimalMusicLoginForm {
        constructor() {
            this.form = document.getElementById('loginForm');
            this.emailInput = document.getElementById('email');
            this.passwordInput = document.getElementById('password');
            this.passwordToggle = document.getElementById('passwordToggle');
            this.submitButton = this.form.querySelector('.login-btn');
            this.successMessage = document.getElementById('successMessage');
            this.socialButtons = document.querySelectorAll('.social-btn');
            
            this.init();
        }
        
        init() {
            this.bindEvents();
            this.setupPasswordToggle();
            this.setupSocialButtons();
        }
        
        bindEvents() {
            this.form.addEventListener('submit', (e) => this.handleSubmit(e));
            this.emailInput.addEventListener('blur', () => this.validateEmail());
            this.passwordInput.addEventListener('blur', () => this.validatePassword());
            this.emailInput.addEventListener('input', () => this.clearError('email'));
            this.passwordInput.addEventListener('input', () => this.clearError('password'));
        }
        
        setupPasswordToggle() {
            this.passwordToggle.addEventListener('click', () => {
                const type = this.passwordInput.type === 'password' ? 'text' : 'password';
                this.passwordInput.type = type;
                
                // Update icon (simple rotation effect)
                this.passwordToggle.style.transform = type === 'text' ? 'rotate(180deg)' : 'rotate(0deg)';
            });
        }
        
        setupSocialButtons() {
            this.socialButtons.forEach(button => {
                button.addEventListener('click', (e) => {
                    const provider = button.classList.contains('google-btn') ? 'Google' : 'Apple';
                    this.handleSocialLogin(provider, button);
                });
            });
        }
        
        validateEmail() {
            const email = this.emailInput.value.trim();
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            
            if (!email) {
                this.showError('email', 'Email address is required');
                return false;
            }
            
            if (!emailRegex.test(email)) {
                this.showError('email', 'Please enter a valid email address');
                return false;
            }
            
            this.clearError('email');
            return true;
        }
        
        validatePassword() {
            const password = this.passwordInput.value;
            
            if (!password) {
                this.showError('password', 'Password is required');
                return false;
            }
            
            if (password.length < 6) {
                this.showError('password', 'Password must be at least 6 characters long');
                return false;
            }
            
            this.clearError('password');
            return true;
        }
        
        showError(field, message) {
            const formGroup = document.getElementById(field).closest('.form-group');
            const errorElement = document.getElementById(`${field}Error`);
            
            formGroup.classList.add('error');
            errorElement.textContent = message;
            errorElement.classList.add('show');
        }
        
        clearError(field) {
            const formGroup = document.getElementById(field).closest('.form-group');
            const errorElement = document.getElementById(`${field}Error`);
            
            formGroup.classList.remove('error');
            errorElement.classList.remove('show');
            setTimeout(() => {
                errorElement.textContent = '';
            }, 200);
        }
        
        async handleSubmit(e) {
            e.preventDefault();
            
            const isEmailValid = this.validateEmail();
            const isPasswordValid = this.validatePassword();
            
            if (!isEmailValid || !isPasswordValid) {
                return;
            }
            
            this.setLoading(true);
            
            try {
                // Simulate authentication
                await new Promise(resolve => setTimeout(resolve, 1800));
                
                // Show success
                this.showSuccess();
            } catch (error) {
                this.showError('password', 'Sign in failed. Please try again.');
            } finally {
                this.setLoading(false);
            }
        }
        
        async handleSocialLogin(provider, button) {
            console.log(`Signing in with ${provider}...`);
            
            // Simple loading state
            const originalText = button.textContent;
            button.style.pointerEvents = 'none';
            button.style.opacity = '0.7';
            button.textContent = `Connecting to ${provider}...`;
            
            try {
                await new Promise(resolve => setTimeout(resolve, 1500));
                console.log(`Redirecting to ${provider} authentication...`);
                // window.location.href = `/auth/${provider.toLowerCase()}`;
            } catch (error) {
                console.error(`${provider} sign in failed: ${error.message}`);
            } finally {
                button.style.pointerEvents = 'auto';
                button.style.opacity = '1';
                button.textContent = originalText;
            }
        }
        
        setLoading(loading) {
            this.submitButton.classList.toggle('loading', loading);
            this.submitButton.disabled = loading;
            
            // Disable social buttons during loading
            this.socialButtons.forEach(button => {
                button.style.pointerEvents = loading ? 'none' : 'auto';
                button.style.opacity = loading ? '0.6' : '1';
            });
        }
        
        showSuccess() {
            // Hide form with smooth transition
            this.form.style.transform = 'scale(0.95)';
            this.form.style.opacity = '0';
            
            setTimeout(() => {
                this.form.style.display = 'none';
                document.querySelector('.social-login').style.display = 'none';
                document.querySelector('.signup-link').style.display = 'none';
                document.querySelector('.divider').style.display = 'none';
                
                // Show success message
                this.successMessage.classList.add('show');
                
            }, 300);
            
            // Redirect after success display
            setTimeout(() => {
                console.log('Redirecting to your music library...');
                // window.location.href = '/dashboard';
            }, 2500);
        }
    }

    // Initialize the form when DOM is loaded
    document.addEventListener('DOMContentLoaded', () => {
        new MinimalMusicLoginForm();
    });
</script>


    <script src="../../shared/js/form-utils.js"></script>
    <script src="script.js"></script>


</body>
</html>