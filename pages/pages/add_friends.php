<?php
session_start();

$error = '';
$user = [
    'username' => $_SESSION['username'] ?? 'Guest',
    'email' => $_SESSION['email'] ?? ''
];

$avatar_url = "https://ui-avatars.com/api/?name=" . urlencode($user['username']) . "&background=random&color=fff";
$can_use = isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true;

if (!$can_use) {
    $error = "You need to log in.";
}

// Friends list is loaded via backend endpoints.
$friends = [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Friends - Bullseye</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
/* --- CSS STYLES --- */
:root {
    --bg-dark: #121212;
    --card-bg: #1e1e1e;
    --accent-red: #eb1414;
    --text-white: #ffffff;
    --text-grey: #a0a0a0;
    --success-green: #2ecc71;
    --online-green: #27ae60;
}

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    padding: 0;
    background-color: var(--bg-dark);
    color: var(--text-white);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* Top Navigation Bar */
.navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 30px;
    background-color: transparent;
}

.nav-left i {
    font-size: 20px;
    margin-right: 20px;
    cursor: pointer;
    color: var(--text-white);
    transition: color 0.3s;
}

.nav-left i:hover {
    color: var(--accent-red);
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

/* Main Container */
.container {
    max-width: 900px;
    margin: 0 auto;
    padding: 20px;
}

h1 {
    text-align: center;
    margin-bottom: 30px;
    font-size: 32px;
}

/* Search Section */
.search-section {
    background-color: var(--card-bg);
    border-radius: 12px;
    padding: 25px;
    margin-bottom: 30px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.3);
}

.search-header {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 20px;
}

.search-header h2 {
    margin: 0;
    font-size: 20px;
    color: var(--text-white);
}

.search-header i {
    color: var(--accent-red);
    font-size: 20px;
}

.search-box {
    display: flex;
    gap: 10px;
    margin-bottom: 15px;
}

.search-input {
    flex: 1;
    padding: 12px 15px;
    background-color: #2a2a2a;
    border: 1px solid #333;
    border-radius: 8px;
    color: var(--text-white);
    font-size: 14px;
}

.search-input:focus {
    outline: none;
    border-color: var(--accent-red);
}

.search-btn {
    padding: 12px 25px;
    background-color: var(--accent-red);
    border: none;
    border-radius: 8px;
    color: var(--text-white);
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.3s;
}

.search-btn:hover {
    background-color: #bc1010;
}

.search-results {
    margin-top: 20px;
    display: none;
}

.search-results.active {
    display: block;
}

.requests-section {
    background-color: var(--card-bg);
    border-radius: 12px;
    padding: 25px;
    margin-bottom: 30px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.3);
}

.requests-list {
    margin-top: 15px;
}

.user-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 15px;
    background-color: #2a2a2a;
    border-radius: 8px;
    margin-bottom: 10px;
    transition: background-color 0.2s;
}

.user-item:hover {
    background-color: #333;
}

.user-info {
    display: flex;
    align-items: center;
    gap: 15px;
}

.user-avatar {
    width: 45px;
    height: 45px;
    border-radius: 50%;
    object-fit: cover;
}

.user-name {
    font-size: 16px;
    font-weight: 500;
}

.add-btn {
    padding: 8px 20px;
    background-color: var(--success-green);
    border: none;
    border-radius: 6px;
    color: var(--text-white);
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.3s;
}

.add-btn:hover {
    background-color: #27ae60;
}

.remove-btn {
    padding: 8px 20px;
    background-color: #95a5a6;
    border: none;
    border-radius: 6px;
    color: var(--text-white);
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.3s;
}

.remove-btn:hover {
    background-color: #7f8c8d;
}

/* Friends List Section */
.friends-section {
    background-color: var(--card-bg);
    border-radius: 12px;
    padding: 25px;
    margin-bottom: 30px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.3);
}

.section-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 20px;
}

.section-title {
    display: flex;
    align-items: center;
    gap: 12px;
}

.section-title h2 {
    margin: 0;
    font-size: 20px;
}

.section-title i {
    color: var(--accent-red);
    font-size: 20px;
}

.friend-count {
    background-color: var(--accent-red);
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
}

.friend-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 15px;
    background-color: #2a2a2a;
    border-radius: 8px;
    margin-bottom: 10px;
}

.friend-info {
    display: flex;
    align-items: center;
    gap: 15px;
}

.status-indicator {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background-color: #95a5a6;
    position: absolute;
    bottom: 2px;
    right: 2px;
    border: 2px solid #2a2a2a;
}

.status-indicator.online {
    background-color: var(--online-green);
}

.avatar-wrapper {
    position: relative;
}

.friend-status {
    font-size: 13px;
    color: var(--text-grey);
}

.friend-status.online {
    color: var(--online-green);
}

