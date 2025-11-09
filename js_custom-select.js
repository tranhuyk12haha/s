/**
 * Custom Select Enhancement - Professional Dropdown Styling
 * Automatically enhances all select elements with smooth animations
 * 
 * FEATURES:
 * - Gradient backgrounds with hover effects
 * - Smooth transitions and animations
 * - Custom arrow icons
 * - Focus glow effects
 * - Ripple click effects
 * - Auto-wrapping for better positioning
 * 
 * USAGE:
 * Just use normal <select> elements, styling is applied automatically!
 * 
 * VARIANTS (add classes to <select>):
 * - .select-sm - Small size
 * - .select-lg - Large size
 * - .select-success - Success state (green)
 * - .select-error - Error state (red)
 * - .select-loading - Loading state with spinner
 * 
 * EXAMPLE:
 * <select class="select-lg">
 *   <option value="">-- Chọn --</option>
 *   <option value="1">Option 1</option>
 * </select>
 */

document.addEventListener('DOMContentLoaded', function() {
    // Find all select elements
    const selects = document.querySelectorAll('select');
    
    selects.forEach(select => {
        // Add custom class
        select.classList.add('custom-select-enhanced');
        
        // Add change animation
        select.addEventListener('change', function() {
            this.style.transform = 'scale(0.98)';
            setTimeout(() => {
                this.style.transform = '';
            }, 150);
        });
        
        // Add focus glow effect
        select.addEventListener('focus', function() {
            this.parentElement.classList.add('select-focused');
        });
        
        select.addEventListener('blur', function() {
            this.parentElement.classList.remove('select-focused');
        });
        
        // Wrap select if not already wrapped
        if (!select.parentElement.classList.contains('select-wrapper') && 
            !select.parentElement.classList.contains('custom-select-wrapper')) {
            const wrapper = document.createElement('div');
            wrapper.className = 'select-wrapper';
            select.parentNode.insertBefore(wrapper, select);
            wrapper.appendChild(select);
        }
    });
    
    // Add ripple effect on click
    document.querySelectorAll('select').forEach(select => {
        select.addEventListener('mousedown', function(e) {
            const ripple = document.createElement('span');
            ripple.className = 'select-ripple';
            ripple.style.left = e.offsetX + 'px';
            ripple.style.top = e.offsetY + 'px';
            this.appendChild(ripple);
            
            setTimeout(() => {
                ripple.remove();
            }, 600);
        });
    });
});

// Add CSS for ripple effect dynamically
const style = document.createElement('style');
style.textContent = `
    .select-wrapper {
        position: relative;
        transition: all 0.3s ease;
    }
    
    .select-focused {
        filter: drop-shadow(0 0 8px rgba(102, 126, 234, 0.3));
    }
    
    .select-ripple {
        position: absolute;
        border-radius: 50%;
        background: rgba(102, 126, 234, 0.5);
        width: 20px;
        height: 20px;
        transform: translate(-50%, -50%) scale(0);
        animation: ripple-effect 0.6s ease-out;
        pointer-events: none;
    }
    
    @keyframes ripple-effect {
        to {
            transform: translate(-50%, -50%) scale(4);
            opacity: 0;
        }
    }
    
    .custom-select-enhanced {
        position: relative;
        overflow: hidden;
    }
    
    /* Smooth option hover (for browsers that support it) */
    .custom-select-enhanced option {
        transition: all 0.2s ease;
    }
`;
document.head.appendChild(style);

