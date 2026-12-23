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

	//$act = strip_tags($_POST['act']);
	//$key = $_POST['key']; 

	//Variabel Log & Page 
	$table = "rm_diskusi"; //Table Data


	$act = strip_tags($_POST['act_diskusi']);
	$key = $_POST['id_diskusi']; 

	// script simpan
	$record['id_rekapmedis'] 	= $_POST['id_rekapmedis'];
	$record['diskusi'] 	= $_POST['diskusi'];
	$record['tgl_diskusi'] 	= formatDate($_POST['tgl_diskusi']);
	

	

	if($act=='save') // TAMBAH DATA
	{
		if($key == ''){
			$query = $db->mysql_insert_array($table, $record); //Insert Data
			$do = $db->exec_sql($query);
			$key = $db->last_inserted_id();

			

			
		}else{
			$query = $db->mysql_update_array($table, $record,"where id_diskusi = '$key'"); // Edit Data
			$do = $db->exec_sql($query);
			
		}
		
		//exit();
		if(mysql_errno() == 0){
			echo 'success';
		}else{
			echo 'fail';
		}
	}elseif($act == 'delete'){
	
		$query = "delete from $table where id_diskusi = '$key'"; // Edit Data
		$do = $db->exec_sql($query);

		

		if(mysql_errno() == 0){
			echo 'success';
		}else{
			echo 'fail';
		}
	}
	

	ob_end_flush()
?>