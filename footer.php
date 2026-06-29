

<footer>
    <div class="footer-content">
        <!-- Brand Info -->
        <div class="footer-section">
            <h3>FIT LAB</h3>
            <p style="text-transform: uppercase;">Empowering your fitness journey with expert-led online training, personalized nutrition plans, and real results — anytime, anywhere.</p>
        </div>

        <!-- Quick Links -->
        <div class="footer-section">
            <h3 style="text-transform: uppercase;">Quick Links</h3>
            <ul>
                <li><a href="about.php">About Us</a></li>
                <li><a href="workout.php">Workout Programs</a></li>
                <li><a href="nutrition.php">Nutrition Plans</a></li>
                <li><a href="yoga.php">Yoga and Meditation</a></li>
                <li><a href="blog.php">Blog & Tips</a></li>
            </ul>
        </div>

        <!-- Services -->
        <div class="footer-section">
            <h3 style="text-transform: uppercase;">Our Services</h3>
            <ul>
                <li><a href="#">1-on-1 Personal Training</a></li>
                <li><a href="#">Virtual Group Workouts</a></li>
                <li><a href="#">Custom Nutrition Coaching</a></li>
                <li><a href="#">Online Fitness Programs</a></li>
                <li><a href="#">Wellness & Lifestyle Guides</a></li>
            </ul>
        </div>

        <!-- Contact & Socials -->
        <div class="footer-section">
            <h3 style="text-transform: uppercase;">Get in Touch</h3>
            <p>Email: <a href="mailto:support@fitlab.com">support@fitlab.com</a></p>
            <p>Follow us:</p>
            <div class="footer-social">
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-facebook"></i></a>
                <a href="#"><i class="fab fa-youtube"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <p style="text-transform: uppercase;">&copy; 2025 FIT LAB. All Rights Reserved. | Designed for the future of online fitness</p>
    </div>
</footer>

<style>
footer {
    background: #000;
    color: #fff;
    padding: 60px 0 20px;
    font-family: 'Poppins', sans-serif;
}

.footer-content {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    max-width: 1200px;
    margin: auto;
    gap: 40px;
    padding: 0 30px;
}

.footer-section {
    flex: 1 1 250px;
    min-width: 220px;
}

.footer-section h3 {
    color: #ff7b00;
    font-size: 1.3rem;
    margin-bottom: 18px;
    position: relative;
    letter-spacing: 0.5px;
}

.footer-section h3::after {
    content: '';
    display: block;
    width: 40px;
    height: 3px;
    background: #ff7b00;
    margin-top: 6px;
    border-radius: 2px;
}

.footer-section p {
    color: #ddd;
    font-size: 0.95rem;
    line-height: 1.6;
    margin-bottom: 15px;
    text-transform: uppercase;
}

.footer-section ul {
    list-style: none;
    padding: 0;
}

.footer-section ul li {
    margin: 10px 0;
}

.footer-section ul li a {
    text-decoration: none;
    color: #ccc;
    font-size: 0.95rem;
    text-transform: uppercase;
    transition: color 0.3s ease, transform 0.3s ease;
}

.footer-section ul li a:hover {
    color: #ff7b00;
    transform: translateX(5px);
}

.footer-social a {
    color: #ccc;
    font-size: 1.3rem;
    margin-right: 12px;
    display: inline-block;
    transition: color 0.3s ease, transform 0.3s ease;
}

.footer-social a:hover {
    color: #ff7b00;
    transform: scale(1.2);
}

.footer-bottom {
    border-top: 1px solid rgba(255, 255, 255, 0.1);
    text-align: center;
    padding-top: 20px;
    margin-top: 40px;
    color: #aaa;
    font-size: 0.9rem;
}

.footer-bottom p {
    margin: 0;
}

/* ✅ Tablet View (medium screens) */
@media (max-width: 992px) {
    .footer-content {
        justify-content: center;
        gap: 30px;
    }

    .footer-section {
        flex: 1 1 45%;
        text-align: center;
    }

    .footer-section h3::after {
        margin: 6px auto 0;
    }
}

/* ✅ Mobile View (small screens) */
@media (max-width: 600px) {
    footer {
        padding: 40px 0 15px;
    }

    .footer-content {
        flex-direction: column;
        align-items: center;
        text-align: center;
        padding: 0 20px;
    }

    .footer-section {
        flex: 1 1 100%;
    }

    .footer-section h3 {
        font-size: 1.2rem;
    }

    .footer-section p, 
    .footer-section ul li a {
        font-size: 0.9rem;
    }

    .footer-social a {
        margin: 8px;
        font-size: 1.4rem;
    }

    .footer-bottom {
        font-size: 0.8rem;
        padding-top: 15px;
    }
}

/* ========== RESPONSIVE FOR SMALL MOBILE (425px and below) ========== */
@media (max-width: 425px) {
    footer {
        padding: 32px 0 12px;
    }

    .footer-content {
        gap: 28px;
        padding: 0 16px;
    }

    .footer-section h3 {
        font-size: 1.1rem;
        margin-bottom: 14px;
    }

    .footer-section h3::after {
        width: 35px;
        height: 2.5px;
        margin-top: 5px;
    }

    .footer-section p,
    .footer-section ul li a {
        font-size: 0.85rem;
        line-height: 1.5;
    }

    .footer-section ul li {
        margin: 8px 0;
    }

    .footer-social a {
        font-size: 1.3rem;
        margin: 6px;
    }

    .footer-bottom {
        font-size: 0.75rem;
        padding-top: 12px;
        margin-top: 32px;
    }

    .footer-bottom p {
        padding: 0 10px;
        line-height: 1.4;
    }
}

/* ========== RESPONSIVE FOR EXTRA SMALL MOBILE (375px and below) ========== */
@media (max-width: 375px) {
    footer {
        padding: 28px 0 10px;
    }

    .footer-content {
        gap: 24px;
        padding: 0 14px;
    }

    .footer-section h3 {
        font-size: 1.05rem;
        margin-bottom: 12px;
    }

    .footer-section h3::after {
        width: 32px;
        height: 2px;
    }

    .footer-section p,
    .footer-section ul li a {
        font-size: 0.82rem;
        line-height: 1.4;
    }

    .footer-section ul li {
        margin: 7px 0;
    }

    .footer-social a {
        font-size: 1.25rem;
        margin: 5px;
    }

    .footer-bottom {
        font-size: 0.72rem;
        padding-top: 10px;
        margin-top: 28px;
    }

    .footer-bottom p {
        padding: 0 8px;
    }
}

/* ========== CRITICAL: RESPONSIVE FOR VERY SMALL MOBILE (320px and below) ========== */
@media (max-width: 320px) {
    footer {
        padding: 24px 0 8px;
    }

    .footer-content {
        gap: 20px;
        padding: 0 12px;
    }

    .footer-section {
        min-width: 100%;
    }

    .footer-section h3 {
        font-size: 1rem;
        margin-bottom: 10px;
    }

    .footer-section h3::after {
        width: 30px;
        height: 2px;
        margin-top: 4px;
    }

    .footer-section p,
    .footer-section ul li a {
        font-size: 0.78rem;
        line-height: 1.4;
        word-wrap: break-word;
        overflow-wrap: break-word;
    }

    .footer-section ul li {
        margin: 6px 0;
    }

    .footer-social a {
        font-size: 1.2rem;
        margin: 4px;
    }

    .footer-bottom {
        font-size: 0.7rem;
        padding-top: 8px;
        margin-top: 24px;
    }

    .footer-bottom p {
        padding: 0 6px;
        line-height: 1.3;
        word-wrap: break-word;
    }
}
</style>
