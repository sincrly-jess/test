<?php
session_start();

// --- FRONTEND DATA (placeholders) ---
$user_data = [
    'username'      => $_SESSION['username'] ?? 'Guest',
    'rank'          => 20,
    'coins'         => '247,850',
    'highest_win'   => '15,420',
    'bets_placed'   => '1,842',
    'favorite_game' => 'Blackjack',
    'win_rate'      => '68',
    'total_wins'    => '1,253',
    'total_losses'  => '589'
];

$avatar_url = "https://ui-avatars.com/api/?name=" . urlencode($user_data['username']) . "&background=random&color=fff";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Player Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* --- CSS STYLES --- */
        :root {
            --bg-dark: #121212;       /* Main background */
            --card-bg: #1e1e1e;       /* Card background */
            --accent-red: #e50914;    /* The specific red from image */
            --text-white: #ffffff;
            --text-grey: #a0a0a0;
        }

        body {
            margin: 0;
            padding: 0;
            background: radial-gradient(circle at top center, #4a0000 0%, var(--bg-dark) 40%);
            background-color: var(--bg-dark);
            color: var(--text-white);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            box-sizing: border-box;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        /* Top Navigation Bar */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 30px;
            background-color: transparent; /* Seamless with body */
        }

        .nav-left i {
            cursor: pointer;
            transition: color 0.2s;
        }

        .nav-left i:hover {
            color: var(--text-muted);
        }

        .nav-center .logo-placeholder {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }
        .nav-center .logo-placeholder img {
            width: 65px;
            max-height: 45px;
            object-fit: cover;
            display: block;
        }

        .nav-left i {
            font-size: 20px;
            margin-right: 20px;
            cursor: pointer;
            color: var(--text-white);
        }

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
            color: var(--text-grey);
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

        .profile-dropdown {
            position: absolute;
            top: 110%;
            right: 0;
            background-color: #2a2a2a;
            border: 1px solid #333333;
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
            color: var(--text-white);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            transition: background 0.2s;
            border-bottom: 1px solid #333333;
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
            color: var(--text-grey);
        }

        .dropdown-item.logout {
            color: #ff4a4a;
        }

        .dropdown-item.logout i {
            color: #ff4a4a;
        }

        /* Main Layout */
        .container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 20px;
        }

        /* Profile Header Section */
        .profile-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .bio-text {
            margin: 12px auto 0;
            max-width: 520px;
            color: var(--text-grey);
            font-size: 14px;
            line-height: 1.5;
        }

        .big-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 4px solid #333;
            margin: 0 auto 15px;
            overflow: hidden;
            background-color: #444;
        }

        .big-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .rank-badge {
            background-color: var(--accent-red);
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        /* Grid for Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: 1fr 1fr; /* 2 columns like screenshot */
            gap: 20px;
            margin-bottom: 20px;
        }

        .card {
            background-color: var(--card-bg);
            border-radius: 12px;
            padding: 25px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            box-shadow: 0 4px 6px rgba(0,0,0,0.3);
        }

        .card-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 15px;
        }

        .icon-box {
            background-color: var(--accent-red);
            width: 32px;
            height: 32px;
            border-radius: 6px; /* Slightly rounded corners */
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            font-size: 14px;
        }

        .card-label {
            color: var(--text-grey);
            font-size: 14px;
        }

        .card-value {
            font-size: 28px;
            font-weight: 700;
            margin-left: 2px;
        }

        /* Win Rate Section (Full Width) */
        .win-rate-card {
            background-color: var(--card-bg);
            border-radius: 12px;
            padding: 25px;
            margin-top: 20px;
        }

        .rate-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
        }

        .rate-title {
            color: var(--text-grey);
            font-size: 14px;
        }

        .rate-percent {
            font-size: 24px;
            font-weight: bold;
        }

        .rate-details {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            color: var(--text-grey);
            margin-bottom: 10px;
        }

        /* Progress Bar */
        .progress-track {
            width: 100%;
            height: 8px;
            background-color: #333; /* Dark track */
            border-radius: 4px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background-color: var(--accent-red);
            /* Width is set inline via PHP */
        }

        /* Responsive */
        @media (max-width: 600px) {
            .stats-grid {
                grid-template-columns: 1fr; /* Stack vertically on mobile */
            }
        }
    </style>
