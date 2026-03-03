<?php

session_start();


$user_data = [
    'username' => $_SESSION['username'] ?? 'Guest',
];

$avatar_url = "https://ui-avatars.com/api/?name=" . urlencode($user_data['username']) . "&background=random&color=fff";

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wheel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --bg-dark: #121212;
            --accent-red: #ed1414;
            --box-bg: #383838; /* The specific grey from your screenshot */
            --text-main: #ffffff;
        }

        body {
            margin: 0;
            padding: 0;
            background: radial-gradient(circle at top center, #4a0000 0%, var(--bg-dark) 40%);
            background-color: var(--bg-dark);
            color: var(--text-main);
            font-family: Tahoma, Roboto, sans-serif;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        /* --- Main Game Viewport --- */
        .game-viewport {
            width: 100%;
            max-width: 900px;
            aspect-ratio: 16 / 9;
            background: radial-gradient(circle, #444 0%, #222 100%);
            border: 3px solid #000;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.8);
        }

        /* --- Loading State --- */
        .game-card {
            width: 120px;
            height: 120px;
            background: linear-gradient(180deg, #fcd34d, #f59e0b, #ef4444);
            border-radius: 15px;
            margin-bottom: 20px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.5);
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: 900;
            color: white;
            text-align: center;
            border: 2px solid rgba(255, 255, 255, 0.2);
        }

        .loading-label {
            color: var(--accent-red);
            font-weight: 900;
            font-size: 1.2rem;
            font-style: italic;
            letter-spacing: 2px;
            animation: pulse 1.5s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(0.98); }
        }

        /* --- The specific Info Box --- */
        .game-info-box {
            position: absolute;
            bottom: -50px; /* Positions it hanging just below the main screen */
            left: -3px; /* Aligns with the border */
            background-color: var(--box-bg);
            border: 3px solid #000;
            padding: 10px 15px;
            display: flex;
            align-items: center;
            gap: 15px;
            font-size: 1rem;
        }

        /* --- Interactive Buttons --- */
        .action-btn {
            background: none;
            border: none;
            color: white;
            display: flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 1rem;
            transition: background-color 0.2s ease;
        }

        .action-btn:hover {
            background-color: rgba(255, 255, 255, 0.2);
        }

        .action-btn svg {
            width: 18px;
            height: 18px;
            fill: none;
            stroke: currentColor;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        /* --- Active Button States --- */
        
        /* Heart icon turns red */
        #favoriteBtn.active svg {
            fill: var(--accent-red);
            stroke: var(--accent-red);
        }

        /* Thumbs up icon turns green */
        #likeBtn.active svg {
            fill: #22c55e; /* Bright green */
            stroke: #22c55e;
        }

        /* Optional: Adds a smooth color transition and a little 'pop' effect when clicked */
        .action-btn svg {
            transition: fill 0.2s ease, stroke 0.2s ease, transform 0.2s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .action-btn.active svg {
            transform: scale(1.15);
        }

        /* Text Styling inside the box */
        .game-title {
            font-weight: bold;
            font-style: italic;
            font-size: 1.1rem;
            margin-left: 5px;
        }

        .stat {
            font-weight: bold;
            font-style: italic;
        }

        /* --- NAVIGATION BAR --- */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 30px;
        }

        .nav-left {
            display: flex;
            gap: 25px;
            font-size: 20px;
            color: var(--text-main);
        }

        .nav-left i {
            cursor: pointer;
            transition: color 0.2s;
        }
        
        .nav-left i:hover {
            color: var(--text-muted);
        }

        .nav-center .logo-placeholder {
            font-size: 22px;
            font-weight: 800;
            font-style: italic;
            border-bottom: 2px solid var(--accent-red);
            text-transform: uppercase;
        }

        .nav-center .logo-placeholder img {
            width: 65px;
            max-height: 45px;
            object-fit: cover;
            display: block;
        }

        /* Profile & Dropdown Styles */
        .nav-right {
            position: relative;
        }

        .profile-trigger {
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
            padding: 5px;
            border-radius: 20px;
            transition: background 0.2s;
        }

        .profile-trigger:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }

        .username {
            font-size: 15px;
            color: var(--text-muted);
        }

        .avatar {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            overflow: hidden;
            border: 2px solid transparent;
        }

        .avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Dropdown Menu */
        .profile-dropdown {
            position: absolute;
            top: 110%;
            right: 0;
            background-color: #2a2a2a;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            width: 200px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.5);
            display: none; 
            flex-direction: column;
            overflow: hidden;
            z-index: 100;
        }

        .profile-dropdown.show {
            display: flex; 
        }

        .dropdown-item {
            padding: 12px 20px;
            color: var(--text-main);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            transition: background 0.2s;
            border-bottom: 1px solid var(--border-color);
        }

        .dropdown-item:last-child {
            border-bottom: none;
        }

        .dropdown-item:hover {
            background-color: #383838;
        }

        .dropdown-item i {
            width: 16px;
            text-align: center;
            color: var(--text-muted);
        }

        .dropdown-item.logout {
            color: #ff4a4a;
        }
        .dropdown-item.logout i {
            color: #ff4a4a;
        }

        .main-content {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: calc(80vh - 60px); /* adjust if navbar height differs */
            padding: 12px;
        }

        /* --- Wheel Game Styles --- */
        .wheel-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 20px;
        }
        .wheel-wrapper {
            position: relative;
            width: clamp(260px, 62vw, 460px);
            height: clamp(260px, 62vw, 460px);
            margin: 0 auto; /* ensure centered if parent grows */
            transition: width 0.25s ease, height 0.25s ease;
        }

        /* container used by multiple games; inner content holds wheel/coin etc */
        .game-inner {
            display: flex;
            flex-direction: column;
            background: radial-gradient(circle, #2a2a2a 0%, #111 100%);
            align-items: center;
            gap: 20px;
            width: 100%;
        }
        /* sidebar on right inside viewport */
        .game-sidebar {
            position: absolute;
            top: 50%;
            right: 20px;
            transform: translateY(-50%);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 15px;
            color: #999999; /* general text white */
            font-size: 1rem;
        }
        .game-sidebar h2 {
            color: #ccff00;
            letter-spacing: 3px;
            margin: 0 0 5px 0;
            font-size: 1.4rem;
        }
        #wheelCanvas {
            border: 4px solid #000;
            border-radius: 50%;
            background: #222;
            width: 100%;
            height: 100%;
            transition: width 0.25s ease, height 0.25s ease;
        }
        .pointer {
            position: absolute;
            top: 50%;
            right: 0;
            transform: translate(50%, -50%);
            font-size: 3rem;
            color: var(--accent-red);
            pointer-events: none;
        }
        #spinButton {
            padding: 10px 20px;
            font-size: 1.2rem;
            cursor: pointer;
            background: var(--accent-red);
            color: #fff;
            border: none;
            border-radius: 5px;
            transition: background 0.2s;
        }

        .game-viewport,
        .game-inner,
        .game-sidebar,
        .game-info-box,
        #result,
        #coinDisplay,
        #spinButton {
            transition: all 0.25s ease;
        }

        @media (max-width: 980px) {
            .game-viewport {
                max-width: min(900px, 95vw);
            }

            .game-sidebar {
                right: 10px;
                gap: 12px;
                font-size: 0.95rem;
            }

            .game-sidebar h2 {
                font-size: 1.2rem;
                letter-spacing: 2px;
            }

            #spinButton {
                font-size: 1rem;
                padding: 8px 16px;
            }
        }

        @media (max-width: 760px) {
            .main-content {
                min-height: auto;
                padding: 10px;
            }

            .game-viewport {
                aspect-ratio: auto;
                padding: 16px 12px 80px;
            }

            .game-inner {
                width: 100%;
            }

            .game-sidebar {
                position: static;
                transform: none;
                flex-direction: row;
                flex-wrap: wrap;
                justify-content: center;
                margin-top: 10px;
                gap: 10px 14px;
            }

            .game-sidebar h2 {
                width: 100%;
                text-align: center;
                margin-bottom: 2px;
            }

            .pointer {
                font-size: 2.4rem;
            }

            #result {
                font-size: 1.1rem;
                text-align: center;
            }

            .game-info-box {
                left: 50%;
                transform: translateX(-50%);
                bottom: -46px;
                max-width: calc(100% - 20px);
                gap: 10px;
                font-size: 0.92rem;
                padding: 8px 10px;
            }

            .game-title {
                font-size: 1rem;
            }
        }
        #spinButton:hover {
            background: #c11313;
        }
        #result {
            margin-top: 15px;
            font-size: 1.3rem;
            font-weight: bold;
            min-height: 1.4em;
        }
        #result.shake {
            animation: resultShake 0.45s ease-in-out;
        }
        @keyframes resultShake {
            0% { transform: translateX(0); }
            20% { transform: translateX(-8px); }
            40% { transform: translateX(8px); }
            60% { transform: translateX(-6px); }
            80% { transform: translateX(6px); }
            100% { transform: translateX(0); }
        }

    </style>
