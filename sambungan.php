<?php
	$sambungan = mysqli_connect("localhost" , "root", "", "sistemkehadiran");
	if (!$sambungan) {
		die("sambungan gagal");
	}
?>