@include('partials.header')

<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');

/* Custom CSS for Homepage */
:root {
    --text-dark: #121826;
    --text-muted: #6b7280;
    --bg-dark: #1f2937;
    --bg-darker: #111827;
    --primary-orange: #ea580c;
    --primary-orange-hover: #c2410c;
    --bg-light: #f9fafb;
    --card-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
}

body {
    margin: 0;
    font-family: 'Inter', ui-sans-serif, system-ui, -apple-system, sans-serif;
    background-color: var(--bg-light);
    color: var(--text-dark);
}

/* Hero Section */
.hero-section {
    background-color: #1a202c; /* Very dark navy */
    color: white;
    padding: 6rem 2rem 10rem 2rem;
    position: relative;
    overflow: hidden;
}

.hero-container {
    max-width: 1200px;
    margin: 0 auto;
    display: flex;
    flex-direction: column;
    gap: 4rem;
}

@media (min-width: 992px) {
    .hero-container {
        flex-direction: row;
        align-items: center;
    }
}

.hero-content {
    flex: 1;
}

.hero-image-wrapper {
    flex: 1;
    position: relative;
}

.hero-image-wrapper img {
    width: 100%;
    border-radius: 20px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.3);
    object-fit: cover;
    max-height: 500px;
}

.badge-pill {
    display: inline-flex;
    align-items: center;
    background-color: rgba(234, 88, 12, 0.15);
    color: var(--primary-orange);
    padding: 0.5rem 1rem;
    border-radius: 9999px;
    font-weight: 600;
    font-size: 0.875rem;
    margin-bottom: 2rem;
    border: 1px solid rgba(234, 88, 12, 0.3);
}

.badge-pill-light {
    display: inline-flex;
    align-items: center;
    background-color: #fff3e0;
    color: var(--primary-orange);
    padding: 0.4rem 1.2rem;
    border-radius: 9999px;
    font-weight: 600;
    font-size: 0.875rem;
    margin-bottom: 1.5rem;
}

.hero-title {
    font-size: 3.5rem;
    line-height: 1.1;
    font-weight: 800;
    margin-bottom: 1.5rem;
    letter-spacing: -0.02em;
}

@media (min-width: 768px) {
    .hero-title {
        font-size: 4.5rem;
    }
}

.text-orange {
    color: var(--primary-orange);
}

.hero-desc {
    font-size: 1.125rem;
    color: #9ca3af;
    margin-bottom: 2.5rem;
    max-width: 500px;
    line-height: 1.6;
}

.tracking-form {
    display: flex;
    max-width: 500px;
    margin-bottom: 1.5rem;
    background: white;
    border-radius: 8px;
    padding: 0.5rem;
}

.tracking-input {
    flex: 1;
    border: none;
    padding: 1rem 1.5rem;
    font-size: 1rem;
    outline: none;
    border-radius: 8px 0 0 8px;
    color: var(--text-dark);
}

.tracking-btn {
    background-color: var(--primary-orange);
    color: white;
    border: none;
    padding: 1rem 2rem;
    font-size: 1rem;
    font-weight: 600;
    border-radius: 6px;
    cursor: pointer;
    transition: background-color 0.2s, transform 0.2s;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.tracking-btn:hover {
    background-color: var(--primary-orange-hover);
    transform: translateY(-2px);
}

.features-checks {
    display: flex;
    gap: 1rem;
    color: #9ca3af;
    font-size: 0.875rem;
    align-items: center;
    flex-wrap: wrap;
}

.features-checks i {
    color: var(--primary-orange);
    margin-right: 0.5rem;
}

/* Stats Section */
.stats-section {
    max-width: 1200px;
    margin: 0 auto;
    position: relative;
    z-index: 10;
    margin-top: -60px;
    padding: 0 2rem;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 1.5rem;
}

@media (min-width: 768px) {
    .stats-grid {
        grid-template-columns: repeat(4, 1fr);
    }
    .stats-section {
        margin-top: -50px;
    }
}

.stat-card {
    background: white;
    padding: 2rem;
    border-radius: 16px;
    text-align: center;
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    transition: transform 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-5px);
}

