/*
=================================
* Filename : profile.js
* Date : 18/10/2026
* Author : (add your name)
* Description : Script of the Profile page (profile.html): cover, numbers, overview and badges
=================================
*/
const params = new URLSearchParams(window.location.search);

if (params.get("success") === "updated") {
    showToast("Profile updated successfully");
}

const errors = {
    update_failed: "Profile update failed",
    already_used: "Email or TP number already used",
    invalid_email: "Invalid email",
    invalid_age: "Age must be between 18 and 40",
    invalid_tp: "TP number must be TP followed by 6 digits, for example TP012345"
};

const error = params.get("error");

if (error && errors[error]) {
    showToast(errors[error]);
}

let currentUser = null;

function fillForm(me) {
    $("username").value = me.username;
    $("email").value = me.email;
    $("age").value = me.age;
    $("tp_number").value = me.tp_number;
    $("course").value = me.course;
}

// update profile
async function loadMyProfile() {
    const me = await getProfile();
    currentUser = me;

    $("profileName").textContent = me.username;
    $("profileRole").textContent = me.role;

    $("aboutList").innerHTML = `
        <dt>Username</dt><dd>${me.username}</dd>
        <dt>Email</dt><dd>${me.email}</dd>
        <dt>Age</dt><dd>${me.age}</dd>
        <dt>TP Number</dt><dd>${me.tp_number}</dd>
        <dt>Course</dt><dd>${me.course}</dd>
    `;

    fillForm(me);
}

const editDialog = $("editDialog");

$("btnEdit").onclick = () => editDialog.showModal();
$("dialogEditClose").onclick = () => editDialog.close();
$("dialogEditCancel").onclick = () => editDialog.close();

// click on the dark backdrop closes it
editDialog.addEventListener("click", (e) => {
    if (e.target === editDialog) editDialog.close();
});

// discard unsaved edits when closed
editDialog.addEventListener("close", () => {
    if (currentUser) fillForm(currentUser);
});

loadMyProfile().catch(error => {
    console.error(error);
    showToast(error.message);
});