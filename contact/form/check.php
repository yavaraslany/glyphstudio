<?php
if ($user == ''){
	echo "<div class=\"contact-error\">فیلد نام نباید خالی باشد!</div>";
	$error = 1;
	}
	elseif ($email == ''){
		echo "<div class=\"contact-error\">فیلد ایمیل نباید خالی باشد!</div>";
		$error = 1;	
		}
		elseif ($message == ''){
			echo "<div class=\"contact-error\">لطفا پیام خود را وارد نمائید!</div>";
			$error = 1;	
			}
			elseif ($antispam != ''){
				echo "<div class=\"contact-error\">در فیلد ضد اسپم چیزی ننویسید!</div>";
				$error = 1;	
			}
?>