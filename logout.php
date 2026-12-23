<?php
	ob_start();
	include('includes/configs.php');
	include('includes/db_class.php');
	include('includes/functions.php');

	$db = new mysqlDB(db_host, db_un, db_pwd, db_name);
	
	session_start();
	
	//$log = createLog($_SESSION['id_login'],'', 'Logout dari Aplikasi','','');

	
	session_unregister("ssn_id");
	session_unregister("ssn_id_user");
	session_unregister("ssn_username");
	session_unregister("ssn_nama");
	session_unregister("ssn_hak_akses");
	session_unset();
	session_destroy();

	header("location: .");
	
	ob_end_flush();
?>