<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Thank You</title>
    <meta http-equiv="refresh" content="5;url=index.php">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            color: #f5f7ff;
            font-family: "Plus Jakarta Sans", system-ui, sans-serif;
            background-color: #0c1221;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            background: radial-gradient(circle at 20% -20%, rgba(56, 154, 255, 0.4), transparent 35%),
                        radial-gradient(circle at 80% 0%, rgba(255, 107, 143, 0.35), transparent 40%),
                        #050c18;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            overflow: hidden;
        }
        body::after {
            content: "";
            position: absolute;
            inset: 0;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='32' height='32' viewBox='0 0 32 32' fill='rgba(255,255,255,0.04)'%3E%3Cpath d='M16 0l8 8-8 8-8-8 8-8zm0 16l8 8-8 8-8-8 8-8z'/%3E%3C/svg%3E") repeat;
            opacity: 0.25;
            transform: scale(1.5);
            pointer-events: none;
        }
        .card {
            position: relative;
            width: min(560px, 100%);
            background: rgba(7, 11, 26, 0.8);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 32px;
            padding: 2.4rem;
            box-shadow: 0 40px 80px rgba(3, 6, 15, 0.9);
            overflow: hidden;
        }
        .card::before {
            content: "";
            position: absolute;
            inset: 20% auto auto 40%;
            width: 180px;
            height: 180px;
            background: radial-gradient(circle, rgba(61, 213, 152, 0.75), transparent 65%);
            filter: blur(15px);
            z-index: 0;
        }
        .card::after {
            content: "";
            position: absolute;
            inset: auto 15% 10% auto;
            width: 220px;
            height: 220px;
            background: radial-gradient(circle, rgba(0, 123, 255, 0.65), transparent 70%);
            filter: blur(30px);
            z-index: 0;
        }
        .content {
            position: relative;
            z-index: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 1rem;
        }
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            padding: 0.45rem 1.2rem;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 999px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            font-weight: 600;
            letter-spacing: 0.02em;
            font-size: 0.95rem;
        }
        .badge svg { width: 26px; height: 26px; fill: #3dd598; }
        h1 { margin: 0; font-size: clamp(1.9rem, 2.6vw, 2.3rem); }
        p {
            margin: 0;
            color: rgba(255, 255, 255, 0.8);
            max-width: 460px;
            line-height: 1.6;
            font-size: 0.98rem;
        }
        .stats {
            margin-top: 1.2rem;
            width: 100%;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 1rem;
        }
        .stats .tile {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.08);
            padding: 0.85rem;
            border-radius: 18px;
            text-align: left;
        }
        .stats strong {
            display: block;
            font-size: 1.6rem;
            color: #ffffff;
        }
        .cta {
            margin-top: 1.6rem;
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            justify-content: center;
        }
        .cta button {
            padding: 0.75rem 2rem;
            border-radius: 999px;
            border: none;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .cta .primary {
            background: linear-gradient(135deg, #3dd598, #1da1ff);
            color: #041026;
            box-shadow: 0 15px 25px rgba(61, 213, 152, 0.4);
        }
        .cta .secondary {
            background: transparent;
            color: #f7fbff;
            border: 1px solid rgba(255, 255, 255, 0.4);
        }
        .cta button:hover { transform: translateY(-2px); }
        .timer { margin-top: 1rem; font-size: 0.95rem; color: rgba(255, 255, 255, 0.65); }
        .confetti { position: absolute; inset: 0; pointer-events: none; overflow: hidden; }
        .confetti span {
            position: absolute;
            width: 10px;
            height: 10px;
            background: linear-gradient(135deg, #ffda79, #ff8ba7);
            opacity: 0.8;
            animation: drop 2.6s linear infinite;
        }
        @keyframes drop {
            0% { transform: translateY(0) scale(1); opacity: 0.8; }
            100% { transform: translateY(120vh) scale(0.4); opacity: 0; }
        }
        @media (max-width: 600px) {
            body{padding: 1.2rem;}
            .card { padding: 1.6rem; border-radius: 24px; }
            h1 { font-size: 1.6rem; }
            .stats { grid-template-columns: 1fr; }
            .stats strong { font-size: 1.4rem; }
            .cta { flex-direction: column; width: 100%; }
            .cta button { width: 100%; }
        }
</style>
</head>
<body>
    <div class="confetti" aria-hidden="true"></div>
    <div class="card">
        <div class="content">
            <div class="badge">
                <svg viewBox="0 0 24 24"><path d="M9.5 16.5l-3.5-3.5 1.4-1.4 2.1 2.08 5.64-5.64 1.42 1.42z"></path></svg>
                Appointment Confirmed
            </div>
            <h1>Your booking is now live</h1>
            <p>We received the details and our support team is finalizing the slot. Expect a confirmation call or WhatsApp message within the hour.</p>
            <div class="stats">
                <div class="tile">
                    <small>Average Response</small>
                    <strong>12 min</strong>
                    <span>Dedicated concierge 24x6</span>
                </div>
                <div class="tile">
                    <small>Queue Today</small>
                    <strong>04</strong>
                    <span>Priority clients ahead of you</span>
                </div>
                <div class="tile">
                    <small>Satisfaction</small>
                    <strong>98%</strong>
                    <span>Client success rating</span>
                </div>
            </div>
            <div class="timer" id="timer">Redirecting back in 5 seconds…</div>
            <div class="cta">
                <button class="primary" onclick="location.href = 'index.php'">Return to Homepage</button>
                <button class="secondary" onclick="location.href = 'index.php#contact'">Update Needs</button>
            </div>
        </div>
    </div>
    <script>
        const confetti = document.querySelector('.confetti');
        for (let i = 0; i < 45; i++) {
            const span = document.createElement('span');
            span.style.left = Math.random() * 100 + '%';
            span.style.animationDelay = Math.random() * 2 + 's';
            span.style.width = span.style.height = Math.random() * 8 + 6 + 'px';
            confetti.appendChild(span);
        }
        let counter = 5;
        const timerEl = document.getElementById('timer');
        const interval = setInterval(() => {
            counter -= 1;
            if (counter <= 0) {
                clearInterval(interval);
            } else {
                timerEl.textContent = `Redirecting back in ${counter} seconds…`;
            }
        }, 1000);
    </script>
</body>
</html>