.empty-state {
    text-align: center;
    padding: 30px;
    color: var(--text-grey);
}

.empty-state i {
    font-size: 48px;
    margin-bottom: 15px;
    opacity: 0.5;
}

@media (max-width: 768px) {
    .container {
        padding: 15px;
    }

    h1 {
        font-size: 24px;
    }

    .search-box {
        flex-direction: column;
    }

    .search-btn {
        width: 100%;
    }
}
</style>
</head>
<body>

<!-- Navigation Bar -->
<nav class="navbar">
<div class="nav-left">
<a href="?page=profile_page" style="color: white; text-decoration: none; font-size: 20px;">
<i class="fa-solid fa-arrow-left"></i>
</a>
</div>
<div class="nav-right">
<div class="profile-trigger" id="profileMenuBtn">
<span class="username"><?php echo htmlspecialchars($user['username']); ?></span>
<div class="avatar">
<img src="<?php echo $avatar_url; ?>" alt="Avatar">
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

<!-- Main Content -->
<div class="container">
<?php if (!empty($error)): ?>
<div class="alert alert-error"><?php echo $error; ?></div>
<?php endif; ?>
<h1>Add Friends</h1>

<!-- Search Section -->
<div class="search-section">
<div class="search-header">
<i class="fa-solid fa-magnifying-glass"></i>
<h2>Search for People</h2>
</div>
<div class="search-box">
<input type="text" class="search-input" id="searchInput" placeholder="Enter username to search..." maxlength="50" <?php echo $can_use ? '' : 'disabled'; ?>>
<button class="search-btn" onclick="searchUsers()" <?php echo $can_use ? '' : 'disabled'; ?>>
<i class="fa-solid fa-search"></i> Search
</button>
</div>
<div class="search-results" id="searchResults">
<!-- Search results will appear here -->
</div>
</div>

<!-- Friend Requests -->
<div class="requests-section">
<div class="section-header">
<div class="section-title">
<i class="fa-solid fa-user-clock"></i>
<h2>Friend Requests</h2>
</div>
<span class="friend-count" id="requestsCount">0</span>
</div>
<div class="requests-list" id="requestsList">
<div class="empty-state">
<i class="fa-solid fa-user-group"></i>
<p>No pending requests.</p>
</div>
</div>
</div>

<!-- Friends List -->
<div class="friends-section">
<div class="section-header">
<div class="section-title">
<i class="fa-solid fa-users"></i>
<h2>My Friends</h2>
</div>
<span class="friend-count" id="friendsCount">0</span>
</div>
<div id="friendsList">
<div class="empty-state">
<i class="fa-solid fa-user-group"></i>
<p>No friends yet. Search for users above to add friends!</p>
</div>
</div>
</div>

</div>

<script>
// Profile Dropdown Logic
document.addEventListener('DOMContentLoaded', function() {
    const profileBtn = document.getElementById('profileMenuBtn');
    const dropdown = document.getElementById('profileDropdown');

    if (profileBtn && dropdown) {
        profileBtn.addEventListener('click', function(event) {
            dropdown.classList.toggle('show');
            event.stopPropagation();
        });

        window.addEventListener('click', function(event) {
            if (!profileBtn.contains(event.target) && !dropdown.contains(event.target)) {
                dropdown.classList.remove('show');
            }
        });
    }
});

const canUseFriends = <?php echo $can_use ? 'true' : 'false'; ?>;

function loadFriends() {
    if (!canUseFriends) {
        return;
    }

    fetch('backend/get_friends.php', {
        credentials: 'include'
    })
        .then(response => response.json())
        .then(data => {
            const listEl = document.getElementById('friendsList');
            const countEl = document.getElementById('friendsCount');

            if (!listEl || !countEl) {
                return;
            }

            if (!data || data.success !== true) {
                const message = data && (data.message || data.error) ? data.message || data.error : 'Unable to load friends.';
                listEl.innerHTML = `<div class="empty-state"><p>${message}</p></div>`;
                countEl.textContent = '0';
                return;
            }

            const friends = Array.isArray(data.friends) ? data.friends : [];
            countEl.textContent = String(friends.length);

            if (friends.length === 0) {
                listEl.innerHTML = '<div class="empty-state"><i class="fa-solid fa-user-group"></i><p>No friends yet. Search for users above to add friends!</p></div>';
                return;
            }

            let html = '';
            friends.forEach(friend => {
                const friendId = friend.id;
                const username = friend.username || '';
                const avatar = `https://ui-avatars.com/api/?name=${encodeURIComponent(username)}&background=random&color=fff`;

                html += `
                    <div class="friend-item">
                        <div class="friend-info">
                            <div class="avatar-wrapper">
                                <img src="${avatar}" alt="${username}" class="user-avatar">
                                <span class="status-indicator online"></span>
                            </div>
                            <div>
                                <div class="user-name">${username}</div>
                                <div class="friend-status online">Online</div>
                            </div>
                        </div>
                        <button class="remove-btn" onclick="removeFriend(${friendId}, '${username}')">
                            <i class="fa-solid fa-user-minus"></i> Remove
                        </button>
                    </div>
                `;
            });

            listEl.innerHTML = html;
        })
        .catch(() => {
            const listEl = document.getElementById('friendsList');
            if (listEl) {
                listEl.innerHTML = '<div class="empty-state"><p>Unable to load friends.</p></div>';
            }
        });
}

