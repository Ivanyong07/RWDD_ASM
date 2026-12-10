let user_achievements = [];
let redemptions = [];
let submissions = [];

function renderUserAchievements() {
    $("achievementBody").innerHTML = user_achievements
        .filter(item => matches(item.username, item.achievement_name))
        .map(item => `
            <tr>
                <td>${esc(item.username)}</td>
                <td>${esc(item.achievement_name)}</td>
                <td>${esc(item.unlocked_at)}</td>
            </tr>`).join("");
}

function renderRedemptions() {
    $("redemptionBody").innerHTML = redemptions
        .filter(item => matches(item.username, item.reward_item))
        .map(item => `
            <tr>
                <td>${esc(item.redemption_id)}</td>
                <td>${esc(item.username)}</td>
                <td>${esc(item.reward_item)}</td>
                <td>${esc(item.points_spent)}</td>
                <td>${esc(item.redeemed_at)}</td>
            </tr>`).join("");
}

function renderSubmissions() {
    $("submissionBody").innerHTML = submissions
        .filter(item => matches(item.username, item.title))
        .map(item => `
            <tr>
                <td>${esc(item.submission_id)}</td>
                <td>${esc(item.username)}</td>
                <td>${esc(item.title)}</td>
                <td>${esc(item.status)}</td>
                <td>${esc(item.submitted_at ?? "-")}</td>
            </tr>`).join("");
}

function refreshHistory() {
    renderUserAchievements();
    renderRedemptions();
    renderSubmissions();
}

applySearch(refreshHistory);

async function initializeHistoryPage() {
    try {
        user_achievements = await getUserAchievement();
        console.log("Achievement");
        console.table(user_achievements);

        redemptions = await getRedemption();
        console.log("Redemption");
        console.table(redemptions);
        
        submissions = await getSubmissions();
        console.log("Submission");
        console.table(submissions);

        refreshHistory();
    } catch (error) {
        console.error(error);
    }
}

initializeHistoryPage();