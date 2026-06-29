<style>
    /* User Menu & Authentication Styles */
    .user-menu {
        display: flex;
        align-items: center;
        gap: 15px;
    }
    .user-name {
        color: #28a745;
        font-weight: 500;
    }
    .logout-btn {
    background: linear-gradient(135deg, #ff6b6b, #ff884d); /* modern orange gradient */
    color: white;
    border: none;
    padding: 10px 28px;
    border-radius: 30px;
    cursor: pointer;
    font-weight: 600;
    font-size: 16px;
    letter-spacing: 0.5px;
    transition: all 0.35s ease;
    box-shadow: 0 4px 12px rgba(255, 107, 107, 0.25);
}

.logout-btn:hover {
    background: linear-gradient(135deg, #ff8533, #ffb366); /* warmer hover gradient */
    transform: translateY(-3px) scale(1.03);
    box-shadow: 0 8px 20px rgba(255, 136, 51, 0.35);
    color: #28a745; /* professional success green text */
}

.logout-btn:active {
    transform: scale(0.97);
    box-shadow: 0 4px 10px rgba(255, 136, 51, 0.2);
}



    /* Accessibility Styles */
    .skip-link {
        position: absolute;
        top: -40px;
        left: 0;
        background: #000;
        color: #fff;
        padding: 8px;
        text-decoration: none;
        z-index: 100;
    }
    .skip-link:focus {
        top: 0;
    }
    *:focus {
        outline: 2px solid #ff6b6b;
        outline-offset: 2px;
    }
    .sr-only {
        position: absolute;
        width: 1px;
        height: 1px;
        padding: 0;
        margin: -1px;
        overflow: hidden;
        clip: rect(0, 0, 0, 0);
        white-space: nowrap;
        border-width: 0;
    }

    /* Header Styles */
    header {
        position: fixed;
        top: 0;
        width: 100%;
        background: rgba(28, 28, 28, 0.95);
        backdrop-filter: blur(12px);
        z-index: 1000;
        padding: 16px 32px;
        transition: all 0.3s ease;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }
    header.scrolled {
        background: rgba(28, 28, 28, 1);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
    }

    /* Navigation Styles */
    nav {
        display: flex;
        justify-content: space-between;
        align-items: center;
        max-width: 1400px;
        margin: 0 auto;
    }

    /* Logo Styles */
    .logo {
        font-family: 'Poppins', sans-serif;
        font-size: 30px;
        font-weight: 800;
        letter-spacing: 2px;
        text-transform: uppercase;
        transition: all 0.4s ease;
        cursor: pointer;
        background: linear-gradient(90deg, #ff4444, #cc3333);
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
        text-decoration: none;
        display: inline-block;
    }
    .logo:hover {
        transform: translateY(-2px);
        letter-spacing: 3px;
    }
    .logo i {
        font-size: 28px;
        transition: transform 0.3s ease;
        background: linear-gradient(90deg, #ff4444, #cc3333);
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
        display: inline-block;
    }
    .logo:hover i {
        transform: rotate(-8deg) scale(1.05);
    }

    /* Navigation Links */
    .nav-links {
        display: flex;
        list-style: none;
        align-items: center;
        gap: 32px;
    }
    .nav-links a {
        color: #fff;
        text-decoration: none;
        font-weight: 700;
        transition: color 0.3s ease;
        position: relative;
        text-transform: uppercase;
    }
    .nav-links a:not(.join-btn)::after {
        content: '';
        position: absolute;
        width: 0;
        height: 2px;
        bottom: -5px;
        left: 0;
        background: #ff4444;
        transition: width 0.3s ease;
    }
    .nav-links a:hover::after {
        width: 100%;
    }
    .nav-links a:hover {
        color: #ff5555;
    }

    /* Join Button */
    .join-btn {
        background: linear-gradient(135deg, #ff4444, #cc0000);
        color: #fff !important;
        padding: 12px 32px;
        border-radius: 25px;
        font-weight: 800;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
    }
    .join-btn:hover {
        background: linear-gradient(135deg, #ff6666, #ff3333);
        color: #fff !important;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(255, 68, 68, 0.4);
    }

    /* Hamburger Menu */
    .hamburger {
        display: none;
        flex-direction: column;
        cursor: pointer;
        gap: 5px;
        background: transparent;
        border: none;
        padding: 10px;
        z-index: 1001;
        position: relative;
    }
    .hamburger span {
        width: 25px;
        height: 3px;
        background: #fff;
        transition: all 0.3s ease;
        border-radius: 3px;
        display: block;
    }

    /* ========================================
       COMPREHENSIVE RESPONSIVE DESIGN
       Modern Breakpoints for Professional Header
       ======================================== */

    /* Tablet & Below - Hamburger Menu Activates (≤1024px) */
    @media (max-width: 1024px) {
        header {
            padding: 14px 28px;
        }

        .logo {
            font-size: 28px;
            letter-spacing: 1.8px;
        }

        .logo i {
            font-size: 26px;
        }

        /* Show hamburger menu */
        .hamburger {
            display: flex;
        }

        /* Mobile menu - slide from right */
        .nav-links {
            position: fixed;
            top: 68px;
            right: -100%;
            flex-direction: column;
            background: rgba(28, 28, 28, 0.98);
            backdrop-filter: blur(12px);
            width: 100%;
            padding: 32px;
            transition: right 0.3s ease;
            align-items: flex-start;
            z-index: 999;
            max-height: calc(100vh - 68px);
            overflow-y: auto;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.5);
        }

        .nav-links.active {
            right: 0;
        }

        .nav-links li {
            width: 100%;
            margin: 0;
        }

        .nav-links a {
            display: block;
            padding: 16px 0;
            font-size: 18px;
            width: 100%;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .nav-links a:not(.join-btn)::after {
            display: none;
        }

        /* Join button full width */
        .join-btn {
            width: 100%;
            text-align: center;
            display: block;
            padding: 14px 28px;
            font-size: 16px;
            margin-top: 10px;
            border: none;
        }

        /* User menu mobile layout */
        .user-menu {
            flex-direction: column;
            align-items: flex-start !important;
            width: 100%;
            gap: 15px;
        }

        .user-name {
            width: 100%;
            padding: 14px 0;
            font-size: 16px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .logout-btn {
            width: 100%;
            text-align: center;
            padding: 14px 28px;
            font-size: 16px;
        }

        /* Hamburger animation */
        .hamburger.active span:nth-child(1) {
            transform: rotate(-45deg) translate(-5px, 6px);
        }

        .hamburger.active span:nth-child(2) {
            opacity: 0;
        }

        .hamburger.active span:nth-child(3) {
            transform: rotate(45deg) translate(-5px, -6px);
        }
    }

    /* Mobile Landscape (426px - 767px) - Larger tap areas */
    @media (max-width: 767px) {
        header {
            padding: 12px 24px;
        }

        .logo {
            font-size: 26px;
            letter-spacing: 1.5px;
        }

        .logo i {
            font-size: 24px;
        }

        .nav-links {
            top: 64px;
            padding: 28px 24px;
            max-height: calc(100vh - 64px);
        }

        .nav-links a {
            padding: 18px 0;
            font-size: 17px;
        }

        .join-btn {
            padding: 14px 24px;
            font-size: 15px;
        }

        .logout-btn {
            padding: 14px 24px;
            font-size: 15px;
        }
    }

    /* ========== RESPONSIVE FOR SMALL MOBILE (425px and below) ========== */
    @media (max-width: 425px) {
        header {
            padding: 12px 20px;
        }

        .logo {
            font-size: 24px;
            letter-spacing: 1.5px;
        }

        .logo i {
            font-size: 22px;
        }

        .nav-links {
            top: 60px;
            padding: 24px 20px;
            max-height: calc(100vh - 60px);
        }

        .nav-links a {
            padding: 12px 0;
            font-size: 16px;
        }

        .join-btn,
        .logout-btn {
            padding: 10px 20px;
            font-size: 14px;
        }

        .user-name {
            font-size: 14px;
            padding: 10px 0;
        }
    }

    /* ========== RESPONSIVE FOR EXTRA SMALL MOBILE (375px and below) ========== */
    @media (max-width: 375px) {
        header {
            padding: 10px 16px;
        }

        .logo {
            font-size: 22px;
            letter-spacing: 1px;
        }

        .logo i {
            font-size: 20px;
        }

        .hamburger {
            padding: 8px;
        }

        .hamburger span {
            width: 22px;
            height: 2.5px;
        }

        .nav-links {
            top: 55px;
            padding: 20px 16px;
            max-height: calc(100vh - 55px);
        }

        .nav-links a {
            padding: 10px 0;
            font-size: 15px;
        }

        .join-btn,
        .logout-btn {
            padding: 9px 18px;
            font-size: 13px;
        }

        .user-name {
            font-size: 13px;
            padding: 9px 0;
        }
    }

    /* ========== CRITICAL: RESPONSIVE FOR VERY SMALL MOBILE (320px and below) ========== */
    @media (max-width: 320px) {
        header {
            padding: 8px 12px;
        }

        .logo {
            font-size: 20px;
            letter-spacing: 0.5px;
        }

        .logo i {
            font-size: 18px;
        }

        .hamburger {
            padding: 6px;
        }

        .hamburger span {
            width: 20px;
            height: 2px;
        }

        .nav-links {
            top: 50px;
            padding: 16px 12px;
            max-height: calc(100vh - 50px);
        }

        .nav-links a {
            padding: 8px 0;
            font-size: 14px;
        }

        .join-btn,
        .logout-btn {
            padding: 8px 16px;
            font-size: 12px;
            border-radius: 20px;
        }

        .user-name {
            font-size: 12px;
            padding: 8px 0;
        }

        .user-menu {
            gap: 10px;
        }
    }

</style>

<!-- Skip Navigation for Accessibility -->
<a href="#main-content" class="skip-link">Skip to main content</a>

<header id="header">
    <nav aria-label="Main navigation">
        <a href="index.php" class="logo" aria-label="FIT LAB Home">
            <i class="fas fa-dumbbell" aria-hidden="true"></i> FIT LAB
        </a>

        <ul class="nav-links" id="navLinks" role="menubar">
            <li role="none"><a href="index.php" role="menuitem">HOME</a></li>
            <li role="none"><a href="about.php" role="menuitem">ABOUT US</a></li>
            <li role="none"><a href="workout.php" role="menuitem">WORKOUT</a></li>
             <li role="none"><a href="Zumba.php" role="menuitem">ZUMBA</a></li>
            <li role="none"><a href="yoga.php" role="menuitem">YOGA</a></li>
            <li role="none"><a href="blog.php" role="menuitem">BLOG</a></li>
            <li role="none"><a href="nutrition.php" role="menuitem">NUTRITION</a></li>
            <?php if (isLoggedIn()): ?>
                <li role="none">
                    <div class="user-menu">
                        <span class="user-name" aria-label="Logged in user">
                            <i class="fas fa-user-circle" aria-hidden="true"></i> 
                            <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                        </span>
                        <a href="logout.php" class="logout-btn" aria-label="Logout from account">
                            <i class="fas fa-sign-out-alt" aria-hidden="true"></i> Logout
                        </a>
                    </div>
                </li>
            <?php else: ?>
                <li role="none">
                    <a href="login.php" class="join-btn btn-ripple" aria-label="Join FIT LAB now">Join Now</a>
                </li>
            <?php endif; ?>
        </ul>
        <button class="hamburger" id="hamburger" aria-label="Toggle navigation menu" aria-expanded="false">
            <span aria-hidden="true"></span>
            <span aria-hidden="true"></span>
            <span aria-hidden="true"></span>
        </button>
    </nav>
</header>

<script>
// ========== HEADER NAVIGATION - Works on ALL pages ==========
(function() {
    'use strict';
    
    function initHeaderNavigation() {
        const hamburger = document.getElementById('hamburger');
        const navLinks = document.getElementById('navLinks');
        const header = document.getElementById('header');

        // ===== HAMBURGER MENU =====
        if (hamburger && navLinks) {
            // Remove any existing event listeners by cloning
            const newHamburger = hamburger.cloneNode(true);
            hamburger.parentNode.replaceChild(newHamburger, hamburger);
            
            newHamburger.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                navLinks.classList.toggle('active');
                newHamburger.classList.toggle('active');
                
                const isExpanded = navLinks.classList.contains('active');
                newHamburger.setAttribute('aria-expanded', isExpanded);
                
                console.log('Hamburger clicked, menu active:', isExpanded);
            });

            // Close menu when clicking outside
            document.addEventListener('click', function(event) {
                if (!navLinks.contains(event.target) && !newHamburger.contains(event.target)) {
                    if (navLinks.classList.contains('active')) {
                        navLinks.classList.remove('active');
                        newHamburger.classList.remove('active');
                        newHamburger.setAttribute('aria-expanded', 'false');
                    }
                }
            });

            // Close menu when clicking a nav link
            navLinks.querySelectorAll('a').forEach(function(link) {
                link.addEventListener('click', function() {
                    navLinks.classList.remove('active');
                    newHamburger.classList.remove('active');
                    newHamburger.setAttribute('aria-expanded', 'false');
                });
            });
            
            console.log('Header navigation initialized successfully');
        } else {
            console.error('Hamburger or navLinks not found!', { hamburger, navLinks });
        }

        // ===== HEADER SCROLL EFFECT =====
        if (header) {
            window.addEventListener('scroll', function() {
                if (window.scrollY > 100) {
                    header.classList.add('scrolled');
                } else {
                    header.classList.remove('scrolled');
                }
            });
        }
    }

    // Wait for DOM to be ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initHeaderNavigation);
    } else {
        // DOM is already ready
        initHeaderNavigation();
    }
})();
</script>
