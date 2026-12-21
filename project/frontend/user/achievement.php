<?php
require_once "../../backend/security/user_check.php";
?>

<!doctype html>
<!--
=================================
* Filename : achieveemnt.php
* Date : 18/10/2026
* Author : (add your name)
* Description : The Badges page: the badge collection
=================================
-->
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
  <title>Fun Collectors | Badges</title>

  <!-- FONT -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700&display=swap" rel="stylesheet" />

  <!-- CSS: shared files first, then the file of this page (each file uses the ones above it) -->
  <link rel="stylesheet" href="css/base.css" />
  <link rel="stylesheet" href="css/layout.css" />
  <link rel="stylesheet" href="css/components.css" />
  <link rel="stylesheet" href="css/effects.css" />
  <link rel="stylesheet" href="css/badges.css" />
</head>

<body class="splash-on">

  <!-- BACKGROUND: small leaves moving slowly behind the page (made by js/effects.js) -->
  <div id="leaves" aria-hidden="true"></div>

  <header class="topbar">
    <a class="brand" href="index.php">
      <span class="logo">
        <img id="logoPic" src="" alt="Fun Collectors Logo">
      </span>
      Fun Collectors
    </a>

    <div class="top-right">
      <span class="points-pill points-pill--xp" title="Your total XP">
        <p>XP Points</p>
        <span id="xpText">0</span>
      </span>

      <span class="points-pill" title="Points to spend">
        <p>Points to Spend</p>
        <span id="ptsText">0</span>
      </span>

      <button class="icon-btn" id="bellBtn" aria-label="Notifications">
        <img src="../images/notification.png" alt="">
      </button>

      <div class="user-wrap">
        <button class="user" id="userBtn" aria-haspopup="true" aria-expanded="false">
          <span class="avatar"><span id="userInitial"></span><img id="userPic" alt="Profile picture" onerror="this.remove()" /></span>
          <span class="user-name" id="userName">Loading...</span>
          <img src="../images/dropdown.png" alt="Drop Down Menu">
        </button>

        <div class="menu" id="userMenu" hidden>
          <div class="menu-info"><b id="menuRank"></b><span class="muted" id="menuPts"></span></div>
          <button id="demoApprove" hidden>Demo: approve my pending photos</button>
          <!-- BACKEND: the logout should also end the session -->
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
    <a href="achievement.php" class="active" aria-current="page">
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
    <a href="profile.php">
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
      <section class="hero fade" id="hero"></section>

      <div class="page-head">
        <div>
          <h1>Achievements</h1>
          <p class="muted">Achievements you have unlocked.</p>
        </div>
        <label class="search">
          <img src="../images/search.png" alt="Search">
          <input id="search" type="search" placeholder="Search this page" aria-label="Search this page" />
        </label>
      </div>

      <!-- ============ PAGE CONTENT: BADGES ============ -->

      <!-- How many badges are collected -->
      <div class="card collection fade">
        <p id="collectionText"></p>
        <div class="bar">
          <div class="bar__fill" id="collectionFill"></div>
        </div>
      </div>

      <!-- Badge cards (filled by js/badges.js) -->
      <div class="section-head">
        <h2>Your badges</h2>
      </div>
      <div class="grid" id="badgeGrid"></div>
      <div class="section-head">
        <h2>Available badges</h2>
        <p class="muted">Click a badge to unlock it if you have enough XP.</p>
      </div>
      <div class="grid" id="availableGrid"></div>
    </div>
  </main>

  <!-- 6. TOAST (small message at the bottom) -->
  <div class="toast" id="toast" role="status" aria-live="polite"></div>

  <!-- JAVASCRIPT: loaded in this order (each file uses the ones above it) -->
  <script src="js/user.js"></script>
  <script src="js/achievement.js"></script>
</body>

</html>