/*
=================================
* Filename : leaderboard.js
* Date : 18/10/2026
* Author : ivan yong
* Description : This file include all the commone function that we need including config, data fetching, sample data fetching, api
=================================
*/

const track = $("track");
const items = [...track.querySelectorAll(".item")];
let index = 0;

// one short sentence for each rank (written in lower case to match the rank name)
const rank_poem = {
    seed: "Every great forest begins as a quiet promise in the soil.",
    sprout: "A first green breath pushes through the dark and meets the light.",
    sapling: "Slender but steady, learning to bend with the wind and still stand.",
    tree: "Roots run deep and branches reach wide, offering shade to others.",
    forest: "Many trees, one living song, a home that thrives together."
};

// name and points range of each rank, read from the carousel items above
function rankName(item) { return item.querySelectorAll("p")[0].textContent; }
function rankRange(item) { return item.querySelectorAll("p")[1].textContent; }

function renderRankList() {
    $("rankList").innerHTML = items.map((item, i) => `
        <button class="rank-row ${i === index ? "on" : ""}" data-i="${i}">
            <span>${rankName(item)}</span>
            <span class="rank-xp">${rankRange(item)} XP</span>
        </button>`).join("");
}

function show(){
    items.forEach((item, i) => {
        item.classList.toggle("active", i === index);
        item.dataset.d = Math.abs(i - index);   // 0 = middle, 1 = next to it, 2+ = far
    });
    // if the index != i tooggle deactivate
    const item = items[index];
    track.scrollTo({
        left: item.offsetLeft - (track.clientWidth - item.offsetWidth) / 2,
        behavior: "smooth"
    });

    $("prev").disabled = index === 0;
    $("next").disabled = index === items.length -1;

    // left side and right side
    $("rankName").textContent = rankName(item);
    $("rankRange").textContent = rankRange(item) + " points";
    $("rankPoem").textContent = rank_poem[rankName(item).toLowerCase()] ?? "";
    renderRankList();
}

$("prev").onclick = () => {index--; show()};
$("next").onclick = () => {index++; show()};
items.forEach((item, i) => item.onclick = () => {index = i; show();});
$("rankList").onclick = event => {
    const row = event.target.closest("[data-i]");
    if (!row) return;
    index = Number(row.dataset.i);
    show();
};

show();

// =============================
// leaderboard Table
// ===========================

let leaderboard = [];

function renderLeaderboard(){

    return $("leaderboardBody").innerHTML = leaderboard
    .filter(person => matches(person.username, person.rank_name))
    .sort((a, b) => b.xp_points - a.xp_points)
    .map((person, index) => `
        <tr>
            <td><span class="lb-pos lb-pos--${index + 1}">${index + 1}</span></td>
            <td>
                <div class="lb-name">${esc(person.username)}</div>
                <div class="lb-sub">${esc(person.rank_name)}</div>
            </td>
            <td><span class="lb-chip">${esc(person.rank_name)}</span></td>
            <td class="lb-points">${Number(person.xp_points ?? 0).toLocaleString()}</td>
        </tr>
    `).join("");
}



function refreshLeaderboard(){
    renderLeaderboard();
}

applySearch(refreshLeaderboard);

async function initializeLeaderboardPage(){
    try {
        leaderboard = await getLeaderboard();
        refreshLeaderboard();
    } catch (error){
        console.log(error);
    }
    
    
}

initializeLeaderboardPage();