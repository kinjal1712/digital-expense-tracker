<?php 
$to='kinjalchampaneria1712@gmail.com';
$subject="Test Email from PHP";
$message="This is a test email sent from PHP script.";
$from='kinjalchampaneria1712@gmail.com';
if(mail($to,$subject,$message,$from))
{
    echo "Email sent successfully.";
}
else
{
    echo "Failed to send email.";
}
?>