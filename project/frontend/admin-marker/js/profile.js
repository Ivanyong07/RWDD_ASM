/*
=================================
* Filename : profile.js
* Description : Profile page for admin and marker (own information only)
=================================
*/

let user_profile = null;

const params = new URLSearchParams(window.location.search);
const success = params.get("success");
const error = params.get("error");

if (success === "updated") {
    alert("Profile updated successfully");
}

if (error) {
    const error_message = {
        update_failed: "Profile update failed",
        already_used: "Email or TP number already used"
    };

    if (error_message[error]) {
        alert(error_message[error]);
    }
}

if (params.toString()) {
    history.replaceState(null, "", window.location.pathname);
}

function renderProfile() {
    $("profileName").textContent = user_profile.username;
    $("profileRole").textContent = user_profile.role;
}

function renderAbout() {
    $("aboutList").innerHTML = `
        <dt>Username</dt><dd>${esc(user_profile.username)}</dd>
        <dt>Email</dt><dd>${esc(user_profile.email)}</dd>
        <dt>Age</dt><dd>${esc(user_profile.age)}</dd>
        <dt>TP Number</dt><dd>${esc(user_profile.tp_number)}</dd>
        <dt>Course</dt><dd>${esc(user_profile.course)}</dd>
    `;
}

async function initializeProfilePage() {
    try {
        user_profile = await getProfile();
        renderProfile();
        renderAbout();
    } catch (err) {
        console.error(err);
        $("aboutList").innerHTML = `<p>Could not load profile: ${esc(err.message)}</p>`;
    }
}

initializeProfilePage();