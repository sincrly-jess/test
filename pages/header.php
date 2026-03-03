<?php
// header.php
// Contains the navbar and logo used across logged-in pages
?>


<nav class="navbar">
    <div class="nav-left">
        <button class="menu-toggle" type="button" aria-label="Open menu">
            <i class="fa-solid fa-bars"></i>
        </button>
    </div>
    <div class="nav-center">
        <a class="logo-placeholder" href="?page=logged_in_page">
            <img src="Bullseye.png" alt="Bullseye">
        </a>
    </div>
    <div class="nav-right">
        <div class="profile-trigger" id="profileMenuBtn">
            <span class="username" id="profileUsername"><?php echo $user_data['username']; ?></span>
            <div class="avatar">
                <img src="<?php echo $avatar_url; ?>" alt="Avatar" id="profileAvatar">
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
            <a href="?page=wallet" class="dropdown-item">
                <i class="fa-solid fa-wallet"></i> Wallet
            </a>
            <a href="#settings" class="dropdown-item">
                <i class="fa-solid fa-gear"></i> Settings
            </a>
            <a href="?page=homepage" class="dropdown-item logout">
                <i class="fa-solid fa-arrow-right-from-bracket"></i> Log Out
            </a>
        </div>
    </div>


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const profileBtn = document.getElementById('profileMenuBtn');
            const dropdown = document.getElementById('profileDropdown');

            profileBtn.addEventListener('click', function(event) {
                dropdown.classList.toggle('show');
                event.stopPropagation(); 
            });

            window.addEventListener('click', function(event) {
                if (!profileBtn.contains(event.target) && !dropdown.contains(event.target)) {
                    dropdown.classList.remove('show');
                }
            });
        });
    </script>

</nav>