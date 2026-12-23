<?php
	session_start();
	
	//ob_start();
	//ini_set('show_error',true);
	
	include('../includes/configs.php');
	include('../includes/db_class.php');
	include('../includes/functions.php');
	include('../includes/route_functions.php');

	date_default_timezone_set('Asia/Jakarta');

	$db = new mysqlDB(db_host, db_un, db_pwd, db_name);

	$act = strip_tags($_POST['act']);
	$key = $_POST['key']; 

	//Variabel Log & Page 
	$table = "uro_ppd_morbid"; //Table Data
	$redir_suc = Route::urlAddress("daftar_morbiditas_pendidikan.php");
	$redir_fail = Route::urlAddress("detail_morbiditas_pendidikan.php");
	
	

	$act = strip_tags($_POST['act']);
	$key = $_POST['key']; 
	// script simpan
	$record['id_ppd'] = $_POST['id_ppd'];
	$record['tanggal'] = formatDate($_POST['tanggal']);
	$record['id_morbid'] = $_POST['id_morbid'];
	$record['uraian'] = $_POST['uraian'];
	
	
	if($act=='save') // TAMBAH DATA
	{
		if($key == ''){
			$query = $db->mysql_insert_array($table, $record); //Insert Data
			$do = $db->exec_sql($query);
			$key = $db->last_inserted_id();
		}else{
			$query = $db->mysql_update_array($table, $record,"where id_ppd_morbid = '$key'"); // Edit Data
			$do = $db->exec_sql($query);
		}
		
		
		if(mysql_errno() == 0){
			header("Location: ../$redir_suc");
		}else{
			header("Location: ../$redir_fail");
		}
	}else if($act == 'delete'){
		$db_e = $db->exec_sql("delete from uro_ppd_morbid where id_ppd_morbid = '$key'");
		
		if(mysql_errno() == 0){
			header("Location: ../$redir_suc");
		}
	}
	

	ob_end_flush()
?>