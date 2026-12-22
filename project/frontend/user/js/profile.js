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

const PIC_FOLDER = "../";

let currentUser = null;
let newPic = null;                       // the photo chosen in the dialog, not saved yet

// small icons for the numbers beside the avatar
// small icons for the numbers beside the avatar
const ICONS = {
    points: '<img src="../images/stat-points.png" alt="">',
    rank: '<img src="../images/stat-rank.png" alt="">',
    xp: '<img src="../images/stat-xp.png" alt="">',
    next: '<img src="../images/stat-next.png" alt="">'
};

function pstat(icon, value, label) {
    return `<div class="pstat">${icon}<b>${value}</b><span>${label}</span></div>`;
}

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
        $("dlgPic").src = PIC_FOLDER + currentUser.profile_picture;
        $("dlgPic").hidden = false;
    } else {
        $("dlgPic").hidden = true;
    }
}

// big avatar: the first letter now, the picture is added by showPic()
function renderAvatar(me) {
    const avatar = document.createElement("span");
    avatar.className = "avatar";
    avatar.textContent = me.username.charAt(0).toUpperCase();
    $("profileAvatar").replaceChildren(avatar);
}

// the numbers on the left and right of the avatar
function renderStats(me) {
    const xp = Number(me.xp_points || 0);
    const points = Number(me.points_balance || 0);

    $("statsLeft").innerHTML =
        pstat(ICONS.points, points, "Points") +
        pstat(ICONS.rank, me.rank_name || "-", "Rank");

    if (me.next_rank_name) {
        const toNext = Math.max(0, Number(me.next_xp_required) - xp);
        $("statsRight").innerHTML =
            pstat(ICONS.xp, xp, "XP") +
            pstat(ICONS.next, toNext, "XP to " + me.next_rank_name);
    } else {
        $("statsRight").innerHTML =
            pstat(ICONS.xp, xp, "XP") +
            pstat(ICONS.next, "Max", "Top rank");
    }
}

// rank progress card
function renderRank(me) {
    const xp = Number(me.xp_points || 0);

    if (!me.next_rank_name) {
        $("rankBox").innerHTML = `<p>You have reached the highest rank: <b>${me.rank_name}</b></p>`;
        return;
    }

    const from = Number(me.xp_required || 0);
    const to = Number(me.next_xp_required);
    const pct = to > from ? Math.min(100, Math.max(0, ((xp - from) / (to - from)) * 100)) : 0;
    const left = Math.max(0, to - xp);

    $("rankBox").innerHTML = `
        <div class="rank-row">
            <b>${me.rank_name}</b><span>→</span><b class="rank-next">${me.next_rank_name}</b>
        </div>
        <div class="rank-bar"><div style="width:${pct}%"></div></div>
        <div class="rank-meta">
            <span>${xp} XP</span>
            <span>${left} more XP to reach ${me.next_rank_name}</span>
        </div>
    `;
}

// update profile
async function loadMyProfile() {
    const me = await getProfile();
    currentUser = me;

    $("profileName").textContent = me.username;
    $("profileRole").innerHTML = `<span class="chip">${me.role}${me.rank_name ? " · " + me.rank_name : ""}</span>`;

    $("aboutList").innerHTML = `
        <div><dt>Username</dt><dd>${me.username}</dd></div>
        <div><dt>Email</dt><dd>${me.email}</dd></div>
        <div><dt>Age</dt><dd>${me.age}</dd></div>
        <div><dt>TP Number</dt><dd>${me.tp_number}</dd></div>
        <div><dt>Course</dt><dd>${me.course}</dd></div>
    `;

    renderAvatar(me);
    renderStats(me);
    renderRank(me);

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
    const url = PIC_FOLDER + filename;

    // top bar picture
    let top = $("userPic");
    if (!top) {
        top = document.createElement("img");
        top.id = "userPic";
        document.querySelector("#userBtn .avatar").appendChild(top);
    }
    top.src = url;

    // big picture on the profile card
    const big = document.querySelector("#profileAvatar .avatar");
    if (!big) return;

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