<?php
require 'config/db.php';

$errorMSG = "";

$fname = "";
$lname = "";
$email = "";
$phone = "";
$message = "";

// FIRSTNAME
if (empty($_POST["fname"])) {
	$errorMSG = "First Name is required. ";
} else {
	$fname = $_POST["fname"];
}

// LASTNAME
if (empty($_POST["lname"])) {
	$errorMSG = "Last Name is required. ";
} else {
	$lname = $_POST["lname"];
}

// EMAIL
if (empty($_POST["email"])) {
	$errorMSG .= "Email is required. ";
} else {
	$email = $_POST["email"];
}

// PHONE
if (empty($_POST["phone"])) {
	$errorMSG .= "Phone is required. ";
} else {
	$phone = $_POST["phone"];
}

// MESSAGE
if (!empty($_POST["message"])) {
	$message = $_POST["message"];
}

$subject = 'Contact Inquiry from Website';

$EmailTo = "info@yourdomain.com"; // Replace with your email.

// prepare email body text
$Body = "";
$Body .= "fname: ";
$Body .= $fname;
$Body .= "\n";
$Body .= "lname: ";
$Body .= $lname;
$Body .= "\n";
$Body .= "email: ";
$Body .= $email;
$Body .= "\n";
$Body .= "phone: ";
$Body .= $phone;
$Body .= "\n";
$Body .= "message: ";
$Body .= $message;
$Body .= "\n";

$success = $conn->query("INSERT INTO `forms` (fname, lname, email, phone, message) VALUES ('$fname', '$lname', '$email', '$phone', '$message')");

// send email
// $success = @mail($EmailTo, $subject, $Body, "From:" . $email);

// redirect to success page
if ($success && $errorMSG == "") {
	echo "success";
} else {
	if ($errorMSG == "") {
		echo "Something went wrong :(";
	} else {
		echo $errorMSG;
	}
}

?>
