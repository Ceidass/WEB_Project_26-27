<?php
session_start();

// Redirect user if there is no active session
if(!isset($_SESSION["username"])){
    header("Location: signIn.php");
    exit();
}

include "../php/db.php";

// Connect to database
$conn = dbconn();

// Get logged user
$username = $_SESSION["username"];

//Free the session so it does not block the rest of the app flow
session_write_close();

// Fetch profile photo path
$stmt = mysqli_prepare(
    $conn,
    "SELECT photo
     FROM users
     WHERE username=?"
);

mysqli_stmt_bind_param(
    $stmt,
    "s",
    $username
);

mysqli_stmt_execute($stmt);

mysqli_stmt_bind_result(
    $stmt,
    $photo
);

mysqli_stmt_fetch($stmt);

mysqli_stmt_close($stmt);
dbdisconn($conn);

// Default profile picture if empty
if(empty($photo)){
    $photo = "photos/profile/default.jpg";
}
?>

<!DOCTYPE html>
<html>

<head>
	<meta charset="UTF-8">
	<meta name="viewport"
		  content="width=device-width, initial-scale=1.0">

	<link rel="stylesheet"
		  type="text/css"
		  href="../css/style-forms.css">

	<!-- <link
		rel="stylesheet"
		href="https://unpkg.com/leaflet/dist/leaflet.css"
	/>
	<script
		src="https://unpkg.com/leaflet/dist/leaflet.js">
	</script> -->


	<link rel="stylesheet" href="../map/dist/leaflet.css">
	<script src="../map/dist/leaflet.js"></script>

	<title>Αρχική Σελίδα</title>
</head>