.stat-number {
    font-size: 2.5rem;
    font-weight: 800;
    color: var(--primary-orange);
    margin-bottom: 0.5rem;
}

.stat-label {
    font-size: 0.875rem;
    color: var(--text-dark);
    font-weight: 600;
}

/* Process Section */
.process-section {
    padding: 8rem 2rem 4rem 2rem;
    max-width: 1200px;
    margin: 0 auto;
    text-align: center;
}

.section-title {
    font-size: 2.5rem;
    font-weight: 800;
    margin-bottom: 1.5rem;
    color: var(--text-dark);
    letter-spacing: -0.02em;
}

.section-desc {
    color: var(--text-muted);
    font-size: 1.125rem;
    max-width: 600px;
    margin: 0 auto 5rem auto;
    line-height: 1.6;
}

.step-row {
    display: flex;
    flex-direction: column;
    gap: 3rem;
    margin-bottom: 6rem;
    align-items: center;
    text-align: left;
}

@media (min-width: 992px) {
    .step-row {
        flex-direction: row;
        gap: 6rem;
    }
    .step-row.reverse {
        flex-direction: row-reverse;
    }
}

.step-content {
    flex: 1;
}

.step-image {
    flex: 1;
    position: relative;
}

.step-image img {
    width: 100%;
    border-radius: 20px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    object-fit: cover;
    max-height: 400px;
}

.step-number {
    font-size: 5rem;
    font-weight: 800;
    color: #fce7db;
    line-height: 1;
    margin-bottom: 1rem;
}

.step-title {
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 1rem;
    color: var(--text-dark);
}

.step-desc {
    font-size: 1.125rem;
    color: var(--text-muted);
    line-height: 1.6;
}

/* Features Grid Section */
.trust-section {
    background-color: #f3f4f6;
    padding: 6rem 2rem;
}

.trust-container {
    max-width: 1200px;
    margin: 0 auto;
    text-align: center;
}

.features-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 1.5rem;
    margin-top: 4rem;
}

@media (min-width: 768px) {
    .features-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (min-width: 992px) {
    .features-grid {
        grid-template-columns: repeat(3, 1fr);
    }
}

.feature-card {
    background: white;
    padding: 2.5rem 2rem;
    border-radius: 16px;
    text-align: left;
    box-shadow: 0 4px 6px rgba(0,0,0,0.02);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border: 1px solid rgba(0,0,0,0.02);
}

.feature-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.08);
}

.feature-icon {
    width: 48px;
    height: 48px;
    background-color: #fff3e0;
    color: var(--primary-orange);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    margin-bottom: 1.5rem;
}

.feature-title {
    font-size: 1.25rem;
    font-weight: 700;
    margin-bottom: 0.75rem;
    color: var(--text-dark);
}

.feature-desc {
    color: var(--text-muted);
    line-height: 1.6;
    font-size: 0.95rem;
}

/* Banner Section */
.banner-section {
    background: url('wp-content/uploads/2022/04/services-dedicated.jpg') center/cover;
    position: relative;
    padding: 6rem 2rem;
    text-align: center;
    color: white;
}

.banner-overlay {
    position: absolute;
    inset: 0;
    background: rgba(0,0,0,0.65);
}

.banner-content {
    position: relative;
    z-index: 10;
    max-width: 800px;
    margin: 0 auto;
}

.banner-title {
    font-size: 3rem;
    font-weight: 800;
    margin-bottom: 1rem;
}

.banner-checks {
    display: flex;
    justify-content: center;
    gap: 2rem;
    flex-wrap: wrap;
    margin: 2rem 0;
}

.banner-checks span {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

/* Testimonials Section */
.testimonials-section {
    padding: 6rem 2rem;
    background-color: var(--bg-light);
    text-align: center;
}

.testimonials-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 1.5rem;
    max-width: 1200px;
    margin: 4rem auto 0;
}

