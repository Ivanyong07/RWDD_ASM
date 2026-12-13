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

// const rank_info = {
//     "seed" : {
//         points: 
//     }
// }

function show(){
    items.forEach((item, i) => item.classList.toggle("active", i === index));
    // if the index != i tooggle deactivate
    items[index].scrollIntoView({
        inline: "center", 
        block: "nearest", 
        behavior: "smooth"
    });

    $("prev").disabled = index === 0;
    $("next").disabled = index === items.length -1;
}

$("prev").onclick = () => {index--; show()};
$("next").onclick = () => {index++; show()};
items.forEach((item, i) => item.onclick = () => {index = i; show();});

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
            <td>${index + 1}</td>
            <td>${person.username}</td>
            <td>${person.rank_name}</td>
            <td>${person.xp_points}</td>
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