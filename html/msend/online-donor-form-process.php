<?php
	date_default_timezone_set("Asia/Kolkata");
	$name = $_POST['name'];
	$contact= $_POST['contact'];
	$postal_address= $_POST['postal_address'];
	$email= $_POST['email'];
	$pan_number= $_POST['pan_number'];
	$amount= $_POST['amount'];

	$mail_to = "mannagamfoundation@gmail.com";
	$subject = "Mail From Mannagam Foundation Online Donor";

	$body_message = 'Name: '.$name."\n";
	$body_message .= 'Contact Number: '.$contact."\n";
	$body_message .= 'Postal Address: '.$postal_address."\n";
	$body_message .= 'E-mail: '.$email."\n";
	$body_message .= 'PAN Number: '.$pan_number."\n";
	$body_message .= 'Amount: '.$amount."\n";
	$body_message .= 'Date: '.date('d-M-Y h:m:s')."\n";


	$headers = "From: info@mannagamfoundation.org" . "\r\n" . "CC: jarvisseo.com@gmail.com";

	$mail_status = mail($mail_to, $subject, $body_message, $headers);
	if($mail_status == true){
	    //echo "<script>alert('Thank you for your contibution to Mannagam. We will email you receipt shortly.');</script>";
	    echo "<script type='text/javascript'>window.location.href='../thank-you-donation.php'</script>";

	}else{
	    echo "<script>alert('Sorry! Please try again. Contact Administrator info@mannagamfoundation.org');</script>";
	    echo "<script type='text/javascript'>window.location.href='../online-donor-form.php'</script>";

	}
?>