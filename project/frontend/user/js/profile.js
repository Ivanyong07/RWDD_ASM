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

const PIC_FOLDER = "../../backend/images/user_profile/";

let currentUser = null;
let newPic = null;                       // the photo chosen in the dialog, not saved yet

function fillForm(me) {
    $("username").value = me.username;
    $("email").value = me.email;
    $("age").value = me.age;
    $("tp_number").value = me.tp_number;
    $("course").value = me.course;
}

// put the saved photo (or the first letter) in the dialog
function resetDialogPic() {
    newPic = null;
    $("picInput").value = "";
    $("picMsg").textContent = "";
    $("dlgInitial").textContent = currentUser.username.charAt(0).toUpperCase();

    if (currentUser.profile_picture) {
        $("dlgPic").src = PIC_FOLDER + encodeURIComponent(currentUser.profile_picture);
        $("dlgPic").hidden = false;
    } else {
        $("dlgPic").hidden = true;
    }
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
    resetDialogPic();

    if (me.profile_picture) showPic(me.profile_picture);
}

const editDialog = $("editDialog");
const editForm = editDialog.querySelector("form");

$("btnEdit").onclick = () => editDialog.showModal();
$("dialogEditClose").onclick = () => editDialog.close();
$("dialogEditCancel").onclick = () => editDialog.close();

// click on the dark backdrop closes it
editDialog.addEventListener("click", (e) => {
    if (e.target === editDialog) editDialog.close();
});

// discard unsaved edits (and an unsaved photo) when closed
editDialog.addEventListener("close", () => {
    if (currentUser) {
        fillForm(currentUser);
        resetDialogPic();
    }
});

// show the profile picture in the top bar and on the profile card
function showPic(filename) {
    const url = PIC_FOLDER + encodeURIComponent(filename);

    // top bar picture
    let top = $("userPic");
    if (!top) {
        top = document.createElement("img");
        top.id = "userPic";
        document.querySelector("#userBtn .avatar").appendChild(top);
    }
    top.src = url;

    // big picture on the profile card
    let big = document.querySelector("#profileAvatar .avatar");
    if (!big) {
        big = document.createElement("span");
        big.className = "avatar";
        big.style.cssText = "display:block;width:120px;height:120px;border-radius:50%;overflow:hidden;position:relative";
        $("profileAvatar").appendChild(big);
    }

    let img = big.querySelector("img");
    if (!img) {
        img = document.createElement("img");
        img.style.cssText = "position:absolute;inset:0;width:100%;height:100%;object-fit:cover";
        big.appendChild(img);
    }
    img.src = url;
}

// choose a photo in the dialog (preview only, uploaded when Save is clicked)
$("btnPic").onclick = () => $("picInput").click();

$("picInput").onchange = () => {
    const file = $("picInput").files[0];
    if (!file) return;

    if (!["image/jpeg", "image/png", "image/webp"].includes(file.type)) {
        $("picMsg").textContent = "Only JPG, PNG or WEBP pictures are allowed";
        $("picInput").value = "";
        return;
    }

    if (file.size > 2 * 1024 * 1024) {
        $("picMsg").textContent = "Picture must be 2 MB or smaller";
        $("picInput").value = "";
        return;
    }

    $("picMsg").textContent = "";
    newPic = file;
    $("dlgPic").src = URL.createObjectURL(file);
    $("dlgPic").hidden = false;
};

// Save: upload the new photo first (if any), then save the details
editForm.addEventListener("submit", async (e) => {
    if (!newPic) return;                 // no new photo, normal save

    e.preventDefault();

    const formData = new FormData();
    formData.append("profile_picture", newPic);

    try {
        const res = await fetch("../../backend/api/profile_picture.php", { method: "POST", body: formData });
        const data = await res.json();
        if (!data.success) throw new Error(data.error);

        editForm.submit();               // now save the other details
    } catch (err) {
        $("picMsg").textContent = err.message;
    }
});

loadMyProfile().catch(error => {
    console.error(error);
    showToast(error.message);
});