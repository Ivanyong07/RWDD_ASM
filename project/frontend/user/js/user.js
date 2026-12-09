/*
=================================
* Filename : user.js
* Date : 02/12/2026
* Author : (add your name)
* Description : Shared user-page JS in one file (config, icons, api, common, effects).
*               No sample data: every page gets its data from the PHP backend / database.
=================================
*/

/* =====================================================
   1. CONFIG
   ===================================================== */

// Same address as API_BASE in frontend/auth/index.js
const API_BASE = "../../backend/api";

let currentRole = ""

const ENDPOINTS = {
    profile: "profile.php",
    challenges: "challenges.php",
    submission: "submission.php",
    achievement: "achievement.php",
    rewards: "rewards.php",
    redemption: "redemption.php",
    leaderboard: "leaderboard.php"
};

const LOGIN_PAGE = "../auth/index.html";      // where a user who is not logged in is sent

// Photos: a short path inside the images/ folder. "" = nothing shown, a soft placeholder is used.
const IMAGE_FOLDER = "images/";
const LOGO_PICTURE = "";                      // website logo in the top bar
const DEFAULT_PROFILE_PICTURE = "";           // picture of a user who has no photo

// Opening picture
const OPENING_PICTURE = "";                   // "" = a green screen is shown
const OPENING_HOLD_MS = 150;                  // how long the picture stays (1000 = 1 second)
const OPENING_SLICES = 5;                     // number of strips that wipe left

// Leaderboard
const LEADERBOARD_LIMIT = 20;

// Upload rules (must match the backend rules)
const MAX_PHOTO_BYTES = 5 * 1024 * 1024;      // 5 MB
const PHOTO_TYPES = ["image/jpeg", "image/png", "image/webp"];

/* =====================================================
   3. API (the ONLY part that talks to the backend)
   ===================================================== */
async function request(file, options = {}) {
    const response = await fetch(API_BASE + "/" + file, options);
    const data = await response.json().catch(() => ({}));

    if (response.status === 401) window.location.href = LOGIN_PAGE;     // not logged in
    if (!response.ok) throw new Error(data.error || "Something went wrong");
    return data;
}

async function getRole(){
    if (!currentRole){
        currentRole = (await request("me.php")).role;
    }

    return currentRole;
}

// =======================
// profile
// =====================
// name, picture, points, rank, next rank, all ranks and numbers (used by every page)
async function getProfile() {
    return (await request(ENDPOINTS.profile)).data;
}

// ===================
// Challenge
// ======================
async function getChallenges() {
    return (await request(ENDPOINTS.challenges + "?action=all")).challenges;
}

async function getMyChallenges() {
    return (await request(ENDPOINTS.challenges + "?action=single")).data;
}

// ===================
// Achievement
// ======================
async function getAchievement(){
    return (await request(ENDPOINTS.achievement + "?action=all")).data;
}

async function getMyAchievement() {
    return (await request(ENDPOINTS.achievement + "?action=unlocked")).data;
}

async function unlockAchievement(id) {
    const formData = new FormData();
    formData.append("id", id);

    return await request("user_achievement.php", {
        method: "POST",
        body: formData
    });
}

// ================
// history
// ===================

async function getMyRedemption(){
    return (await request(ENDPOINTS.redemption + "?action=single")).data;
}

async function getMyUserAchievement() {
    return (await request(ENDPOINTS.achievements + "?action=single")).data;
}

async function getMyRedemption(){
    return (await request(ENDPOINTS.redemption + "?action=single")).data;
}


// =====================
// rewards
// ===================

async function redeemReward(id){
    const formData = new FormData();
    formData.append("id", id);

    return await request("redemption.php", {
        method: "POST",
        body: formData
    });
}

async function getRewards() {
    return (await request(ENDPOINTS.rewards + "?action=all")).data;
}

async function getMyRewards(){
    return (await request(ENDPOINTS.rewards + "?action=single")).data;
}

// =======================
// rank
// =====================
async function getRank(){
    return (await request(ENDPOINTS.rank + "?action=all")).data;
}

async function getMyRank(){
    return (await request(ENDPOINTS.rank + "?action=single")).data;
}

// =================
// leaderboard
// ===================

async function getLeaderboard() {
    return (await request(ENDPOINTS.leaderboard + "?action=all")).data;
}

async function getMyLeaderboard(){
    return (await request(ENDPOINTS.leaderboard + "?action=single")).data;
}

// =================
// submission
// ===================
async function getMySubmission(){
    return (await request(ENDPOINTS.submission + "?action=single")).data;
}



// The user sends a photo as proof for a challenge (an admin approves it later)
async function submitChallengePhoto(challengeId, file) {
    const form = new FormData();
    form.append("challenge_id", challengeId);
    form.append("photo", file);
    return request(ENDPOINTS.submitChallenge, { method: "POST", body: form });
}

// The user spends points on a reward
async function redeemReward(rewardId) {
    return postJson(ENDPOINTS.redeem, { reward_id: Number(rewardId) });
}

/* =====================================================
   4. COMMON HELPERS
   ===================================================== */
const $ = id => document.getElementById(id);

