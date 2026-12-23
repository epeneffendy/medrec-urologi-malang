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
	$table = "uro_morbid"; //Table Data
	$redir_suc = Route::urlAddress("daftar_morbid.php");
	$redir_fail = Route::urlAddress("detail_morbid.php");
	
	

	$act = strip_tags($_POST['act']);
	$key = $_POST['key']; 
	// script simpan
	$record['nama'] = $_POST['nama'];
	$record['tipe'] = $_POST['tipe'];
	$record['level'] = $_POST['level'];
	$record['nilai'] = $_POST['nilai'];
	
	if($act=='save') // TAMBAH DATA
	{
		if($key == ''){
			$query = $db->mysql_insert_array($table, $record); //Insert Data
			$do = $db->exec_sql($query);
			$key = $db->last_inserted_id();
		}else{
			$query = $db->mysql_update_array($table, $record,"where id_morbid = '$key'"); // Edit Data
			$do = $db->exec_sql($query);
		}
		
		
		if(mysql_errno() == 0){
			header("Location: ../$redir_suc");
		}else{
			header("Location: ../$redir_fail");
		}
	}elseif($act == 'delete'){
		$do = $db->exec_sql("delete from $table where id_morbid = '$key'");

		header("Location: ../$redir_suc");
	}
	

	ob_end_flush()
?>