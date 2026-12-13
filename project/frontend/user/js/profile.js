/*
=================================
* Filename : profile.js
* Date : 18/10/2026
* Author : (add your name)
* Description : Script of the Profile page (profile.html): cover, numbers, overview and badges
=================================
*/

const params = new URLSearchParams(window.location.search);

if (params.get("success") === "updated"){
    showToast("Profile updated successfully")
}

if (params.get("error") === "updated_failed") {
    showToast("Profile update failed")
}

if (params.get("error") === "already_used") {
    showToast("Email or TP number already use");
}

// update profile
async function loadMyProfile() {
    const me = await getProfile();

    $("profileName").textContent = me.username;
    $("profileRole").textContent = me.role;

    $("aboutList").innerHTML = `
        <dt>Username</dt><dd>${me.username}</dd>
        <dt>Email</dt><dd>${me.email}</dd>
        <dt>Age</dt><dd>${me.age}</dd>
        <dt>TP Number</dt><dd>${me.tp_number}</dd>
        <dt>Course</dt><dd>${me.course}</dd>
    `;

    $("username").value = me.username;
    $("email").value = me.email;
    $("age").value = me.age;
    $("tp_number").value = me.tp_number;
    $("course").value = me.course;
}

$("btnEdit").onclick = () => $("editDialog").showModal();
$("dialogEditClose").onclick = () => $("editDialog").close();

loadMyProfile().catch(error => {
    console.error(error);
    showToast(error.message);
});