</head>
<body>


    <?php include __DIR__ . "/side_menu.html"; ?>
    <?php include __DIR__ . "/header.php"; ?>


    <main class="main-content">
        <div class="game-viewport">
            <div class="game-inner">
                <div class="wheel-wrapper">
                    <div class="pointer">&#9668;</div>
                    <canvas id="wheelCanvas" width="440" height="440"></canvas>
                </div>
                <div id="result"></div>
            </div>
            <div class="game-sidebar">
                <h2>Wheel</h2>
                <div id="coinDisplay">Your coins: 30</div>
                <button id="spinButton">Spin</button>
                <div>COSTS 10 COINS</div>
            </div>

            <!-- Info box (favorite/like) remains beneath inner content -->
            <div class="game-info-box">
                <button class="action-btn" id="favoriteBtn" title="Favorite">
                    <svg viewBox="0 0 24 24">
                        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                    </svg>
                </button>

                <button class="action-btn" id="likeBtn" title="Like">
                    <svg viewBox="0 0 24 24">
                        <path d="M14 9V5a3 3 0 0 0-3-3l-4 9v11h11.28a2 2 0 0 0 2-1.7l1.38-9a2 2 0 0 0-2-2.3zM7 22H4a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2h3"></path>
                    </svg>
                </button>

                <span class="game-title">Wheel</span>
                <span class="stat">0 Like</span>
            </div>
        </div>
    </main>

    <script>
        // --- Wheel game logic ---
        const canvas = document.getElementById('wheelCanvas');
        const ctx = canvas.getContext('2d');
        const segments = [
            '-10 coins', '-20 coins', '+30 coins', 'Try Again', '+1 coin', '+50 coins'
        ];
        // track user coins locally (could be fetched from backend)
        let coinCount = 11;
        const SPIN_COST = 10;
        const coinDisplay = document.getElementById('coinDisplay');
        coinDisplay.innerText = 'Your coins: ' + coinCount;
        const colors = [
            '#f44336', '#e91e63', '#9c27b0', '#2196f3', '#4caf50', '#571a65'
        ];
        let centerX = 0;
        let centerY = 0;
        let radius = 0;
        let currentAngle = 0;
        let isSpinning = false;

        function drawCurrentState() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            ctx.save();
            ctx.translate(centerX, centerY);
            ctx.rotate(currentAngle);
            ctx.translate(-centerX, -centerY);
            drawWheel();
            ctx.restore();
        }

        function resizeWheel() {
            const wrapper = canvas.parentElement;
            const wrapperSize = Math.floor(wrapper.getBoundingClientRect().width);
            const safeSize = Math.max(220, wrapperSize);
            const dpr = window.devicePixelRatio || 1;
            canvas.width = Math.floor(safeSize * dpr);
            canvas.height = Math.floor(safeSize * dpr);
            ctx.setTransform(1, 0, 0, 1, 0, 0);
            ctx.scale(dpr, dpr);
            centerX = safeSize / 2;
            centerY = safeSize / 2;
            radius = safeSize / 2 - 10;
            drawCurrentState();
        }

        function drawWheel() {
            const segCount = segments.length;
            const angle = 2 * Math.PI / segCount;
            for (let i = 0; i < segCount; i++) {
                ctx.beginPath();
                ctx.moveTo(centerX, centerY);
                ctx.arc(centerX, centerY, radius, i * angle, (i + 1) * angle);
                ctx.closePath();
                ctx.fillStyle = colors[i % colors.length];
                ctx.fill();
                ctx.save();
                ctx.translate(centerX, centerY);
                ctx.rotate(i * angle + angle / 2);
                ctx.textAlign = 'right';
                ctx.fillStyle = '#fff';
                ctx.font = '16px sans-serif';
                ctx.fillText(segments[i], radius - 10, 0);
                ctx.restore();
            }
        }

        resizeWheel();

        function easeOutCubic(t) {
            return 1 - Math.pow(1 - t, 3);
        }

        function spin() {
            if (isSpinning) return;

            if (coinCount < SPIN_COST) {
                const resultEl = document.getElementById('result');
                resultEl.textContent = 'Not enough coins to spin.';
                resultEl.style.color = '#ff4a4a';
                resultEl.classList.remove('shake');
                void resultEl.offsetWidth;
                resultEl.classList.add('shake');
                return;
            }

            coinCount -= SPIN_COST;
            coinDisplay.innerText = 'Your coins: ' + coinCount;
            isSpinning = true;
            const spinAngle = Math.random() * Math.PI * 10 + Math.PI * 10; // 10‑20 rotations
            const duration = 5000;
            const start = performance.now();
            const startAngle = currentAngle;

            function animate(time) {
                const elapsed = time - start;
                const progress = Math.min(elapsed / duration, 1);
                const angle = startAngle + spinAngle * easeOutCubic(progress);
                currentAngle = angle;
                drawCurrentState();
                if (progress < 1) {
                    requestAnimationFrame(animate);
                } else {
                    isSpinning = false;
                    showResult();
                }
            }
            requestAnimationFrame(animate);
        }

        function showResult() {
            const normalized = currentAngle % (2 * Math.PI);
            const segAngle = 2 * Math.PI / segments.length;
            // pointer at top (0 rad) corresponds to segment 0 after rotating canvas clockwise
            const index = Math.floor((segments.length - normalized / segAngle) % segments.length);
            const resultText = segments[index];
            document.getElementById('result').textContent = 'You got: ' + resultText;
            document.getElementById('result').style.color = '#ffffff';
            // adjust coinCount if the segment contains a +/- value
            const match = resultText.match(/([+-]\d+)/);
            if (match) {
                coinCount += parseInt(match[1], 10);
                if (coinCount < 0) coinCount = 0;
                coinDisplay.innerText = 'Your coins: ' + coinCount;
            }
        }

        document.getElementById('spinButton').addEventListener('click', spin);

        // keep favorite/like button behavior
        const favoriteBtn = document.getElementById('favoriteBtn');
        const likeBtn = document.getElementById('likeBtn');
        favoriteBtn.addEventListener('click', () => {
            favoriteBtn.classList.toggle('active');
        });
        likeBtn.addEventListener('click', () => {
            likeBtn.classList.toggle('active');
        });

        let resizeTimer;
        window.addEventListener('resize', () => {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(resizeWheel, 60);
        });
    </script>

</body>
</html>