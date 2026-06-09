<style>
    /* ============================================
       ULTRA-ANIMATED FOOTER STYLES
    ============================================ */
    
    .footer {
        background: linear-gradient(135deg, #09090b 0%, #0a0a0a 50%, #0d0d0f 100%);
        color: #f1f1f1;
        padding: 4rem 0 2rem;
        position: relative;
        border-top: 2px solid rgba(0, 255, 153, 0.3);
        overflow: hidden;
    }

    /* Animated Background Pattern */
    .footer::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-image: 
            linear-gradient(rgba(0, 255, 153, 0.03) 1px, transparent 1px),
            linear-gradient(90deg, rgba(0, 255, 153, 0.03) 1px, transparent 1px);
        background-size: 30px 30px;
        opacity: 0.5;
        pointer-events: none;
    }

    /* Glowing Top Border Animation */
    .footer::after {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 2px;
        background: linear-gradient(90deg, transparent, #00ff99, transparent);
        animation: glowingBorder 3s linear infinite;
    }

    @keyframes glowingBorder {
        0% {
            left: -100%;
        }
        100% {
            left: 100%;
        }
    }

    .footer .container {
        position: relative;
        z-index: 2;
    }

    /* Footer Section Titles */
    .footer h5 {
        color: #00ff99;
        font-weight: 700;
        font-size: 1.2rem;
        margin-bottom: 1.5rem;
        text-transform: uppercase;
        letter-spacing: 2px;
        position: relative;
        padding-bottom: 0.5rem;
        font-family: 'Orbitron', sans-serif;
    }

    .footer h5::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 50px;
        height: 2px;
        background: linear-gradient(90deg, #00ff99, transparent);
        box-shadow: 0 0 10px rgba(0, 255, 153, 0.5);
    }

    /* Footer Links */
    .footer ul {
        list-style: none;
        padding: 0;
    }

    .footer ul li {
        margin-bottom: 0.75rem;
        transition: all 0.3s ease;
    }

    .footer ul li a {
        color: #d8d8d8;
        text-decoration: none;
        font-size: 0.95rem;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        display: inline-block;
        padding-left: 20px;
    }

    .footer ul li a::before {
        content: '▸';
        position: absolute;
        left: 0;
        color: #00ff99;
        opacity: 0;
        transform: translateX(-10px);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .footer ul li a:hover {
        color: #00ff99;
        transform: translateX(5px);
        text-shadow: 0 0 10px rgba(0, 255, 153, 0.5);
    }

    .footer ul li a:hover::before {
        opacity: 1;
        transform: translateX(0);
    }

    /* Social Media Icons */
    .footer ul li a i {
        margin-right: 10px;
        font-size: 1.1rem;
        transition: all 0.3s ease;
    }

    .footer ul li a:hover i {
        transform: scale(1.3) rotate(10deg);
        filter: drop-shadow(0 0 8px #00ff99);
    }

    /* Icon-specific colors on hover */
    .footer ul li a:hover i.bi-facebook {
        color: #1877f2;
    }

    .footer ul li a:hover i.bi-twitter {
        color: #1da1f2;
    }

    .footer ul li a:hover i.bi-linkedin {
        color: #0a66c2;
    }

    .footer ul li a:hover i.bi-discord {
        color: #5865f2;
    }

    .footer ul li a:hover i.bi-github {
        color: #fff;
    }

    /* Bottom Copyright Section */
    .footer-bottom {
        margin-top: 3rem;
        padding-top: 2rem;
        border-top: 1px solid rgba(0, 255, 153, 0.2);
        text-align: center;
    }

    .footer-bottom p {
        margin: 0.5rem 0;
        color: #b8b8b8;
        font-size: 0.9rem;
    }

    /* CEO/Owner Highlight */
    .footer-team {
        display: inline-flex;
        flex-direction: column;
        gap: 0.5rem;
        margin-top: 1rem;
    }

    .footer-team p {
        background: rgba(0, 255, 153, 0.05);
        border: 1px solid rgba(0, 255, 153, 0.2);
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        color: #00ff99;
        font-weight: 600;
        letter-spacing: 1px;
        transition: all 0.3s ease;
        cursor: default;
    }

    .footer-team p:hover {
        background: rgba(0, 255, 153, 0.1);
        border-color: #00ff99;
        box-shadow: 0 0 20px rgba(0, 255, 153, 0.3);
        transform: scale(1.05);
    }

    /* Back to Top Button */
    .back-to-top {
        position: fixed;
        bottom: 30px;
        right: 30px;
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #00ff99, #00cc77);
        color: #0a0a0a;
        border: none;
        border-radius: 50%;
        display: none;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 1.5rem;
        box-shadow: 0 4px 20px rgba(0, 255, 153, 0.4);
        z-index: 1000;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .back-to-top:hover {
        background: linear-gradient(135deg, #00ffcc, #00ff99);
        transform: translateY(-5px) scale(1.1);
        box-shadow: 0 8px 30px rgba(0, 255, 153, 0.6);
    }

    .back-to-top.show {
        display: flex;
        animation: fadeInUp 0.5s ease-out;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .footer {
            padding: 3rem 0 1.5rem;
        }

        .footer h5 {
            font-size: 1rem;
            margin-bottom: 1rem;
        }

        .footer ul li a {
            font-size: 0.85rem;
        }

        .footer-team {
            width: 100%;
        }

        .footer-team p {
            font-size: 0.8rem;
            padding: 0.5rem 1rem;
        }
    }
</style>

<!-- Ultra-Animated Footer -->
<footer class="footer animate__animated animate__fadeInUp">
    <div class="container">
        <div class="row text-start">
            <!-- Navigation Column -->
            <div class="col-6 col-md-3 mb-4">
                <h5><i class="fas fa-compass me-2"></i> Navigation</h5>
                <ul class="list-unstyled">
                    <li><a href="/index.php"><i class="fas fa-home"></i> Home</a></li>
                    <li><a href="/includes/pages/about.php"><i class="fas fa-info-circle"></i> About</a></li>
                    <li><a href="/includes/pages/features.php"><i class="fas fa-star"></i> Features</a></li>
                    <li><a href="/includes/pages/courses.php"><i class="fas fa-graduation-cap"></i> Courses</a></li>
                    <li><a href="/includes/pages/plans.php"><i class="fas fa-trophy"></i> Plans</a></li>
                    <li><a href="/includes/pages/contact.php"><i class="fas fa-envelope"></i> Contact</a></li>
                </ul>
            </div>

            <!-- Terms Column -->
            <div class="col-6 col-md-3 mb-4">
                <h5><i class="fas fa-file-contract me-2"></i> Terms</h5>
                <ul class="list-unstyled">
                    <li><a href="/includes/pages/terms.php"><i class="fas fa-gavel"></i> Terms of Service</a></li>
                    <li><a href="/includes/pages/privacy.php"><i class="fas fa-shield-alt"></i> Privacy Policy</a></li>
                    <li><a href="/includes/pages/refund.php"><i class="fas fa-undo-alt"></i> Refund Policy</a></li>
                </ul>
            </div>

            <!-- Support Column -->
            <div class="col-6 col-md-3 mb-4">
                <h5><i class="fas fa-life-ring me-2"></i> Support</h5>
                <ul class="list-unstyled">
                    <li><a href="/includes/pages/help.php"><i class="fas fa-question-circle"></i> Help Center</a></li>
                    <li><a href="/includes/pages/support.php"><i class="fas fa-headset"></i> Contact Support</a></li>
                    <li><a href="/includes/pages/forum.php"><i class="fas fa-comments"></i> Community Forum</a></li>
                    <li><a href="/includes/pages/abuse.php"><i class="fas fa-exclamation-triangle"></i> Report Abuse</a></li>
                </ul>
            </div>

            <!-- Follow Us Column -->
            <div class="col-6 col-md-3 mb-4">
                <h5><i class="fas fa-share-alt me-2"></i> Follow Us</h5>
                <ul class="list-unstyled">
                    <li><a href="#"><i class="bi bi-facebook"></i> Facebook</a></li>
                    <li><a href="#"><i class="bi bi-twitter"></i> Twitter</a></li>
                    <li><a href="#"><i class="bi bi-linkedin"></i> LinkedIn</a></li>
                    <li><a href="#"><i class="bi bi-discord"></i> Discord</a></li>
                    <li><a href="#"><i class="bi bi-github"></i> GitHub</a></li>
                </ul>
            </div>
        </div>

        <!-- Bottom Copyright Section -->
        <div class="footer-bottom">
            <p>&copy; 2025 <strong style="color:#00ff99;">Haven IT Hub</strong> | All rights reserved</p>
            
            <div class="footer-team">
                <p><i class="fas fa-crown me-2"></i> CEO / OWNER: LILESH PURUSHOTTAM NIMKAR</p>
            </div>

            <p style="margin-top: 1.5rem; color: #808080; font-size: 0.8rem;">
                <i class="fas fa-code me-1"></i> Crafted with <span style="color:#ff3366;">❤</span> by Haven IT Hub Team
            </p>
        </div>
    </div>
</footer>

<!-- Back to Top Button -->
<button class="back-to-top" id="backToTop" aria-label="Back to top">
    <i class="fas fa-chevron-up"></i>
</button>

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- AOS (Animate On Scroll) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>

<script>
    // Initialize AOS
    AOS.init({
        once: true,
        duration: 900,
        offset: 80,
    });

    // Animate navbar on scroll
    window.addEventListener('scroll', function() {
        const nav = document.querySelector('.navbar');
        if(window.scrollY > 40) {
            nav.classList.add('shadow-lg', 'animate__animated', 'animate__fadeInDown');
        } else {
            nav.classList.remove('shadow-lg', 'animate__animated', 'animate__fadeInDown');
        }
    });

    // Back to Top Button
    const backToTopBtn = document.getElementById('backToTop');
    
    window.addEventListener('scroll', () => {
        if (window.scrollY > 300) {
            backToTopBtn.classList.add('show');
        } else {
            backToTopBtn.classList.remove('show');
        }
    });

    backToTopBtn.addEventListener('click', () => {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });

    // Footer link hover sound effect (optional)
    document.querySelectorAll('.footer ul li a').forEach(link => {
        link.addEventListener('mouseenter', function() {
            this.style.transition = 'all 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55)';
        });
    });

    // Glowing effect on CEO/Owner cards
    document.querySelectorAll('.footer-team p').forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.animation = 'pulse 1s ease-in-out';
        });
    });
</script>

<link href="https://cdn.jsdelivr.net/npm/@n8n/chat/dist/style.css" rel="stylesheet" />
<script type="module">
	import { createChat } from 'https://cdn.jsdelivr.net/npm/@n8n/chat/dist/chat.bundle.es.js';

	createChat({
		webhookUrl: 'https://lilesh.app.n8n.cloud/webhook/3d6d9f00-294f-4508-a632-a1820899edf6/chat'
	});
	
</script>
</body>
</html>