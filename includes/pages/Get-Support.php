<?php include '../header.php'; ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="style.css">

<style>
  /* Main Animated Support Card */
  .support-card {
    background: linear-gradient(135deg, #18181b 90%, #23272f 100%);
    border-radius: 30px;
    box-shadow: 0 6px 32px #00ff9931, 0 2px 8px #00ff9933;
    border: 3px solid #00ff99;
    width: 420px;
    max-width: 95vw;
    margin: 48px auto;
    padding: 45px 35px;
    text-align: center;
    animation: fadeInUp 1.2s cubic-bezier(0.68, -0.55, 0.27, 1.55);
    position: relative;
    overflow: hidden;
  }

  /* Get Support Button Glow */
  .get-support-btn {
    background: linear-gradient(135deg, #00ff99, #00bfff, #00ff99);
    color: #111b1c;
    font-weight: 700;
    padding: 19px 60px;
    border-radius: 38px;
    font-size: 1.3rem;
    box-shadow: 0 0 30px #00ff99cc;
    transition: box-shadow .3s, transform .3s;
    border: none;
    cursor: pointer;
    margin-top: 24px;
    position: relative;
    outline: none;
    animation: glow 2.4s infinite;
  }

  .get-support-btn:hover {
    box-shadow: 0 10px 40px #00bfff88, 0 0 40px #00ff99cc;
    transform: scale(1.07) translateY(-3px);
  }

  .get-support-btn i {
    margin-left: 10px;
    font-size: 1.5em;
    vertical-align: middle;
  }

  @keyframes fadeInUp {
    from {
      opacity: 0;
      transform: translateY(40px);
    }

    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  @keyframes glow {

    0%,
    100% {
      box-shadow: 0 0 25px #00ff99aa;
    }

    50% {
      box-shadow: 0 0 45px #00bfffbb;
    }
  }

  /* Animated Floating Particle Background */
  .particle {
    position: absolute;
    border-radius: 50%;
    pointer-events: none;
    opacity: 0.38;
    animation: float 12s infinite ease-in-out;
  }

  .particle.p1 {
    width: 6px;
    height: 6px;
    background: #00ff99;
    top: 12%;
    left: 13%;
    animation-delay: 0s;
  }

  .particle.p2 {
    width: 5px;
    height: 5px;
    background: #00bfff;
    top: 65%;
    left: 24%;
    animation-delay: 2.2s;
  }

  .particle.p3 {
    width: 8px;
    height: 8px;
    background: #13ff9d;
    top: 37%;
    right: 22%;
    animation-delay: 1.3s;
  }

  .particle.p4 {
    width: 3px;
    height: 3px;
    background: #00ffc3;
    bottom: 21%;
    left: 37%;
    animation-delay: 3.7s;
  }

  @keyframes float {

    0%,
    100% {
      transform: translateY(0);
    }

    50% {
      transform: translateY(-20px);
    }
  }

  /* ========== CHATBOT WIDGET ========== */

  /* Floating Chat Button */
  .chatbot-fab {
    position: fixed;
    right: 24px;
    bottom: 24px;
    width: 62px;
    height: 62px;
    border-radius: 50%;
    border: none;
    outline: none;
    cursor: pointer;
    z-index: 9999;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #00ff99, #00bfff);
    color: #050608;
    font-size: 1.7rem;
    box-shadow: 0 10px 28px rgba(0, 255, 153, 0.55),
      0 0 28px rgba(0, 191, 255, 0.6);
    animation: float 3s ease-in-out infinite, pulseGlow 2.2s infinite;
    transition: transform 0.25s ease, box-shadow 0.25s ease;
  }

  .chatbot-fab:hover {
    transform: translateY(-4px) scale(1.05);
    box-shadow: 0 16px 40px rgba(0, 255, 153, 0.7),
      0 0 38px rgba(0, 191, 255, 0.75);
  }

  /* Dim background */
  .chatbot-overlay {
    position: fixed;
    inset: 0;
    z-index: 9998;
    background: rgba(0, 0, 0, 0.6);
    backdrop-filter: blur(6px);
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.3s ease;
  }

  /* Main modal container */
  .chatbot-modal {
    position: fixed;
    right: 20px;
    bottom: 100px;
    width: 360px;
    max-width: 95vw;
    z-index: 9999;
    padding: 2px;
    border-radius: 24px;
    background: radial-gradient(circle at top left, #00ff9940, transparent 55%),
      #050608;
    box-shadow: 0 20px 45px rgba(0, 0, 0, 0.9);
    transform: translateY(40px) scale(0.9);
    opacity: 0;
    visibility: hidden;
    transition: all 0.35s cubic-bezier(0.68, -0.55, 0.27, 1.55);
  }

  /* Active state */
  .chatbot-open .chatbot-overlay {
    opacity: 1;
    visibility: visible;
  }

  .chatbot-open .chatbot-modal {
    opacity: 1;
    visibility: visible;
    transform: translateY(0) scale(1);
  }

  /* Glow border ring */
  .chatbot-glow-border {
    position: absolute;
    inset: 0;
    border-radius: 24px;
    background: conic-gradient(from 0deg, #00ff99, #00bfff, #00ff99);
    opacity: 0.45;
    filter: blur(14px);
    animation: borderRotate 8s linear infinite;
  }

  /* Inner content wrapper */
  .chatbot-inner {
    position: relative;
    border-radius: 20px;
    background: linear-gradient(145deg, #101117, #151821);
    padding: 14px 14px 12px;
    border: 1px solid rgba(0, 255, 153, 0.25);
  }

  /* Header */
  .chatbot-header {
    display: flex;
    align-items: center;
    gap: 10px;
    padding-bottom: 10px;
    border-bottom: 1px solid rgba(0, 255, 153, 0.18);
  }

  .chatbot-avatar {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: radial-gradient(circle at 30% 20%, #00ff99, #00bfff);
    box-shadow: 0 0 18px rgba(0, 255, 153, 0.7);
    color: #050608;
    font-size: 1.2rem;
  }

  .chatbot-header h5 {
    margin: 0;
    color: #ffffff;
    font-weight: 800;
    letter-spacing: 0.5px;
    font-size: 0.98rem;
  }

  .chatbot-status {
    display: block;
    font-size: 0.78rem;
    color: #a9b3c1;
  }

  .status-dot {
    display: inline-block;
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #00ff99;
    box-shadow: 0 0 10px rgba(0, 255, 153, 0.8);
    margin-right: 5px;
  }

  /* Close button */
  .chatbot-close {
    margin-left: auto;
    border: none;
    outline: none;
    cursor: pointer;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.06);
    color: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.85rem;
    transition: background 0.25s ease, transform 0.25s ease;
  }

  .chatbot-close:hover {
    background: rgba(255, 255, 255, 0.15);
    transform: rotate(10deg);
  }

  /* Chat body */
  .chatbot-body {
    margin-top: 10px;
    padding: 4px 2px;
    max-height: 330px;
    overflow-y: auto;
    scrollbar-width: thin;
    scrollbar-color: #00ff99 #101117;
  }

  .chatbot-body::-webkit-scrollbar {
    width: 6px;
  }

  .chatbot-body::-webkit-scrollbar-track {
    background: #0b0c11;
  }

  .chatbot-body::-webkit-scrollbar-thumb {
    background: #00ff99;
    border-radius: 10px;
  }

  /* Messages */
  .chat-message {
    margin-bottom: 10px;
    display: flex;
  }

  .chat-message.bot {
    justify-content: flex-start;
  }

  .chat-message.user {
    justify-content: flex-end;
  }

  .chat-message .bubble {
    max-width: 80%;
    padding: 9px 11px;
    border-radius: 14px;
    font-size: 0.86rem;
    line-height: 1.45;
  }

  .chat-message.bot .bubble {
    background: rgba(0, 255, 153, 0.08);
    border: 1px solid rgba(0, 255, 153, 0.35);
    color: #e6fff5;
  }

  .chat-message.user .bubble {
    background: linear-gradient(135deg, #00ff99, #00bfff);
    color: #050608;
    box-shadow: 0 0 16px rgba(0, 255, 153, 0.6);
  }

  .time-text {
    display: block;
    margin-top: 3px;
    font-size: 0.73rem;
    color: #8c95a3;
  }

  /* Quick action chips */
  .quick-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    margin-top: 6px;
  }

  .quick-chip {
    border: 1px solid rgba(0, 255, 153, 0.3);
    background: rgba(0, 255, 153, 0.06);
    color: #e6fff5;
    font-size: 0.8rem;
    padding: 6px 10px;
    border-radius: 999px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    cursor: pointer;
    outline: none;
    transition: background 0.2s ease, transform 0.2s ease,
      box-shadow 0.2s ease, border-color 0.2s ease;
  }

  .quick-chip i {
    font-size: 0.85rem;
    color: #00ff99;
  }

  .quick-chip:hover {
    background: rgba(0, 255, 153, 0.12);
    border-color: rgba(0, 255, 153, 0.7);
    box-shadow: 0 0 12px rgba(0, 255, 153, 0.6);
    transform: translateY(-2px);
  }

  /* Footer + input */
  .chatbot-footer {
    margin-top: 10px;
    padding-top: 8px;
    border-top: 1px solid rgba(0, 255, 153, 0.18);
  }

  .chat-input-wrap {
    display: flex;
    align-items: center;
    gap: 6px;
    background: #05070c;
    border-radius: 999px;
    padding: 6px 8px;
    border: 1px solid rgba(0, 255, 153, 0.25);
  }

  #chatInput {
    flex: 1;
    border: none;
    outline: none;
    background: transparent;
    color: #ffffff;
    font-size: 0.86rem;
  }

  #chatInput::placeholder {
    color: #6f7a86;
  }

  #sendMsg {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    border: none;
    cursor: pointer;
    outline: none;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #00ff99, #00bfff);
    color: #050608;
    font-size: 0.95rem;
    box-shadow: 0 0 14px rgba(0, 255, 153, 0.7);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
  }

  #sendMsg:hover {
    transform: translateY(-1px) scale(1.05);
    box-shadow: 0 0 20px rgba(0, 255, 153, 0.9);
  }

  /* Footer actions row */
  .chat-footer-actions {
    margin-top: 6px;
    display: flex;
    justify-content: space-between;
    gap: 6px;
  }

  .chat-footer-actions a {
    flex: 1;
    text-align: center;
    font-size: 0.78rem;
    text-decoration: none;
    padding: 6px 0;
    border-radius: 10px;
    background: rgba(0, 255, 153, 0.04);
    color: #d6ffe9;
    border: 1px solid rgba(0, 255, 153, 0.25);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    transition: background 0.2s ease, border-color 0.2s ease,
      box-shadow 0.2s ease, transform 0.2s ease;
  }

  .chat-footer-actions a i {
    font-size: 0.85rem;
    color: #00ff99;
  }

  .chat-footer-actions a:hover {
    background: rgba(0, 255, 153, 0.14);
    border-color: rgba(0, 255, 153, 0.65);
    box-shadow: 0 0 14px rgba(0, 255, 153, 0.55);
    transform: translateY(-1px);
  }

  /* Reuse existing animations */
  @keyframes pulseGlow {

    0%,
    100% {
      opacity: 0.7;
    }

    50% {
      opacity: 1;
    }
  }

  @keyframes borderRotate {
    from {
      transform: rotate(0deg);
    }

    to {
      transform: rotate(360deg);
    }
  }

  /* Full-screen mode for support button */
  .chatbot-modal.fullscreen {
    position: fixed;
    inset: 0;
    margin: 0;
    width: 100vw;
    height: 100vh;
    max-width: 100vw;
    max-height: 100vh;
    border-radius: 0;
    padding: 0;
    transform: translate(0, 0) scale(1);
  }

  .chatbot-modal.fullscreen .chatbot-inner {
    height: 100%;
    border-radius: 0;
    padding: 16px 16px 12px;
  }

  @media (max-width: 768px) {
    .chatbot-modal.fullscreen .chatbot-inner {
      padding: 12px 10px 10px;
    }
  }
</style>

<section>
  <div class="support-card">
    <h2 style="color:#fff;font-size:2rem;font-weight:900;text-shadow:0 0 22px #00ff993a;">Need Assistance?</h2>
    <p style="color:#ddd;font-size:1.05rem;margin:22px 0;">
      Our team provides 24/7 expert IT and cybersecurity support. Click below to get immediate help or start a live chat.
    </p>
    <a href="#" class="get-support-btn" id="getSupportBtn">
      Get Support <i class="fa-solid fa-headset"></i>
    </a>

    <!-- Floating animated particles -->
    <div class="particle p1"></div>
    <div class="particle p2"></div>
    <div class="particle p3"></div>
    <div class="particle p4"></div>
  </div>
</section>

<!-- CHATBOT FLOATING BUTTON -->
<button class="chatbot-fab" id="openChatbot">
  <i class="fas fa-headset"></i>
</button>

<!-- CHATBOT MODAL OVERLAY -->
<div class="chatbot-overlay" id="chatbotOverlay"></div>

<!-- CHATBOT MODAL -->
<div class="chatbot-modal" id="chatbotModal">
  <div class="chatbot-glow-border"></div>
  <div class="chatbot-inner">
    <div class="chatbot-header">
      <div class="chatbot-avatar">
        <i class="fas fa-robot"></i>
      </div>
      <div>
        <h5>Haven Support Bot</h5>
        <span class="chatbot-status">
          <span class="status-dot"></span> Online • replies in seconds
        </span>
      </div>
      <button class="chatbot-close" id="closeChatbot">
        <i class="fas fa-times"></i>
      </button>
    </div>

    <div class="chatbot-body" id="chatBody">
      <div class="chat-message bot">
        <div class="bubble">
          Hi! 👋 How can Haven IT Hub help you today?
        </div>
        <span class="time-text">Suggested quick actions</span>
      </div>

      <div class="quick-actions">
        <!-- Existing quick chips -->
        <button class="quick-chip" data-text="I need remote support.">
          <i class="fas fa-desktop"></i> Remote support
        </button>
        <button class="quick-chip" data-text="I want a site visit / survey.">
          <i class="fas fa-map-marked-alt"></i> Site visit
        </button>
        <button class="quick-chip" data-text="I have an emergency downtime.">
          <i class="fas fa-exclamation-triangle"></i> Emergency
        </button>
        <button class="quick-chip" data-text="I want help choosing a service.">
          <i class="fas fa-question-circle"></i> Choose service
        </button>

        <!-- NEW quick chips -->
        <button class="quick-chip" data-text="I cannot log in / password reset.">
          <i class="fas fa-key"></i> Password reset
        </button>
        <button class="quick-chip" data-text="My email is not working / bouncing.">
          <i class="fas fa-envelope-open-text"></i> Email issue
        </button>
        <button class="quick-chip" data-text="I need a new laptop / device setup.">
          <i class="fas fa-laptop-code"></i> New device setup
        </button>
        <button class="quick-chip" data-text="I see antivirus / virus alerts.">
          <i class="fas fa-shield-virus"></i> Virus alert
        </button>
        <button class="quick-chip" data-text="I want monthly managed IT support.">
          <i class="fas fa-sync-alt"></i> Managed IT plan
        </button>
        <button class="quick-chip" data-text="I want to talk about pricing / quotation.">
          <i class="fas fa-rupee-sign"></i> Pricing / quote
        </button>
      </div>
    </div>

    <div class="chatbot-footer">
      <div class="chat-input-wrap">
        <input type="text" id="chatInput" placeholder="Type your message here..." autocomplete="off">
        <button id="sendMsg">
          <i class="fas fa-paper-plane"></i>
        </button>
      </div>
      <div class="chat-footer-actions">
        <a href="https://wa.me/917666349952?text=Hi,%20I%20need%20IT%20support"
          target="_blank">
          <i class="fab fa-whatsapp"></i> WhatsApp
        </a>
        <a href="/it-support-helpdesk.php">
          <i class="fas fa-ticket-alt"></i> Create ticket
        </a>
      </div>
    </div>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    const body = document.body;
    const fab = document.getElementById('openChatbot'); // floating circle
    const supportBtn = document.getElementById('openSupportChat'); // optional external trigger
    const modal = document.getElementById('chatbotModal');
    const overlay = document.getElementById('chatbotOverlay');
    const closeBtn = document.getElementById('closeChatbot');
    const input = document.getElementById('chatInput');
    const sendBtn = document.getElementById('sendMsg');
    const chatBody = document.getElementById('chatBody');
    const quickChips = document.querySelectorAll('.quick-chip');
    const getSupportBtn = document.getElementById("getSupportBtn");
    const openChatbotBtn = document.getElementById("openChatbot");

    // Get Support button opens chatbot
    if (getSupportBtn && openChatbotBtn) {
      getSupportBtn.addEventListener("click", function(e) {
        e.preventDefault();
        openChatbotBtn.click();
      });
    }

    function openChat(fullscreen = false) {
      body.classList.add('chatbot-open');
      if (fullscreen) {
        modal.classList.add('fullscreen');
      } else {
        modal.classList.remove('fullscreen');
      }
      if (input) input.focus();
    }

    function closeChat() {
      body.classList.remove('chatbot-open');
      modal.classList.remove('fullscreen');
    }

    function appendMessage(text, type) {
      if (!text || !text.trim()) return;
      const wrapper = document.createElement('div');
      wrapper.className = 'chat-message ' + type;

      const bubble = document.createElement('div');
      bubble.className = 'bubble';
      bubble.textContent = text;

      wrapper.appendChild(bubble);
      chatBody.appendChild(wrapper);
      chatBody.scrollTop = chatBody.scrollHeight;
    }

    // Simple intent-based answer generator
    function getBotReply(message) {
      const text = message.toLowerCase().trim();

      if (['hi', 'hello', 'hey', 'yo', 'hii', 'heyy'].includes(text)) {
        return 'Hi there 👋 How can we help you with your IT or cybersecurity issue today?';
      }
      if (text === 'thanks' || text === 'thank you' || text === 'ty') {
        return 'You are welcome! If you have any more issues or questions, just type here anytime.';
      }

      // small talk
      if (text.includes('how are you')) {
        return 'Doing great and always online for your IT support. How can we assist you right now?';
      }


      if (text.includes('remote support')) {
        return 'No problem. A remote session link will be shared with you. Please confirm your device OS and a good time to connect.';
      }
      if (text.includes('site visit') || text.includes('survey')) {
        return 'We can schedule a site visit. Please share your location, preferred date/time, and contact person details.';
      }
      if (text.includes('emergency') || text.includes('downtime')) {
        return 'Sorry to hear about the downtime. Our team will treat this as critical. Please describe what is down (internet, server, app) and any error messages.';
      }
      if (text.includes('password') || text.includes('login') || text.includes('log in')) {
        return 'For login or password reset, please mention the system (email, VPN, application) and the affected user ID or email.';
      }
      if (text.includes('email') || text.includes('mail')) {
        return 'For email issues, let us know the email provider (Microsoft 365, Google Workspace, etc.) and example addresses where you see errors.';
      }
      if (text.includes('device') || text.includes('laptop') || text.includes('setup')) {
        return 'We can help with new device setup. Please share device type, OS, and what needs to be configured (email, VPN, applications).';
      }
      if (text.includes('virus') || text.includes('antivirus') || text.includes('malware')) {
        return 'For antivirus alerts, please send a screenshot or the exact alert name if possible, and disconnect the device from public Wi‑Fi until checked.';
      }
      if (text.includes('price') || text.includes('quotation') || text.includes('quote') || text.includes('pricing')) {
        return 'For pricing/quotation, please mention number of users/devices, locations, and which services you are interested in (helpdesk, AMC, security, etc.).';
      }
      if (text.includes('choose service') || text.includes('which service')) {
        return 'Happy to help you choose. Briefly describe your current setup (users, branches, cloud/on‑prem) and your main pain points.';
      }

      return 'Thanks for sharing. A human engineer will review this message shortly and get back to you with the best solution.';
    }

    // Send to PHP endpoint – backend should mail to both recipients
    function sendToMail(message, sourceLabel) {
      fetch('chat-support-mail.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
          },
          body: new URLSearchParams({
            name: 'Chat User',
            email: 'no-email@chat',
            message: message,
            page: sourceLabel || 'Support Chat'
          }).toString()
        })
        .then(res => res.text())
        .then(txt => console.log('Mail response:', txt))
        .catch(err => console.error('Mail error:', err));
    }

    function handleSend() {
      if (!input) return;
      const text = input.value;
      if (!text.trim()) return;

      appendMessage(text, 'user');
      input.value = '';

      // Email to both admins via PHP endpoint
      sendToMail(text, 'Support Chat - Typed');

      setTimeout(() => {
        const reply = getBotReply(text);
        appendMessage(reply, 'bot');
      }, 600);
    }

    // Open via floating FAB (normal size)
    if (fab) {
      fab.addEventListener('click', function(e) {
        e.preventDefault();
        openChat(false);
      });
    }

    // Optional external open button (full-screen)
    if (supportBtn) {
      supportBtn.addEventListener('click', function(e) {
        e.preventDefault();
        openChat(true);
      });
    }

    // Close actions
    if (closeBtn) closeBtn.addEventListener('click', closeChat);
    if (overlay) overlay.addEventListener('click', closeChat);

    // Send actions
    if (sendBtn) sendBtn.addEventListener('click', handleSend);
    if (input) {
      input.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
          e.preventDefault();
          handleSend();
        }
      });
    }

    // Quick option chips: send + email + open full-screen + smart reply
    quickChips.forEach(chip => {
      chip.addEventListener('click', () => {
        const msg = chip.getAttribute('data-text') || chip.textContent;
        appendMessage(msg, 'user');

        // email quick selection to both mails
        sendToMail(msg, 'Support Chat - Quick Option');

        setTimeout(() => {
          const reply = getBotReply(msg);
          appendMessage(reply, 'bot');
        }, 500);

        openChat(true);
      });
    });
  });
</script>