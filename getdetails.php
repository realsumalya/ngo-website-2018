		<?php 
			$f = rand(1, 5);
			if ($f == 1) 
			{
				$font = "Showcard Gothic";
			}
			else if ($f == 2) 
			{
				$font = "Forte";
			}
			else if ($f == 3) 
			{
				$font = "Broadway";
			}
			else if ($f == 4) 
			{
				$font = "Blackadder ITC";
			}
			else if ($f == 5) 
			{
				$font = "Castellar";
			}
			else
			{
				$font = "Showcard Gothic";
			}

			$chars = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890";
			$cap = substr(str_shuffle($chars), 0, 6);
			echo "<font face='".$font."'>".$cap."</font>";
		 ?>