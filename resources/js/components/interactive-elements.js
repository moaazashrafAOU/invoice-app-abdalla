// Interactive Elements Component
class InteractiveElements {
    constructor() {
        this.init();
    }

    init() {
        this.initTooltips();
        this.initModals();
        this.initDropdowns();
        this.initTabs();
        this.initAccordions();
        this.initCounters();
        this.initProgressBars();
        this.initNotifications();
        this.initSearchFilters();
        this.initDataTables();
    }

    // Initialize tooltips
    initTooltips() {
        const tooltipElements = document.querySelectorAll('[data-tooltip]');
        tooltipElements.forEach(element => {
            element.addEventListener('mouseenter', this.showTooltip.bind(this));
            element.addEventListener('mouseleave', this.hideTooltip.bind(this));
        });
    }

    showTooltip(event) {
        const element = event.target;
        const tooltipText = element.getAttribute('data-tooltip');
        
        const tooltip = document.createElement('div');
        tooltip.className = 'tooltip absolute z-50 bg-neutral-900 text-white text-xs rounded py-1 px-2 pointer-events-none';
        tooltip.textContent = tooltipText;
        tooltip.id = 'tooltip-' + Date.now();
        
        document.body.appendChild(tooltip);
        
        const rect = element.getBoundingClientRect();
        tooltip.style.left = rect.left + (rect.width / 2) - (tooltip.offsetWidth / 2) + 'px';
        tooltip.style.top = rect.top - tooltip.offsetHeight - 5 + 'px';
        
        // Animation
        tooltip.style.opacity = '0';
        tooltip.style.transform = 'translateY(5px)';
        setTimeout(() => {
            tooltip.style.transition = 'all 0.2s ease';
            tooltip.style.opacity = '1';
            tooltip.style.transform = 'translateY(0)';
        }, 10);
        
        element.tooltipId = tooltip.id;
    }

    hideTooltip(event) {
        const element = event.target;
        if (element.tooltipId) {
            const tooltip = document.getElementById(element.tooltipId);
            if (tooltip) {
                tooltip.style.opacity = '0';
                tooltip.style.transform = 'translateY(5px)';
                setTimeout(() => tooltip.remove(), 200);
            }
        }
    }