@media (min-width: 768px) {
    .testimonials-grid {
        grid-template-columns: repeat(3, 1fr);
    }
}

.testimonial-card {
    background: white;
    padding: 2.5rem 2rem;
    border-radius: 16px;
    text-align: left;
    box-shadow: 0 4px 6px rgba(0,0,0,0.02);
}

.testimonial-stars {
    color: var(--primary-orange);
    margin-bottom: 1rem;
}

.testimonial-text {
    font-size: 1rem;
    color: var(--text-dark);
    font-style: italic;
    margin-bottom: 2rem;
    line-height: 1.6;
}

.testimonial-user {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.user-avatar {
    width: 48px;
    height: 48px;
    background-color: #fff3e0;
    color: var(--primary-orange);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
}

.user-info h5 {
    margin: 0 0 0.25rem 0;
    font-size: 1rem;
    font-weight: 700;
}

.user-info p {
    margin: 0;
    font-size: 0.875rem;
    color: var(--text-muted);
}

/* Contact Section */
.contact-section {
    padding: 6rem 2rem;
    background-color: #e5e7eb;
}

.contact-container {
    max-width: 1200px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 1fr;
    gap: 4rem;
}

@media (min-width: 992px) {
    .contact-container {
        grid-template-columns: 1fr 1fr;
    }
}

.contact-info {
    margin-top: 3rem;
}

.contact-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 1.5rem;
}

.contact-icon {
    width: 48px;
    height: 48px;
    background-color: #fce7db;
    color: var(--primary-orange);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
}

.contact-form-card {
    background: white;
    padding: 2.5rem;
    border-radius: 16px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.05);
}

.form-group {
    margin-bottom: 1.5rem;
}

.form-group label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 500;
    color: var(--text-dark);
}

.form-control {
    width: 100%;
    padding: 0.75rem 1rem;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    font-family: inherit;
    font-size: 1rem;
    background-color: #f9fafb;
    box-sizing: border-box;
}

.form-control:focus {
    outline: none;
    border-color: var(--primary-orange);
}

.submit-btn {
    width: 100%;
    background-color: var(--primary-orange);
    color: white;
    padding: 1rem;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    font-size: 1rem;
    cursor: pointer;
}

/* FAQ Section */
.faq-section {
    padding: 6rem 2rem;
    background-color: var(--bg-light);
    text-align: center;
}

.faq-container {
    max-width: 800px;
    margin: 4rem auto 0;
    text-align: left;
}

.faq-item {
    background: white;
    margin-bottom: 1rem;
    border-radius: 12px;
    border: 1px solid #e5e7eb;
}

.faq-question {
    padding: 1.5rem;
    font-weight: 600;
    color: var(--text-dark);
    display: flex;
    justify-content: space-between;
    align-items: center;
    cursor: pointer;
}

/* Ready CTA Section */
.ready-cta {
    background-color: #1a202c;
    text-align: center;
    padding: 6rem 2rem;
    color: white;
}

/* ── Responsive: small tablets (≤ 768px) ── */
@media (max-width: 768px) {
    .hero-section {
        padding: 4rem 1.25rem 7rem 1.25rem;
    }
    .hero-title {
        font-size: 2.75rem;
    }
    .section-title {
        font-size: 2rem;
    }
    .banner-title {
        font-size: 2.25rem;
    }
    .process-section {
        padding: 5rem 1.25rem 2rem;
    }
    .trust-section {
        padding: 4rem 1.25rem;
    }
    .testimonials-section {
        padding: 4rem 1.25rem;
    }
    .contact-section {
        padding: 4rem 1.25rem;
    }
    .faq-section {
        padding: 4rem 1.25rem;
    }
    .ready-cta {
        padding: 4rem 1.25rem;
    }
    .banner-section {
        padding: 4rem 1.25rem;
    }
    .stats-section {
        margin-top: -40px;
        padding: 0 1.25rem;
    }
    .step-row {
        gap: 2rem;
        margin-bottom: 4rem;
    }
    .step-number {
        font-size: 4rem;
    }
    .step-title {
        font-size: 1.6rem;
    }
    .banner-checks {
        gap: 1rem;
    }
}

