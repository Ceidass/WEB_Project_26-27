// js/updateOffer.js

const editOfferModal =
    document.getElementById("editOfferModal");

const closeEditOfferModal =
    document.getElementById("closeEditOfferModal");

const cancelEditOfferBtn =
    document.getElementById("cancelEditOfferBtn");

const editOfferForm =
    document.getElementById("editOfferForm");

const openEditMapBtn =
    document.getElementById("openEditMapBtn");

function openEditOfferModal(offer) {

    document.getElementById("editOfferId").value =
        offer.offer_id;

    document.getElementById("editOfferTitle").value =
        offer.title || "";

    document.getElementById("editOfferPortions").value =
        offer.portions || "";

    document.getElementById("editOfferNotes").value =
        offer.notes || "";

    document.getElementById("editPickupAddress").value =
        offer.pickup_address || "";

    document.getElementById("editPickupLat").value =
        offer.pickup_lat || "";

    document.getElementById("editPickupLng").value =
        offer.pickup_lng || "";

    document.getElementById("editPickupMapText").value =
        offer.pickup_lat && offer.pickup_lng
            ? offer.pickup_lat + ", " + offer.pickup_lng
            : "";

    document.getElementById("editPickupTime").value =
        offer.pickup_time
            ? offer.pickup_time.replace(" ", "T").slice(0, 16)
            : "";

    document
        .querySelectorAll('#editOfferForm input[name="allergens[]"]')
        .forEach(checkbox => {
            checkbox.checked =
                offer.allergens &&
                offer.allergens.includes(checkbox.value);
        });

    editOfferModal.classList.remove("hidden");
}

document.addEventListener("click", (e) => {

    if (e.target.closest(".delete-offer-x")) {
        return;
    }

    const card =
        e.target.closest(".my-offer-card");

    if (!card) {
        return;
    }

    const offerId =
        card.dataset.offerId;

    const offer =
        myOffersData.find(
            item =>
                String(item.offer_id) === String(offerId)
        );

    if (!offer) {
        return;
    }

    if (offer.status !== "active") {
        return;
    }

    openEditOfferModal(offer);
});

function closeEditModal() {
    editOfferModal.classList.add("hidden");
    editOfferForm.reset();
}

closeEditOfferModal.addEventListener(
    "click",
    closeEditModal
);

cancelEditOfferBtn.addEventListener(
    "click",
    closeEditModal
);

editOfferModal.addEventListener("click", (e) => {
    if (e.target === editOfferModal) {
        closeEditModal();
    }
});

editOfferForm.addEventListener("submit", async (e) => {

    e.preventDefault();

    const formData =
        new FormData(editOfferForm);

    try {

        const response =
            await fetch(
                "../php/updateOffer.php",
                {
                    method: "POST",
                    body: formData
                }
            );

        const result =
            await response.json();

        if (result.success) {

            alert("Η προσφορά ενημερώθηκε επιτυχώς.");

            closeEditModal();

            await loadMyOffers();
            await loadAvailableOffers();

        } else {

            alert(
                result.message ||
                "Η ενημέρωση απέτυχε."
            );
        }

    } catch (error) {

        console.log(error);

        alert(
            "Σφάλμα επικοινωνίας με τον server."
        );
    }
});


openEditMapBtn.addEventListener("click", () => {
    window.openPickupMap("edit");
});

