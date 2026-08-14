let changeBtn = document.getElementById("change-photo-btn");
let popup = document.getElementById("photo-popup");
let closePopup = document.getElementById("close-popup");

changeBtn.addEventListener("click", function(){
    popup.classList.remove("hidden");
});

closePopup.addEventListener("click", function(){
    popup.classList.add("hidden");
});

//Load full name
async function loadFullname(){

    try{

        const response = await fetch(
            "../php/getFullname.php"
        );

        const data = await response.json();

        if(data.success){

            document.getElementById(
                "fullnameBox"
            ).innerHTML=
            `<p>${data.fullname}</p>`;

        }
        else{

            document.getElementById(
                "fullnameBox"
            ).innerHTML=
            `<p>Unknown user</p>`;
        }

    }
    catch(error){

        console.log(error);

    }
}


loadFullname();

//Load Credits
async function loadCredits(){
    try{
        const response = await fetch("../php/getCredits.php");
        const data = await response.json();

        if(data.success){
            document.getElementById("userCredits").innerText = data.credits;
        }
    }catch(error){
        console.log(error);
    }
}

loadCredits();
setInterval(loadCredits, 10000);

//Photo upload
let profilephotoForm =
document.getElementById("profile-photo-form");

profilephotoForm.addEventListener(
"submit",
function(event){

	event.preventDefault();

	let data =
	new FormData(this);

	fetch(
		this.action,
		{
			method:"POST",
			body:data
		}
	)
	.then(response=>{

		if(response.status==200){

			//Κλείσε popup
			popup.classList.add(
			"hidden"
			);

			//Γύρνα main
			window.location.replace(
			"main.php"
			);

		}
		else if(
			response.status==415
		){

			document
			.getElementById(
			"photo-error"
			)
			.style.display=
			"block";

		}
		else{

			alert(
			"Σφάλμα upload"
			);

		}

	});

});


// Create food offer
const openOfferModal = document.getElementById("openOfferModal");
const closeOfferModal = document.getElementById("closeOfferModal");
const offerModal = document.getElementById("offerModal");
const offerForm = document.getElementById("offerForm");
let mapTarget = "create";

openOfferModal.addEventListener("click", () => {
    offerModal.classList.remove("hidden");
});

closeOfferModal.addEventListener("click", () => {
    offerModal.classList.add("hidden");
});

offerModal.addEventListener("click", (e) => {
    if (e.target === offerModal) {
        offerModal.classList.add("hidden");
    }
});

offerForm.addEventListener("submit", async (e) => {
    e.preventDefault();

    const formData = new FormData(offerForm);

    try {
        const response = await fetch("../php/createOffer.php", {
            method: "POST",
            body: formData
        });

        const result = await response.json();

        if (result.success) {
            alert("Η προσφορά δημιουργήθηκε επιτυχώς!");

            offerForm.reset();

            document.getElementById("pickupMapText").value = "";
            document.getElementById("pickupLat").value = "";
            document.getElementById("pickupLng").value = "";

            offerModal.classList.add("hidden");

            if (typeof loadMyOffers === "function") {
                loadMyOffers();
            }
        } else {
            alert(result.message || "Κάτι πήγε στραβά.");
        }

    } catch (error) {
        console.log(error);
        alert("Σφάλμα επικοινωνίας με τον server.");
    }
});

//Load my offers
let selectedOffersList = "mine";

let myOffersCount = 0;
let availableOffersCount = 0;
let myOffersData = [];

const offersTitle = document.getElementById("offersTitle");

const myOffersTab = document.getElementById("myOffersTab");
const otherOffersTab = document.getElementById("otherOffersTab");

const myOffersList = document.getElementById("myOffersList");
const availableOffersList = document.getElementById("availableOffersList");

function updateOffersTitle() {
    if (selectedOffersList === "mine") {
        offersTitle.innerText = `Προσφορές (${myOffersCount})`;
    } else {
        offersTitle.innerText = `Προσφορές (${availableOffersCount})`;
    }
}