/* ── Responsive: mobile (≤ 576px) ── */
@media (max-width: 576px) {
    .hero-section {
        padding: 3.5rem 1rem 6rem 1rem;
    }
    .hero-title {
        font-size: 2.1rem;
        letter-spacing: -0.01em;
    }
    .hero-desc {
        font-size: 1rem;
    }
    /* Stack tracking form vertically on small screens */
    .tracking-form {
        flex-direction: column;
        padding: 0.5rem;
        gap: 0.5rem;
        border-radius: 12px;
    }
    .tracking-input {
        border-radius: 6px;
        padding: 0.875rem 1rem;
        width: 100%;
        box-sizing: border-box;
    }
    .tracking-btn {
        border-radius: 6px;
        justify-content: center;
        padding: 0.875rem 1rem;
        width: 100%;
        box-sizing: border-box;
    }
    .features-checks {
        flex-direction: column;
        gap: 0.6rem;
    }
    /* Stats */
    .stats-section {
        margin-top: -20px;
        padding: 0 1rem;
    }
    .stats-grid {
        gap: 0.75rem;
    }
    .stat-card {
        padding: 1.25rem 1rem;
    }
    .stat-number {
        font-size: 1.75rem;
    }
    /* Sections */
    .section-title {
        font-size: 1.65rem;
    }
    .section-desc {
        font-size: 1rem;
    }
    /* Process steps */
    .process-section {
        padding: 4rem 1rem 1rem;
    }
    .step-number {
        font-size: 3rem;
    }
    .step-title {
        font-size: 1.4rem;
    }
    .step-desc {
        font-size: 1rem;
    }
    .step-row {
        gap: 1.5rem;
        margin-bottom: 3rem;
    }
    /* Feature cards */
    .trust-section {
        padding: 3.5rem 1rem;
    }
    .features-grid {
        margin-top: 2.5rem;
        gap: 1rem;
    }
    .feature-card {
        padding: 1.75rem 1.25rem;
    }
    /* Banner */
    .banner-section {
        padding: 3.5rem 1rem;
    }
    .banner-title {
        font-size: 1.75rem;
    }
    .banner-checks {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.6rem;
        padding: 0 0.5rem;
        text-align: left;
    }
    /* Testimonials */
    .testimonials-section {
        padding: 3.5rem 1rem;
    }
    .testimonial-card {
        padding: 1.75rem 1.25rem;
    }
    /* Contact */
    .contact-section {
        padding: 3.5rem 1rem;
    }
    .contact-container {
        gap: 2.5rem;
    }
    .contact-form-card {
        padding: 1.5rem 1.25rem;
    }
    /* FAQ */
    .faq-section {
        padding: 3.5rem 1rem;
    }
    .faq-container {
        margin-top: 2rem;
    }
    .faq-question {
        padding: 1.25rem 1rem;
        font-size: 0.9rem;
    }
    /* Ready CTA */
    .ready-cta {
        padding: 3.5rem 1rem;
    }
    .ready-cta .section-title {
        font-size: 1.65rem;
    }
}

/* ── Responsive: very small phones (≤ 380px) ── */
@media (max-width: 380px) {
    .hero-title {
        font-size: 1.85rem;
    }
    .stat-number {
        font-size: 1.5rem;
    }
    .section-title {
        font-size: 1.5rem;
    }
    .banner-title {
        font-size: 1.5rem;
    }
    .badge-pill-light,
    .badge-pill {
        font-size: 0.8rem;
        padding: 0.35rem 0.9rem;
    }
}

</style>

