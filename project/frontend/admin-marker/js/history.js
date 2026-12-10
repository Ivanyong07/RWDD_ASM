/*
=================================
* Filename : leaderboard.js
* Date : 18/10/2026
* Author : ivan yong
* Description : This file include all the commone function that we need including config, data fetching, sample data fetching, api
=================================
*/

let user_achievements = [];
let redemptions = [];
let submissions = [];

// function render(){
//     renderUserAchievements();
//     renderRedemptions();
//     renderSubmissions();
//     applySearch();
// }

 async function initializeHistoryPage(){
    try{
        user_achievements = await getUserAchievement();
        console.table(user_achievements);

        redemptions = await getRedemption();
        console.table(redemptions);

        submissions = await getSubmissions();
        console.table(submissions);
        refreshHistory();
    } catch (error){
        console.error(error)
    }
}

initializeHistoryPage();