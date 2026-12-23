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
	$id = $_GET['key'];
	//Variabel Log & Page 
	$table = "pasien";
	$redir_suc = Route::urlAddress("daftar_pasien.php");
	$redir_fail = Route::urlAddress("detail_pasien.php");

	$act = strip_tags($_POST['act']);
	$key = $_POST['key']; 
	// script simpan
	$record['kode_pasien'] = $_POST['kode_pasien'];
	$record['nama'] = $_POST['nama'];
	$record['jk'] = $_POST['jk'];
	$record['alamat'] = $_POST['alamat'];
	$record['notelp'] = $_POST['notelp'];
	$record['nohp'] = $_POST['nohp'];
	$record['kelas'] = $_POST['kelas'];

	if($act=='save') // TAMBAH DATA
	{
		if($key == ''){
			$query = $db->mysql_insert_array($table, $record);
			$do = $db->exec_sql($query);
			$key = $db->last_inserted_id();
		}else{
			$query = $db->mysql_update_array($table, $record,"where id_pasien = '$key'");
			$do = $db->exec_sql($query);
		}
		
		
		if(mysql_errno() == 0){
			header("Location: ../$redir_suc");
		}else{
			header("Location: ../$redir_fail");
		}
	}
	else{
		$do1 = mysql_query("delete from rm_rekapmedis where id_pasien='$id'");
		$do = $db->exec_sql("delete from pasien where id_pasien='$id'");
		
		if($do){
		header("Location: ../index.php?p=daftar_pasien");
		}
		else{echo "gagal";}
	}
	

	ob_end_flush()
?>