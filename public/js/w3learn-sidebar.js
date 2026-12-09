/* public/js/w3learn-sidebar.js
   Mobile behaviour for the learning pages (breakpoint must match w3learn.css: 900px):
   - hamburger button pinned in the tab bar
   - sidebar becomes an off-canvas drawer (Esc / overlay / link click / close button)
   - active tab and active lesson are scrolled into view */
document.addEventListener('DOMContentLoaded', function () {
    var BREAKPOINT = '(max-width: 900px)';
    var mq = window.matchMedia(BREAKPOINT);

    var host = document.querySelector('.sh-nav');
    var sidebar = document.querySelector('.w3-sidebar');
    var nav = document.querySelector('.w3-topnav');

    // Keep the current tab visible in the swipeable tab bar (no page jump).
    if (nav) {
        var activeTab = nav.querySelector('a.active');
        if (activeTab && nav.scrollWidth > nav.clientWidth) {
            nav.scrollLeft = activeTab.offsetLeft - (nav.clientWidth - activeTab.offsetWidth) / 2;
        }
    }

    // No sidebar on this page (e.g. course index) -> nothing to toggle.
    if (!host || !sidebar) { return; }

    sidebar.id = sidebar.id || 'w3-sidebar';

    // --- hamburger ---
    var menuBtn = document.createElement('button');
    menuBtn.type = 'button';
    menuBtn.id = 'mobile-menu-btn';
    menuBtn.className = 'mobile-menu-btn';
    menuBtn.setAttribute('aria-label', 'Open course menu');
    menuBtn.setAttribute('aria-controls', sidebar.id);
    menuBtn.setAttribute('aria-expanded', 'false');
    menuBtn.innerHTML = '&#9776;';
    host.appendChild(menuBtn);

    // --- drawer header with a close button ---
    var head = document.createElement('div');
    head.className = 'w3-drawer-head';
    var title = sidebar.querySelector('.side-title');
    head.innerHTML = '<span>Course menu</span>' +
        '<button type="button" class="w3-drawer-close" aria-label="Close course menu">&times;</button>';
    sidebar.insertBefore(head, sidebar.firstChild);
    var closeBtn = head.querySelector('.w3-drawer-close');
    if (title) { head.firstChild.textContent = title.textContent.trim() || 'Course menu'; }

    function isOpen() { return document.body.classList.contains('sidebar-open'); }

    function openDrawer() {
        if (!mq.matches) { return; }
        document.body.classList.add('sidebar-open');
        menuBtn.setAttribute('aria-expanded', 'true');
        var current = sidebar.querySelector('.lesson-item.active');
        if (current) {
            sidebar.scrollTop = current.offsetTop - sidebar.clientHeight / 3;
        }
        closeBtn.focus({ preventScroll: true });
    }

    function closeDrawer(returnFocus) {
        if (!isOpen()) { return; }
        document.body.classList.remove('sidebar-open');
        menuBtn.setAttribute('aria-expanded', 'false');
        if (returnFocus) { menuBtn.focus({ preventScroll: true }); }
    }

    menuBtn.addEventListener('click', function (e) {
        e.stopPropagation();
        isOpen() ? closeDrawer(true) : openDrawer();
    });

    closeBtn.addEventListener('click', function () { closeDrawer(true); });

    // Tap on the dimmed overlay (it is a body pseudo-element, so the target is <body>).
    document.addEventListener('click', function (e) {
        if (isOpen() && !sidebar.contains(e.target) && !menuBtn.contains(e.target)) {
            closeDrawer(false);
        }
    });

    // Navigating to another lesson closes the drawer (matters for same-page anchors / bfcache).
    sidebar.addEventListener('click', function (e) {
        if (e.target.closest && e.target.closest('a.lesson-item, a.all-link')) { closeDrawer(false); }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') { closeDrawer(true); }
    });

    // Rotating a tablet / resizing to desktop must never leave the page scroll-locked.
    var onChange = function () { if (!mq.matches) { closeDrawer(false); } };
    if (mq.addEventListener) { mq.addEventListener('change', onChange); }
    else if (mq.addListener) { mq.addListener(onChange); }

    // Back/forward cache restore: always start closed.
    window.addEventListener('pageshow', function () { closeDrawer(false); });
});
