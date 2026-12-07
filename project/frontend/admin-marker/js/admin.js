/*
=================================
* Filename : admin.js
* Date : 18/10/2026
* Author : ivan yong
* Description : This file include all the commone function that we need including config, data fetching, sample data fetching, api
=================================
*/



// =======================
// Config
// =======================
const API_BASE = "../../backend/api";
const USE_SAMPLE_DATA = false;
let currentRole = "";

const ENDPOINTS = {
    users: "admin/users.php",
    profile: "profile.php",
    challenge: "challenge.php",
    submission: "submission.php",
    rank: "rank.php",
    achievements: "achievement.php",
    rewards: "rewards.php",
    redeem: "redeem.php",
    leaderboard: "leaderboard.php",
    user_achievement: "user_achievement.php",
    redemption: "redemption.php"
};

const LOGIN_PAGE = "../auth/index.html";

const PHOTO_TYPES = [
    "images/jpeg",
    "images/png",
    "images/webp"
];
// ===============================
// get role
// ==============================
async function getRole(){
    if (!currentRole){
        currentRole = (await request("me.php")).role;
    }

    return currentRole;
}

// ===============================
// API_BASE
// ==============================

async function request(file, options = {}) {

    const response = await fetch(API_BASE + "/" + file, options);
    const text = await response.text();

    let data;

    try{
        data = JSON.parse(text);
    } catch {
        throw new Error(`Not JSON (HTTP ${response.status}): ${text.slice(0, 200)}`);
    }

    console.log(data ? data : "Data Wrong");

    if (response.status === 401) window.location.href = LOGIN_PAGE;
    if (!response.ok) throw new Error(data.error || "Something went wrong");
    return data;
}

// ========================
// Get Data
// ========================
async function getSubmissions(){

    return (await request(ENDPOINTS.submission)).data;
}
// Leaderboard page: the top users by points, and the logged-in user's own position
async function getLeaderboard() {
    return (await request(ENDPOINTS.leaderboard + "?action=all"));
}

async function getUsers(){
    return (await request(ENDPOINTS.users));
}

async function getProfile() {
    return (await request(ENDPOINTS.profile)).data;
}

async function getRank(){
    return (await request(ENDPOINTS.rank + "?action=all")).data;
}

async function getUserAchievement(){
    return (await request(ENDPOINTS.user_achievement + "?action=history")).data;
}


async function getSubmissions(){
    return (await request(ENDPOINTS.submission + "?action=all")).data;
}

async function getRedemption(){
    return (await request(ENDPOINTS.redemption + "?action=all")).data;
}

// Rank page: the challenges and what the user already sent for each
async function getChallenges() {
    return (await request(ENDPOINTS.challenge + "?action=all")).data;
}

// History page: points earned and spent, photos waiting or rejected
async function getHistory() {
    return (await request(ENDPOINTS.history)).history;
}

async function getAchievement() {
    return (await request(ENDPOINTS.achievements + "?action=all")).data;    
}

// Rewards page
async function getRewards() {
    return (await request(ENDPOINTS.rewards + "?action=all")).data;
}



// ============================
// Common
// ===========================
const $ = id => document.getElementById(id);

const limit = 20;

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

function applyRoles(role){
    if (role != "admin" || role != "marker"){
        
    }
}

const esc = text => String(text ?? "").replace(/[&<>"']/g, c => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c]));

// =========================
// CRUD
// =========================

async function createItem(ENDPOINTS, data, action){
    return (await request(ENDPOINTS + action, {
        method: "POST",
        headers: {"Content-Type": "application/json"},
        body: JSON.stringify({id: Number(id)})
    }));
}

async function updateItem(id, ENDPOINTS, data){
    return await request(ENDPOINTS + "?id=" + id, {
        method: "PUT",
        headers: {"Content-Type": "application/json"},
        body: JSON.stringify(data)
    });
}

// =========================
// Start Page Animation
// =========================
const band = document.querySelectorAll('.band');
const swap_element = document.getElementById('swap');

function swap(){
    document.body.classList.add('no-scroll');
    document.documentElement.classList.add('no-scroll');


    band.forEach(b => b.classList.add('play'));
    document.body.classList.add('no-scroll');

    setTimeout(() => {

        band.forEach(b => {
            b.classList.remove('play');
            b.classList.add('play-back');
        })
    }, 1000);

    setTimeout(() => {
        swap_element.style.display = 'none';
        document.body.classList.remove('no-scroll');
        document.documentElement.classList.remove('no-scroll');
    }, 2000);
}

swap();