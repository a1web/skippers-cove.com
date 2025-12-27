<?php

$emailrecipient = "reservations@skippers-cove.com";
//$emailrecipient = "stan@purecreate.net";
$name = stripslashes($_POST['name']);
if(isset($_POST['email'])){
	$emailsender = stripslashes($_POST['email']);
}
else {
	$emailsender = "reservations@skippers-cove.com";
}
$subject = stripslashes($_POST['subject']);
//$message = stripslashes($_POST['message']);
$carboncopy = $_POST['carboncopy']; // check box form field to send copy back to user ($_POST['email'])

/* 

// Future fields
$website = stripslashes($_POST['website']); // text form field
$httphost = $_SERVER['HTTP_HOST']; // e.g.  www.skippers-cove.com
$referrer = $_SERVER['HTTP_REFERER']; // e.g. http://www.skippers-cove.com/email.html
$ip=$_SERVER['REMOTE_ADDR']; //IP of the user
// $_SERVER['SERVER_ADDR']
// $_SERVER['SERVER_NAME'] 
$timestamp = time();
$datum = date("Y-m-d (D) H:i:s", $timestamp);

// Test Data
$name = 'Stan Carver II';
$email = 'stan@purecreate.net';
$website = 'http://www.purecreaete.net';
$message = 'blah blah blah';

*/

$message = "Name: $name";
$message .= "\rEmail: $emailsender";
if(isset($_POST['arrival_date'])){$message .= "\rArrival Date: ".$_POST['arrival_date'];}
if(isset($_POST['phone'])){$message .= "\rPhone: ".$_POST['phone'];}
if(isset($_POST['message'])){$message .= "\r\rMessage: ".stripslashes($_POST['message']);}

$headers  = "From: $emailsender\r\n";

if(isset($_POST['carboncopy'])){$headers .= "Cc: $emailsender\r\n";}

/*
// TODO: If not Ajax, redirect to thank you page
if(isset($_POST['redirect_url'])){
	header("Location: ".$_POST['redirect_url'] ) ;
}
*/

if(mail($emailrecipient, $subject, $message, $headers)){
	echo "Message Sent Successfully.";
}
else {
	echo "An error occurred while trying to send your message.";
}


/*
// How to send HTML email 
// To send HTML mail, the Content-type header must be set
$headers  = 'MIME-Version: 1.0' . "\r\n";
$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";

// Additional headers
$headers .= 'To: Mary <mary@example.com>, Kelly <kelly@example.com>' . "\r\n";
$headers .= 'From: Birthday Reminder <birthday@example.com>' . "\r\n";
$headers .= 'Cc: birthdayarchive@example.com' . "\r\n";
$headers .= 'Bcc: birthdaycheck@example.com' . "\r\n";

// Mail it
mail($to, $subject, $message, $headers);
*/

?>