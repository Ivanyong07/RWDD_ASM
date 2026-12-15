/*
=================================
* Filename : challenge.js
* Date : 18/10/2026
* Author : ivan yong
* Description : create, update, delete and review for each challenge
=================================
*/

let challenges = [];

const updateDialog = $("updateDialog");
const viewDialog = $("viewDialog");
const createDialog = $("createDialog");

const challengeBody = $("challengeBody");

const findChallenge = id => challenges.find(challenge => Number(challenge.challenge_id) === Number(id));

const params = new URLSearchParams(window.location.search);
const success = params.get("success");
const error = params.get("error");
const auth = params.get("auth");
const id_failed = params.get("id_failed");
const hue = name => (String(name).charCodeAt(0) * 37) % 360;

if (success){
    const success_message = {
        created: "Challenge created successfully",
        updated: "Challenge updated succesfully",
        deleted: "Challenge deleted successfully"
    };

    if (success_message[success]){
        showToast(success_message[success]);
    }
}

if (error){

    const error_message = {
        create_failed: "Challenge created failed",
        update_failed: "Challenge updated failed",
        delete_failed: "Challenge deleted failed",
        challenge_not_found: "Challenge not found",
        image_failed: "Image Failed",
        no_chages: "Database not changes",
        invalid_image: "Invalid Image"
    };

    if(error_message[error]){
        showToast(error_message[error]);
    }
}

if (auth){

    const error_message = {
        auth: "You are not allowed to perform this action"
    };

    if(error_message[auth]){
        showToast(error_message[auth]);
    }
}

if (id_failed){

    const error_message = {
        invalid_id: "Invalid ID"
    };

    if(error_message[id_failed]){
        showToast(error_message[id_failed]);
    }
}

if (params.toString()) {
    history.replaceState(null, "", window.location.pathname);   // so a refresh doesn't show the message again
}


const btnCreateChallenge = $("btnCreateChallenge");

// ===========================
// view
// =================================

function openViewChallengeDialog(id){

    const challenge = findChallenge(id);

    if (!challenge) {
        return;
    }

    $("challengeId").textContent = challenge.challenge_id;
    $("title").textContent = challenge.title;
    $("quantity").textContent = challenge.quantity;
    $("description").textContent = challenge.description;
    $("category").textContent = challenge.category;
    $("pointsReward").textContent = challenge.points_reward;
    $("xpReward").textContent = challenge.xp_reward;
    $("location").textContent = challenge.location;
    $("image").textContent = challenge.image;

    $("image").src = challenge.image ? "../" + challenge.image : "";
    $("image").style.display = challenge.image ? "" : "none";


    viewDialog.showModal();

}

// ===========================
// update
// =================================

function openUpdateChallengeDialog(id){

    const challenge = findChallenge(id);

    if (!challenge){
        return;
    }

    $("updateChallengeId").value = challenge.challenge_id;
    $("updateTitle").value = challenge.title;
    $("updateQuantity").value = challenge.quantity;
    $("updateDescription").value = challenge.description;
    $("updateCategory").value = challenge.category;
    $("updatePointsReward").value = challenge.points_reward;
    $("updateXpReward").value = challenge.xp_reward;

    $("updateLocation").value = challenge.location;

    $("challengeImage").value = "";

    $("currentImage").src = challenge.image
        ? "../" + challenge.image
        : "";

    $("currentImage").style.display = challenge.image ? "" : "none";

    updateDialog.showModal();
}

function openCreateChallengeDialog(){
    createDialog.showModal();
}
// ==========================
// show Table
// ===========================

function renderChallengeTable(){

    const isAdmin = currentRole === "admin";
    challengeBody.innerHTML = "";


    const filteredChallenges = challenges.filter(item =>
        matches(item.title, item.category));

    filteredChallenges.forEach(item => {
        challengeBody.innerHTML += `
        
            <tr>
                <td>${item.challenge_id}</td>
                <td>${item.title}</td>
                <td>${item.category}</td>
                <td>${item.quantity}</td>
                <td>
                
                <div class="action">
                    <button class="btn btn-view" data-view="${item.challenge_id}"><img src="../images/view.png" alt="View" /></button>
                    ${isAdmin ? `
                    <button class="btn btn-update" data-update="${item.challenge_id}"><img src="../images/update.png" alt="Update" /></button>
                    <button class="btn btn-delete" data-delete="${item.challenge_id}"><img src="../images/delete.png" alt="Delete"/></button>
                </div>
                `: ""}
                </td>
            </tr>
        `
    });         
}

// ================================
// delete
// =================================
const deleteDialog = $("deleteDialog");

async function deleteChallenge(id){

    const challenge = findChallenge(id);
    
    if (!challenge){
        return;
    }

    $("deleteMessage").textContent =
        `Are you sure you want to delete "${challenge.title}"?`;

    $("deleteChallengeId").value = challenge.challenge_id;

    deleteDialog.showModal();

}

$("cancelDelete").onclick = () =>deleteDialog.close();

$("confirmDelete").onclick = () => {
    $("deleteForm").submit();
};

// ================================
// // all button function
// =================================

challengeBody.addEventListener("click", event => {
    const viewChallengeBtn = event.target.closest("[data-view]");
    const updateChallengeBtn = event.target.closest("[data-update]");
    const createChallengeBtn = event.target.closest("[data-create]");

    const deleteChallengeBtn = event.target.closest("[data-delete]")

    if (viewChallengeBtn) openViewChallengeDialog(viewChallengeBtn.dataset.view);
    if (updateChallengeBtn) openUpdateChallengeDialog(updateChallengeBtn.dataset.update);
    if (createChallengeBtn) openCreateChallengeDialog(createChallengeBtn.dataset.create);
    if (deleteChallengeBtn) deleteChallenge(deleteChallengeBtn.dataset.delete);
});

btnCreateChallenge.addEventListener("click", openCreateChallengeDialog);
$("dialogViewClose").onclick = () => viewDialog.close();
$("dialogCreateClose").onclick = () => createDialog.close();
$("dialogUpdateClose").onclick = () => updateDialog.close();
$("dialogViewDone").onclick = () => viewDialog.close();


// ================================
// start
// =================================

function refreshChallengeTable(){
    renderChallengeTable();
}

applySearch(refreshChallengeTable);

async function initializeChallengePage(){

    try{
        currentRole = await getRole();

        if (currentRole != "admin"){
            btnCreateChallenge.style.display = "none";
        }
        challenges = await getChallenges();
        refreshChallengeTable();
    } catch (error){
        console.error(error);
        challengeBody.innerHTML = `<p class="ach-empty">Could not load challenges: ${esc(error.message)}</p>`;
    }
    
}

initializeChallengePage();