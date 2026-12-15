<?php
if(isset($_GET['id'])) {
	require("db.php");
	$conn = new mysqli($servername, $username, $password, $dbname);
	// Check connection
	if ($conn->connect_error) {
	    die("Connection failed: " . $conn->connect_error);
	}

	$id = (int)$_GET['id'];

	// sql to delete a record
	$stmt = $conn->prepare("DELETE FROM bonuri WHERE id=?");
	$stmt->bind_param("i", $id);

	if ($stmt->execute()) {
	    session_start();
	    $_SESSION['mesaj'] = "Bon sters din baza de date";
	    header("Location: index.php");
	} else {
	    echo "Error deleting record: " . $conn->error;
	}

	$conn->close();
}
else {
	header("Location: index.php");
}
?>