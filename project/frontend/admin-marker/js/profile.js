/*
=================================
* Filename : profile.js
* Description : Profile page for admin and marker (own information only)
=================================
*/

let profile = null;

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
    $("profileName").textContent = profile.username;
    $("profileRole").textContent = profile.role;
    $("profileAvatar").textContent = String(profile.username)[0]?.toUpperCase() ?? "?";
}

function renderAbout() {
    $("aboutList").innerHTML = `
        <dt>Username</dt><dd>${esc(profile.username)}</dd>
        <dt>Email</dt><dd>${esc(profile.email)}</dd>
        <dt>Age</dt><dd>${esc(profile.age)}</dd>
        <dt>TP Number</dt><dd>${esc(profile.tp_number)}</dd>
        <dt>Course</dt><dd>${esc(profile.course)}</dd>
    `;
}

async function initializeProfilePage() {
    try {
        profile = await getProfile();
        renderProfile();
        renderAbout();
    } catch (err) {
        console.error(err);
        $("aboutList").innerHTML = `<p>Could not load profile: ${esc(err.message)}</p>`;
    }
}

initializeProfilePage();