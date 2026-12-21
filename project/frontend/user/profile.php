<?php
require_once "../../backend/security/user_check.php";
?>

<!doctype html>
<!--
=================================
* Filename : profile.html
* Date : 18/10/2026
* Author : (add your name)
* Description : The Profile page: cover, numbers, overview and badges
=================================
-->
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
    <title>Fun Collectors | Profile</title>

    <!-- FONT -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700&display=swap" rel="stylesheet" />

    <!-- CSS: shared files first, then the file of this page (each file uses the ones above it) -->
    <link rel="stylesheet" href="css/base.css" />
    <link rel="stylesheet" href="css/layout.css" />
    <link rel="stylesheet" href="css/components.css" />
    <link rel="stylesheet" href="css/effects.css" />
    <link rel="stylesheet" href="css/profile.css?v=3" />
</head>

<body class="splash-on">
    <!-- 1. OPENING PICTURE (filled by js/effects.js, then wipes left) -->
    <div id="splash" aria-hidden="true"></div>

    <!-- BACKGROUND: small leaves moving slowly behind the page (made by js/effects.js) -->
    <div id="leaves" aria-hidden="true"></div>

    <!-- 2. TOP BAR: logo, points, notifications, user (same in every page) -->
    <header class="topbar">
        <a class="brand" href="index.php">
            <span class="logo">
                <img id="logoPic" src="" alt="Fun Collectors logo" />
            </span>
            Fun Collectors
        </a>

        <div class="top-right">
            <span class="points-pill" title="Points to spend">
                <p>Points to Spend</p>
                <span id="ptsText">0</span>
            </span>

            <button class="icon-btn" id="bellBtn" aria-label="Notifications">
                <img src="../images/notification.png" alt="Notification">
            </button>

            <div class="user-wrap">
                <button
                    class="user"
                    id="userBtn"
                    aria-haspopup="true"
                    aria-expanded="false">
                    <span class="avatar"><span id="userInitial"></span><img id="userPic" alt="Profile picture" onerror="this.remove()" /></span>
                    <span class="user-name" id="userName">Loading...</span>
                    <img src="../images/dropdown.png" alt="Drop Down Menu">
                </button>
                <div class="menu" id="userMenu" hidden>
                    <div class="menu-info">
                        <b id="menuRank"></b><span class="muted" id="menuPts"></span>
                    </div>
                    <a href="../auth/index.html">Log out</a>
                </div>
            </div>
        </div>
    </header>

    <!-- 3. MENU: sidebar on a computer, bar at the bottom on a tablet or phone (same in every page) -->
    <nav class="sidebar" aria-label="Dashboard">
        <p>Challenge & Submission</p>
        <a href="index.php">
            <img src="../images/challenge.png" alt="Challenges">
            Challenge
        </a>
        <a href="history.php">
            <img src="../images/history.png" alt="History">
            History
        </a>
        <br>
        <br>
        <p>Fun Collectors Hub</p>
        <a href="achievement.php">
            <img src="../images/badge.png" alt="Achievement">
            Achievements
        </a>
        <a href="rewards.php">
            <img src="../images/reward.png" alt="Reward">
            Rewards
        </a>
        <a href="leaderboard.php">
            <img src="../images/leaderboard.png" alt="Leaderboard">
            Leaderboard
        </a>

        <br>
        <br>
        <p>Account</p>
        <a href="profile.php" class="active" aria-current="page">
            <img src="../images/profile.png" alt="Profile">
            Profile
        </a>
        <a href="../auth/index.html">
            <img src="../images/logout.png" alt="Log Out">
            Log Out
        </a>
    </nav>


    <main class="main">
        <div class="container">
            <!-- 4. TOP BANNER: points and rank (filled by js/common.js) -->
            <section class="hero fade" id="hero"></section>

            <!-- 5. PAGE TITLE + SEARCH -->
            <div class="page-head">
                <div>
                    <h1>Profile</h1>
                    <p class="muted">Your details, activity and badges.</p>
                </div>
                <div class="toast" id="toast" role="status" aria-live="polite"></div>
                <label class="search">
                    <img src="../images/search.png" alt="Search">
                    <input id="search" type="search" placeholder="Search this page" aria-label="Search this page" />
                </label>
            </div>

            <!-- ============ PAGE CONTENT: PROFILE ============ -->

            <section class="card profile-card fade">
                <div class="cover" id="cover"></div>

                <div class="profile-body">
                    <div class="stat-group" id="statsLeft"></div>

                    <div class="who">
                        <div class="avatar-xl" id="profileAvatar"></div>
                        <h2 id="profileName"></h2>
                        <div id="profileRole"></div>
                    </div>

                    <div class="stat-group stat-group--right" id="statsRight"></div>
                </div>

                <div class="profile-tabs" role="tablist" aria-label="Profile sections">
                    <button class="ptab" role="tab" data-tab="overview" aria-selected="true">
                        <img src="../images/profile.png" alt="">
                        Overview
                    </button>
                </div>
            </section>

            <section id="tab-overview">
                <div class="two-col">
                    <div class="card">
                        <h2>About</h2>
                        <dl class="about" id="aboutList"></dl>
                        <button type="button" id="btnEdit" class="btn">Edit Profile</button>
                    </div>
                </div>
            </section>
        </div>
    </main>

    <dialog id="editDialog" aria-labelledby="editTitle">
        <form class="modal-form" action="../../backend/api/profile.php" method="POST">
            <input type="hidden" name="_method" value="PUT">

            <div class="modal-head">
                <h2 id="editTitle">Edit Profile</h2>
                <button type="button" id="dialogEditClose" class="modal-x" aria-label="Close">✕</button>
            </div>

            <div class="modal-body">
                <div class="field--full photo-row">
                    <div class="photo-circle">
                        <span id="dlgInitial"></span>
                        <img id="dlgPic" alt="Profile picture" hidden>
                    </div>
                    <div>
                        <button type="button" id="btnPic" class="modal-btn modal-btn--ghost">Change Photo</button>
                        <input type="file" id="picInput" accept="image/jpeg,image/png,image/webp" hidden>
                        <small class="pic-msg" id="picMsg"></small>
                    </div>
                </div>

                <div class="field">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" placeholder="Username" required>
                </div>

                <div class="field">
                    <label for="tp_number">TP Number</label>
                    <input type="text" id="tp_number" name="tp_number" pattern="TP[0-9]{6}"
                        placeholder="TP012345" title="TP followed by 6 digits, for example TP012345" required>
                </div>

                <div class="field field--full">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="Email" required>
                </div>

                <div class="field">
                    <label for="age">Age</label>
                    <input type="number" id="age" name="age" placeholder="Age" min="18" max="40" required>
                </div>

                <div class="field">
                    <label for="course">Course</label>
                    <input type="text" id="course" name="course" placeholder="Course" required>
                </div>
            </div>

            <div class="modal-foot">
                <button type="button" id="dialogEditCancel" class="modal-btn modal-btn--ghost">Cancel</button>
                <button type="submit" class="modal-btn modal-btn--primary">Save</button>
            </div>
        </form>
    </dialog>


    <!-- JAVASCRIPT: loaded in this order (each file uses the ones above it) -->
    <script src="js/user.js"></script>
    <script src="js/profile.js?v=3"></script>
</body>

</html>