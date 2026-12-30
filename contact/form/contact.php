<?php
$to = "$mail";
$subject = "پیام جدید";
$body = "<html>
<body dir=\"rtl\" style=\"font-family:Tahoma, Geneva, sans-serif; font-size:12px;\">
$message
<hr>
نام: $user <br>
ایمیل: $email <br>
شماره تماس: $telmob <br>
وب: $web <br>
</html>
</body>";
$headers = "From: $email \r\n";
$headers .= "Content-type: text/html; charset=utf-8 \r\n";
if (mail($to, $subject, $body, $headers)) {
	echo "<div class=\"contact-send\">پیام شما با موفقیت برای ما ارسال شد!</div>";
    } 
else {
    echo("<div class=\"contact-error\">خطا! لطفا مجددا امتحان کنید.</div>");
	$error = 1;
    }
?>
