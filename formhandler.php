
<?php

$Firstname = $_POST['first_name'];
$Lastname = $_POST['last_name'];
$visitor_email = $_POST['email'];
$subject = $_POST['subject'];
$message = $_POST['message'];

$email_form = '';
$email_subject = 'New Form Submission'
$email_body = "User First name: $Firstname.\n".
               "User Email: $visitor_email.\n".
               "Subject: $subject.\n". 
               "Message: $message.\n";

$to = 'Arcforceone@Outlook.com';

$headers = "From: $email_form \r\n^n"

$headers .= "Reply-To: $visitor_email \r\n^n;

mail($to,$email_subject,$email_body,$headers);

header("Location: contact.html");

?>