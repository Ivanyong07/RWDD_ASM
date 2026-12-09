/*
=================================
* Filename : profile.js
* Date : 18/10/2026
* Author : (add your name)
* Description : Script of the Profile page (profile.html): cover, numbers, overview and badges
=================================
*/

let profile = []
let leaderboard = [];
let achievements = [];
let rewards = []
let rank = [];
let myLeaderboard = [];
let redemptions = [];

let activeTab = "overview";

async function loadAndRender() {
    [history, badges, board] = await Promise.all([getMyAchievement(), 
        getLeaderboard(), getMyRedemption(), getMyRewards(), 
        getMyUserAchievement(), getMyRedemption(),
        getMyRank(), getMyLeaderboard(), getProfile()]);

    render();
}

/* ---------- 4. PROFILE CARD ---------- */
function pstat(icon, valueHtml, label) {              // one number: icon, value, label
    return `<div class="pstat">${icon}${valueHtml}<span>${label}</span></div>`;
}

function renderHeader() {
    const rank = profile.rank;
    const position = board.me ? "#" + board.me.position : "-";

    $("cover").style.setProperty("--cover", COVER_PICTURE ? `url("${IMAGE_FOLDER}${COVER_PICTURE}")` : "none");

    $("profileAvatar").innerHTML = avatar(profile.user, 112);
    $("profileName").textContent = profile.user.name;
    $("profileRole").innerHTML = `<p class="muted">Level ${rank.level} collector</p><span class="chip chip--green">${ICON.leaf} ${escapeHtml(rank.name)}</span>`;

    $("statsLeft").innerHTML =
        pstat(P_ICON.flag, `<b data-count="${profile.stats.approved}">0</b>`, "Challenges") +
        pstat(P_ICON.medal, `<b data-count="${profile.stats.badges}">0</b>`, "Badges") +
        pstat(ICON.star, `<b data-count="${profile.lifetime}">0</b>`, "Points earned");

    $("statsRight").innerHTML =
        pstat(P_ICON.trophy, `<b>${escapeHtml(rank.name)}</b>`, "Rank") +
        pstat(P_ICON.podium, `<b>${position}</b>`, "Position") +
        '<a class="btn" href="leaderboard.html">Leaderboard</a>';
}

/* ---------- 5. OVERVIEW TAB: ABOUT + RECENT ACTIVITY ---------- */
const ACT_ICONS = { earn: ICON.leaf, spend: ICON.gift, pending: ICON.hourglass, rejected: ICON.cross };

function renderOverview() {
    const next = profile.next_rank;
    const rows = [
        ["Name", escapeHtml(profile.user.name)],
        ["Rank", escapeHtml(profile.rank.name) + " (level " + profile.rank.level + ")"],
        ["Next rank", next ? escapeHtml(next.name) + " in " + (next.min_points - profile.lifetime) + " points" : "Top rank reached"],
        ["Points to spend", profile.points.toLocaleString()],
        ["Points earned", profile.lifetime.toLocaleString()],
        ["Points spent", profile.spent.toLocaleString()],
        ["Challenges completed", profile.stats.approved],
        ["Waiting for review", profile.stats.pending],
        ["Leaderboard position", board.me ? "#" + board.me.position : "-"]
    ];
    $("aboutList").innerHTML = rows.map(([label, value]) => `<div><dt>${label}</dt><dd>${value}</dd></div>`).join("");

    const recent = history.slice(0, 5);                // the five newest lines
    $("activityList").innerHTML = recent.length ? recent.map(row => {
        const sign = row.type === "earn" ? "+" : row.type === "spend" ? "\u2212" : "";
        const style = row.type === "earn" ? "earn" : row.type === "spend" ? "spend" : "wait";
        return `
        <div class="act act--${row.type} item">
          <span class="act-icon">${ACT_ICONS[row.type]}</span>
          <div class="act-text"><b>${escapeHtml(row.title)}</b><span class="muted">${formatDate(row.date)}</span></div>
          <span class="act-points act-points--${style}">${sign}${row.points}</span>
        </div>`;
    }).join("") : '<p class="muted">No activity yet.</p>';
}

/* ---------- 6. BADGES TAB ---------- */
function renderBadges() {
    const owned = badges.filter(badge => badge.earned).length;
    $("badgeCount").textContent = owned + " / " + badges.length;

    const sorted = [...badges].sort((a, b) => Number(b.earned) - Number(a.earned));    // unlocked badges first
    $("badgeGrid").innerHTML = sorted.map(badge => `
        <article class="card mini-badge item lift ${badge.earned ? "" : "locked"}">
          <div class="photo photo--round">${photo(badge.image, badge.name)}</div>
          <h3>${escapeHtml(badge.name)}</h3>
          <p>${badge.earned ? "Unlocked" : escapeHtml(badge.description)}</p>
        </article>`).join("");
}

/* ---------- 7. TABS ---------- */
function showTab(name) {
    activeTab = name;
    ["overview", "badges"].forEach(tab => { $("tab-" + tab).hidden = tab !== name; });
    document.querySelectorAll(".ptab").forEach(button =>
        button.setAttribute("aria-selected", button.dataset.tab === name));
}

/* ---------- 8. DRAW THE PAGE ---------- */
function render() {
    renderHeader();
    renderOverview();
    renderBadges();
    showTab(activeTab);
    applySearch();
}

/* ---------- 9. EVENTS ---------- */
document.querySelector(".profile-tabs").addEventListener("click", event => {
    const button = event.target.closest("[data-tab]");
    if (button) showTab(button.dataset.tab);
});

/* ---------- 10. START ---------- */
startPage(loadAndRender);