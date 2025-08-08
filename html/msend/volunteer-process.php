<?php
	date_default_timezone_set("Asia/Kolkata");
	$name = $_POST['name'];
	$email= $_POST['email'];
	$contact= $_POST['contact'];
	$nationaity= $_POST['nationaity'];
	$interest= $_POST['interest'];
	$message= $_POST['message'];

	$mail_to = "mannagamfoundation@gmail.com";
	$subject = "Mail From Mannagam Foundation Volunteers";

	$body_message = 'Name: '.$name."\n";
	$body_message .= 'E-mail: '.$email."\n";
	$body_message .= 'Contact Number: '.$contact."\n";
	$body_message .= 'Nationality: '.$nationaity."\n";
	$body_message .= 'Interest: '.$interest."\n";
	$body_message .= 'Message: '.$message."\n";
	$body_message .= 'Date: '.date('d-M-Y h:m:s')."\n";


	$headers = "From: info@mannagamfoundation.org" . "\r\n" . "CC: jarvisseo.com@gmail.com";

	$mail_status = mail($mail_to, $subject, $body_message, $headers);
	if($mail_status == true){
	    echo "<script>alert('Thank you for the message. We will contact you shortly.');</script>";
	    //header('Location:./volunteer.php');
	    echo "<script type='text/javascript'>window.location.href='../volunteer.php'</script>";

	}else{
	    echo "<script>alert('Sorry! Please try again. Contact Administrator info@mannagamfoundation.org');</script>";
	    //header('Location:./volunteer.php');
	    echo "<script type='text/javascript'>window.location.href='../volunteer.php'</script>";

	}
?>