function showMyOffers() {
    selectedOffersList = "mine";

    myOffersList.classList.remove("hidden");
    availableOffersList.classList.add("hidden");

    myOffersTab.classList.add("active-tab");
    myOffersTab.classList.remove("inactive-tab");

    otherOffersTab.classList.add("inactive-tab");
    otherOffersTab.classList.remove("active-tab");

    updateOffersTitle();
}

function showAvailableOffers() {
    selectedOffersList = "available";

    availableOffersList.classList.remove("hidden");
    myOffersList.classList.add("hidden");

    otherOffersTab.classList.add("active-tab");
    otherOffersTab.classList.remove("inactive-tab");

    myOffersTab.classList.add("inactive-tab");
    myOffersTab.classList.remove("active-tab");

    updateOffersTitle();
}

myOffersTab.addEventListener("click", showMyOffers);
otherOffersTab.addEventListener("click", showAvailableOffers);


async function loadMyOffers() {
    try {
        const response = await fetch("../php/getMyOffers.php");
        const data = await response.json();

        if (!data.success || data.offers.length === 0) {
            myOffersCount = 0;
            updateOffersTitle();

            myOffersList.innerHTML = `
                <p class="empty-offers">Δεν έχεις προσφορές</p>
            `;
            return;
        }

        myOffersCount = data.offers.length;
        myOffersData = data.offers;
        updateOffersTitle();

        myOffersList.innerHTML = "";

        data.offers.forEach(offer => {
            myOffersList.innerHTML += `
                <div class="my-offer-card" data-offer-id="${offer.offer_id}">
                    <button 
                        class="delete-offer-x" 
                        type="button"
                        data-offer-id="${offer.offer_id}">
                        &times;
                    </button>

                    <h3>${offer.title}</h3>

                    <p>
                        Διαθέσιμες μερίδες:
                        ${offer.available_portions}
                    </p>

                    <p>
                        Δημιουργήθηκε:
                        ${offer.created_at}
                    </p>
                </div>
            `;
        });

    } catch (error) {
        console.log(error);
    }
}


async function loadAvailableOffers() {

    try {

        const response =
        await fetch(
            "../php/getAvailableOffers.php"
        );

        const data =
        await response.json();

        if(
            !data.success ||
            data.offers.length === 0
        ){

            availableOffersCount = 0;
            availableOffersData = data.offers;
            updateOffersMap();
            updateOffersTitle();

            availableOffersList.innerHTML = `
                <p class="empty-offers">
                    Δεν υπάρχουν διαθέσιμες προσφορές
                </p>
            `;

            return;
        }

        availableOffersCount =
        data.offers.filter(
            offer => offer.status === "active"
        ).length;

        availableOffersData = data.offers;

        const activeOffers =
            data.offers.filter(
                offer => offer.status === "active"
            );

        availableOffersCount = activeOffers.length;

        updateOffersTitle();
        updateOffersMap();

        availableOffersList.innerHTML = "";

        if(activeOffers.length === 0){
            availableOffersList.innerHTML = `
                <p class="empty-offers">
                    Δεν υπάρχουν διαθέσιμες προσφορές
                </p>
            `;
            return;
        }

        activeOffers.forEach(offer => {
            availableOffersList.innerHTML += `
                <div 
                    class="available-offer-card"
                    data-offer-id="${offer.offer_id}"
                    data-title="${offer.title}"
                    data-notes="${offer.notes}"
                    data-allergens="${offer.allergens}"
                    data-username="${offer.username}"
                    data-fullname="${offer.fullname}"
                    data-tel="${offer.tel}"
                    data-email="${offer.email}"
                    data-user-photo="${offer.user_photo}"
                    data-food-photo="${offer.food_photo}"
                    data-portions="${offer.portions}"
                    data-available="${offer.available_portions}"
                    data-pickup-address="${offer.pickup_address}"
                    data-pickup-time="${offer.pickup_time}">

                    <h3>${offer.title}</h3>

                    <p>
                        Μερίδες:
                        ${offer.available_portions}/${offer.portions}
                    </p>
                </div>
            `;
        });

    }
    catch(error){

        console.log(error);
    }
}

