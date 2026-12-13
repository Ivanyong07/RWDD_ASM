<?php
require_once "../../backend/security/user_check.php";
?>

<!doctype html>
<!--
=================================
* Filename : index.html
* Date : 18/10/2026
* Author : (add your name)
* Description : The Challenge page: your numbers and the challenges
=================================
-->
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta
    name="viewport"
    content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
  <title>Fun Collectors | Challenge</title>

  <!-- FONT -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700&display=swap"
    rel="stylesheet" />

  <!-- CSS: shared files first, then the file of this page (each file uses the ones above it) -->
  <link rel="stylesheet" href="css/base.css" />
  <link rel="stylesheet" href="css/layout.css" />
  <link rel="stylesheet" href="css/components.css" />
  <link rel="stylesheet" href="css/effects.css" />
  <link rel="stylesheet" href="css/challenge.css" />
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
    <a href="index.php" class="active" aria-current="page">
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
      <!-- 4. TOP BANNER: points and rank (filled by js/common.js) -->
      <section class="hero fade" id="hero"></section>

      <!-- 5. PAGE TITLE + SEARCH -->
      <div class="page-head">
        <div>
          <h1>Challenge</h1>
          <p class="muted">
            Complete eco challenges, upload a photo as proof and earn points.
          </p>
        </div>
        <label class="search">
          <div class="toast" id="toast" role="status" aria-live="polite"></div>
          <img src="../images/search.png" alt="Search">

          <input
            id="search"
            type="search"
            placeholder="Search this page"
            aria-label="Search this page" />
        </label>
      </div>

      <!-- ============ PAGE CONTENT: CHALLENGE ============ -->

      <!-- Filters-->
      <div class="section-head">
        <h2>Challenges</h2>
      </div>
      <div class="filter-group">
        <span class="filter-label">Level</span>
        <div class="filters" id="levelFilters"></div>
      </div>

      <h2>Available Challenges</h2>
      <div class="grid" id="challenges"></div>
      <br>
      <br>
      <h2>My Challenges</h2>
      <div class="grid" id="myChallenge"></div>

      <!-- Join Challenge Section -->
      <!-- ============ JOIN BOX (asks the user to confirm, because the time limit starts) ============ -->
      <div class="modal" id="joinModal" role="dialog" aria-modal="true" aria-labelledby="joinTitle" hidden>
        <div class="modal-box">
          <h2 id="joinTitle">Join challenge</h2>
          <p class="muted" id="joinInfo"></p>
          <div class="modal-actions">
            <button class="btn btn--ghost" id="cancelJoin" type="button">Cancel</button>
            <button class="btn" id="confirmJoin" type="button">Join now</button>
          </div>
        </div>
      </div>

      <!-- Upload section -->
      <!-- ============ UPLOAD PHOTO BOX (opens when the user presses "Upload photo") ============ -->
      <div class="modal" id="uploadModal" role="dialog" aria-modal="true" aria-labelledby="uploadTitle" hidden>
        <div class="modal-box">
          <h2 id="uploadTitle">Upload photo</h2>
          <p class="muted" id="uploadInfo"></p>

          <!-- click, tap or drop a photo here -->
          <label class="dropzone" id="dropzone">
            <input type="file" id="proofInput" accept="image/jpeg,image/png,image/webp" />
            <img id="proofPreview" alt="Preview of the chosen photo" hidden />
            <span class="dropzone-text" id="dropText"></span>
          </label>

          <p class="upload-error" id="uploadError" role="alert" hidden></p>
          <div class="modal-actions">
            <button class="btn btn--ghost" id="cancelUpload" type="button">Cancel</button>
            <button class="btn" id="submitUpload" type="button" disabled>Submit photo</button>
          </div>
        </div>
      </div>
    </div>
  </main>

  <!-- 6. TOAST (small message at the bottom) -->


  <!-- JAVASCRIPT: loaded in this order (each file uses the ones above it) -->
  <script src="js/user.js"></script>
  <script src="js/challenge.js"></script>
</body>

</html>