<!-- Hero Section -->
<div class="hero-section">
    <div class="hero-container">
        <div class="hero-content">
            <div class="badge-pill">
                <i class="fas fa-box" style="margin-right: 8px;"></i> Real-Time Package Tracking
            </div>
            <h1 class="hero-title">Know Where Your <br><span class="text-orange">Package</span> Is, <br>Every Step.</h1>
            <p class="hero-desc">Enter your tracking code and instantly see live GPS location, delivery timeline, and package details — no account needed.</p>
            
            <form action="{{ url('/track-now') }}" method="GET">
                <div class="tracking-form">
                    <span style="padding-left: 1rem; display: flex; align-items: center; color: #9ca3af;">
                        <i class="fas fa-search"></i>
                    </span>
                    <input type="text" name="tracking_code" placeholder="Enter tracking code (e.g. TRK-AB12CD)" class="tracking-input" required>
                    <button type="submit" class="tracking-btn">
                        Track <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </form>
            
            <div class="features-checks">
                <span><i class="far fa-check-circle" style="color:#fb923c;"></i> No signup required</span>
                <span><i class="far fa-check-circle" style="color:#fb923c;"></i> 100% free</span>
            </div>
        </div>
        <div class="hero-image-wrapper">
            <img src="{{ asset('assets/images/bg.jpg') }}" alt="Delivery Person Handing Package">
        </div>
    </div>
</div>

<!-- Stats Section -->
<div class="stats-section">
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-number">50K+</div>
            <div class="stat-label">Packages Tracked</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">99.9%</div>
            <div class="stat-label">Uptime</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">2s</div>
            <div class="stat-label">Avg. Update Speed</div>
        </div>
        <div class="stat-card">
            <div class="stat-number" style="display:flex; justify-content:center; align-items:center;">
                4.9<i class="fas fa-star" style="font-size: 1.5rem; margin-left: 4px;"></i>
            </div>
            <div class="stat-label">Customer Rating</div>
        </div>
    </div>
</div>

<!-- Process Section -->
<div id="how-it-works" class="process-section">
    <div class="badge-pill-light">Simple Process</div>
    <h2 class="section-title">Track in 3 Easy Steps</h2>
    <p class="section-desc">No downloads, no signups. Just enter your code and see exactly where your package is.</p>

    <!-- Step 1 -->
    <div class="step-row">
        <div class="step-content">
            <div class="step-number">01</div>
            <h3 class="step-title">Get Your Code</h3>
            <p class="step-desc">Your sender or dispatcher shares a unique tracking code with you via SMS, email, or WhatsApp.</p>
        </div>
        <div class="step-image">
            <img src="{{ asset('assets/images/landing-warehouse-CqQTiqW7.jpg') }}" alt="Warehouse Processing">
        </div>
    </div>

    <!-- Step 2 -->
    <div class="step-row reverse">
        <div class="step-content">
            <div class="step-number">02</div>
            <h3 class="step-title">Enter the Code</h3>
            <p class="step-desc">Paste the tracking code in the search box on this page — no account needed.</p>
        </div>
        <div class="step-image">
            <img src="{{ asset('assets/images/landing-tracking-D1fcp2A6.jpg') }}" alt="Tracking App on Phone" style="object-fit: contain; max-height: 500px;">
        </div>
    </div>

    <!-- Step 3 -->
    <div class="step-row">
        <div class="step-content">
            <div class="step-number">03</div>
            <h3 class="step-title">Track Live</h3>
            <p class="step-desc">View real-time GPS location, delivery timeline, and package details instantly.</p>
        </div>
        <div class="step-image">
            <img src="{{ asset('wp-content/uploads/2022/04/men-with-prokes2.jpg') }}" alt="Track Live Delivery">
        </div>
    </div>
</div>