<body>

	<header>
		UniBite!
		<br>
		Αρχική Σελίδα
	</header>

	<!-- Profile picture container -->
	<div class="profile-container">

		<img
			id="profile-photo"
			src="/web/<?php echo htmlspecialchars($photo); ?>?v=<?php echo time(); ?>"
			alt="Profile Photo">

		<button
			id="change-photo-btn"
			type="button">

			✎

		</button>

	</div>

	<!-- Change profile picture popup -->
	<div id="photo-popup"
		 class="popup hidden">

		<div class="popup-box">

			<button
				id="close-popup"
				type="button">

				×

			</button>

			<h3>
				Αλλαγή φωτογραφίας
			</h3>


			<form
				id="profile-photo-form"
				action="../php/uploadProfilePhoto.php"
				method="POST"
				enctype="multipart/form-data">

				<input
					id="photo-input"
					type="file"
					name="photo"
					accept=".jpg,.jpeg,image/jpeg"
					required>

				<br><br>

				<button
					id="save-photo"
					type="submit">

					Αποθήκευση

				</button>

			</form>


			<div id="photo-error"
				 class="invalid">

				Επιτρέπονται μόνο JPG/JPEG εικόνες

			</div>

		</div>

	</div>

	<!-- Username -->
	<div id="usernameBox">
		<p>
			<?php echo htmlspecialchars("@".$username); ?>
		</p>
	</div>

	<!-- Full name -->
	<div id="fullnameBox">
		<p>Loading...</p>
	</div>

	<!-- Logout button -->
	<div class="logout-container">

		<div class="credits-box">
			Credits: <span id="userCredits">...</span>
		</div>

		<form
			action="../php/logout.php"
			method="POST">

			<button
				class="logout-btn"
				type="submit">

				Αποσύνδεση

			</button>

		</form>

	</div>


	<!-- Notifications -->
	<div class="notifications-wrapper">

		<button id="notificationsBtn" type="button">
			Ειδοποιήσεις (0)
		</button>

		<div id="notificationsPanel" class="notifications-panel hidden">
			<p class="empty-notifications">
				Δεν υπάρχουν ειδοποιήσεις
			</p>
		</div>

	</div>


	<div id="offerModal" class="modal hidden">
		<div class="modal-content">
			<button id="closeOfferModal" class="close-btn">&times;</button>

			<h2>Νέα προσφορά φαγητού</h2>

			<form id="offerForm" class="offer-form" enctype="multipart/form-data">

				<label>Τίτλος φαγητού</label>
				<input type="text" name="title" required>

				<label>Μερίδες</label>
				<input type="number" name="portions" min="1" required>

				<label>Φωτογραφία</label>
				<input type="file" name="photo" accept="image/*">

				<label>Σημειώσεις</label>
				<textarea 
					name="notes" 
					rows="4" 
					placeholder="Π.χ. είναι καυτερό, έχει σάλτσα, είναι vegetarian..."
				></textarea>

				<label>Αλλεργιογόνα</label>
				<div class="allergens">
					<label><input type="checkbox" name="allergens[]" value="gluten"> Γλουτένη</label>
					<label><input type="checkbox" name="allergens[]" value="milk"> Γάλα</label>
					<label><input type="checkbox" name="allergens[]" value="eggs"> Αυγά</label>
					<label><input type="checkbox" name="allergens[]" value="nuts"> Ξηροί καρποί</label>
					<label><input type="checkbox" name="allergens[]" value="fish"> Ψάρι</label>
					<label><input type="checkbox" name="allergens[]" value="mushrooms"> Μανιτάρια</label>
				</div>

				<label>Διεύθυνση / σημείο παράδοσης</label>
				<input 
					type="text" 
					id="pickupAddress" 
					name="pickup_address"
					placeholder="Π.χ. Εστία Β, δωμάτιο 203 ή Κεντρική βιβλιοθήκη"
					required
				>

				<label>Σημείο στον χάρτη</label>
				<div class="location-row">
					<input 
						type="text" 
						id="pickupMapText" 
						name="pickup_map_text"
						placeholder="Δεν έχει επιλεγεί σημείο στον χάρτη"
						readonly
					>

					<button type="button" id="openMapBtn">
						Επιλογή από χάρτη
					</button>
				</div>

				<input type="hidden" id="pickupLat" name="pickup_lat">
				<input type="hidden" id="pickupLng" name="pickup_lng">

				<label>Ώρα παραλαβής</label>
				<input type="datetime-local" name="pickup_time" required>

				<button type="reset" class="reset-btn">
    				Καθαρισμός φόρμας
				</button>

				<button type="submit" class="submit-btn">
					Δημιουργία προσφοράς
				</button>

			</form>
		</div>
	</div>

	<div id="mapModal" class="modal hidden">

		<div class="modal-content map-content">

			<button id="closeMapModal" class="close-btn">
				&times;
			</button>

			<h2>Επιλογή σημείου παραλαβής</h2>

			<div id="map"></div>

		</div>

	</div>



	<div id="editOfferModal" class="modal hidden">
		<div class="modal-content">
			<button id="closeEditOfferModal" class="close-btn" type="button">
				&times;
			</button>

			<h2>Επεξεργασία προσφοράς</h2>

			<form id="editOfferForm" class="offer-form" enctype="multipart/form-data">

				<input type="hidden" id="editOfferId" name="offer_id">

				<label>Τίτλος φαγητού</label>
				<input type="text" id="editOfferTitle" name="title" required>

				<label>Μερίδες</label>
				<input type="number" id="editOfferPortions" name="portions" min="1" required>

				<label>Νέα φωτογραφία</label>
				<input type="file" id="editOfferPhoto" name="photo" accept="image/*">

				<label>Σημειώσεις</label>
				<textarea
					id="editOfferNotes"
					name="notes"
					rows="4"
					placeholder="Π.χ. είναι καυτερό, έχει σάλτσα, είναι vegetarian..."
				></textarea>

				<label>Αλλεργιογόνα</label>
				<div class="allergens">
					<label><input type="checkbox" name="allergens[]" value="gluten"> Γλουτένη</label>
					<label><input type="checkbox" name="allergens[]" value="milk"> Γάλα</label>
					<label><input type="checkbox" name="allergens[]" value="eggs"> Αυγά</label>
					<label><input type="checkbox" name="allergens[]" value="nuts"> Ξηροί καρποί</label>
					<label><input type="checkbox" name="allergens[]" value="fish"> Ψάρι</label>
					<label><input type="checkbox" name="allergens[]" value="mushrooms"> Μανιτάρια</label>
				</div>

				<label>Διεύθυνση / σημείο παράδοσης</label>
				<input
					type="text"
					id="editPickupAddress"
					name="pickup_address"
					placeholder="Π.χ. Εστία Β, δωμάτιο 203 ή Κεντρική βιβλιοθήκη"
					required
				>

				<label>Σημείο στον χάρτη</label>
				<div class="location-row">
					<input
						type="text"
						id="editPickupMapText"
						name="pickup_map_text"
						placeholder="Δεν έχει επιλεγεί σημείο στον χάρτη"
						readonly
					>

					<button type="button" id="openEditMapBtn">
						Επιλογή από χάρτη
					</button>
				</div>

				<input type="hidden" id="editPickupLat" name="pickup_lat">
				<input type="hidden" id="editPickupLng" name="pickup_lng">

				<label>Ώρα παραλαβής</label>
				<input type="datetime-local" id="editPickupTime" name="pickup_time" required>

				<button type="button" id="cancelEditOfferBtn" class="reset-btn">
					Ακύρωση
				</button>

				<button type="submit" class="submit-btn">
					Αποθήκευση
				</button>

			</form>
		</div>
	</div>

	
	
	<section class="offers-map-section">

		<button id="openOfferModal" class="create-offer-btn" type="button">
			+ Δημιουργία προσφοράς
		</button>

		<section class="offers-section">

			<h2 id="offersTitle">Προσφορές (0)</h2>

			<div class="offers-tabs">
				<button id="myOffersTab" class="offers-tab active-tab" type="button">
					Οι προσφορές μου
				</button>

				<button id="otherOffersTab" class="offers-tab inactive-tab" type="button">
					Διαθέσιμες προσφορές
				</button>
			</div>

			<div id="myOffersList" class="offers-list">
				<p class="empty-offers">Δεν έχεις προσφορές</p>
			</div>

			<div id="availableOffersList" class="offers-list hidden">
				<p class="empty-offers">Δεν υπάρχουν διαθέσιμες προσφορές</p>
			</div>

		</section>

		<h2>Προσφορές στον χάρτη</h2>
		<div id="offersMap"></div>
		<div class="distance-filter-box">
			<label class="distance-switch-label">
				<input type="checkbox" id="distanceFilterToggle">
				<span>Φίλτρο απόστασης</span>
			</label>

			<input
				type="number"
				id="distanceFilterKm"
				min="1"
				step="0.5"
				placeholder="Ακτίνα σε km"
			>
		</div>

	</section>

	<!-- Foreign offer details modal -->
	<div id="offerDetailsModal" class="modal hidden">

		<div class="modal-content offer-details-content">

			<button id="closeOfferDetailsModal" class="close-btn" type="button">
				&times;
			</button>

			<div class="offer-popup-layout">

				<div class="offer-left-column">

					<img
						id="offerFoodPhoto"
						src="/web/photos/offers/default.jpg"
						alt="Food photo"
						class="offer-food-photo">

					<div class="offer-cook-box">

						<img
							id="offerCookPhoto"
							src="/web/photos/profile/default.jpg"
							alt="Cook photo"
							class="offer-popup-photo">

						<p id="offerCookUsername" class="offer-popup-username">
							@username
						</p>

					</div>

				</div>

				<div class="offer-right-column">

					<h2 id="offerFoodTitle">
						Τίτλος φαγητού
					</h2>

					<p id="offerPortionsText">
						Μερίδες: 0/0
					</p>

					<p id="offerDescriptionText" class="offer-description">
						Περιγραφή
					</p>
					<p id="offerAllergensText" class="offer-allergens">
						Πιθανά αλλεργιογόνα:
					</p>

				</div>

			</div>

			<div class="offer-contact-info">

				<p id="offerCookFullname"></p>
				<p id="offerCookTel"></p>
				<p id="offerCookEmail"></p>
				<p id="offerPickupTime"></p>
				<p id="offerPickupPoint"></p>

			</div>

			<button id="claimOfferBtn" class="claim-offer-btn" type="button">
				Θέλω αυτή την προσφορά
			</button>

			<p id="reservedOfferMessage" class="reserved-offer-message hidden">
    			Οι μερίδες είναι δεσμευμένες.
			</p>

		</div>

	</div>

	<!-- delete offer modal -->
	<div id="deleteOfferModal" class="modal hidden">
		<div class="modal-content confirm-content">
			<h3>Διαγραφή προσφοράς</h3>

			<p>
				Είστε σίγουροι ότι θέλετε να διαγράψετε την προσφορά;
			</p>

			<div class="confirm-actions">
				<button id="cancelDeleteOffer" type="button">
					Ακύρωση
				</button>

				<button id="confirmDeleteOffer" type="button">
					Διαγραφή
				</button>
			</div>
		</div>
	</div>


	<div id="requestDecisionModal" class="modal hidden">
		<div class="modal-content confirm-content">

			<button id="closeRequestDecisionModal" class="close-btn" type="button">
				&times;
			</button>

			<p id="requestDecisionText"></p>

			<div class="confirm-actions">
				<button id="acceptTransactionBtn" type="button">
					Αποδοχή
				</button>

				<button id="rejectTransactionBtn" type="button">
					Απόρριψη
				</button>
			</div>

		</div>
	</div>

	<div id="requestCanceledModal" class="modal hidden">
		<div class="modal-content confirm-content">

			<button id="closeRequestCanceledModal" class="close-btn" type="button">
				&times;
			</button>

			<p id="requestCanceledText"></p>

		</div>
	</div>

	<!-- confirmation modal -->
	<div id="confirmationCodeModal" class="modal hidden">
		<div class="modal-content confirm-content">

			<button id="closeConfirmationCodeModal" class="close-btn" type="button">
				&times;
			</button>

			<h3 id="confirmationCodeTitle">
				Εισάγετε τον 4ψήφιο κωδικό που θα σας δοθεί
				κατά την παραλαβή από τον μάγειρα.
			</h3>

			<input
				id="confirmationCodeInput"
				class="confirmation-code-input"
				type="text"
				maxlength="4"
				placeholder="0000">

			<p id="confirmationCodeError" class="confirmation-code-error hidden">
				Λάθος κωδικός. Προσπαθήστε ξανά.
			</p>

			<button id="submitConfirmationCodeBtn" type="button">
				Επιβεβαίωση
			</button>

		</div>
	</div>

	<div id="ratingModal" class="rating-modal hidden">
		<div class="rating-box">
			<h3 id="ratingTitle"></h3>

			<div id="ratingStars" class="rating-stars">
				<span data-rating="1">★</span>
				<span data-rating="2">★</span>
				<span data-rating="3">★</span>
				<span data-rating="4">★</span>
				<span data-rating="5">★</span>
			</div>

			<button id="submitRatingBtn">Βαθμολόγηση</button>
			<button id="cancelRatingBtn">Άκυρο</button>
		</div>
	</div>


	<footer>

		<div>

			<p class="names">
				&copy Πύργας Αθανάσιος
			</p>

			<p class="names">
				Τμήμα Μηχανικών Η/Υ και Πληροφορικής
			</p>

		</div>

	</footer>

	<script src="../js/main.js" defer></script>
	<script src="../js/offersMap.js" defer></script>
	<script src="../js/updateOffer.js"></script>

</body>
</html>