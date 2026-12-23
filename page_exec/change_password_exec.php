<?php
	session_start();
	
	include('../includes/configs.php');
	include('../includes/db_class.php');
	include('../includes/functions.php');
	include('../includes/route_functions.php');

	date_default_timezone_set('Asia/Jakarta');

	$db = new mysqlDB(db_host, db_un, db_pwd, db_name);

	$act = strip_tags($_POST['act']);
	$key = $_POST['key']; 

	//Variabel Log & Page 
	$table = "mr_user"; //Table Data
	$redir_suc = Route::urlAddress("index.php");
	$redir_fail = Route::urlAddress("ubah_pass");
	
	$sql_info = $db->exec_sql("select u.*, h.nama_hakakses from mr_user u, mr_hakakses h where u.id_hakakses = h.id_hakakses and u.id_user='".$_SESSION['ssn_id_user']."' ");
    $row_info = mysql_fetch_array($sql_info);

	$act = strip_tags($_POST['act']);
	$key = $_POST['key']; 
	// script simpan
	$record['id_hakakses'] = $_POST['id_hakakses'];
	
	if($_POST['passbaru'] != '')
		$passbaru = encodePwd($_POST['passbaru']);

		$query="UPDATE mr_user SET pass='".$passbaru."' where id_user='".$_SESSION['ssn_id_user']."'";
		$do=$db->exec_sql($query);	
		//exit();
		if($do){
			header("Location: ../$redir_suc");
		}else{
			header("Location: ../$redir_fail");
		}
	ob_end_flush()
?>