function escapeHtml(text) {                 // stops text from the database being read as HTML code
    const map = { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" };
    return String(text ?? "").replace(/[&<>"']/g, ch => map[ch]);
}

function formatDate(time) {
    return new Date(String(time).replace(" ", "T")).toLocaleDateString(undefined, { day: "numeric", month: "short", year: "numeric" });
}

// A photo from the images folder. A blank path gives nothing. If the file does not exist
// the <img> removes itself and the placeholder behind it shows instead.
function photo(path, alt) {
    if (!path) return "";
    return `<img src="${IMAGE_FOLDER}${escapeHtml(path)}" alt="${escapeHtml(alt)}" loading="lazy" onerror="this.remove()" />`;
}

// The round picture of a person: their photo, or the first letter of their name
function avatar(person, size = 36) {
    return `<span class="avatar" style="--size: ${size}px"><span>${escapeHtml(person.name.charAt(0).toUpperCase())}</span>${photo(person.picture, person.name)}</span>`;
}

/* ---------- Toast ---------- */
function showToast(message) {
    const toast = $("toast");
    toast.textContent = message;
    toast.classList.add("show");
    clearTimeout(showToast.timer);
    showToast.timer = setTimeout(() => toast.classList.remove("show"), 2800);
}

function showNewBadges(names) {              // names = badges unlocked by the last action
    if (names && names.length) setTimeout(() => showToast("Badge unlocked: " + names.join(", ")), 1400);
}

/* ---------- Search box (hides every ".item" that does not match) ---------- */
let query = "";

function applySearch(refreshTable){
    const box = $("search")

    if (!box){
        return;
    }

    box.addEventListener("input", () => {
        query = box.value.trim().toLowerCase();
        refreshTable();
    })
}

/* ---------- The user's profile (top bar + banner) ---------- */
let profile = null;                          // filled by loadProfile()

async function loadProfile() {
    profile = await getProfile();
    renderShared();
}

// The banner at the top of every page: points to spend, rank and progress to the next rank
function renderHero() {
    const next = profile.next_rank;
    let percent = 100;
    let progressText = "You reached the highest rank. Amazing!";

    if (next) {
        percent = Math.round((profile.lifetime - profile.rank.min_points) / (next.min_points - profile.rank.min_points) * 100);
        progressText = (next.min_points - profile.lifetime) + " more points to reach " + next.name;
    }

    $("hero").innerHTML = `
        <div>
          <div class="hero__hello">Welcome back, ${escapeHtml(profile.user.name.split(" ")[0])}</div>
          <div class="hero__points">
            ${ICON.star}
            <b data-count="${profile.points}">0</b>
            <span>points to spend</span>
          </div>
        </div>
        <div class="hero__rank">
          <div class="hero__rank-name">
            <span>${ICON.leaf} ${escapeHtml(profile.rank.name)}</span>
            <small>${profile.lifetime.toLocaleString()} earned in total</small>
          </div>
          <div class="bar"><div class="bar__fill" style="width: ${percent}%"></div></div>
          <div class="hero__sub">${progressText}</div>
        </div>`;
}

function matches(...input){
    return input.join("").toLowerCase().includes(query);
}

function renderShared() {
    const points = profile.points.toLocaleString();
    renderHero();

    $("userName").textContent = profile.user.name;
    $("userInitial").textContent = profile.user.name.charAt(0).toUpperCase();

    const picturePath = profile.user.picture || DEFAULT_PROFILE_PICTURE;
    if ($("userPic") && picturePath) $("userPic").src = IMAGE_FOLDER + picturePath;
    if ($("logoPic") && LOGO_PICTURE) $("logoPic").src = IMAGE_FOLDER + LOGO_PICTURE;

    $("menuRank").textContent = profile.rank.name + " member";
    $("menuPts").textContent = points + " points";
    $("ptsText").textContent = points;
}

/* ---------- Events used by every page ---------- */
$("search").addEventListener("input", applySearch);

$("bellBtn").onclick = () => {
    const waiting = profile ? profile.stats.pending : 0;
    showToast(waiting > 0 ? waiting + " photo(s) waiting for admin review" : "No new notifications");
};

$("userBtn").onclick = () => {
    const menu = $("userMenu");
    menu.hidden = !menu.hidden;
    $("userBtn").setAttribute("aria-expanded", !menu.hidden);
};

document.addEventListener("click", event => {          // close the menu when clicking somewhere else
    if (!event.target.closest(".user-wrap")) {
        $("userMenu").hidden = true;
        $("userBtn").setAttribute("aria-expanded", "false");
    }
});

/* =====================================================
   5. EFFECTS
   ===================================================== */
function prefersReducedMotion() {
    return window.matchMedia("(prefers-reduced-motion: reduce)").matches;
}

// Small leaves moving in the background
function spawnFallingLeaves(count = 14) {
    if (prefersReducedMotion()) return;

    const tones = ["#8ed36a", "#5fae1f", "#a6dd7c", "#3f9a5b"];
    for (let i = 0; i < count; i++) {
        const leaf = document.createElement("span");
        leaf.className = "leaf";
        leaf.style.left = Math.random() * 100 + "%";
        leaf.style.setProperty("--size", 12 + Math.random() * 16 + "px");
        leaf.style.setProperty("--time", 14 + Math.random() * 14 + "s");
        leaf.style.setProperty("--delay", -Math.random() * 20 + "s");
        leaf.style.setProperty("--tone", tones[i % tones.length]);
        $("leaves").appendChild(leaf);
    }
}

spawnFallingLeaves();