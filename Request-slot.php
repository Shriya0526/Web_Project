<?php
// request-slot.php
include 'includes/header.php';
$status = $_GET['status'] ?? '';
?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />

<style>
    body {
        background: linear-gradient(120deg, #181a24 90%, #23273a 120%);
        color: #e9fff2;
        font-family: 'Montserrat', Arial, sans-serif;
        min-height: 100vh;
        margin: 0;
        position: relative;
        overflow-x: hidden;
    }

    body::before {
        content: '';
        position: fixed;
        inset: 0;
        z-index: 0;
        background-image:
            linear-gradient(rgba(0, 255, 153, .04) 1px, transparent 1px),
            linear-gradient(90deg, rgba(0, 255, 153, .04) 1px, transparent 1px);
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

    .particle {
        position: absolute;
        border-radius: 50%;
        pointer-events: none;
        opacity: .35;
        background: #00ff9955;
        box-shadow: 0 0 30px #00ff99aa, 0 0 2px #fff;
        z-index: 0;
    }

    .particle.pulse {
        animation: pulseGlow 2.7s infinite alternate;
    }

    @keyframes pulseGlow {
        0% {
            opacity: .18;
            box-shadow: 0 0 10px #00ff9977;
        }

        100% {
            opacity: .6;
            box-shadow: 0 0 32px #00ff99ee, 0 0 3px #fff;
        }
    }

    .alert-banner {
        max-width: 780px;
        margin: 16px auto 0 auto;
        padding: 10px 14px;
        border-radius: 10px;
        font-size: .9rem;
        display: flex;
        align-items: center;
        gap: 8px;
        position: relative;
        z-index: 2;
    }

    .alert-success {
        background: rgba(0, 255, 153, .08);
        border: 1px solid rgba(0, 255, 153, .7);
        color: #c9ffe7;
    }

    .alert-error {
        background: rgba(255, 80, 80, .08);
        border: 1px solid rgba(255, 80, 80, .7);
        color: #ffd6d6;
    }

    .alert-banner i {
        font-size: .95rem;
    }

    .hero-section {
        padding: 90px 0 30px 0;
        text-align: center;
        position: relative;
        z-index: 1;
    }

    .hero-kicker {
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        padding: 6px 14px;
        border-radius: 999px;
        border: 1px solid rgba(0, 255, 153, .6);
        background: rgba(2, 10, 8, .85);
        font-size: .85rem;
        color: #aefee3;
        margin-bottom: 10px;
    }

    .hero-kicker i {
        color: #00ff99;
    }

    .hero-title {
        font-size: 2.4rem;
        font-weight: 900;
        color: #00ff99;
        text-shadow: 0 0 40px #00ff9988, 0 0 2px #fff;
        font-family: 'Orbitron', sans-serif;
        margin-bottom: 14px;
        letter-spacing: 1px;
    }

    .hero-subtitle {
        color: #d0ffe6;
        font-size: 1.02rem;
        margin-bottom: 16px;
        max-width: 760px;
        margin-left: auto;
        margin-right: auto;
    }

    .hero-points {
        list-style: none;
        padding: 0;
        margin: 0 0 12px 0;
        font-size: .93rem;
        color: #c9ffe7;
    }

    .hero-points li {
        margin-bottom: 4px;
    }

    .hero-points i {
        color: #00ff99;
        margin-right: 6px;
    }

    .section {
        padding: 40px 0 40px 0;
        position: relative;
        z-index: 1;
    }

    .layout-wrap {
        max-width: 1000px;
        margin: 0 auto 50px auto;
        display: flex;
        flex-wrap: wrap;
        gap: 22px;
        align-items: flex-start;
        position: relative;
        z-index: 1;
    }

    /* Calendar card */
    .calendar-shell {
        flex: 1 1 360px;
        min-width: 340px;
        background: radial-gradient(circle at top, #08171c, #02070b);
        border-radius: 26px;
        border: 2px solid #07e38a;
        box-shadow: 0 18px 50px rgba(0, 0, 0, .8);
        padding: 20px 20px 22px 20px;
    }

    .cal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
    }

    .cal-month {
        font-weight: 900;
        font-size: 1.25rem;
        letter-spacing: .18em;
        text-transform: uppercase;
        color: #ffffff;
        text-align: center;
        flex: 1;
    }

    .cal-nav-btn {
        width: 38px;
        height: 38px;
        border-radius: 999px;
        border: 1px solid rgba(0, 255, 153, .7);
        background: radial-gradient(circle at 30% 30%, #16ff9f33, #031b14);
        color: #7bffd7;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: .9rem;
        cursor: pointer;
        transition: all .2s;
    }

    .cal-nav-btn:hover {
        background: #00ff9933;
        box-shadow: 0 0 16px rgba(0, 255, 153, .6);
    }

    .cal-grid {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 10px;
        font-size: .82rem;
    }

    .cal-cell {
        padding: 11px 0;
        border-radius: 16px;
        text-align: center;
        background: #07151c;
        color: #7ef8c9;
    }

    .cal-cell.cal-header {
        background: transparent;
        color: #30f89c;
        font-weight: 700;
        font-size: .8rem;
    }

    .cal-cell.muted {
        opacity: .22;
        background: transparent;
    }

    .cal-cell.day {
        cursor: pointer;
        box-shadow: 0 0 0 1px rgba(1, 40, 32, .9) inset;
        transition: all .18s;
    }

    .cal-cell.day:hover {
        background: #0b2925;
        box-shadow: 0 0 16px rgba(13, 240, 118, .45);
    }

    .cal-cell.selected {
        background: linear-gradient(145deg, #27ffb6, #00d7ff);
        color: #02130e;
        font-weight: 800;
        box-shadow: 0 0 22px rgba(0, 255, 153, .9), 0 0 40px rgba(0, 255, 153, .5);
        border: none;
    }

    .cal-note {
        margin-top: 14px;
        font-size: .86rem;
        color: #c9fdf0;
    }

    /* Side contact */
    .contact-side {
        flex: 1 1 260px;
        min-width: 260px;
        background: linear-gradient(135deg, #111822, #182433);
        border-radius: 20px;
        border: 2px solid rgba(0, 255, 153, .7);
        box-shadow: 0 0 32px #00ff9940;
        padding: 18px 18px 20px 18px;
    }

    .contact-side h4 {
        font-size: 1.05rem;
        font-weight: 800;
        color: #00ff99;
        margin-bottom: 6px;
    }

    .contact-side p {
        font-size: .9rem;
        color: #c9fdf0;
        margin-bottom: 10px;
    }

    /* Quick slots */
    .slot-pill {
        border-radius: 14px;
        border: 1px solid rgba(0, 255, 153, .6);
        background: rgba(4, 14, 12, .9);
        color: #c9fdf0;
        padding: 6px 4px;
        text-align: center;
        cursor: pointer;
        transition: all .18s;
        font-size: .78rem;
    }

    .slot-pill strong {
        color: #00ff99;
        font-weight: 700;
    }

    .slot-pill:hover {
        background: #00ff9922;
        box-shadow: 0 0 14px rgba(0, 255, 153, .6);
    }

    .slot-pill.active {
        background: linear-gradient(135deg, #00ff99, #00d0ff);
        color: #02130e;
        box-shadow: 0 0 20px rgba(0, 255, 153, .8);
    }

    @media(max-width:768px) {
        .hero-title {
            font-size: 2rem;
        }

        .layout-wrap {
            flex-direction: column;
        }
    }
</style>

<body>
    <?php if ($status === 'sent'): ?>
        <div class="alert-banner alert-success">
            <i class="fas fa-check-circle"></i>
            <span>Your slot request has been noted. We’ll confirm by email within one working day.</span>
        </div>
    <?php elseif ($status === 'error'): ?>
        <div class="alert-banner alert-error">
            <i class="fas fa-exclamation-triangle"></i>
            <span>There was an issue recording your slot. Please try again or email us directly.</span>
        </div>
    <?php endif; ?>

    <!-- Particles -->
    <div class="particle pulse" style="top:16%;left:14%;width:26px;height:26px;"></div>
    <div class="particle pulse" style="top:44%;left:55%;width:38px;height:38px;"></div>
    <div class="particle pulse" style="bottom:18%;right:18%;width:20px;height:20px;"></div>
    <div class="particle pulse" style="bottom:30%;left:6%;width:32px;height:32px;"></div>

    <!-- HERO -->
    <section class="hero-section">
        <div class="container text-center">
            <div class="hero-kicker">
                <i class="fas fa-calendar-check"></i>
                Pick a slot and confirm over email
            </div>
            <h1 class="hero-title">
                Request A Strategy Slot
            </h1>
            <p class="hero-subtitle">
                Choose a suitable day in the calendar, then submit your preferred time window.
                The team will reply with a calendar invite.
            </p>
            <ul class="hero-points">
                <li><i class="fas fa-check-circle"></i> LAN, router or full‑network strategy sessions.</li>
                <li><i class="fas fa-check-circle"></i> 30–45 minute remote video call.</li>
            </ul>
        </div>
    </section>

    <!-- CALENDAR + CONTACT -->
    <section class="section">
        <div class="layout-wrap">

            <!-- Calendar -->
            <div class="calendar-shell">
                <div class="cal-header">
                    <button class="cal-nav-btn" type="button" id="cal-prev"><i class="fas fa-chevron-left"></i></button>
                    <div class="cal-month" id="cal-month-label">DECEMBER 2025</div>
                    <button class="cal-nav-btn" type="button" id="cal-next"><i class="fas fa-chevron-right"></i></button>
                </div>

                <div class="cal-grid" id="cal-grid">
                    <!-- JS injects days -->
                    <div class="cal-cell cal-header">Sun</div>
                    <div class="cal-cell cal-header">Mon</div>
                    <div class="cal-cell cal-header">Tue</div>
                    <div class="cal-cell cal-header">Wed</div>
                    <div class="cal-cell cal-header">Thu</div>
                    <div class="cal-cell cal-header">Fri</div>
                    <div class="cal-cell cal-header">Sat</div>
                </div>

                <div class="cal-note">
                    Click a date; “Preferred date” updates automatically. Use the arrows to move between months.
                </div>
            </div>

            <!-- Side contact / emails -->
            <div class="contact-side">
                <h4><i class="fas fa-envelope-open-text me-2"></i> Email To Confirm</h4>
                <p>
                    After choosing a day, fill this quick format. We’ll email our team automatically
                    and send you a calendar invite.
                </p>

                <form action="/includes/slot-email-handler.php" method="post"
                    style="margin-top:10px;padding:10px 12px;border-radius:12px;
             background:rgba(4,12,10,.9);border:1px dashed rgba(0,255,153,.55);
             font-size:.85rem;color:#c9fdf0;display:flex;flex-direction:column;gap:6px;">

                    <input type="hidden" name="to[]" value="lileshnimkar22@gmail.com">
                    <input type="hidden" name="to[]" value="shriyadixit56@gmail.com">

                    <!-- user email for auto-reply -->
                    <label style="text-transform:uppercase;letter-spacing:.12em;font-size:.75rem;color:#9fffd6;">
                        Your work email
                    </label>
                    <input type="email" name="email" required
                        placeholder="you@example.com"
                        style="border-radius:8px;border:1px solid rgba(0,255,153,.45);
                background:#05090a;color:#e9fff2;font-size:.86rem;padding:6px 8px;">

                    <label style="text-transform:uppercase;letter-spacing:.12em;font-size:.75rem;color:#9fffd6;">
                        Preferred date
                    </label>
                    <input type="text" name="preferred_date" required
                        placeholder="DD Month YYYY (from calendar)"
                        style="border-radius:8px;border:1px solid rgba(0,255,153,.45);
                background:#05090a;color:#e9fff2;font-size:.86rem;padding:6px 8px;">

                    <label style="text-transform:uppercase;letter-spacing:.12em;font-size:.75rem;color:#9fffd6;">
                        Topic
                    </label>
                    <select name="topic"
                        style="border-radius:8px;border:1px solid rgba(0,255,153,.45);
                 background:#05090a;color:#e9fff2;font-size:.86rem;padding:6px 8px;">
                        <option value="LAN / switching health check">LAN / switching health check</option>
                        <option value="Core & access switches">Core & access switches</option>
                        <option value="PoE switches (Wi‑Fi / CCTV)">PoE switches (Wi‑Fi / CCTV)</option>
                        <option value="Routers / edge & VPN">Routers / edge & VPN</option>
                        <option value="Dual‑WAN / failover design">Dual‑WAN / failover design</option>
                        <option value="Site‑to‑site / remote VPN">Site‑to‑site / remote‑user VPN</option>
                        <option value="User computers / laptops">User computers / laptops</option>
                        <option value="Thin clients / kiosks">Thin clients / kiosks</option>
                        <option value="Servers / storage">Servers / storage</option>
                        <option value="Virtualisation / Hyper‑V / VMware">Virtualisation / Hyper‑V / VMware</option>
                        <option value="Backup & disaster recovery">Backup & disaster recovery</option>
                        <option value="Wi‑Fi & coverage">Wi‑Fi & coverage</option>
                        <option value="Full network review">Full network review</option>
                        <option value="Other">Other</option>
                    </select>

                    <label style="text-transform:uppercase;letter-spacing:.12em;font-size:.75rem;color:#9fffd6;">
                        Short notes
                    </label>
                    <textarea name="notes" rows="3"
                        placeholder="Current setup / main issue in 2–3 lines…"
                        style="border-radius:8px;border:1px solid rgba(0,255,153,.45);
                   background:#05090a;color:#e9fff2;font-size:.86rem;padding:6px 8px;"></textarea>

                    <label style="text-transform:uppercase;letter-spacing:.12em;font-size:.75rem;color:#9fffd6;">
                        Your name, company & phone
                    </label>
                    <input type="text" name="contact" required
                        placeholder="Your name – Company – Phone / WhatsApp"
                        style="border-radius:8px;border:1px solid rgba(0,255,153,.45);
                background:#05090a;color:#e9fff2;font-size:.86rem;padding:6px 8px;">

                    <!-- Quick slot pills like “Your Next 7 Days” -->
                    <div style="margin-top:12px;">
                        <div style="display:flex;justify-content:space-between;font-size:.8rem;color:#8fffd0;margin-bottom:6px;">
                            <span><i class="fas fa-calendar-day me-1"></i>Your Next 7 Days</span>
                            <span>Indicative slots – we’ll confirm by email</span>
                        </div>

                        <div id="quick-slots"
                            style="display:grid;grid-template-columns:repeat(5,1fr);gap:6px;font-size:.8rem;">
                            <button type="button" class="slot-pill" data-time="Mon, 11:00">
                                Mon<br><strong>11:00</strong>
                            </button>
                            <button type="button" class="slot-pill" data-time="Tue, 15:00">
                                Tue<br><strong>15:00</strong>
                            </button>
                            <button type="button" class="slot-pill" data-time="Wed, 16:30">
                                Wed<br><strong>16:30</strong>
                            </button>
                            <button type="button" class="slot-pill" data-time="Thu, 11:30">
                                Thu<br><strong>11:30</strong>
                            </button>
                            <button type="button" class="slot-pill" data-time="Fri, 14:30">
                                Fri<br><strong>14:30</strong>
                            </button>
                            <button type="button" class="slot-pill" data-time="Sat – on request">
                                Sat<br><strong>On&nbsp;request</strong>
                            </button>
                            <button type="button" class="slot-pill" data-time="Sun – on request">
                                Sun<br><strong>On&nbsp;request</strong>
                            </button>
                        </div>

                        <p style="margin-top:6px;font-size:.78rem;color:#9fffd6;">
                            Pick a typical slot or overwrite the time field with a custom window.
                        </p>
                    </div>

                    <label style="text-transform:uppercase;letter-spacing:.12em;font-size:.75rem;color:#9fffd6;">
                        Time window (IST)
                    </label>
                    <input type="text" name="time_window" required
                        placeholder="e.g. Mon, 11:00 (30–45 min)"
                        style="border-radius:8px;border:1px solid rgba(0,255,153,.45);
                background:#05090a;color:#e9fff2;font-size:.86rem;padding:6px 8px;">

                    <div style="margin-top:8px;display:flex;justify-content:flex-end;">
                        <button type="submit"
                            style="background:linear-gradient(90deg,#00ff99,#20e878);
                   color:#041016;font-weight:700;border:none;border-radius:22px;
                   padding:8px 20px;font-size:.86rem;cursor:pointer;
                   text-transform:uppercase;letter-spacing:.12em;
                   box-shadow:0 0 16px #00ff9940;">
                            <i class="fas fa-paper-plane" style="margin-right:6px;"></i>
                            Send Request
                        </button>
                    </div>
                </form>

            </div>

        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const monthLabel = document.getElementById('cal-month-label');
            const grid = document.getElementById('cal-grid');
            const prevBtn = document.getElementById('cal-prev');
            const nextBtn = document.getElementById('cal-next');
            const dateInput = document.querySelector('input[name="preferred_date"]');
            const timeInput = document.querySelector('input[name="time_window"]');
            const slotButtons = document.querySelectorAll('#quick-slots .slot-pill');

            const monthNames = [
                'January', 'February', 'March', 'April', 'May', 'June',
                'July', 'August', 'September', 'October', 'November', 'December'
            ];

            let current = new Date();
            current.setDate(1);

            function renderCalendar() {
                const headerCells = grid.querySelectorAll('.cal-header');
                grid.innerHTML = '';
                headerCells.forEach(cell => grid.appendChild(cell));

                const year = current.getFullYear();
                const month = current.getMonth();

                monthLabel.textContent = monthNames[month].toUpperCase() + ' ' + year;

                const firstDayIndex = new Date(year, month, 1).getDay();
                const daysInMonth = new Date(year, month + 1, 0).getDate();

                const prevMonthDays = new Date(year, month, 0).getDate();
                for (let i = 0; i < firstDayIndex; i++) {
                    const d = document.createElement('div');
                    d.className = 'cal-cell muted';
                    d.textContent = prevMonthDays - firstDayIndex + 1 + i;
                    grid.appendChild(d);
                }

                const today = new Date();
                for (let day = 1; day <= daysInMonth; day++) {
                    const cell = document.createElement('div');
                    cell.className = 'cal-cell day';
                    cell.textContent = day;

                    const displayDate = `${day} ${monthNames[month]} ${year}`;
                    cell.dataset.date = displayDate;

                    if (day === today.getDate() &&
                        month === today.getMonth() &&
                        year === today.getFullYear()) {
                        cell.classList.add('selected');
                        if (!dateInput.value) dateInput.value = displayDate;
                    }

                    cell.addEventListener('click', () => {
                        grid.querySelectorAll('.cal-cell.selected')
                            .forEach(c => c.classList.remove('selected'));
                        cell.classList.add('selected');
                        dateInput.value = displayDate;
                    });

                    grid.appendChild(cell);
                }

                const totalCells = firstDayIndex + daysInMonth;
                const trailing = (7 - (totalCells % 7)) % 7;
                for (let i = 1; i <= trailing; i++) {
                    const d = document.createElement('div');
                    d.className = 'cal-cell muted';
                    d.textContent = i;
                    grid.appendChild(d);
                }
            }

            prevBtn.addEventListener('click', () => {
                current.setMonth(current.getMonth() - 1);
                renderCalendar();
            });

            nextBtn.addEventListener('click', () => {
                current.setMonth(current.getMonth() + 1);
                renderCalendar();
            });

            // quick slots -> time_window
            slotButtons.forEach(btn => {
                btn.addEventListener('click', () => {
                    slotButtons.forEach(b => b.classList.remove('active'));
                    btn.classList.add('active');
                    const label = btn.getAttribute('data-time');
                    if (timeInput) timeInput.value = label + ' (30–45 min)';
                });
            });

            renderCalendar();
        });
    </script>
</body>