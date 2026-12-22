<?php
require_once "../../backend/security/admin_check.php";
?>

<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />

  <link rel="stylesheet" href="css/admin.css" />
  <link
    href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700&display=swap"
    rel="stylesheet" />
  <link rel="stylesheet" href="css/profile.css?v=3" />
  <title>Profile</title>
</head>

<body>

  <header class="topbar">
    <a href="index.html" class="brand">
      <span class="logo">
        <img src="../images/logo.jpeg" alt="Fun Collectors Logo" />
      </span>
      Fun Collectors
    </a>

    <div class="top-right">
      <button class="icon-btn" id="bellBtn" aria-label="Notifications">
        <img src="../images/notification.jpeg" alt="Notifications" />
      </button>
    </div>

    <div class="user-wrap">
      <button
        class="user"
        id="userBtn"
        aria-haspopup="true"
        aria-expanded="false">
        <img src="../images/logo.jpeg" alt="Profile picture" />
      </button>

      <div class="menu" id="userMenu" hidden>
        <div class="menu-info"><b id="menuRank"></b></div>
        <a href="../auth/index.html">Log Out</a>
      </div>
    </div>
  </header>

  <nav class="sidebar" aria-label="Dashboard">
    <p>Review</p>
    <a href="index.php">
      <img src="../images/review.png" alt="Reviews Submission" />
      Reviews Submission
    </a>
    <a href="leaderboard.php"><img
        src="../images/leaderboard.png"
        alt="Reviews Submission" />Leaderboard</a>
    <a href="history.html"><img src="../images/history.png" alt="Reviews Submission" />History</a>
    <br />
    <br />
    <p>Management</p>
    <a href="users.php"><img src="../images/user.png" alt="Reviews Submission" />User
      Management</a>
    <a href="challenges.php"><img src="../images/challenge.png" alt="Reviews Submission" />Challenges
      Management</a>
    <a href="badges.php"><img src="../images/badge.png" alt="Reviews Submission" />Achievement
      Management</a>

    <a href="rewards.php"><img src="../images/reward.png" alt="Reviews Submission" />Reward
      Management</a>

    <br />
    <br />
    <p>Account</p>
    <a href="profile.php" class="active" aria-current="page"><img src="../images/profile.png" alt="Reviews Submission" />Profile</a>
    <a href="../auth/index.html"><img src="../images/logout.png" alt="Reviews Submission" />Log Out</a>
  </nav>
  <!-- ============ PAGE CONTENT: profile page ============ -->
  <main class="main">
    <h1>Profile</h1>
    <p>This page is use to see own profile</p>
    <hr />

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
    </section>

    <!-- TAB 1: OVERVIEW -->
    <section id="tab-overview">
      <div class="two-col">
        <div class="card">
          <div class="card-head">
            <h2>About</h2>
            <button type="button" id="btnEdit" class="btn">Edit</button>
          </div>
          <dl class="about" id="aboutList"></dl>
        </div>
      </div>
    </section>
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

  <!-- 6. TOAST (small message at the bottom) -->
  <div class="toast" id="toast" role="status" aria-live="polite"></div>
  <script src="js/admin.js"></script>
  <script src="js/profile.js?v=2"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
</body>

</html>