<?php
if(isset($_POST['valoare']) && isset($_POST['zi']) && isset($_POST['luna'])) {
	require("db.php");
	$conn = new mysqli($servername, $username, $password, $dbname);
	// Check connection
	if ($conn->connect_error) {
	    die("Connection failed: " . $conn->connect_error);
	}

	$valoare = (int)$_POST['valoare'];
	$zi = (int)$_POST['zi'];
	$luna = (int)$_POST['luna'];
	$descriere = $_POST['descriere'];

	$sql = "INSERT INTO bonuri (valoare, zi, luna, descriere)
	VALUES (?, ?, ?, ?)";
	$stmt = $conn->prepare($sql);
	$stmt->bind_param("iiis", $valoare, $zi, $luna, $descriere);

	if ($stmt->execute()) {
	    session_start();
	    $_SESSION['mesaj'] = "Bon adaugat in baza de date";
	    header("Location: index.php");
	} else {
	    echo "Error: " . $sql . "<br>" . $conn->error;
	}

	$conn->close();
} else {
	header("Location: index.php");
}
?>