loadMyOffers();
let availableOffersData = [];
loadAvailableOffers();

setInterval(loadMyOffers, 10000);
setInterval(loadAvailableOffers, 10000);

//Create offer map
const openMapBtn=document.getElementById("openMapBtn");

const mapModal=document.getElementById("mapModal");

const closeMapModal=document.getElementById("closeMapModal");

let map;
let marker=null;

function openPickupMap(target) {

    mapTarget = target;

    mapModal.classList.remove("hidden");

    setTimeout(() => {

        if (!map) {

            map = L.map("map").setView(
                [38.2466, 21.7346],
                14
            );

            L.tileLayer(
                "https://tile.openstreetmap.org/{z}/{x}/{y}.png",
                {
                    maxZoom: 19
                }
            ).addTo(map);

            map.on("click", (e) => {

                const lat = e.latlng.lat;
                const lng = e.latlng.lng;

                if (marker) {
                    marker.setLatLng([lat, lng]);
                } else {
                    marker = L.marker([lat, lng]).addTo(map);
                }

                if (mapTarget === "edit") {
                    document.getElementById("editPickupLat").value = lat;
                    document.getElementById("editPickupLng").value = lng;
                    document.getElementById("editPickupMapText").value =
                        lat.toFixed(5) + ", " + lng.toFixed(5);
                } else {
                    document.getElementById("pickupLat").value = lat;
                    document.getElementById("pickupLng").value = lng;
                    document.getElementById("pickupMapText").value =
                        lat.toFixed(5) + ", " + lng.toFixed(5);
                }
            });
        }

        map.invalidateSize(true);

    }, 300);
}

window.openPickupMap = openPickupMap;

openMapBtn.addEventListener("click", () => {
    openPickupMap("create");
});


closeMapModal.addEventListener(
"click",
()=>{

mapModal.classList.add("hidden");

});


//Delete my offers.
let offerToDelete = null;

const deleteOfferModal = document.getElementById("deleteOfferModal");
const cancelDeleteOffer = document.getElementById("cancelDeleteOffer");
const confirmDeleteOffer = document.getElementById("confirmDeleteOffer");

document.addEventListener("click", (e) => {
    if (e.target.classList.contains("delete-offer-x")) {
        offerToDelete = e.target.dataset.offerId;
        deleteOfferModal.classList.remove("hidden");
    }
});

cancelDeleteOffer.addEventListener("click", () => {
    offerToDelete = null;
    deleteOfferModal.classList.add("hidden");
});

confirmDeleteOffer.addEventListener("click", async () => {
    if (!offerToDelete) {
        return;
    }

    const formData = new FormData();
    formData.append("offer_id", offerToDelete);

    const response = await fetch("../php/deleteOffer.php", {
        method: "POST",
        body: formData
    });

    const result = await response.json();

    if (result.success) {
        offerToDelete = null;
        deleteOfferModal.classList.add("hidden");
        loadMyOffers();
    } else {
        alert(result.message || "Η διαγραφή απέτυχε.");
    }
});

//Open foreign offer's popup
// Available offer popup
const offerDetailsModal = document.getElementById("offerDetailsModal");
const closeOfferDetailsModal = document.getElementById("closeOfferDetailsModal");

closeOfferDetailsModal.addEventListener("click", (e) => {
    e.stopPropagation();
    offerDetailsModal.classList.add("hidden");
});

