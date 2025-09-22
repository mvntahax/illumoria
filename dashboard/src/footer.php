</div> <!-- End of content -->

<!-- Bootstrap JS Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

<!-- Custom JavaScript -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Initialize AOS animations
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });

        // Sidebar Toggle
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('sidebar');
        const content = document.getElementById('content');
        const backdrop = document.getElementById('sidebarBackdrop');

        sidebarToggle.addEventListener('click', function () {
            // For mobile devices
            if (window.innerWidth < 768) {
                sidebar.classList.toggle('mobile-show');
                backdrop.classList.toggle('show');
            }
            // For desktop devices
            else {
                sidebar.classList.toggle('hidden');
                content.classList.toggle('full-width');
            }

            // Add rotation animation to toggle button
            this.classList.toggle('rotated');

            // Close all open dropdowns when sidebar is collapsed
            if (sidebar.classList.contains('hidden') || !sidebar.classList.contains('mobile-show')) {
                const openDropdowns = sidebar.querySelectorAll('.collapse.show');
                openDropdowns.forEach(dropdown => {
                    const bsCollapse = new bootstrap.Collapse(dropdown);
                    bsCollapse.hide();
                });
            }
        });

        // Close sidebar when backdrop is clicked
        backdrop.addEventListener('click', function () {
            sidebar.classList.remove('mobile-show');
            this.classList.remove('show');
        });

        // Collapse menu on small screens
        function checkWidth() {
            if (window.innerWidth < 768) {
                sidebar.classList.remove('hidden');
                sidebar.classList.remove('mobile-show');
                content.classList.add('full-width');

                // Close all open dropdowns on small screens
                const openDropdowns = sidebar.querySelectorAll('.collapse.show');
                openDropdowns.forEach(dropdown => {
                    const bsCollapse = new bootstrap.Collapse(dropdown);
                    bsCollapse.hide();
                });
            } else if (window.innerWidth >= 768 && window.innerWidth < 992) {
                sidebar.classList.add('hidden');
                sidebar.classList.remove('mobile-show');
                content.classList.add('full-width');
            } else {
                if (!localStorage.getItem('sidebarState')) {
                    sidebar.classList.remove('hidden');
                    sidebar.classList.remove('mobile-show');
                    content.classList.remove('full-width');
                }
            }
        }

        // Save sidebar state in localStorage
        function saveSidebarState() {
            if (window.innerWidth >= 768) {
                localStorage.setItem('sidebarState', sidebar.classList.contains('hidden') ? 'hidden' : 'expanded');
            }
        }

        // Load sidebar state from localStorage
        function loadSidebarState() {
            const sidebarState = localStorage.getItem('sidebarState');
            if (window.innerWidth >= 768) {
                if (sidebarState === 'hidden') {
                    sidebar.classList.add('hidden');
                    content.classList.add('full-width');
                } else {
                    sidebar.classList.remove('hidden');
                    content.classList.remove('full-width');
                }
            }
        }

        // Initial load of sidebar state
        loadSidebarState();

        // Save sidebar state when toggled
        sidebarToggle.addEventListener('click', saveSidebarState);

        // Initial check
        checkWidth();

        // Check on resize
        window.addEventListener('resize', checkWidth);

        // Dropdown menus
        const dropdownElementList = document.querySelectorAll('.dropdown-toggle');
        const dropdownList = [...dropdownElementList].map(dropdownToggleEl => {
            return new bootstrap.Dropdown(dropdownToggleEl);
        });

        // Collapse items
        const collapseElementList = document.querySelectorAll('.collapse');
        const collapseList = [...collapseElementList].map(collapseEl => {
            return new bootstrap.Collapse(collapseEl, {
                toggle: false
            });
        });

        // Activate sidebar nav
        const currentPath = window.location.pathname;
        const navLinks = document.querySelectorAll('.nav-link');

        navLinks.forEach(link => {
            if (link.getAttribute('href') === currentPath) {
                link.classList.add('active');

                // If it's in a collapse, open the collapse
                const parent = link.closest('.collapse');
                if (parent) {
                    const id = parent.getAttribute('id');
                    const trigger = document.querySelector(`[data-bs-target="#${id}"]`);
                    if (trigger) {
                        trigger.classList.remove('collapsed');
                        parent.classList.add('show');
                    }
                }
            }
        });

        // Add hover effect to cards
        const cards = document.querySelectorAll('.card');
        cards.forEach(card => {
            card.addEventListener('mouseenter', function () {
                this.style.transform = 'translateY(-5px)';
                this.style.boxShadow = '0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05)';
            });

            card.addEventListener('mouseleave', function () {
                this.style.transform = 'translateY(0)';
                this.style.boxShadow = '0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06)';
            });
        });

        // Add animation to notification badge
        const notificationBadges = document.querySelectorAll('.notification-badge');
        notificationBadges.forEach(badge => {
            badge.classList.add('animated');
        });
    });
</script>
</body>

</html>