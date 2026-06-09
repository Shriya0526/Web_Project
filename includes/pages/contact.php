<?php include($_SERVER['DOCUMENT_ROOT'] . '/includes/header.php'); ?>

<style>
:root {
    --hh-green: #10d876;
    --hh-green-dim: #0bb85b;
    --hh-green-dark: #089647;
    --hh-bg: #0a0a0a;
    --hh-surface: #141416;
    --hh-card: #16191d;
}

body {
    background: var(--hh-bg);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: #f0f0f0;
    overflow-x: hidden;
    position: relative;
}

/* ============================================
   ANIMATED BACKGROUND
============================================ */
.bg-particles {
    position: fixed;
    width: 100%;
    height: 100%;
    top: 0;
    left: 0;
    z-index: -1;
    overflow: hidden;
}

.particle {
    position: absolute;
    width: 3px;
    height: 3px;
    background: var(--hh-green);
    border-radius: 50%;
    opacity: 0;
    animation: particleFloat 12s linear infinite;
    box-shadow: 0 0 8px var(--hh-green);
}

@keyframes particleFloat {
    0% { transform: translate(0, 100vh) scale(0); opacity: 0; }
    10% { opacity: 0.6; }
    90% { opacity: 0.6; }
    100% { transform: translate(calc(100vw * var(--tx)), -100vh) scale(1); opacity: 0; }
}

.gradient-orb {
    position: absolute;
    border-radius: 50%;
    filter: blur(120px);
    opacity: 0.25;
    animation: orbPulse 12s ease-in-out infinite;
}

.orb-1 {
    width: 600px;
    height: 600px;
    background: radial-gradient(circle, rgba(16, 216, 118, 0.4), transparent);
    top: 15%;
    left: -10%;
}

.orb-2 {
    width: 700px;
    height: 700px;
    background: radial-gradient(circle, rgba(16, 216, 118, 0.3), transparent);
    bottom: 10%;
    right: -10%;
    animation-delay: 4s;
}

@keyframes orbPulse {
    0%, 100% { transform: scale(1); opacity: 0.25; }
    50% { transform: scale(1.3); opacity: 0.4; }
}