function openOfferDetails(offer) {

    document.getElementById("offerFoodPhoto").src =
        offer.food_photo
            ? "/web/" + offer.food_photo
            : "/web/photos/offers/default.jpg";

    document.getElementById("offerCookPhoto").src =
        offer.user_photo
            ? "/web/" + offer.user_photo
            : "/web/photos/profile/default.jpg";

    document.getElementById("offerCookUsername").innerText =
        "@" + offer.username;

    document.getElementById("offerFoodTitle").innerText =
        offer.title;

    document.getElementById("offerPortionsText").innerText =
        "Μερίδες: " + offer.available_portions + "/" + offer.portions;

    document.getElementById("offerDescriptionText").innerText =
        offer.notes || "Δεν υπάρχει περιγραφή.";

    if (!offer.allergens || offer.allergens.trim() === "") {
        document.getElementById("offerAllergensText").innerText =
            "Πιθανά αλλεργιογόνα: Δεν περιέχει γνωστά αλλεργιογόνα.";
    } else {
        document.getElementById("offerAllergensText").innerText =
            "Πιθανά αλλεργιογόνα: " + offer.allergens;
    }

    document.getElementById("offerCookFullname").innerText =
        "Ονοματεπώνυμο: " + offer.fullname;

    document.getElementById("offerCookTel").innerText =
        "Τηλέφωνο: " + offer.tel;

    document.getElementById("offerCookEmail").innerText =
        "Email: " + offer.email;

    document.getElementById("offerPickupTime").innerText =
        "Παραλαβή: " + offer.pickup_time;

    document.getElementById("offerPickupPoint").innerText =
        "Σημείο: " + offer.pickup_address;

    const claimOfferBtn =
        document.getElementById("claimOfferBtn");

    const reservedOfferMessage =
        document.getElementById("reservedOfferMessage");

    claimOfferBtn.dataset.offerId = offer.offer_id;
    claimOfferBtn.dataset.transactionId = offer.my_transaction_id || "";

    const availablePortions =
        parseInt(offer.available_portions, 10);

    const reservedPortions =
        parseInt(offer.reserved_portions || 0, 10);

    const canCancelRequest =
        offer.my_transaction_id &&
        offer.my_transaction_status === "open";

    const hasLockedRequest =
        offer.my_transaction_status === "pending" ||
        offer.my_transaction_status === "done";

    const isFullyReserved =
        reservedPortions >= availablePortions;

    claimOfferBtn.disabled = false;

    claimOfferBtn.classList.remove(
        "claim-offer-btn",
        "cancel-request-btn"
    );

    if (canCancelRequest) {

        reservedOfferMessage.classList.add("hidden");

        claimOfferBtn.classList.remove("hidden");
        claimOfferBtn.disabled = false;
        claimOfferBtn.innerText = "Ακύρωση αιτήματος";
        claimOfferBtn.classList.add("cancel-request-btn");

        claimOfferBtn.dataset.mode = "cancel";
        claimOfferBtn.dataset.transactionId =
            offer.my_transaction_id || "";

    } else if (hasLockedRequest) {

        reservedOfferMessage.classList.remove("hidden");

        reservedOfferMessage.innerText =
            "Δεν δικαιούστε παραπάνω από μία μερίδα σε κάθε αίτηση.";

        claimOfferBtn.classList.remove("hidden");
        claimOfferBtn.disabled = true;
        claimOfferBtn.innerText = "Ήδη έχετε κάνει αίτηση";

        claimOfferBtn.dataset.mode = "blocked";
        claimOfferBtn.dataset.transactionId = "";

    } else if (isFullyReserved) {

        claimOfferBtn.classList.add("hidden");

        reservedOfferMessage.classList.remove("hidden");
        reservedOfferMessage.innerText =
            "Οι μερίδες είναι δεσμευμένες.";

        claimOfferBtn.dataset.mode = "claim";
        claimOfferBtn.dataset.transactionId = "";

    } else {

        reservedOfferMessage.classList.add("hidden");

        claimOfferBtn.classList.remove("hidden");
        claimOfferBtn.disabled = false;
        claimOfferBtn.innerText = "Θέλω αυτή την προσφορά";
        claimOfferBtn.classList.add("claim-offer-btn");

        claimOfferBtn.dataset.mode = "claim";
        claimOfferBtn.dataset.transactionId = "";
    }

    offerDetailsModal.classList.remove("hidden");
}

document.addEventListener("click", (e) => {

    if (e.target.closest("#closeOfferDetailsModal")) {
        return;
    }

    const card = e.target.closest(".available-offer-card");

    if (!card) {
        return;
    }

    const offerId = card.dataset.offerId;

    const offer = availableOffersData.find(
        item => item.offer_id == offerId
    );

    if (offer) {
        openOfferDetails(offer);
    }
});


