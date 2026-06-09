<?php include 'includes/header.php'; ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
<style>
    body {
        background: linear-gradient(120deg, #181a24 90%, #23273a 120%);
        color: #e9fff2;
        font-family: 'Montserrat', Arial, sans-serif;
        min-height: 100vh;
        margin: 0;
    }

    body::before {
        content: '';
        position: fixed;
        inset: 0;
        z-index: 0;
        background-image:
            linear-gradient(rgba(0, 255, 153, 0.03) 1px, transparent 1px),
            linear-gradient(90deg, rgba(0, 255, 153, 0.04) 1px, transparent 1px);
        background-size: 54px 54px;
        pointer-events: none;
        animation: gridMove 22s linear infinite;
    }

    @keyframes gridMove {
        0% {
            transform: translate(0, 0);
        }

        100% {
            transform: translate(54px, 54px);
        }
    }

    .support-container {
        max-width: 900px;
        margin: 70px auto 3.7rem auto;
        position: relative;
        z-index: 2;
    }

    .success-message,
    .error-message {
        display: none;
        padding: 1.2rem;
        background: rgba(19, 242, 157, 0.13);
        border: 2px solid #13f29d;
        border-radius: 12px;
        color: #13f29d;
        margin-bottom: 2rem;
        text-align: center;
        position: relative;
        overflow: hidden;
        animation: fadeInUp .6s cubic-bezier(.46, 1, .38, 1.07);
        box-shadow: 0 3px 40px #13f29d20;
    }

    .success-message.show {
        display: block;
    }

    .error-message {
        background: rgba(255, 71, 71, .11);
        border-color: #ff4747;
        color: #ff4747;
    }

    .error-message.show {
        display: block;
    }

    .support-form {
        background: #18181b;
        border-radius: 30px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.32);
        border: 2px solid rgba(19, 242, 157, 0.12);
        padding: 36px 2vw 38px 2vw;
        animation: gentlePulse 4s infinite, scaleUpSoft 0.8s cubic-bezier(.34, 1, .26, 1.1);
        position: relative;
        overflow: hidden;
    }

    @keyframes gentlePulse {

        0%,
        100% {
            box-shadow: 0 4px 20px #13f29d60;
        }

        50% {
            box-shadow: 0 8px 32px #13f29d90;
        }
    }

    @keyframes scaleUpSoft {
        0% {
            opacity: 0;
            transform: scale(.95);
        }

        100% {
            opacity: 1;
            transform: scale(1);
        }
    }

    .support-form:before {
        content: '';
        position: absolute;
        top: -2px;
        left: -2px;
        right: -2px;
        bottom: -2px;
        background: linear-gradient(45deg, rgba(19, 242, 157, 0.1), transparent, rgba(19, 242, 157, 0.1));
        border-radius: 30px;
        z-index: -1;
        animation: borderFlowSoft 4s linear infinite;
        opacity: .4;
    }

    @keyframes borderFlowSoft {

        0%,
        100% {
            border-color: rgba(19, 242, 157, 0.14);
        }

        50% {
            border-color: rgba(19, 242, 157, 0.28);
        }
    }

    .form-section {
        margin-bottom: 2rem;
        padding: 1.5rem;
        background: rgba(19, 242, 157, 0.02);
        border-radius: 12px;
        border-left: 3px solid rgba(19, 242, 157, 0.2);
        animation: slideInSmooth .6s cubic-bezier(.36, 1, .36, 1.09) forwards;
        transition: all 0.4s cubic-bezier(.17, .89, .32, 1.27);
    }

    @keyframes slideInSmooth {
        0% {
            opacity: 0;
            transform: translateX(-30px);
        }

        100% {
            opacity: 1;
            transform: translateX(0);
        }
    }

    .form-section h3 {
        color: #13f29d;
        font-weight: 700;
        font-size: 1.22rem;
        margin-bottom: 1.6rem;
        display: flex;
        align-items: center;
        gap: .5rem;
        transition: all .3s;
    }

    .form-section h3 i {
        animation: waveSoft 3s ease-in-out infinite;
    }

    @keyframes waveSoft {

        0%,
        100% {
            transform: translateY(0) translateX(0);
        }

        25% {
            transform: translateY(-5px)translateX(5px);
        }

        50% {
            transform: translateY(0)translateX(10px);
        }

        75% {
            transform: translateY(5px)translateX(5px);
        }
    }

    .form-label {
        display: block;
        color: #c8c8c8;
        margin-bottom: .5rem;
        font-weight: 500;
    }

    .form-input,
    .form-textarea,
    .form-select {
        width: 100%;
        padding: .8rem 1rem;
        background: #0f0f0f;
        border: 1px solid rgba(19, 242, 157, 0.2);
        border-radius: 8px;
        color: #d8d8d8;
        font-size: 1rem;
        transition: all 0.4s cubic-bezier(.17, .89, .32, 1.27);
    }

    .form-input:focus,
    .form-textarea:focus,
    .form-select:focus {
        outline: none;
        border-color: #13f29d;
        box-shadow: 0 0 15px #13f29d20;
        background: #181a1a;
        transform: scale(1.01);
    }

    .form-textarea {
        min-height: 90px;
        resize: vertical;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
    }

    @media(max-width:768px) {
        .form-row {
            grid-template-columns: 1fr;
        }
    }

    .radio-group {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1rem;
    }

    @media(max-width:768px) {
        .radio-group {
            grid-template-columns: 1fr;
        }
    }

    .radio-item {
        position: relative;
    }

    .radio-item input[type=radio] {
        display: none;
    }

    .radio-item label {
        display: block;
        padding: 1.1rem;
        background: rgba(19, 242, 157, 0.02);
        border: 2px solid rgba(19, 242, 157, 0.15);
        border-radius: 12px;
        color: #c8c8c8;
        cursor: pointer;
        text-align: center;
        position: relative;
        overflow: hidden;
        transition: all 0.4s cubic-bezier(.17, .89, .32, 1.27);
    }

    .radio-item input[type=radio]:checked+label {
        background: rgba(19, 242, 157, 0.13);
        border-color: #13f29d;
        color: #13f29d;
        box-shadow: 0 0 20px #13f29d33;
        transform: scale(1.03);
    }

    .radio-item label:hover {
        background: rgba(19, 242, 157, .07);
        border-color: #13f29d;
    }

    .radio-item label i {
        font-size: 2rem;
        display: block;
        margin-bottom: .5rem;
        color: #13f29d;
        opacity: .8;
    }

    .submit-btn {
        width: 100%;
        padding: 1rem 2rem;
        background: linear-gradient(135deg, #13f29d 0, #0ec47d 100);
        color: #0a0a0a;
        border: none;
        border-radius: 30px;
        font-size: 1.1rem;
        font-weight: 600;
        cursor: pointer;
        position: relative;
        overflow: hidden;
        box-shadow: 0 4px 20px #13f29d20;
        transition: .4s cubic-bezier(.17, .89, .32, 1.27);
    }

    .submit-btn:hover {
        background: linear-gradient(135deg, #0ec47d 0, #13f29d 100);
        color: #fff;
        box-shadow: 0 10px 30px #13f29d45;
        transform: scale(1.01);
    }

    .submit-btn:active {
        transform: scale(.99);
    }

    .submit-btn i {
        margin-right: 8px;
    }

    @media(max-width:600px) {
        .support-container {
            margin: 14px auto;
        }

        .support-form {
            padding: 17px 0 16px 0;
        }
    }
</style>

<div class="support-container container">
    <div class="success-message" id="successMessage">
        <i class="fas fa-check-circle"></i>
        <h3>Support Request Submitted!</h3>
        <p>Thank you! Our team will contact you soon.</p>
    </div>
    <form class="support-form" id="supportForm" autocomplete="off">
        <!-- Contact Info -->
        <div class="form-section">
            <h3><i class="fas fa-user"></i> Contact Information</h3>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="name">Full Name</label>
                    <input type="text" name="name" class="form-input" required placeholder="Enter your full name" autocomplete="name">
                </div>
                <div class="form-group">
                    <label class="form-label" for="email">Email Address</label>
                    <input type="email" name="email" class="form-input" required placeholder="youremail.com" autocomplete="email">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="phone">Phone Number</label>
                    <input type="tel" name="phone" class="form-input" placeholder="91 XXXXXXXXXX (optional)" autocomplete="tel">
                </div>
                <div class="form-group">
                    <label class="form-label" for="company">Organization</label>
                    <input type="text" name="company" class="form-input" placeholder="Your Company (optional)" autocomplete="organization">
                </div>
            </div>
        </div>
        <!-- Issue Type -->
        <div class="form-section">
            <h3><i class="fas fa-cogs"></i> Type of IT Support</h3>
            <div class="form-group">
                <label class="form-label" for="supporttype">Support Type</label>
                <select name="supporttype" class="form-select" required>
                    <option value="">-- Select Type --</option>
                    <option value="General IT Issue">General IT Issue</option>
                    <option value="Network Problem">Network Problem</option>
                    <option value="Software / Email">Software / Email Problem</option>
                    <option value="Server / Cloud">Server / Cloud Issue</option>
                    <option value="Security - Virus/Malware">Security Threat / Virus</option>
                    <option value="Other">Other / Custom</option>
                </select>
            </div>
            <div class="form-group" id="custom-support" style="display:none;margin-top:1rem;">
                <label class="form-label" for="customsupport">Please specify your custom support need</label>
                <input type="text" name="customsupport" class="form-input" placeholder="Describe your request...">
            </div>
        </div>
        <!-- Priority & Details -->
        <div class="form-section">
            <h3><i class="fas fa-info-circle"></i> Request Details</h3>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="priority">Priority</label>
                    <div class="radio-group">
                        <div class="radio-item">
                            <input type="radio" name="priority" value="Normal" id="prio-normal" checked>
                            <label for="prio-normal"><i class="fas fa-hourglass-half"></i><strong>Normal</strong><br><small>Typical issue</small></label>
                        </div>
                        <div class="radio-item">
                            <input type="radio" name="priority" value="Urgent" id="prio-urgent">
                            <label for="prio-urgent"><i class="fas fa-exclamation-triangle"></i><strong>Urgent</strong><br><small>Work stoppage</small></label>
                        </div>
                        <div class="radio-item">
                            <input type="radio" name="priority" value="Emergency" id="prio-emergency">
                            <label for="prio-emergency"><i class="fas fa-bolt"></i><strong>Emergency</strong><br><small>Security, server crash</small></label>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label" for="subject">Request Subject</label>
                    <input type="text" name="subject" class="form-input" required placeholder="Subject">
                </div>
            </div><br>
            <div class="form-group">
                <label class="form-label" for="message">Request / Issue Description</label>
                <textarea name="message" class="form-textarea" required placeholder="Describe your IT issue or request"></textarea>
            </div>
        </div>
        <button type="submit" class="submit-btn"><i class="fas fa-paper-plane"></i> Send Request</button>
    </form>
</div>
<script>
document.querySelector('select[name="supporttype"]').addEventListener('change', function() {
    var customDiv = document.getElementById('custom-support');
    if (this.value === 'Other') {
        customDiv.style.display = 'block';
    } else {
        customDiv.style.display = 'none';
    }
});
document.getElementById('supportForm').addEventListener('submit', function(e) {
    e.preventDefault();
    var form = this;
    var formData = new FormData(form);
    var btn = form.querySelector('.submit-btn');
    var originalText = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
    btn.disabled = true;
    // Remove any previous error messages
    document.querySelectorAll('.error-message.show').forEach(el => el.remove());
    fetch('process-support.php', {
        method: 'POST',
        body: formData
    })
    .then(r => r.ok ? r.json() : Promise.reject('Server error'))
    .then(data => {
        if (data.success) {
            document.getElementById('successMessage').classList.add('show');
            form.reset();
            setTimeout(() => document.getElementById('successMessage').classList.remove('show'), 4400);
        } else {
            let err = document.createElement('div');
            err.className = 'error-message show';
            err.innerHTML = '<i class="fas fa-exclamation-triangle"></i> ' + data.message;
            form.parentNode.insertBefore(err, form);
            setTimeout(() => err.remove(), 3500);
        }
    })
    .catch(err => {
        let errBox = document.createElement('div');
        errBox.className = 'error-message show';
        errBox.innerHTML = '<i class="fas fa-exclamation-triangle"></i> Error: ' + err;
        form.parentNode.insertBefore(errBox, form);
        setTimeout(() => errBox.remove(), 3200);
    })
    .finally(() => {
        btn.innerHTML = originalText;
        btn.disabled = false;
    });
});
</script>
<?php include 'includes/footer.php'; ?>