<!-- Features Section -->
<div class="trust-section">
    <div class="trust-container">
        <div class="badge-pill-light">Why Coreaexxpressdelivery</div>
        <h2 class="section-title">Tracking You Can Trust</h2>
        <p class="section-desc">Built for International logistics — fast, reliable, and transparent.</p>

        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-map-marker-alt" style="color:var(--primary-orange);"></i></div>
                <h4 class="feature-title">Real-Time GPS</h4>
                <p class="feature-desc">Watch your package move on a live map as it heads your way.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon"><i class="far fa-clock" style="color:var(--primary-orange);"></i></div>
                <h4 class="feature-title">Delivery Timeline</h4>
                <p class="feature-desc">Every step from pickup to your door — clearly laid out.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon"><i class="far fa-bell" style="color:var(--primary-orange);"></i></div>
                <h4 class="feature-title">Instant Alerts</h4>
                <p class="feature-desc">Get notified the moment your package status changes.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-shield-alt" style="color:var(--primary-orange);"></i></div>
                <h4 class="feature-title">Secure & Private</h4>
                <p class="feature-desc">Your location and delivery data is encrypted and kept safe.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon"><i class="far fa-eye" style="color:var(--primary-orange);"></i></div>
                <h4 class="feature-title">Full Transparency</h4>
                <p class="feature-desc">No hidden delays or excuses, just honest and live updates.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-truck" style="color:var(--primary-orange);"></i></div>
                <h4 class="feature-title">Multi-Carrier Support</h4>
                <p class="feature-desc">We track across a variety of shipping carriers seamlessly.</p>
            </div>
        </div>
    </div>
</div>

<!-- Banner Section -->
<div class="banner-section">
    <div class="banner-overlay"></div>
    <div class="banner-content">
        <h2 class="banner-title">From Pickup to Your Doorstep</h2>
        <p style="font-size: 1.125rem; color: #d1d5db; max-width: 600px; margin: 0 auto;">Coreaexxpressdelivery keeps you informed at every stage — know when your package is picked up, in transit, out for delivery, and when it arrives.</p>
        <div class="banner-checks">
            <span><i class="far fa-check-circle"></i> Live GPS on a map</span>
            <span><i class="far fa-check-circle"></i> Complete delivery timeline</span>
            <span><i class="far fa-check-circle"></i> Package details & weight</span>
            <span><i class="far fa-check-circle"></i> Shareable tracking links</span>
        </div>
        <a href="{{ url('/track-now') }}" class="tracking-btn" style="display: inline-flex; margin-top: 1rem;">Track Your Package <i class="fas fa-arrow-right"></i></a>
    </div>
</div>

<!-- Testimonials Section -->
<div class="testimonials-section">
    <div class="badge-pill-light">Testimonials</div>
    <h2 class="section-title">What Our Users Say</h2>
    <p class="section-desc">See what our customers have to say about Coreaexxpressdelivery.</p>

    <div class="testimonials-grid">
        <div class="testimonial-card">
            <div class="testimonial-stars">
                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
            </div>
            <p class="testimonial-text">"I could see exactly when my package was arriving. No more guessing or calling the dispatch rider!"</p>
            <div class="testimonial-user">
                <div class="user-avatar">AO</div>
                <div class="user-info">
                    <h5>Hershey Hal Scott</h5>
                    <p>Florida, USA</p>
                </div>
            </div>
        </div>
        
        <div class="testimonial-card">
            <div class="testimonial-stars">
                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
            </div>
            <p class="testimonial-text">"The live GPS tracking is amazing. I watched my laptop move from the warehouse straight to my door."</p>
            <div class="testimonial-user">
                <div class="user-avatar">CN</div>
                <div class="user-info">
                    <h5>Palme Krisi</h5>
                    <p>Manchester, UK</p>
                </div>
            </div>
        </div>
        
        <div class="testimonial-card">
            <div class="testimonial-stars">
                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
            </div>
            <p class="testimonial-text">"Finally, a tracking service that actually works perfectly. The timeline updates are very accurate."</p>
            <div class="testimonial-user">
                <div class="user-avatar">FB</div>
                <div class="user-info">
                    <h5>Racheal Brown</h5>
                    <p>Ottawa, Canada</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Contact Section -->