function loadFriendRequests() {
    if (!canUseFriends) {
        return;
    }

    fetch('backend/Get_friend_requests.php', {
        credentials: 'include'
    })
        .then(response => response.json())
        .then(data => {
            const listEl = document.getElementById('requestsList');
            const countEl = document.getElementById('requestsCount');

            if (!listEl || !countEl) {
                return;
            }

            if (!data || data.success !== true) {
                const message = data && (data.message || data.error) ? data.message || data.error : 'Unable to load requests.';
                listEl.innerHTML = `<div class="empty-state"><p>${message}</p></div>`;
                countEl.textContent = '0';
                return;
            }

            const requests = Array.isArray(data.requests) ? data.requests : [];
            countEl.textContent = String(requests.length);

            if (requests.length === 0) {
                listEl.innerHTML = '<div class="empty-state"><i class="fa-solid fa-user-group"></i><p>No pending requests.</p></div>';
                return;
            }

            let html = '';
            requests.forEach(request => {
                const senderId = request.sender_id;
                const username = request.username || '';
                const avatar = `https://ui-avatars.com/api/?name=${encodeURIComponent(username)}&background=random&color=fff`;

                html += `
                    <div class="user-item">
                        <div class="user-info">
                            <img src="${avatar}" alt="${username}" class="user-avatar">
                            <div class="user-name">${username}</div>
                        </div>
                        <button class="add-btn" onclick="addFriend(${senderId}, '${username}')">
                            <i class="fa-solid fa-check"></i> Accept
                        </button>
                    </div>
                `;
            });

            listEl.innerHTML = html;
        })
        .catch(() => {
            const listEl = document.getElementById('requestsList');
            if (listEl) {
                listEl.innerHTML = '<div class="empty-state"><p>Unable to load requests.</p></div>';
            }
        });
}

// Search Users (local search)
function searchUsers() {
    if (!canUseFriends) {
        return;
    }
    const searchInput = document.getElementById('searchInput');
    const searchResults = document.getElementById('searchResults');
    const query = searchInput.value.trim().toLowerCase();

    if (query === '') {
        searchResults.classList.remove('active');
        searchResults.innerHTML = '';
        return;
    }

    searchResults.classList.add('active');

    fetch(`backend/search_users.php?prefix=${encodeURIComponent(query)}`, {
        credentials: 'include'
    })
        .then(response => {
            if (!response.ok) {
                throw new Error('Search request failed');
            }
            return response.json();
        })
        .then(users => {
            if (Array.isArray(users) && users.length > 0) {
                let html = '';
                users.forEach(user => {
                    const userId = user.id || user.user_id;
                    const username = user.username || '';
                    const avatar = `https://ui-avatars.com/api/?name=${encodeURIComponent(username)}&background=random&color=fff`;

                    html += `
                        <div class="user-item">
                            <div class="user-info">
                                <img src="${avatar}" alt="${username}" class="user-avatar">
                                <div class="user-name">${username}</div>
                            </div>
                            <button class="add-btn" onclick="addFriend(${userId}, '${username}')">
                                <i class="fa-solid fa-user-plus"></i> Add
                            </button>
                        </div>
                    `;
                });
                searchResults.innerHTML = html;
            } else {
                searchResults.innerHTML = '<div class="empty-state"><p>No users found.</p></div>';
            }
        })
        .catch(() => {
            searchResults.innerHTML = '<div class="empty-state"><p>Search failed. Try again.</p></div>';
        });
}

// Add Friend
function addFriend(friendId, username) {
    if (!canUseFriends) {
        return;
    }

    const formData = new FormData();
    formData.append('friend_id', friendId);

    fetch('backend/add_friends.php', {
        method: 'POST',
        body: formData,
        credentials: 'include'
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                // Reload both lists instead of full page reload
                loadFriendRequests();
                loadFriends();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to add friend');
        });
}

// Remove Friend
function removeFriend(friendId, username) {
    if (!canUseFriends) {
        return;
    }
    if (confirm(`Are you sure you want to remove ${username} from your friends?`)) {
        alert('Remove functionality not yet available');
    }
}

// Allow search on Enter key
document.getElementById('searchInput').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        searchUsers();
    }
});

loadFriendRequests();
loadFriends();
</script>

</body>
</html>
