<?php

	if(session_status() == PHP_SESSION_NONE) {
		session_start();
	}
		
	// id (!isset($_SESSION["idpengguna"])) {
	// echo "<script>window.location='logout.php'</script>";
	//}
?>