/* ============================================
   CONTACT SECTION
============================================ */
.contact-section {
    max-width: 750px;
    margin: 3rem auto 5rem auto;
    padding: 3rem 2.5rem;
    background: linear-gradient(145deg, var(--hh-card), #1f242a);
    border-radius: 20px;
    box-shadow: 0 20px 60px rgba(16, 216, 118, 0.2), 0 0 40px rgba(16, 216, 118, 0.1);
    border: 1px solid rgba(16, 216, 118, 0.2);
    position: relative;
    overflow: hidden;
    animation: slideInUp 0.8s ease-out;
}

.contact-section::before {
    content: '';
    position: absolute;
    top: -2px;
    left: -2px;
    right: -2px;
    bottom: -2px;
    background: linear-gradient(45deg, transparent, var(--hh-green), transparent);
    border-radius: 20px;
    opacity: 0;
    transition: opacity 0.5s ease;
    z-index: -1;
    animation: borderRotate 6s linear infinite;
}

.contact-section:hover::before {
    opacity: 0.2;
}

@keyframes borderRotate {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

@keyframes slideInUp {
    from { opacity: 0; transform: translateY(50px); }
    to { opacity: 1; transform: translateY(0); }
}

.contact-section h1 {
    color: var(--hh-green);
    font-weight: 900;
    font-size: 3.2rem;
    text-align: center;
    margin-bottom: 1rem;
    text-shadow: 0 0 20px rgba(16, 216, 118, 0.6);
    animation: titlePulse 3s ease-in-out infinite;
    position: relative;
    display: inline-block;
    width: 100%;
}

@keyframes titlePulse {
    0%, 100% { text-shadow: 0 0 15px rgba(16, 216, 118, 0.5); }
    50% { text-shadow: 0 0 30px rgba(16, 216, 118, 0.9); }
}

.contact-section h1::after {
    content: '';
    position: absolute;
    bottom: -10px;
    left: 50%;
    transform: translateX(-50%);
    width: 80px;
    height: 4px;
    background: linear-gradient(90deg, transparent, var(--hh-green), transparent);
    border-radius: 2px;
    animation: lineGlow 2s ease-in-out infinite;
}

@keyframes lineGlow {
    0%, 100% { box-shadow: 0 0 5px var(--hh-green); }
    50% { box-shadow: 0 0 20px var(--hh-green); }
}

.contact-section p.intro {
    text-align: center;
    margin-bottom: 2.5rem;
    margin-top: 2rem;
    font-size: 1.15rem;
    color: #b0b8bb;
    line-height: 1.6;
    animation: fadeIn 1s ease-out 0.3s backwards;
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

/* ============================================
   FORM STYLING
============================================ */
form.contact-form {
    display: flex;
    flex-direction: column;
    gap: 1.8rem;
}

.form-group {
    position: relative;
    animation: slideInRight 0.6s ease-out backwards;
}

.form-group:nth-child(1) { animation-delay: 0.1s; }
.form-group:nth-child(2) { animation-delay: 0.2s; }
.form-group:nth-child(3) { animation-delay: 0.3s; }
.form-group:nth-child(4) { animation-delay: 0.4s; }

@keyframes slideInRight {
    from { opacity: 0; transform: translateX(-30px); }
    to { opacity: 1; transform: translateX(0); }
}

form.contact-form label {
    font-weight: 700;
    font-size: 1rem;
    color: var(--hh-green);
    margin-bottom: 0.6rem;
    display: block;
    transition: all 0.3s ease;
}

form.contact-form input,
form.contact-form textarea {
    width: 100%;
    padding: 14px 18px;
    border-radius: 12px;
    border: 2px solid rgba(16, 216, 118, 0.2);
    background-color: rgba(43, 47, 53, 0.8);
    color: #eee;
    font-size: 1rem;
    transition: all 0.3s ease;
    backdrop-filter: blur(10px);
}

form.contact-form input:focus,
form.contact-form textarea:focus {
    background-color: rgba(16, 216, 118, 0.05);
    border-color: var(--hh-green);
    outline: none;
    box-shadow: 0 0 20px rgba(16, 216, 118, 0.3);
    transform: translateY(-2px);
}

form.contact-form input:focus + label,
form.contact-form textarea:focus + label {
    color: var(--hh-green);
    transform: translateY(-2px);
}

form.contact-form textarea {
    resize: vertical;
    min-height: 140px;
    font-family: inherit;
}

/* Submit Button */
.submit-btn-wrapper {
    text-align: center;
    margin-top: 1rem;
    animation: fadeInUp 0.8s ease-out 0.5s backwards;
}

@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

form.contact-form button {
    background: linear-gradient(135deg, var(--hh-green), var(--hh-green-dim));
    color: #0c0f13;
    font-weight: 800;
    font-size: 1.3rem;
    padding: 14px 50px;
    border-radius: 50px;
    border: none;
    cursor: pointer;
    transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
    box-shadow: 0 10px 30px rgba(16, 216, 118, 0.3);
    position: relative;
    overflow: hidden;
}

form.contact-form button::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    transition: left 0.6s ease;
}

form.contact-form button:hover::before {
    left: 100%;
}

form.contact-form button:hover {
    background: linear-gradient(135deg, var(--hh-green-dim), var(--hh-green-dark));
    transform: translateY(-5px);
    box-shadow: 0 15px 40px rgba(16, 216, 118, 0.5);
}

form.contact-form button:active {
    transform: translateY(-2px);
}

/* ============================================
   TEAM SECTION
============================================ */
.team-section {
    margin-top: 4rem;
    display: flex;
    justify-content: center;
    gap: 3rem;
    flex-wrap: wrap;
    text-align: center;
}

.team-member {
    background: linear-gradient(145deg, var(--hh-card), #1a1e24);
    padding: 2.5rem 2rem;
    border-radius: 20px;
    box-shadow: 0 15px 40px rgba(16, 216, 118, 0.2);
    border: 1px solid rgba(16, 216, 118, 0.15);
    width: 300px;
    position: relative;
    overflow: hidden;
    transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
    animation: fadeInScale 0.8s ease-out backwards;
}

.team-member:nth-child(1) { animation-delay: 0.6s; }
.team-member:nth-child(2) { animation-delay: 0.8s; }

@keyframes fadeInScale {
    from { opacity: 0; transform: scale(0.9); }
    to { opacity: 1; transform: scale(1); }
}

.team-member::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 5px;
    background: linear-gradient(90deg, var(--hh-green), var(--hh-green-dim));
    transform: scaleX(0);
    transition: transform 0.4s ease;
}

.team-member:hover::before {
    transform: scaleX(1);
}

.team-member:hover {
    transform: translateY(-10px) scale(1.03);
    box-shadow: 0 20px 50px rgba(16, 216, 118, 0.4);
    border-color: var(--hh-green);
}

.team-member-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, var(--hh-green), var(--hh-green-dim));
    border-radius: 50%;
    margin: 0 auto 1.5rem;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.5rem;
    box-shadow: 0 10px 25px rgba(16, 216, 118, 0.4);
    transition: all 0.3s ease;
}

