/*
=================================
* Filename : leaderboard.js
* Date : 18/10/2026
* Author : (add your name)
* Description : Script of the Leaderboard page (leaderboard.html): the top 20 users by points
=================================
*/

let leaderboard = [];
let me = null;

/* ---------- 3. YOUR POSITION ---------- */
function renderMeLeaderboard() {
    if (!me) { $("meCard").hidden = true; return; }

    const index = leaderboard.findIndex(item => Number(item.user_id) === Number(me.user_id));
    const position  = index + 1;

    $("meCard").innerHTML = `
        <div class="me-tile">
          <img src="" alt="" />
          <div><span class="me-label">Position</span><b>#${position}</b></div>
        </div>
        <div class="me-tile">
          <img src="" alt="" />
          <div><span class="me-label">Points</span><b>${Number(me.xp_points).toLocaleString()}</b></div>
        </div>
        <div class="me-tile">
          <div><span class="me-label">Rank</span><b>${me.rank_name}</b></div>
        </div>`;
}

/* ---------- 4. THE TABLE (position, name, rank, points) ---------- */
function renderLeaderboard() {

  const shown = leaderboard.filter(person => matches(person.username, person.rank_name));

    $("lbList").innerHTML = shown.length
        ? shown.map(person => {
            const position = leaderboard.indexOf(person) + 1;
            return `
            <div class="lb-row item">
              <span class="lb-pos lb-pos--${position}">${position}</span>
              <div class="lb-user">
                <div class="lb-name">
                  ${person.username}
                  ${me && Number(person.user_id) === Number(me.user_id) ? '<span class="tag tag--wait">You</span>' : ""}
                </div>
              </div>
              <span class="chip chip--green">${person.rank_name}</span>
              <span class="lb-points">${Number(person.xp_points ?? 0).toLocaleString()}</span>
            </div>`}).join("")
        : '<p class="empty">No collectors yet.</p>';
}

async function loadLeaderboard() {

    me = (await getMyLeaderboard()) ?? [];
    if (!me) console.log("No leaderboard record");
    else console.table(me);

    leaderboard = (await getLeaderboard()) ?? null;
    if (leaderboard.length === 0) console.log("No leaderboard record found");
    else console.table(leaderboard);

    renderLeaderboard();
    renderMeLeaderboard();
}

applySearch(renderLeaderboard);

async function initializeLeaderboardPage(){
  try {
    await loadLeaderboard();
  } catch (error) {
    console.error(error);
    showToast(error.message);
  }
}

initializeLeaderboardPage();