closeOfferDetailsModal.addEventListener("click", (e) => {
    e.stopPropagation();
    offerDetailsModal.classList.add("hidden");
});

const claimOfferBtn =
document.getElementById("claimOfferBtn");


claimOfferBtn.addEventListener("click", async () => {

    const mode =
    claimOfferBtn.dataset.mode;

    const originalText =
    claimOfferBtn.innerText;

    claimOfferBtn.disabled = true;
    claimOfferBtn.innerText = "Loading...";

    const formData =
    new FormData();

    let url = "";

    if(mode === "cancel"){

        url =
        "../php/cancelTransaction.php";

        formData.append(
            "transaction_id",
            claimOfferBtn.dataset.transactionId
        );

    } else {

        url =
        "../php/createTransaction.php";

        formData.append(
            "offer_id",
            claimOfferBtn.dataset.offerId
        );
    }

    try {
        
        const response =
        await fetch(
            url,
            {
                method: "POST",
                body: formData
            }
        );

        const result =await response.json();


        if(result.success){

            if(mode === "claim"){

                claimOfferBtn.innerText =
                "Ακύρωση αιτήματος";

                claimOfferBtn.classList.remove(
                    "claim-offer-btn"
                );

                claimOfferBtn.classList.add(
                    "cancel-request-btn"
                );

                claimOfferBtn.dataset.mode =
                "cancel";

                claimOfferBtn.dataset.transactionId =
                result.transaction_id || "";

            } else {

                claimOfferBtn.innerText =
                "Θέλω αυτή την προσφορά";

                claimOfferBtn.classList.remove(
                    "cancel-request-btn"
                );

                claimOfferBtn.classList.add(
                    "claim-offer-btn"
                );

                claimOfferBtn.dataset.mode =
                "claim";

                claimOfferBtn.dataset.transactionId =
                "";
            }

        await loadAvailableOffers();

        } else {

            claimOfferBtn.innerText =
            originalText;

            alert(
                result.message ||
                "Η ενέργεια απέτυχε."
            );

            await loadAvailableOffers();

            const freshOffer =
                availableOffersData.find(
                    offer =>
                        String(offer.offer_id) ===
                        String(claimOfferBtn.dataset.offerId)
                );

            if (freshOffer) {
                openOfferDetails(freshOffer);
            }
        }

    } catch(error){

        console.log(error);

        claimOfferBtn.innerText =
        originalText;

    } finally {

        if(!claimOfferBtn.classList.contains("hidden")){
            claimOfferBtn.disabled = false;
        }
    }
});


// Notifications
const notificationsBtn =
document.getElementById("notificationsBtn");

const notificationsPanel =
document.getElementById("notificationsPanel");

async function loadNotifications() {
    try {
        const response = await fetch("../php/getNotifications.php");
        const data = await response.json();

        if(!data.success){
            return;
        }

        notificationsBtn.innerText =
            `Ειδοποιήσεις (${data.unread_count})`;

        if(data.notifications.length === 0){
            notificationsPanel.innerHTML = `
                <p class="empty-notifications">
                    Δεν υπάρχουν ειδοποιήσεις
                </p>
            `;
            return;
        }

        notificationsPanel.innerHTML = "";

        data.notifications.forEach(notification => {
            notificationsPanel.innerHTML += `
                <div 
                    class="notification-card ${notification.status}"
                    data-notification-id="${notification.notification_id}"
                    data-type="${notification.type}"
                    data-transaction-id="${notification.transaction_id || ''}"
                    data-title="${notification.title || ''}"
                    data-cook-username="${notification.cook_username || ''}">

                    <p>${notification.message}</p>

                    <div class="notification-time">
                        ${notification.created_at}
                    </div>
                </div>
            `;
        });

    } catch(error){
        console.log(error);
    }
}

notificationsBtn.addEventListener("click", async () => {
    notificationsPanel.classList.toggle("hidden");

    if(!notificationsPanel.classList.contains("hidden")){
        await fetch("../php/markNotificationsRead.php", {
            method: "POST"
        });

        notificationsBtn.innerText = "Ειδοποιήσεις (0)";
        loadNotifications();
    }
});

