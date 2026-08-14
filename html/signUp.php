<?php
	
	session_start();

	if (isset($_SESSION["username"])) {
		header("Location: main.php");
		exit();
	}
	include '../php/username_check.php';
	
?>


<!DOCTYPE html>
<html>
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<link rel="stylesheet" type="text/css" href="../css/style-forms.css">
		<script src="../js/session_check.js"></script>
		<title>Εγγραφή</title>
	</head>
	<body>
		<header>
		Καλώς Ήρθατε στο UniBite!
		<br>
		Δημιουργείστε Λογαριασμό.
		</header>
		<div class="forma">
			<form id="credentials" action="../php/signUp.php" method="POST">
				<label for="usr"><b id="usr_inval" class="invalid">Το Username αυτό υπάρχει ήδη</b> 
								  Εισάγετε Username:</label>
				<br>
				<input id="usr" type="text" name="username" placeholder=" Username" class="signIn"> 
				<i id="usr_val" class="valid">OK &#x2713</i>
				<br>
				<label for="fname"><b id="fname_inval" class="invalid"> Πρέπει να εισάγεται όνομα ΚΑΙ επώνυμο</b>
					Εισάγετε ονοματεπώνυμο</label>
				<br>
				<input id="fname" type="text" name="fullname" placeholder="Fullname" class="signIn">
				<i id="fname_val" class="valid">OK &#x2713</i>
				<br>
				<label for="tel"><b id="tel_inval" class="invalid">Μη έγκυρος αριθμός</b>
								Εισάγετε τηλέφωνο</label>
				<br>
				<input id="tel" type="text" name="tel" placeholder="Telephone" class="signIn">
				<i id="tel_val" class="valid">OK &#x2713</i>
				<br>
				<label for="email"><b id="email_inval" class="invalid">Μη έγκυρο email</b>
									Εισάγετε Email:
				</label>
				<br>
				<input id="email"type="text" name="email" placeholder=" Email" class="signIn">
				<i id="email_val" class="valid">OK &#x2713</i>
				<br>
				<label for="pwd"><b id="pwd_inval" class="invalid">Ελέγξτε τις απαιτήσεις κωδικού (?)</b>
								  Εισάγετε κωδικό: 
								  <b id="pwd_info" title="Το password πρέπει να είναι τουλάχιστον 8 χαρακτήρες και να περιέχει τουλάχιστον ένα κεφαλαίο γράμμα,έναv αριθμό και κάποιο σύμβολο (π.χ. #$*&@)"> ?</b>
				</label>
				<br>
				<input id="pwd" type="password" name="password" placeholder=" Password" class="signIn">
				<i id="pwd_val" class="valid">OK &#x2713</i>
				<br>
				<label for="pwd_rep"><b id="pwd_rep_inval" class="invalid">Οι κωδικοί δεν ταιριάζουν</b>Επιβεβαιώστε τον κωδικό σας:</label>
				<br>
				<input id="pwd_rep" type="password" name="password_validate" placeholder=" Validate Password" class="signIn">
				<i id="pwd_rep_val" class="valid">OK &#x2713</i>
				<br>
				<input id="submit-button" type="submit" value="Sign Up" title="Sign Up" class="signIn" disabled>
				<br>
				
			</form>
			<p>Already a user?</p>
			<a href="signIn.php" target="_self" title="Sign In" class="button-link">Sign In</a>
		</div>
		<div id="fail" class="invalid">Κάτι πήγε στραβά! Προσπαθήστε ξανά.</div>
		<footer>
			<div>
				<p class="names">&copy Πύργας Αθανάσιος</p>
				<p class="names">Τμήμα Μηχανικών Η/Υ και Πληροφορικής</p>
			</div>
		</footer>
	</body>
	<script src="../js/signUp.js"></script>
</html>