<div id="contact" class="contact-section">
    <div class="contact-container">
        <div>
            <div class="badge-pill-light" style="background-color: white;">Contact Us</div>
            <h2 class="section-title">Get in Touch</h2>
            <p class="section-desc" style="margin-bottom: 0; color: #4b5563;">Have questions or need help? Our support team is available 24/7 to assist you.</p>
            
            <div class="contact-info">
                <div class="contact-item">
                    <div class="contact-icon"><i class="fas fa-phone-alt"></i></div>
                    <div>
                        <h5 style="margin: 0 0 0.25rem 0; font-size: 1rem;">Phone</h5>
                        <p style="margin: 0; color: var(--text-muted);">+123456789</p>
                    </div>
                </div>
                <div class="contact-item">
                    <div class="contact-icon"><i class="far fa-envelope"></i></div>
                    <div>
                        <h5 style="margin: 0 0 0.25rem 0; font-size: 1rem;">Email</h5>
                        <p style="margin: 0; color: var(--text-muted);">support@Coreaexxpressdelivery.online</p>
                    </div>
                </div>
                <div class="contact-item">
                    <div class="contact-icon"><i class="far fa-clock"></i></div>
                    <div>
                        <h5 style="margin: 0 0 0.25rem 0; font-size: 1rem;">Support Hours</h5>
                        <p style="margin: 0; color: var(--text-muted);">24/7 — We're always here for you</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div>
            <div class="contact-form-card">
                <form>
                    <div class="form-group">
                        <label>Your Name</label>
                        <input type="text" class="form-control" placeholder="John Doe">
                    </div>
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" class="form-control" placeholder="john@example.com">
                    </div>
                    <div class="form-group">
                        <label>Message</label>
                        <textarea class="form-control" rows="4" placeholder="How can we help you?"></textarea>
                    </div>
                    <button type="button" class="submit-btn">Send Message <i class="fas fa-paper-plane" style="margin-left: 8px;"></i></button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- FAQ Section -->
<div id="faq" class="faq-section">
    <div class="badge-pill-light">FAQ</div>
    <h2 class="section-title">Frequently Asked Questions</h2>
    
    <div class="faq-container">
        <div class="faq-item">
            <div class="faq-question">
                Do I need to create an account to track?
                <i class="fas fa-chevron-down"></i>
            </div>
        </div>
        <div class="faq-item">
            <div class="faq-question">
                How do I get my tracking code?
                <i class="fas fa-chevron-down"></i>
            </div>
        </div>
        <div class="faq-item">
            <div class="faq-question">
                How often is the location updated?
                <i class="fas fa-chevron-down"></i>
            </div>
        </div>
        <div class="faq-item">
            <div class="faq-question">
                Is my tracking information private?
                <i class="fas fa-chevron-down"></i>
            </div>
        </div>
        <div class="faq-item">
            <div class="faq-question">
                What if my tracking code doesn't work?
                <i class="fas fa-chevron-down"></i>
            </div>
        </div>
    </div>
</div>

<!-- Ready CTA Section -->
<div class="ready-cta">
    <h2 class="section-title" style="color: white; margin-bottom: 0.5rem;">Ready to Track Your Package?</h2>
    <p style="color: #9ca3af; margin-bottom: 2.5rem; font-size: 1.125rem;">Enter your tracking code now and get instant updates on your delivery.</p>
    
    <form action="{{ url('/track-now') }}" method="GET" style="display:flex; justify-content:center;">
        <div class="tracking-form" style="margin: 0; width: 100%; max-width: 500px;">
            <span style="padding-left: 1rem; display: flex; align-items: center; color: #9ca3af;">
                <i class="fas fa-search"></i>
            </span>
            <input type="text" name="tracking_code" placeholder="Enter tracking code" class="tracking-input" required>
            <button type="submit" class="tracking-btn">
                Track <i class="fas fa-arrow-right"></i>
            </button>
        </div>
    </form>
</div>

@include('partials.footer')