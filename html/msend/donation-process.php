<?php
	date_default_timezone_set("Asia/Kolkata");
	$name = $_POST['name'];
	$contact= $_POST['mobile'];
	$country= $_POST['country'];
	$amount= $_POST['amount'];

	$mail_to = "mannagamfoundation@gmail.com";
	$subject = "Mail From Mannagam Foundation Donor (Foreign Funds)";

	$body_message = 'Name: '.$name."\n";
	$body_message .= 'Contact Number: '.$contact."\n";
	$body_message .= 'Country: '.$country."\n";
	$body_message .= 'Amount: '.$amount."\n";
	$body_message .= 'Date: '.date('d-M-Y h:m:s')."\n";


	$headers = "From: info@mannagamfoundation.org" . "\r\n" . "CC: jarvisseo.com@gmail.com";

	$mail_status = mail($mail_to, $subject, $body_message, $headers);
	if($mail_status == true){
	    //echo "<script>alert('Thank you for showing interest in Mannagam. We will contact you shortly.');</script>";
	    echo "<script type='text/javascript'>window.location.href='../thank-you-donation.php'</script>";

	}else{
	    echo "<script>alert('Sorry! Please try again. Contact Administrator info@mannagamfoundation.org');</script>";
	    echo "<script type='text/javascript'>window.location.href='../donation.php'</script>";

	}
?>