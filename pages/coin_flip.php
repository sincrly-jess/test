<?php
session_start();

// Get user data from session or use defaults
$user = [
    'username' => $_SESSION['username'] ?? 'Guest',
    'avatar_url' => $_SESSION['avatar_url'] ?? 'propic.jpg'
];

// Game ID for this game — change to match your games table
$game_id = 1;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Coin Flip Game - Bullseye</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>

/* ================= GLOBAL ================= */

:root {
    --bg-dark: #121212;
    --card-bg: #222222;
    --accent-red: #eb1414;
    --text-main: #ffffff;
    --text-muted: #999999;
    --border-color: #333333;
    --box-bg: #383838;
}

body {
    margin:0;
    padding:0;
    font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: radial-gradient(circle at top center, #4a0000 0%, var(--bg-dark) 40%);
    background-color: var(--bg-dark);
    color: var(--text-main);
    min-height: 100vh;
}

/* ================= NAVBAR ================= */

.navbar {
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:15px 30px;
}

.nav-left {
    display:flex;
    gap:25px;
    font-size:20px;
    color: var(--text-main);
    align-items:center;
}

.nav-left i {
    cursor:pointer;
    transition: color 0.2s;
}

.nav-left i:hover {
    color: var(--text-muted);
}

.nav-center .logo-placeholder {
    font-size:22px;
    font-weight:800;
    font-style:italic;
    border-bottom:2px solid var(--accent-red);
    text-transform:uppercase;
}

.nav-center .logo-placeholder img {
    width: 65px;
    max-height: 45px;
    object-fit: cover;
    display: block;
}

/* Profile */

.nav-right { 
    position:relative; 
}

.profile-trigger {
    display:flex;
    align-items:center;
    gap:12px;
    cursor:pointer;
    padding:5px;
    border-radius:20px;
    transition: background 0.2s;
}

.profile-trigger:hover {
    background:rgba(255,255,255,0.1);
}

.username {
    font-size:15px;
    color:var(--text-muted);
}

.avatar {
    width:35px;
    height:35px;
    border-radius:50%;
    overflow:hidden;
    border: 2px solid transparent;
}

.avatar img {
    width:100%;
    height:100%;
    object-fit:cover;
}

.profile-dropdown {
    position:absolute;
    top:110%;
    right:0;
    background:#2a2a2a;
    border:1px solid var(--border-color);
    border-radius:8px;
    width:200px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.5);
    display:none;
    flex-direction:column;
    overflow:hidden;
    z-index:100;
}

.profile-dropdown.show { 
    display:flex; 
}

.dropdown-item {
    padding:12px 20px;
    text-decoration:none;
    color:var(--text-main);
    font-size:14px;
    border-bottom:1px solid var(--border-color);
    display:flex;
    align-items:center;
    gap:10px;
    transition: background 0.2s;
}

.dropdown-item:last-child {
    border-bottom: none;
}

.dropdown-item:hover {
    background:#383838;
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

/* ================= MAIN CONTENT ================= */

.main-content {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: calc(80vh - 60px);
}

/* ================= GAME VIEWPORT ================= */

.game-viewport {
    width: 100%;
    max-width: 900px;
    aspect-ratio: 16 / 9;
    background: radial-gradient(circle, #2a2a2a 0%, #111 100%);
    border: 3px solid #000;
    position: relative;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    box-shadow: 0 10px 30px rgba(0,0,0,0.8);
}

/* ================= GAME INFO BOX ================= */

.game-info-box {
    position: absolute;
    bottom: -50px;
    left: -3px;
    background-color: var(--box-bg);
    border: 3px solid #000;
    padding: 10px 15px;
    display: flex;
    align-items: center;
    gap: 15px;
    font-size: 1rem;
}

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

.action-btn:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

.action-btn svg {
    width: 18px;
    height: 18px;
    fill: none;
    stroke: currentColor;
    stroke-width: 2;
    stroke-linecap: round;
    stroke-linejoin: round;
    transition: fill 0.2s ease, stroke 0.2s ease, transform 0.2s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}

.action-btn.active svg {
    transform: scale(1.15);
}

#favoriteBtn.active svg {
    fill: var(--accent-red);
    stroke: var(--accent-red);
}

#likeBtn.active svg {
    fill: #22c55e;
    stroke: #22c55e;
}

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

/* ================= COIN FLIP GAME ================= */

.game-inner {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px;
}

.game-inner h2 {
    color: #ccff00;
    letter-spacing: 3px;
    margin: 0 0 5px 0;
}

.game-inner h3 {
    margin: 0;
    font-size: 1rem;
    color: var(--text-muted);
}

