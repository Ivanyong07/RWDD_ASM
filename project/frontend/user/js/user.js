/*
=================================
* Filename : user.js
* Date : 02/12/2026
* Author : (add your name)
* Description : Shared user-page JS in one file (config, icons, api, common, effects).
*               No sample data: every page gets its data from the PHP backend / database.
=================================
*/

// Same address as API_BASE in frontend/auth/index.js
const API_BASE = "../../backend/api";
const LOGIN_PAGE = "../auth/index.html";

let currentRole = ""

const ENDPOINTS = {
    profile: "profile.php",
    challenges: "challenge.php",
    submission: "submission.php",
    achievement: "achievement.php",
    rewards: "rewards.php",
    redemption: "redemption.php",
    leaderboard: "leaderboard.php",
    rank: "rank.php",
    user_achievement: "user_achievement.php"
};

// default rquest is get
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
    const response = await request(ENDPOINTS.challenges + "?action=all");

    console.log("API response:", response);
    console.log("Response data:", response.data);

    return response.data;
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
    return (await request(ENDPOINTS.user_achievement + "?action=single")).data;
}

async function getMySubmission(){
    return (await request(ENDPOINTS.submission + "?action=single")).data;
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
    return (await request(ENDPOINTS.redemption + "?action=single")).data;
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
async function submitChallengePhoto(submissionId, file){
    const formData = new FormData();
    formData.append("_method", "PUT");
    formData.append("action", "user");
    formData.append("id", submissionId);
    formData.append("image", file);

    return await request(ENDPOINTS.submission, {method: "POST", body: formData});
}

// helpers
const $ = id => document.getElementById(id);


/* ---------- Toast ---------- */
function showToast(message) {
    const toast = $("toast");
    if (!toast) {
        return;
    }
    toast.textContent = message;
    toast.classList.add("show");
    clearTimeout(showToast.timer);
    showToast.timer = setTimeout(() => toast.classList.remove("show"), 2800);
}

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

function matches(...input){
    return input.join("").toLowerCase().includes(query);
}

// The banner at the top of every page: points to spend, rank and progress to the next rank
let profile = null;

function renderBanner() {
    if (!$("hero")) return;

    const xp = Number(profile.xp_points ?? 0);
    const current  = Number(profile.xp_required ?? 0);
    const current_rank = profile.rank_name;

    const next = Number(profile.next_xp_required ?? 0);
    const next_rank = profile.next_rank_name;

    let percent = 100;
    let progressText = "You reached the highest rank. Amazing!";

    if (next) {
        percent = Math.round((xp - current ) / (next - current) * 100);
        progressText = Math.max(0, next - xp) + " more XP to reach " + next_rank;
    }

    $("hero").innerHTML = `
        <div>
        <div class="hero__hello">Welcome back, ${profile.username}</div>
        </div>
        <div class="hero__rank">
        <div class="hero__rank-name">
            <span>${current_rank ?? "Failed to fetch"}</span>
            <span>→</span>
            <span>${next_rank ?? "Highest Rank"}</span>
            <small>${xp.toLocaleString()} XP</small>
        </div>
        <div class="bar"><div class="bar__fill" style="width: ${percent}%"></div></div>
        <div class="hero__sub">${progressText}</div>
        </div>`;
}

function renderTopBar() {
    console.log("Profile:", profile);
    console.log("Points:", profile?.points_balance);
    console.log("menuPts element:", $("menuPts"));
    const points = Number(profile.points_balance ?? 0).toLocaleString();
    if ($("userPic")) {
        if (profile.profile_picture) {
            $("userPic").src = profile.profile_picture;
            $("userPic").style.display = "block";
            $("userInitial").style.display = "none";
        } else {
            $("userPic").style.display = "none";
            $("userInitial").textContent =
                profile.username?.charAt(0).toUpperCase() || "";
            $("userInitial").style.display = "block";
        }
    }

    renderBanner();

    if ($("userName")) $("userName").textContent = profile.username;
    if ($("menuRank")) $("menuRank").textContent = (profile.rank_name ?? "") + " member";
    if ($("menuPts")) $("menuPts").textContent = points + " points";
    if ($("ptsText")) $("ptsText").textContent = points.toLocaleString();
    if ($("xpText")) $("xpText").textContent = Number(profile.xp_points ?? 0).toLocaleString();
    if ($("balancePoints")) $("balancePoints").textContent = points.toLocaleString();
}

async function loadProfile(){
    profile = await getProfile();
    renderTopBar();
}

if ($("userBtn")) {
    $("userBtn").onclick = () => {
        const menu = $("userMenu");
        menu.hidden = !menu.hidden;
        $("userBtn").setAttribute("aria-expanded", !menu.hidden);
    };

    document.addEventListener("click", event => {
        if (!event.target.closest(".user-wrap")) {
            $("userMenu").hidden = true;
            $("userBtn").setAttribute("aria-expanded", "false");
        }
    });
}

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
loadProfile();

// show the profile picture in the top bar (same on every page)
getProfile().then(me => {
    if (!me || !me.profile_picture) return;

    let pic = document.getElementById("userPic");
    if (!pic) {                                   // it removes itself when it has no picture
        pic = document.createElement("img");
        pic.id = "userPic";
        pic.alt = "Profile picture";
        document.querySelector("#userBtn .avatar").appendChild(pic);
    }
    pic.src = "../../backend/" + me.profile_picture;
}).catch(() => {});

