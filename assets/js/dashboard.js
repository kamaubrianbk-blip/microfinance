class Dashboard {
    constructor() {
        this.init();
    }
    
    init() {
        this.initStatsAnimation();
        this.initHoverEffects();
        this.initLogoutHandler();
        this.initAutoRefresh();
    }
    
    initStatsAnimation() {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    this.animateStatNumbers(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        });
        
        document.querySelectorAll('.stat-value').forEach(stat => {
            observer.observe(stat);
        });
    }
    
    animateStatNumbers(statElement) {
        const finalValue = this.extractNumber(statElement.textContent);
        if (finalValue > 0) {
            this.animateValue(statElement, 0, finalValue, 2000);
        }
    }
    
    extractNumber(text) {
        const num = text.replace(/[^0-9.]/g, '');
        return parseFloat(num) || 0;
    }
    
    animateValue(element, start, end, duration) {
        let startTimestamp = null;
        const step = (timestamp) => {
            if (!startTimestamp) startTimestamp = timestamp;
            const progress = Math.min((timestamp - startTimestamp) / duration, 1);
            const value = Math.floor(progress * (end - start) + start);
            
            element.textContent = this.formatNumber(value, element.textContent);
            
            if (progress < 1) {
                window.requestAnimationFrame(step);
            }
        };
        window.requestAnimationFrame(step);
    }
    
    formatNumber(num, originalText) {
        if (originalText.includes('$')) {
            return '$' + num.toLocaleString();
        }
        return num.toLocaleString();
    }
    
    initHoverEffects() {
        const cards = document.querySelectorAll('.action-card, .stat-card');
        cards.forEach(card => {
            card.addEventListener('mouseenter', () => {
                card.style.transform = 'translateY(-5px)';
            });
            
            card.addEventListener('mouseleave', () => {
                card.style.transform = 'translateY(0)';
            });
        });
    }
    
    initLogoutHandler() {
        const logoutBtn = document.querySelector('.logout-btn');
        if (logoutBtn) {
            logoutBtn.addEventListener('click', (e) => {
                e.preventDefault();
                if (confirm('Are you sure you want to sign out?')) {
                    window.location.href = 'logout.php';
                }
            });
        }
    }
    
    initAutoRefresh() {
        setInterval(() => {
            this.refreshStats();
        }, 300000);
    }
    
    refreshStats() {
        console.log('Refreshing dashboard data...');
    }
}

document.addEventListener('DOMContentLoaded', () => {
    new Dashboard();
});