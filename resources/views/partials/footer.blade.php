<style>
/* Footer Styles */
.site-footer {
    background-color: #1a1a1a; /* Very dark background */
    color: #9ca3af;
    padding: 5rem 2rem 3rem 2rem;
    font-family: 'Inter', ui-sans-serif, system-ui, -apple-system, sans-serif;
    border-top: 1px solid #333;
}

.footer-container {
    max-width: 1200px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 1fr;
    gap: 3rem;
}

@media (min-width: 768px) {
    .footer-container {
        grid-template-columns: 2fr 1.5fr 1.5fr 2fr;
    }
}

.footer-column h4 {
    color: white;
    font-size: 1.125rem;
    font-weight: 700;
    margin-bottom: 1.5rem;
}

.footer-logo {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    text-decoration: none;
    color: white;
    font-weight: 800;
    font-size: 1.5rem;
    letter-spacing: -0.02em;
    margin-bottom: 1.5rem;
}

.footer-logo .logo-icon {
    background-color: #ea580c; /* vibrant orange */
    color: white;
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    font-size: 1.1rem;
}

.footer-desc {
    font-size: 0.95rem;
    line-height: 1.6;
    max-width: 300px;
}

.footer-links {
    list-style: none;
    padding: 0;
    margin: 0;
}

.footer-links li {
    margin-bottom: 1rem;
}

.footer-links a {
    color: #9ca3af;
    text-decoration: none;
    transition: color 0.2s;
    font-size: 0.95rem;
}

.footer-links a:hover {
    color: #ea580c;
}

.status-indicator {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: white;
    font-weight: 500;
    margin-bottom: 1rem;
    font-size: 0.95rem;
}

.status-dot {
    width: 10px;
    height: 10px;
    background-color: #10b981; /* green */
    border-radius: 50%;
}

.footer-bottom {
    max-width: 1200px;
    margin: 3rem auto 0;
    padding-top: 1.5rem;
    border-top: 1px solid #333;
    text-align: center;
    font-size: 0.875rem;
}
</style>

<footer class="site-footer">
    <div class="footer-container">
        <!-- Brand -->
        <div class="footer-column">
            <a href="{{ url('/') }}" class="footer-logo">
                <div class="logo-icon"><i class="fas fa-cube"></i></div>
                Coreaexxpressdelivery
            </a>
            <p class="footer-desc">The modern package tracking platform that keeps you informed every step of the way.</p>
        </div>

        <!-- Quick Links -->
        <div class="footer-column">
            <h4>Quick Links</h4>
            <ul class="footer-links">
                <li><a href="{{ url('/track-now') }}">Track Package</a></li>
                <li><a href="#how-it-works">How It Works</a></li>
                <li><a href="#faq">FAQ</a></li>
            </ul>
        </div>

        <!-- Support -->
        <div class="footer-column">
            <h4>Support</h4>
            <ul class="footer-links">
                <li><a href="#contact">Contact Us</a></li>
                <li><a href="mailto:support@Coreaexxpressdelivery.online">support@Coreaexxpressdelivery.online</a></li>
                <li><a href="tel:+123456789">+123456789</a></li>
            </ul>
        </div>

        <!-- Hours -->
        <div class="footer-column">
            <h4>Hours</h4>
            <div class="status-indicator">
                <div class="status-dot"></div> Online — 24/7 Support
            </div>
            <p class="footer-desc">We're always available to help you with your tracking needs.</p>
        </div>
    </div>
    
    <div class="footer-bottom">
        &copy; {{ date('Y') }} Coreaexxpressdelivery. All rights reserved.
    </div>
</footer>

<!-- Additional Scripts can go here -->
@stack('scripts')
</body>
</html>