loadNotifications();
setInterval(loadNotifications, 10000);


// Notification's card
document.addEventListener("click", async (e) => {

    const notification =
    e.target.closest(".notification-card");

    if(!notification){
        return;
    }

    const notificationId =
    notification.dataset.notificationId;

    const formData =
    new FormData();

    formData.append(
        "notification_id",
        notificationId
    );

    const response =
    await fetch(
        "../php/getNotificationAction.php",
        {
            method: "POST",
            body: formData
        }
    );

    const result =
    await response.json();

    if(!result.success){
        alert(
            result.message ||
            "Δεν είναι διαθέσιμη αυτή η ειδοποίηση."
        );
        return;
    }

    if(result.action === "open_request_decision"){
        openRequestDecisionModal(result);
        return;
    }

    if(result.action === "show_canceled_message"){
        openCanceledRequestModal(result);
        return;
    }

    if(result.action === "enter_confirmation_code"){
        openConfirmationCodeModal(result);
        return;
    }

    if(result.action === "open_rating_form"){
        openRatingModal(result);
        return;
    }
});

const requestDecisionModal = document.getElementById("requestDecisionModal");
const requestDecisionText = document.getElementById("requestDecisionText");
const closeRequestDecisionModal = document.getElementById("closeRequestDecisionModal");

const acceptTransactionBtn = document.getElementById("acceptTransactionBtn");
const rejectTransactionBtn = document.getElementById("rejectTransactionBtn");

const requestCanceledModal = document.getElementById("requestCanceledModal");
const requestCanceledText = document.getElementById("requestCanceledText");
const closeRequestCanceledModal = document.getElementById("closeRequestCanceledModal");

function openRequestDecisionModal(data) {
    requestDecisionText.innerText =
        "Ο χρήστης @" +
        data.actor_username +
        " ζήτησε την προσφορά \"" +
        data.offer_title +
        "\".";

    acceptTransactionBtn.dataset.transactionId = data.transaction_id;
    rejectTransactionBtn.dataset.transactionId = data.transaction_id;

    requestDecisionModal.classList.remove("hidden");
}

function openCanceledRequestModal(data) {
    requestCanceledText.innerText =
        "Ο χρήστης @" +
        data.actor_username +
        " ακύρωσε το αίτημά του για την προσφορά \"" +
        data.offer_title +
        "\".";

    requestCanceledModal.classList.remove("hidden");
}

closeRequestDecisionModal.addEventListener("click", () => {
    requestDecisionModal.classList.add("hidden");
});

closeRequestCanceledModal.addEventListener("click", () => {
    requestCanceledModal.classList.add("hidden");
});

// Reject transaction 

rejectTransactionBtn.addEventListener("click", async () => {

    const formData = new FormData();

    formData.append(
        "transaction_id",
        rejectTransactionBtn.dataset.transactionId
    );

    const response = await fetch("../php/rejectTransaction.php", {
        method: "POST",
        body: formData
    });

    const result = await response.json();

    if(result.success){

        requestDecisionModal.classList.add("hidden");

        loadNotifications();
        loadAvailableOffers();

    } else {

        alert(result.message || "Η απόρριψη απέτυχε.");
    }
});


// Accept transaction

acceptTransactionBtn.addEventListener("click", async () => {

    const formData = new FormData();

    formData.append(
        "transaction_id",
        acceptTransactionBtn.dataset.transactionId
    );

    const response = await fetch("../php/acceptTransaction.php", {
        method: "POST",
        body: formData
    });

    const result = await response.json();

    if(result.success){

        requestDecisionModal.classList.add("hidden");

        loadNotifications();
        loadAvailableOffers();
        loadMyOffers();

    } else {

        alert(result.message || "Η αποδοχή απέτυχε.");
    }
});


const confirmationCodeModal =
document.getElementById("confirmationCodeModal");

const closeConfirmationCodeModal =
document.getElementById("closeConfirmationCodeModal");

const submitConfirmationCodeBtn =
document.getElementById("submitConfirmationCodeBtn");