.coin-container {
    perspective: 1000px;
    width: 120px;
    height: 120px;
    margin: 10px auto;
    cursor: pointer;
}

.coin-container:hover .coin-side {
    box-shadow: 0 0 18px #ccff00, 0 4px 8px rgba(0,0,0,0.3);
}

.coin {
    width: 100%;
    height: 100%;
    position: relative;
    transform-style: preserve-3d;
    transition: transform 1s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}

.coin-side {
    width: 100%;
    height: 100%;
    position: absolute;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    font-weight: bold;
    backface-visibility: hidden;
    box-shadow: 0 4px 8px rgba(0,0,0,0.3);
}

.coin-win {
    background: linear-gradient(45deg, #00ff00, #00aa00);
    color: black;
}

.coin-loss {
    background: linear-gradient(45deg, #ff0000, #aa0000);
    color: white;
    transform: rotateY(180deg);
}

input {
    background: #222;
    border: 2px solid #ccff00;
    color: white;
    padding: 10px;
    border-radius: 8px;
    width: 200px;
    font-size: 1rem;
    text-align: center;
}

input:focus {
    outline: none;
    box-shadow: 0 0 8px #ccff00;
}

#resultText {
    font-size: 1.1rem;
    font-weight: bold;
    min-height: 1.5em;
    margin: 0;
}

</style>
</head>

<body>

<?php include __DIR__ . "/side_menu.html"; ?>

<!-- ================= NAVBAR ================= -->

<nav class="navbar">
    <div class="nav-left">
        <button class="menu-toggle" type="button" aria-label="Open menu">
            <i class="fa-solid fa-bars"></i>
        </button>
        <i class="fa-regular fa-bell"></i>
    </div>    
    
    <div class="nav-center">
        <a class="logo-placeholder" href="?page=logged_in_page">
            <img src="Bullseye.png" alt="Bullseye">
        </a>
    </div>
    
    <div class="nav-right">
        <div class="profile-trigger" id="profileMenuBtn">
            <span class="username"><?php echo htmlspecialchars($user['username']); ?></span>
            <div class="avatar">
                <img src="<?php echo $user['avatar_url']; ?>" alt="Profile Avatar">
            </div>
        </div>

        <div class="profile-dropdown" id="profileDropdown">
            <a href="?page=profile_page" class="dropdown-item">
                <i class="fa-regular fa-user"></i> My Profile
            </a>
            <a href="?page=edit_profile" class="dropdown-item">
                <i class="fa-regular fa-pen-to-square"></i> Edit Profile
            </a>
            <a href="?page=add_friends" class="dropdown-item">
                <i class="fa-solid fa-user-plus"></i> Add Friends
            </a>
            <a href="#wallet" class="dropdown-item">
                <i class="fa-solid fa-wallet"></i> Wallet
            </a>
            <a href="#settings" class="dropdown-item">
                <i class="fa-solid fa-gear"></i> Settings
            </a>
            <a href="?page=homepage" class="dropdown-item logout">
                <i class="fa-solid fa-arrow-right-from-bracket"></i> Sign Out
            </a>
        </div>
    </div>
</nav>

<!-- ================= GAME ================= -->

<main class="main-content">
    <div class="game-viewport">

        <div class="game-inner">
            <h2>COIN FLIP</h2>
            <h3>Your Coins: <span id="coinDisplay">Loading...</span></h3>

            <div class="coin-container" id="coinContainer" onclick="flipCoin()">
                <div class="coin" id="coin">
                    <div class="coin-side coin-win">WIN</div>
                    <div class="coin-side coin-loss">LOSS</div>
                </div>
            </div>

            <input type="number" id="betAmount" placeholder="Bet Amount">

            <h3 id="resultText"></h3>
        </div>

        <!-- Info box -->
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

            <span class="game-title">Coin Flip</span>
            <span class="stat" id="likeCountDisplay">— Likes</span>

        </div>

    </div>
</main>

<script>

const baseURL = "backend/";
const GAME_ID = <?php echo (int)$game_id; ?>;

// ============================================================
// Profile dropdown
// ============================================================

document.addEventListener('DOMContentLoaded', function () {

    const profileBtn = document.getElementById('profileMenuBtn');
    const dropdown   = document.getElementById('profileDropdown');

    profileBtn.addEventListener('click', function (event) {
        dropdown.classList.toggle('show');
        event.stopPropagation();
    });

    window.addEventListener('click', function (event) {
        if (!profileBtn.contains(event.target) && !dropdown.contains(event.target)) {
            dropdown.classList.remove('show');
        }
    });

    // Load coins + interactions on page ready
    loadCoins();
    loadInteractions();
});

// ============================================================
// Load coins
// ============================================================

async function loadCoins() {
    const res  = await fetch(baseURL + "Get_coins.php", { credentials: "include" });
    const data = await res.json();
    document.getElementById("coinDisplay").innerText =
        data.success ? data.coins : data.message;
}

// ============================================================
// Load like / favorite state + like count from backend
// ============================================================

async function loadInteractions() {
    try {
        const res  = await fetch(`${baseURL}get_game_interactions.php?game_id=${GAME_ID}`, {
            credentials: "include"
        });
        const data = await res.json();

        if (!data.success) return;

        // Restore active (liked/favorited) states
        if (data.user_liked)     document.getElementById('likeBtn').classList.add('active');
        if (data.user_favorited) document.getElementById('favoriteBtn').classList.add('active');

        // Show real like count
        updateLikeDisplay(data.likes);

    } catch (err) {
        console.error("Failed to load interactions:", err);
    }
}

function updateLikeDisplay(count) {
    document.getElementById('likeCountDisplay').innerText =
        count + (count === 1 ? ' Like' : ' Likes');
}

// ============================================================
// Like button
// ============================================================

document.getElementById('likeBtn').addEventListener('click', async function () {
    const btn = this;
    btn.disabled = true;

    try {
        const res  = await fetch(baseURL + "like_game.php", {
            method:      "POST",
            credentials: "include",
            headers:     { "Content-Type": "application/json" },
            body:        JSON.stringify({ game_id: GAME_ID })
        });
        const data = await res.json();

        if (data.success) {
            btn.classList.toggle('active', data.liked);

            // Re-fetch the updated like count
            const statsRes  = await fetch(`${baseURL}get_game_interactions.php?game_id=${GAME_ID}`, {
                credentials: "include"
            });
            const statsData = await statsRes.json();
            if (statsData.success) updateLikeDisplay(statsData.likes);
        }
    } catch (err) {
        console.error("Like request failed:", err);
    } finally {
        btn.disabled = false;
    }
});

// ============================================================
// Favorite button
// ============================================================

document.getElementById('favoriteBtn').addEventListener('click', async function () {
    const btn = this;
    btn.disabled = true;

    try {
        const res  = await fetch(baseURL + "favorite_game.php", {
            method:      "POST",
            credentials: "include",
            headers:     { "Content-Type": "application/json" },
            body:        JSON.stringify({ game_id: GAME_ID })
        });
        const data = await res.json();

        if (data.success) {
            btn.classList.toggle('active', data.favorited);
        }
    } catch (err) {
        console.error("Favorite request failed:", err);
    } finally {
        btn.disabled = false;
    }
});

// ============================================================
// Coin flip
// ============================================================

async function flipCoin() {

    const betAmount     = document.getElementById("betAmount").value;
    const coinContainer = document.getElementById("coinContainer");

    if (!betAmount || betAmount <= 0) {
        document.getElementById("resultText").innerText = "Enter valid bet amount";
        return;
    }

    coinContainer.style.pointerEvents = "none";

    const coin       = document.getElementById("coin");
    const resultText = document.getElementById("resultText");

    resultText.innerText = "";

    // Reset animation
    coin.style.transition = "none";
    coin.style.transform  = "rotateY(0deg)";
    coin.offsetHeight; // force reflow

    coin.style.transition = "transform 2s cubic-bezier(0.33, 0.01, 0.24, 1)";

    const formData = new FormData();
    formData.append("bet_amount", betAmount);

    const res  = await fetch(baseURL + "flip_coins.php", {
        method:      "POST",
        body:        formData,
        credentials: "include"
    });
    const data = await res.json();

    const userWon               = data.won || data.result === "win" || data.result === "Won";
    const numberOfCompleteFlips = 5 + Math.floor(Math.random() * 5);
    const baseRotation          = numberOfCompleteFlips * 360;
    const finalRotation         = userWon ? baseRotation : baseRotation + 180;

    coin.style.transform = `rotateY(${finalRotation}deg)`;

    setTimeout(() => {

        if (data.success) {
            if (userWon) {
                resultText.innerText   = "You won! +" + betAmount + " coins";
                resultText.style.color = "#00ff00";
            } else {
                resultText.innerText   = "You lost -" + betAmount + " coins";
                resultText.style.color = "#ff4444";
            }
            document.getElementById("coinDisplay").innerText = data.coins;
        } else {
            resultText.innerText   = data.message;
            resultText.style.color = "#ff4444";
        }

        coinContainer.style.pointerEvents = "auto";

    }, 2000);
}

</script>

</body>
</html>