.team-member:hover .team-member-icon {
    transform: rotate(360deg) scale(1.1);
}

.team-member p.mb-1 {
    margin-bottom: 0.5rem;
}

.team-member p strong {
    font-weight: 800;
    font-size: 1.4rem;
    color: var(--hh-green);
    display: block;
    margin-bottom: 0.3rem;
}

.team-member p:nth-child(3) {
    font-weight: 600;
    color: #bbb;
    font-size: 1rem;
    margin-bottom: 1rem;
}

.team-member a {
    color: var(--hh-green);
    font-weight: 600;
    text-decoration: none;
    position: relative;
    transition: all 0.3s ease;
    font-size: 0.95rem;
}

.team-member a::after {
    content: '';
    position: absolute;
    bottom: -3px;
    left: 0;
    width: 0;
    height: 2px;
    background: var(--hh-green);
    transition: width 0.3s ease;
}

.team-member a:hover::after {
    width: 100%;
}

.team-member a:hover {
    color: var(--hh-green-dim);
    text-shadow: 0 0 10px rgba(16, 216, 118, 0.5);
}

/* ============================================
   CONTACT INFO
============================================ */
.contact-info {
    margin-top: 3rem;
    text-align: center;
    font-size: 1.05rem;
    color: #8ebd8b;
    padding: 2rem;
    background: rgba(16, 216, 118, 0.05);
    border-radius: 15px;
    border: 1px solid rgba(16, 216, 118, 0.1);
    animation: fadeIn 1s ease-out 1s backwards;
}

.contact-info a {
    color: var(--hh-green);
    text-decoration: none;
    font-weight: 700;
    transition: all 0.3s ease;
}

.contact-info a:hover {
    text-decoration: underline;
    text-shadow: 0 0 10px rgba(16, 216, 118, 0.5);
}

/* ============================================
   FLOATING ICONS ANIMATION
============================================ */
.floating-icon {
    position: absolute;
    font-size: 2rem;
    opacity: 0.15;
    animation: float 20s infinite ease-in-out;
}

.icon-1 {
    top: 10%;
    left: 5%;
    animation-delay: 0s;
}

.icon-2 {
    top: 20%;
    right: 10%;
    animation-delay: 3s;
}

.icon-3 {
    bottom: 15%;
    left: 8%;
    animation-delay: 6s;
}

.icon-4 {
    bottom: 25%;
    right: 5%;
    animation-delay: 9s;
}

@keyframes float {
    0%, 100% { transform: translateY(0) rotate(0deg); }
    25% { transform: translateY(-20px) rotate(5deg); }
    50% { transform: translateY(0) rotate(0deg); }
    75% { transform: translateY(20px) rotate(-5deg); }
}

/* ============================================
   RESPONSIVE
============================================ */
@media (max-width: 768px) {
    .contact-section {
        margin: 1.5rem;
        padding: 2rem 1.5rem;
    }

    .contact-section h1 {
        font-size: 2.5rem;
    }

    .team-section {
        gap: 2rem;
    }

    .team-member {
        width: 100%;
        max-width: 350px;
    }

    form.contact-form button {
        width: 100%;
    }
}
</style>