const confirmationCodeInput =
document.getElementById("confirmationCodeInput");

const confirmationCodeError =
document.getElementById("confirmationCodeError");

closeConfirmationCodeModal.addEventListener("click", () => {
    confirmationCodeModal.classList.add("hidden");
});

confirmationCodeInput.addEventListener("input", () => {
    confirmationCodeInput.classList.remove("error");
    confirmationCodeError.classList.add("hidden");
});

submitConfirmationCodeBtn.addEventListener("click", async () => {

    confirmationCodeInput.classList.remove("error");
    confirmationCodeError.classList.add("hidden");

    const formData = new FormData();

    formData.append(
        "transaction_id",
        submitConfirmationCodeBtn.dataset.transactionId
    );

    formData.append(
        "confirmation_code",
        confirmationCodeInput.value
    );

    submitConfirmationCodeBtn.disabled = true;
    submitConfirmationCodeBtn.innerText = "Loading...";

    try {

        const response = await fetch("../php/completeTransaction.php", {
            method: "POST",
            body: formData
        });

        const result = await response.json();

        if(result.success){

            confirmationCodeModal.classList.add("hidden");

            confirmationCodeInput.value = "";

            loadNotifications();
            loadAvailableOffers();

        } else {

            confirmationCodeInput.classList.add("error");
            confirmationCodeError.classList.remove("hidden");
        }

    } catch(error){

        console.log(error);

        confirmationCodeInput.classList.add("error");
        confirmationCodeError.classList.remove("hidden");

    } finally {

        submitConfirmationCodeBtn.disabled = false;
        submitConfirmationCodeBtn.innerText = "Επιβεβαίωση";
    }
});

function openConfirmationCodeModal(result){

    submitConfirmationCodeBtn.dataset.transactionId =
        result.transaction_id;

    confirmationCodeInput.value = "";

    confirmationCodeInput.classList.remove("error");

    confirmationCodeError.classList.add("hidden");

    confirmationCodeModal.classList.remove("hidden");
}


let selectedRating = 0;
let currentRatingTransactionId = null;

function openRatingModal(data){
    selectedRating = 0;
    currentRatingTransactionId = data.transaction_id;

    document.getElementById("ratingTitle").innerText =
        `Αξιολογήστε το φαγητό ${data.offer_title} του χρήστη @${data.actor_username}`;

    document.querySelectorAll("#ratingStars span").forEach(star => {
        star.classList.remove("selected");
    });

    document.getElementById("ratingModal").classList.remove("hidden");
}

async function submitRating(
    transactionId,
    rating
){

    const formData = new FormData();

    formData.append(
        "transaction_id",
        transactionId
    );

    formData.append(
        "rating",
        rating
    );

    try{

        const response = await fetch(
            "../php/rateTransaction.php",
            {
                method: "POST",
                body: formData
            }
        );

        const result =
            await response.json();

        alert(result.message);

        if(result.success){

            loadNotifications();

            selectedRating = 0;
            currentRatingTransactionId = null;
        }

    }catch(error){

        console.error(error);

        alert(
            "Προέκυψε σφάλμα κατά τη βαθμολόγηση."
        );
    }
}

document.querySelectorAll("#ratingStars span").forEach(star => {
    star.addEventListener("click", () => {
        selectedRating = parseInt(star.dataset.rating, 10);

        document.querySelectorAll("#ratingStars span").forEach(s => {
            s.classList.toggle(
                "selected",
                parseInt(s.dataset.rating, 10) <= selectedRating
            );
        });
    });
});

document.getElementById("submitRatingBtn").addEventListener("click", () => {
    if(selectedRating < 1 || selectedRating > 5){
        alert("Επιλέξτε βαθμολογία από 1 έως 5 αστέρια.");
        return;
    }

    document.getElementById("ratingModal").classList.add("hidden");

    submitRating(
        currentRatingTransactionId,
        selectedRating
    );
});

document.getElementById("cancelRatingBtn").addEventListener("click", () => {
    document.getElementById("ratingModal").classList.add("hidden");
});
