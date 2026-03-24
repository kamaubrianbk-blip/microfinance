class AuthManager {
    constructor() {
        this.init();
    }
    
    init() {
        this.initPasswordStrength();
        this.initFormValidation();
        this.initOTPInput();
        this.initAutoSubmit();
    }
    
    initPasswordStrength() {
        const passwordInput = document.getElementById('password');
        if (!passwordInput) return;
        
        const strengthDiv = document.getElementById('password-strength');
        if (!strengthDiv) return;
        
        passwordInput.addEventListener('input', () => {
            const password = passwordInput.value;
            const strength = this.calculatePasswordStrength(password);
            
            strengthDiv.style.display = 'block';
            strengthDiv.innerHTML = this.getStrengthHTML(strength);
        });
    }
    
    calculatePasswordStrength(password) {
        let score = 0;
        if (password.length >= 8) score++;
        if (/[a-z]/.test(password)) score++;
        if (/[A-Z]/.test(password)) score++;
        if (/[0-9]/.test(password)) score++;
        if (/[@$!%*?&]/.test(password)) score++;
        
        return score;
    }
    
    getStrengthHTML(score) {
        const levels = [
            { text: 'Very Weak', color: '#e53e3e', width: '20%' },
            { text: 'Weak', color: '#dd6b20', width: '40%' },
            { text: 'Fair', color: '#d69e2e', width: '60%' },
            { text: 'Good', color: '#38a169', width: '80%' },
            { text: 'Strong', color: '#25855a', width: '100%' }
        ];
        
        const level = levels[Math.min(score, 4)];
        return `
            <div style="margin-top: 0.5rem;">
                <div style="font-size: 0.8rem; color: #718096; margin-bottom: 0.25rem;">
                    Password strength: <strong style="color: ${level.color}">${level.text}</strong>
                </div>
                <div style="background: #e2e8f0; border-radius: 4px; height: 6px; overflow: hidden;">
                    <div style="width: ${level.width}; height: 100%; background: ${level.color}; border-radius: 4px; transition: all 0.3s ease;"></div>
                </div>
            </div>
        `;
    }
    
    initFormValidation() {
        const forms = document.querySelectorAll('form');
        forms.forEach(form => {
            form.addEventListener('submit', (e) => {
                const submitBtn = form.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.disabled = true;
                    const originalText = submitBtn.innerHTML;
                    submitBtn.innerHTML = `
                        <div style="display: flex; align-items: center; justify-content: center; gap: 0.5rem;">
                            <div style="width: 16px; height: 16px; border: 2px solid transparent; border-top: 2px solid white; border-radius: 50%; animation: spin 1s linear infinite;"></div>
                            Processing...
                        </div>
                    `;
                    
                    setTimeout(() => {
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = originalText;
                    }, 5000);
                }
            });
        });
    }
    
    initOTPInput() {
        const otpInput = document.querySelector('.otp-input');
        if (!otpInput) return;
        
        otpInput.addEventListener('input', (e) => {
            e.target.value = e.target.value.replace(/\D/g, '').substring(0, 6);
        });
        
        otpInput.addEventListener('paste', (e) => {
            e.preventDefault();
            const pasteData = e.clipboardData.getData('text');
            const numbers = pasteData.replace(/\D/g, '').substring(0, 6);
            e.target.value = numbers;
        });
    }
    
    initAutoSubmit() {
        const otpInput = document.getElementById('otp_code');
        if (otpInput) {
            otpInput.addEventListener('input', (e) => {
                if (e.target.value.length === 6) {
                    e.target.form.submit();
                }
            });
        }
    }
}

document.addEventListener('DOMContentLoaded', () => {
    new AuthManager();
});

const style = document.createElement('style');
style.textContent = `
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
`;
document.head.appendChild(style);