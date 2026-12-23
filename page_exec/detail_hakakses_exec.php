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
	$table = "mr_hakakses"; //Table Data
	$redir_suc = Route::urlAddress("daftar_hakakses.php");
	$redir_fail = Route::urlAddress("detail_hakakses.php");
	
	

	$act = strip_tags($_POST['act']);
	$key = $_POST['key']; 
	// script simpan

	$a_getmenu = $_POST['id_menu'];
	$record['nama_hakakses'] = $_POST['nama_hakakses'];

	//print_r($a_getmenu);

	//exit();
	if($act=='save') // TAMBAH DATA
	{
		if($key == ''){
			$query = $db->mysql_insert_array($table, $record); //Insert Data
			$do = $db->exec_sql($query);
			$key = $db->last_inserted_id();

			foreach($a_getmenu as $x){
				$set = $db->exec_sql("insert into mr_hakakses_detail (id_hakakses,id_menu) values ('".$key."','".$x."');");
			}
		}else{
			$query = $db->mysql_update_array($table, $record,"where id_hakakses = '$key'"); // Edit Data
			$do = $db->exec_sql($query);

			$del = $db->exec_sql("delete from mr_hakakses_detail where id_hakakses = '".$key."'");
		
			foreach($a_getmenu as $x){
				$set = $db->exec_sql("insert into mr_hakakses_detail (id_hakakses,id_menu) values ('".$key."','".$x."');");
			}
		}
		
		
		if(mysql_errno() == 0){
			header("Location: ../$redir_suc");
		}else{
			header("Location: ../$redir_fail");
		}
	}
	

	ob_end_flush()
?>