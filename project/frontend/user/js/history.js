/*
=================================
* Filename : history.js
* Date : 18/10/2026
* Author : (add your name)
* Description : Script of the History page (history.html): points earned and spent, photos waiting
=================================
*/

let submission = []
let filter = "all";
let user_achievement = [];
let redemption = [];

function renderHistory(){

    let html = "";
    if (filter === "all" || filter === "submission"){
        html += submission.filter(s => matches(s.title ?? "", s.status)).map(s => `
            <div class="row item">
                <div class="row-title">${s.title ?? "Challenge " + s.challenge_id}</div>
                <div class="muted">Submission · ${s.status} · ${s.submitted_at ?? "-"}</div>
            </div>`).join("");
    }

    if (filter === "all" || filter === "achievement") {
        html += user_achievement
            .filter(a => matches(a.achievement_name))
            .map(a => `
                <div class="row item">
                  <div class="row-title">${a.achievement_name}</div>
                  <div class="muted">Achievement · Unlocked · ${a.unlocked_at ?? "-"}</div>
                </div>`).join("");
    }

    // redemptions
    if (filter === "all" || filter === "redemption") {
        html += redemption
            .filter(r => matches(r.reward_item))
            .map(r => `
                <div class="row item">
                  <div class="row-title">${r.reward_item}</div>
                  <div class="muted">Redemption · -${r.points_spend} points · ${r.redeemed_at ?? "-"}</div>
                </div>`).join("");
    }

    $("histList").innerHTML = html || '<p class="empty">Nothing here yet.</p>';

    document.querySelectorAll(".filter").forEach(button =>
        button.setAttribute("aria-pressed", button.dataset.filter === filter));
}

async function loadHistory() {
    user_achievement = (await getMyUserAchievement()) ?? [];
    if (user_achievement.length === 0) console.log("No user achievement record");
    else console.table(user_achievement);

    submission = (await getMySubmission()) ?? [];
    if (submission.length === 0) console.log("No submission record");
    else console.table(submission);

    redemption = (await getMyRedemption()) ?? [];
    if (redemption.length === 0) console.log("No redemption record");
    else console.table(redemption);

    renderHistory();
}

/* ---------- 4. EVENTS ---------- */
$("filters").addEventListener("click", event => {
    const button = event.target.closest("[data-filter]");
    if (!button) return;
    filter = button.dataset.filter;
    renderHistory();
});

applySearch(renderHistory);

async function initializeHistoryPage(){

    try {
        await loadHistory();
    } catch (error) {
        console.error(error);
        showToast(error.message);
    }
}

initializeHistoryPage();