<!-- Animated Background -->
<div class="bg-particles">
    <div class="gradient-orb orb-1"></div>
    <div class="gradient-orb orb-2"></div>
</div>

<section class="contact-section">
    <!-- Floating Icons -->
    <div class="floating-icon icon-1">💬</div>
    <div class="floating-icon icon-2">📧</div>
    <div class="floating-icon icon-3">📱</div>
    <div class="floating-icon icon-4">✨</div>

    <h1>Contact Us</h1>
    <p class="intro">Have questions or suggestions? We're here to help! Fill out the form below and we'll get back to you as soon as possible.</p>
    
    <form class="contact-form" method="post" action="/submit_contact.php">
        <div class="form-group">
            <label for="name">Full Name</label>
            <input type="text" id="name" name="name" placeholder="Your full name" required>
        </div>

        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" placeholder="name@example.com" required>
        </div>

        <div class="form-group">
            <label for="subject">Subject</label>
            <input type="text" id="subject" name="subject" placeholder="Subject of your message" required>
        </div>

        <div class="form-group">
            <label for="message">Message</label>
            <textarea id="message" name="message" placeholder="Type your message here..." required></textarea>
        </div>

        <div class="submit-btn-wrapper">
            <button type="submit">Send Message</button>
        </div>
    </form>

    <!-- Team members section -->
    <div class="team-section">
        <div class="team-member">
            <div class="team-member-icon">👨‍💼</div>
            <p class="mb-1"><strong>Lilesh Nimkar</strong></p>
            <p>CEO / Owner</p>
            <a href="mailto:lileshnimkar22@gmail.com">lileshnimkar22@gmail.com</a>
        </div>
        <div class="team-member">
            <div class="team-member-icon">👩‍💼</div>
            <p class="mb-1"><strong>Shriya Dixit</strong></p>
            <p>Co-Owner</p>
            <a href="mailto:shriyadixit56@gmail.com">shriyadixit56@gmail.com</a>
        </div>
    </div>
</section>

<script>
// Create animated particles
function createParticles() {
    const container = document.querySelector('.bg-particles');
    const particleCount = 25;
    
    for (let i = 0; i < particleCount; i++) {
        const particle = document.createElement('div');
        particle.className = 'particle';
        particle.style.left = Math.random() * 100 + '%';
        particle.style.setProperty('--tx', (Math.random() - 0.5) * 2);
        particle.style.animationDelay = Math.random() * 12 + 's';
        particle.style.animationDuration = (Math.random() * 8 + 8) + 's';
        container.appendChild(particle);
    }
}

createParticles();

// Form validation with animations
const form = document.querySelector('.contact-form');
const inputs = form.querySelectorAll('input, textarea');

inputs.forEach(input => {
    input.addEventListener('focus', function() {
        this.parentElement.style.transform = 'translateX(5px)';
    });
    
    input.addEventListener('blur', function() {
        this.parentElement.style.transform = 'translateX(0)';
    });
});

// Submit button animation
const submitBtn = form.querySelector('button');
form.addEventListener('submit', function(e) {
    e.preventDefault();
    
    submitBtn.innerHTML = 'Sending...';
    submitBtn.style.background = 'linear-gradient(135deg, #0bb85b, #089647)';
    
    // Simulate submission
    setTimeout(() => {
        submitBtn.innerHTML = '✓ Message Sent!';
        submitBtn.style.background = 'linear-gradient(135deg, #10d876, #0bb85b)';
        
        setTimeout(() => {
            form.reset();
            submitBtn.innerHTML = 'Send Message';
        }, 2000);
    }, 1500);
});

// Team card hover effect
const teamCards = document.querySelectorAll('.team-member');
teamCards.forEach(card => {
    card.addEventListener('mouseenter', function() {
        this.style.zIndex = '10';
    });
    
    card.addEventListener('mouseleave', function() {
        this.style.zIndex = '1';
    });
});
</script>

<?php include($_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'); ?>
