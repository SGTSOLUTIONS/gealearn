document.addEventListener('DOMContentLoaded', function() {
    // 1. Find the top header
    const topnav = document.querySelector('.sh-nav');

    // 2. If the header exists on the page, create the button
    if (topnav) {
        const menuBtn = document.createElement('button');
        menuBtn.id = 'mobile-menu-btn';
        menuBtn.className = 'mobile-menu-btn';
        menuBtn.innerHTML = '☰'; // Hamburger icon
        
        // Add the button directly into the header
        topnav.appendChild(menuBtn);

        // 3. Handle the click event
        menuBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            document.body.classList.toggle('sidebar-open');
        });

        // 4. Close sidebar if clicking outside
        document.addEventListener('click', function(e) {
            if (document.body.classList.contains('sidebar-open')) {
                const sidebar = document.querySelector('.w3-sidebar');
                if (sidebar && !sidebar.contains(e.target) && !menuBtn.contains(e.target)) {
                    document.body.classList.remove('sidebar-open');
                }
            }
        });
    }
});