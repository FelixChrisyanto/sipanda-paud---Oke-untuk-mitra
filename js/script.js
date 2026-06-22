document.addEventListener('DOMContentLoaded', () => {
    // Handling the sidebar toggle logic
    const sidebarToggle = document.getElementById('sidebar-toggle');
    const body = document.querySelector('body');

    // Create overlay for mobile
    const overlay = document.createElement('div');
    overlay.className = 'sidebar-overlay';
    body.appendChild(overlay);

    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', (e) => {
            e.preventDefault();
            
            // Toggle sidebar for desktop vs mobile
            if (window.innerWidth <= 992) {
                body.classList.toggle('sidebar-open');
                body.classList.remove('sidebar-collapse');
            } else {
                body.classList.toggle('sidebar-collapse');
                body.classList.remove('sidebar-open');
            }
        });
    }

    // Close sidebar when clicking overlay on mobile
    overlay.addEventListener('click', () => {
        if (body.classList.contains('sidebar-open')) {
            body.classList.remove('sidebar-open');
        }
    });

    // Reset state smoothly on screen resize
    window.addEventListener('resize', () => {
        if (window.innerWidth > 992) {
            body.classList.remove('sidebar-open');
        }
    });

    // Handle all date and month inputs to prevent future date selection
    const restrictFutureDates = () => {
        const now = new Date();
        const year = now.getFullYear();
        const month = String(now.getMonth() + 1).padStart(2, '0');
        const day = String(now.getDate()).padStart(2, '0');
        
        const todayDate = `${year}-${month}-${day}`;
        const todayMonth = `${year}-${month}`;

        document.querySelectorAll('input[type="date"]').forEach(input => {
            input.setAttribute('max', todayDate);
        });

        document.querySelectorAll('input[type="month"]').forEach(input => {
            input.setAttribute('max', todayMonth);
        });
    };

    // Form validation before submission
    const validateFormDates = (e) => {
        const now = new Date();
        const year = now.getFullYear();
        const month = String(now.getMonth() + 1).padStart(2, '0');
        const day = String(now.getDate()).padStart(2, '0');
        const todayStr = `${year}-${month}-${day}`;
        const todayMonthStr = `${year}-${month}`;

        let isValid = true;
        const inputs = e.target.querySelectorAll('input[type="date"], input[type="month"]');
        
        inputs.forEach(input => {
            if (input.value) {
                if (input.type === 'date' && input.value > todayStr) {
                    alert(`Gagal: Tanggal "${input.value}" tidak boleh melewati hari ini!`);
                    input.focus();
                    isValid = false;
                } else if (input.type === 'month' && input.value > todayMonthStr) {
                    alert(`Gagal: Bulan "${input.value}" tidak boleh melewati bulan ini!`);
                    input.focus();
                    isValid = false;
                }
            }
        });
        
        if (!isValid) {
            e.preventDefault();
        }
    };

    // Run on load
    restrictFutureDates();

    // Add submit listener to all forms
    document.addEventListener('submit', validateFormDates);

    // Also run when new elements might be added
    const observer = new MutationObserver((mutations) => {
        restrictFutureDates();
    });
    observer.observe(document.body, { childList: true, subtree: true });

    // Initialize Select2 for all dropdowns globally
    if (typeof jQuery !== 'undefined' && typeof $.fn.select2 !== 'undefined') {
        const initSelect2 = () => {
            $('select').each(function() {
                // Skip if already initialized
                if (!$(this).hasClass("select2-hidden-accessible")) {
                    $(this).select2({
                        width: '100%',
                        placeholder: $(this).attr('placeholder') || 'Pilih salah satu...',
                        allowClear: $(this).prop('required') ? false : true,
                        language: {
                            noResults: function() {
                                return "Data tidak ditemukan";
                            }
                        }
                    });
                }
            });
        };

        // Run on load
        initSelect2();

        // Also run when new elements are added (like in modals or dynamic forms)
        const select2Observer = new MutationObserver(() => {
            initSelect2();
        });
        select2Observer.observe(document.body, { childList: true, subtree: true });
    }
});