    // Initialize modals
    initModals() {
        const modalTriggers = document.querySelectorAll('[data-modal-target]');
        const modalCloses = document.querySelectorAll('[data-modal-close]');
        
        modalTriggers.forEach(trigger => {
            trigger.addEventListener('click', this.openModal.bind(this));
        });
        
        modalCloses.forEach(close => {
            close.addEventListener('click', this.closeModal.bind(this));
        });
        
        // Close modal on backdrop click
        document.addEventListener('click', (event) => {
            if (event.target.classList.contains('modal-backdrop')) {
                this.closeModal(event);
            }
        });
        
        // Close modal on Escape key
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                const openModal = document.querySelector('.modal.show');
                if (openModal) {
                    this.closeModal({ target: openModal });
                }
            }
        });
    }

    openModal(event) {
        const targetId = event.target.getAttribute('data-modal-target');
        const modal = document.getElementById(targetId);
        if (modal) {
            modal.classList.add('show');
            document.body.style.overflow = 'hidden';
            
            // Focus trap
            const focusableElements = modal.querySelectorAll('button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])');
            if (focusableElements.length > 0) {
                focusableElements[0].focus();
            }
        }
    }

    closeModal(event) {
        const modal = event.target.closest('.modal') || document.querySelector('.modal.show');
        if (modal) {
            modal.classList.remove('show');
            document.body.style.overflow = '';
        }
    }

    // Initialize dropdowns
    initDropdowns() {
        const dropdownTriggers = document.querySelectorAll('[data-dropdown-toggle]');
        
        dropdownTriggers.forEach(trigger => {
            trigger.addEventListener('click', this.toggleDropdown.bind(this));
        });
        
        // Close dropdowns when clicking outside
        document.addEventListener('click', (event) => {
            if (!event.target.closest('[data-dropdown-toggle]') && !event.target.closest('.dropdown-menu')) {
                this.closeAllDropdowns();
            }
        });
    }

    toggleDropdown(event) {
        event.preventDefault();
        const trigger = event.target;
        const targetId = trigger.getAttribute('data-dropdown-toggle');
        const dropdown = document.getElementById(targetId);
        
        if (dropdown) {
            const isOpen = dropdown.classList.contains('show');
            this.closeAllDropdowns();
            
            if (!isOpen) {
                dropdown.classList.add('show');
                this.positionDropdown(trigger, dropdown);
            }
        }
    }

    closeAllDropdowns() {
        const openDropdowns = document.querySelectorAll('.dropdown-menu.show');
        openDropdowns.forEach(dropdown => {
            dropdown.classList.remove('show');
        });
    }

    positionDropdown(trigger, dropdown) {
        const triggerRect = trigger.getBoundingClientRect();
        const dropdownRect = dropdown.getBoundingClientRect();
        
        dropdown.style.top = triggerRect.bottom + 5 + 'px';
        dropdown.style.left = triggerRect.left + 'px';
        
        // Adjust if dropdown goes off screen
        if (triggerRect.left + dropdownRect.width > window.innerWidth) {
            dropdown.style.left = triggerRect.right - dropdownRect.width + 'px';
        }
    }

    // Initialize tabs
    initTabs() {
        const tabTriggers = document.querySelectorAll('[data-tab-target]');
        
        tabTriggers.forEach(trigger => {
            trigger.addEventListener('click', this.switchTab.bind(this));
        });
    }

    switchTab(event) {
        event.preventDefault();
        const trigger = event.target;
        const targetId = trigger.getAttribute('data-tab-target');
        const tabGroup = trigger.closest('[data-tab-group]');
        
        if (tabGroup) {
            // Remove active class from all triggers and panels in this group
            const allTriggers = tabGroup.querySelectorAll('[data-tab-target]');
            const allPanels = tabGroup.querySelectorAll('[data-tab-panel]');
            
            allTriggers.forEach(t => t.classList.remove('active'));
            allPanels.forEach(p => p.classList.remove('active'));
            
            // Add active class to clicked trigger and target panel
            trigger.classList.add('active');
            const targetPanel = document.getElementById(targetId);
            if (targetPanel) {
                targetPanel.classList.add('active');
            }
        }
    }

    // Initialize accordions
    initAccordions() {
        const accordionTriggers = document.querySelectorAll('[data-accordion-target]');
        
        accordionTriggers.forEach(trigger => {
            trigger.addEventListener('click', this.toggleAccordion.bind(this));
        });
    }

    toggleAccordion(event) {
        const trigger = event.target;
        const targetId = trigger.getAttribute('data-accordion-target');
        const panel = document.getElementById(targetId);
        
        if (panel) {
            const isOpen = panel.classList.contains('show');
            
            if (isOpen) {
                panel.style.maxHeight = '0';
                panel.classList.remove('show');
                trigger.classList.remove('active');
            } else {
                panel.style.maxHeight = panel.scrollHeight + 'px';
                panel.classList.add('show');
                trigger.classList.add('active');
            }
        }
    }

    // Initialize animated counters
    initCounters() {
        const counters = document.querySelectorAll('[data-counter]');
        
        const observerOptions = {
            threshold: 0.5,
            rootMargin: '0px 0px -50px 0px'
        };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    this.animateCounter(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);
        
        counters.forEach(counter => {
            observer.observe(counter);
        });
    }

    animateCounter(element) {
        const target = parseInt(element.getAttribute('data-counter'));
        const duration = parseInt(element.getAttribute('data-duration')) || 2000;
        const increment = target / (duration / 16);
        let current = 0;
        
        const updateCounter = () => {
            current += increment;
            if (current < target) {
                element.textContent = Math.floor(current).toLocaleString();
                requestAnimationFrame(updateCounter);
            } else {
                element.textContent = target.toLocaleString();
            }
        };
        
        updateCounter();
    }

    // Initialize progress bars
    initProgressBars() {
        const progressBars = document.querySelectorAll('[data-progress]');
        
        const observerOptions = {
            threshold: 0.5,
            rootMargin: '0px 0px -50px 0px'
        };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    this.animateProgressBar(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);
        
        progressBars.forEach(bar => {
            observer.observe(bar);
        });
    }

    animateProgressBar(element) {
        const target = parseInt(element.getAttribute('data-progress'));
        const bar = element.querySelector('.progress-fill');
        
        if (bar) {
            setTimeout(() => {
                bar.style.width = target + '%';
            }, 100);
        }
    }

    // Initialize notifications
    initNotifications() {
        // Auto-hide notifications after 5 seconds
        const notifications = document.querySelectorAll('.notification');
        notifications.forEach(notification => {
            setTimeout(() => {
                this.hideNotification(notification);
            }, 5000);
        });
        
        // Close button functionality
        const closeButtons = document.querySelectorAll('.notification-close');
        closeButtons.forEach(button => {
            button.addEventListener('click', (event) => {
                const notification = event.target.closest('.notification');
                this.hideNotification(notification);
            });
        });
    }

    hideNotification(notification) {
        if (notification) {
            notification.style.transform = 'translateX(100%)';
            notification.style.opacity = '0';
            setTimeout(() => {
                notification.remove();
            }, 300);
        }
    }

    // Initialize search filters
    initSearchFilters() {
        const searchInputs = document.querySelectorAll('[data-search-target]');
        
        searchInputs.forEach(input => {
            input.addEventListener('input', this.handleSearch.bind(this));
        });
    }

    handleSearch(event) {
        const input = event.target;
        const targetSelector = input.getAttribute('data-search-target');
        const searchTerm = input.value.toLowerCase();
        const items = document.querySelectorAll(targetSelector);
        
        items.forEach(item => {
            const text = item.textContent.toLowerCase();
            if (text.includes(searchTerm)) {
                item.style.display = '';
            } else {
                item.style.display = 'none';
            }
        });
    }

    // Initialize data tables
    initDataTables() {
        const tables = document.querySelectorAll('[data-table="sortable"]');
        
        tables.forEach(table => {
            this.makeSortable(table);
        });
    }

    makeSortable(table) {
        const headers = table.querySelectorAll('th[data-sort]');
        
        headers.forEach(header => {
            header.style.cursor = 'pointer';
            header.addEventListener('click', () => {
                this.sortTable(table, header);
            });
        });
    }

    sortTable(table, header) {
        const column = Array.from(header.parentNode.children).indexOf(header);
        const rows = Array.from(table.querySelectorAll('tbody tr'));
        const isAscending = header.classList.contains('sort-asc');
        
        // Remove sort classes from all headers
        table.querySelectorAll('th').forEach(th => {
            th.classList.remove('sort-asc', 'sort-desc');
        });
        
        // Add appropriate sort class
        header.classList.add(isAscending ? 'sort-desc' : 'sort-asc');
        
        // Sort rows
        rows.sort((a, b) => {
            const aText = a.children[column].textContent.trim();
            const bText = b.children[column].textContent.trim();
            
            const aValue = isNaN(aText) ? aText : parseFloat(aText);
            const bValue = isNaN(bText) ? bText : parseFloat(bText);
            
            if (isAscending) {
                return aValue > bValue ? -1 : 1;
            } else {
                return aValue < bValue ? -1 : 1;
            }
        });
        
        // Reorder rows in DOM
        const tbody = table.querySelector('tbody');
        rows.forEach(row => tbody.appendChild(row));
    }

    // Show notification
    showNotification(message, type = 'info', duration = 5000) {
        const notification = document.createElement('div');
        notification.className = `notification notification-${type} fixed top-4 right-4 z-50 p-4 rounded-lg shadow-lg transform translate-x-full opacity-0 transition-all duration-300`;
        notification.innerHTML = `
            <div class="flex items-center justify-between">
                <span>${message}</span>
                <button class="notification-close ml-4 text-lg">&times;</button>
            </div>
        `;
        
        document.body.appendChild(notification);
        
        // Show notification
        setTimeout(() => {
            notification.style.transform = 'translateX(0)';
            notification.style.opacity = '1';
        }, 100);
        
        // Auto-hide
        setTimeout(() => {
            this.hideNotification(notification);
        }, duration);
        
        // Close button
        notification.querySelector('.notification-close').addEventListener('click', () => {
            this.hideNotification(notification);
        });
    }
}

// Initialize interactive elements when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    window.interactiveElements = new InteractiveElements();
});

export default InteractiveElements;

