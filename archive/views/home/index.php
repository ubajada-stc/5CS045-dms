<?php
$title = 'Welcome - DMS';
ob_start();
?>

<div class="home-hero">
    <div class="hero-content">
        <h1>Delivery Management System</h1>
        <p class="hero-subtitle">Efficient delivery tracking and management made simple</p>

        <div class="hero-actions">
            <a href="/login" class="btn btn-primary btn-large">Login</a>
            <a href="/register" class="btn btn-secondary btn-large">Register</a>
        </div>
    </div>
</div>

<div class="features-section">
    <h2 class="section-title">Features</h2>

    <div class="features-grid">
        <div class="feature-card">
            <div class="feature-icon">📦</div>
            <h3>Order Management</h3>
            <p>Create and track delivery orders with ease. Monitor your packages from pickup to delivery.</p>
        </div>

        <div class="feature-card">
            <div class="feature-icon">🚚</div>
            <h3>Real-time Tracking</h3>
            <p>Keep track of your deliveries in real-time with our advanced tracking system.</p>
        </div>

        <div class="feature-card">
            <div class="feature-icon">📍</div>
            <h3>Address Management</h3>
            <p>Save and manage multiple delivery addresses for quick order creation.</p>
        </div>

        <div class="feature-card">
            <div class="feature-icon">⚡</div>
            <h3>Fast Delivery</h3>
            <p>Efficient routing and driver management ensures quick delivery times.</p>
        </div>

        <div class="feature-card">
            <div class="feature-icon">🔔</div>
            <h3>Notifications</h3>
            <p>Stay updated with instant notifications about your delivery status.</p>
        </div>

        <div class="feature-card">
            <div class="feature-icon">📊</div>
            <h3>Analytics</h3>
            <p>Track your delivery history and performance with detailed reports.</p>
        </div>
    </div>
</div>

<div class="cta-section">
    <div class="cta-content">
        <h2>Ready to get started?</h2>
        <p>Join our delivery management system today</p>
        <a href="/register" class="btn btn-success btn-large">Create Account</a>
    </div>
</div>

<style>
.home-hero {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 4rem 2rem;
    border-radius: 12px;
    margin-bottom: 3rem;
    text-align: center;
}

.hero-content h1 {
    font-size: 3rem;
    margin: 0 0 1rem 0;
    font-weight: bold;
}

.hero-subtitle {
    font-size: 1.25rem;
    margin-bottom: 2rem;
    opacity: 0.95;
}

.hero-actions {
    display: flex;
    gap: 1rem;
    justify-content: center;
    flex-wrap: wrap;
}

.btn-large {
    padding: 1rem 2rem;
    font-size: 1.1rem;
}

.features-section {
    margin-bottom: 3rem;
}

.section-title {
    text-align: center;
    font-size: 2rem;
    color: #2c3e50;
    margin-bottom: 2rem;
}

.features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2rem;
    margin-bottom: 2rem;
}

.feature-card {
    background: white;
    padding: 2rem;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    text-align: center;
    transition: transform 0.3s, box-shadow 0.3s;
}

.feature-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

.feature-icon {
    font-size: 3rem;
    margin-bottom: 1rem;
}

.feature-card h3 {
    color: #2c3e50;
    margin-bottom: 0.75rem;
    font-size: 1.25rem;
}

.feature-card p {
    color: #6c757d;
    line-height: 1.6;
    margin: 0;
}

.cta-section {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    color: white;
    padding: 3rem 2rem;
    border-radius: 12px;
    text-align: center;
}

.cta-content h2 {
    font-size: 2rem;
    margin: 0 0 0.5rem 0;
}

.cta-content p {
    font-size: 1.1rem;
    margin-bottom: 1.5rem;
    opacity: 0.95;
}

@media (max-width: 768px) {
    .hero-content h1 {
        font-size: 2rem;
    }

    .hero-subtitle {
        font-size: 1rem;
    }

    .features-grid {
        grid-template-columns: 1fr;
    }

    .section-title {
        font-size: 1.5rem;
    }

    .cta-content h2 {
        font-size: 1.5rem;
    }
}
</style>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/main.php';
?>