</head>
<body>

    <?php include __DIR__ . "/side_menu.html"; ?>

    <?php include __DIR__ . "/header.php"; ?>

    <div class="container">
        
        <div class="profile-header">
              <div class="big-avatar">
                  <img src="<?php echo $avatar_url; ?>" alt="Profile" id="profileAvatarLarge">
              </div>
            <div class="rank-badge">
                <i class="fa-solid fa-trophy"></i>
                Player Rank #<?php echo $user_data['rank']; ?>
            </div>
            <p class="bio-text" id="profileBio">No bio yet.</p>
        </div>

        <div class="stats-grid">
            
            <div class="card">
                <div class="card-header">
                    <div class="icon-box">
                        <i class="fa-solid fa-coins"></i>
                    </div>
                    <span class="card-label">Coins</span>
                </div>
                <div class="card-value"><?php echo $user_data['coins']; ?></div>
            </div>

            <div class="card">
                <div class="card-header">
                    <div class="icon-box">
                        <i class="fa-solid fa-chart-line"></i>
                    </div>
                    <span class="card-label">Highest Win</span>
                </div>
                <div class="card-value"><?php echo $user_data['highest_win']; ?></div>
            </div>

            <div class="card">
                <div class="card-header">
                    <div class="icon-box">
                        <i class="fa-solid fa-trophy"></i>
                    </div>
                    <span class="card-label">Bets Placed</span>
                </div>
                <div class="card-value"><?php echo $user_data['bets_placed']; ?></div>
            </div>

            <div class="card">
                <div class="card-header">
                    <div class="icon-box">
                        <i class="fa-solid fa-gamepad"></i>
                    </div>
                    <span class="card-label">Favorite Game</span>
                </div>
                <div class="card-value"><?php echo $user_data['favorite_game']; ?></div>
            </div>

        </div>

        <div class="win-rate-card">
            <div class="rate-header">
                <span class="rate-title">Win Rate</span>
                <span class="rate-percent"><?php echo $user_data['win_rate']; ?>%</span>
            </div>
            
            <div class="rate-details">
                <span>Wins: <?php echo $user_data['total_wins']; ?></span>
                <span>Losses: <?php echo $user_data['total_losses']; ?></span>
            </div>

            <div class="progress-track">
                <div class="progress-fill" style="width: <?php echo $user_data['win_rate']; ?>%;"></div>
            </div>
        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            fetch('backend/profile_data.php', {
                credentials: 'include'
            })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Profile request failed');
                    }
                    return response.json();
                })
                .then(data => {
                    if (!data || data.error) {
                        return;
                    }

                    const usernameEl = document.getElementById('profileUsername');
                    const avatarEl = document.getElementById('profileAvatar');
                    const avatarLargeEl = document.getElementById('profileAvatarLarge');
                    const bioEl = document.getElementById('profileBio');

                    if (data.username && usernameEl) {
                        usernameEl.textContent = data.username;
                    }

                    if (data.avatar_url) {
                        if (avatarEl) avatarEl.src = data.avatar_url;
                        if (avatarLargeEl) avatarLargeEl.src = data.avatar_url;
                    }

                    if (bioEl) {
                        if (data.bio && data.bio.trim() !== '') {
                            bioEl.textContent = data.bio;
                        } else {
                            bioEl.textContent = 'No bio yet.';
                        }
                    }
                })
                .catch(() => {
                    // Keep placeholders on failure.
                });
        });
    </script>

</body>
</html>