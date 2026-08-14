<!-- index.html clone page
We created this page because we could not pass parameters to index.html  -->

<!-- Guard in case there is an open session -->
<?php
session_start();

if (isset($_SESSION["username"])) {
    header("Location: main.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
	
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<link rel="stylesheet" type="text/css" href="../css/style-forms.css">
		<script src="../js/session_check.js"></script>
		<title>Σύνδεση στο UniBite</title>
	</head>
	<body>
		<header>
		Καλώς Ήρθατε στο UniBite!
		<br>
		Συνδεθείτε.
		</header>
		<div class="forma">
			<form id="credentials" action="../php/signIn.php" method="POST">
				<input id="usr" type="text" name="username" placeholder=" Username" class="signIn">
				<br>
				<input id="pwd" type="password" name="password" placeholder=" Password" class="signIn">
				<br>
				<input id="submit-button" type="submit" value="Sign In" title="Sign In" class="signIn" disabled>
			</form>
            <div id="create">Ο Λογαριασμός δημιουργήθηκε με επιτυχία! Παρακαλούμε Συνδεθείτε.</div>
            <div id="fail" class="invalid">Λάθος στοιχεία σύνδεσης...</div>
			<div id="error" class="invalid">Προέκυψε σφάλμα!Προσπαθήστε αργότερα.</div>
			<br>
			<p>Not a user yet?</p>
			<a href="signUp.php" target="_self" title="Create Account" class="button-link">Sign Up</a>
		</div>
		<footer>
			<div>
				<p class="names">&copy Πύργας Αθανάσιος</p>
				<p class="names">Τμήμα Μηχανικών Η/Υ και Πληροφορικής</p>
			</div>
		</footer>
	</body>
	<script src="../js/signIn.js"></script>
</html>