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
	$table = "uro_kegiatanilmiah"; //Table Data
	$redir_suc = Route::urlAddress("daftar_kegiatan_ilmiah.php");
	$redir_fail = Route::urlAddress("detail_kegiatan_ilmiah.php");
	
	

	$act = strip_tags($_POST['act']);
	$key = $_POST['key']; 
	// script simpan
	$record['id_ppd'] = $_POST['id_ppd'];
	$record['semester'] = $_POST['semester'];
	$record['tanggal'] = formatDate($_POST['tanggal']);
	$record['namakegiatan'] = $_POST['namakegiatan'];
	$record['tipekegiatan'] = $_POST['tipekegiatan'];
	$record['lingkup'] = $_POST['lingkup'];
	$record['tipeseminar'] = $_POST['tipeseminar'];

	/*$record['perawat'] = $_POST['perawat'];
	$record['staff'] = $_POST['staff'];
	$record['id_pasien'] = $_POST['id_pasien'];*/

	$record['pretest'] = $_POST['pretest'];
	$record['pretest_nilai'] = $_POST['pretest_nilai'];
	$record['posttest'] = $_POST['posttest'];
	$record['posttest_nilai'] = $_POST['posttest_nilai'];
	$record['uas'] = $_POST['uas'];
	$record['uas_nilai'] = $_POST['uas_nilai'];
	$record['osce'] = $_POST['osce'];
	$record['osce_nilai'] = $_POST['osce_nilai'];
	$record['minice'] = $_POST['minice'];
	$record['minice_nilai'] = $_POST['minice_nilai'];

	if($act=='save') // TAMBAH DATA
	{
		if($key == ''){
			$query = $db->mysql_insert_array($table, $record); //Insert Data
			$do = $db->exec_sql($query);
			$key = $db->last_inserted_id();
		}else{
			$query = $db->mysql_update_array($table, $record,"where id_kegiatanilmiah = '$key'"); // Edit Data
			$do = $db->exec_sql($query);
		}
		
		
		if(mysql_errno() == 0){
			header("Location: ../$redir_suc");
		}else{
			header("Location: ../$redir_fail");
		}
	}else if($act == 'acc'){
		$sql_exec = $db->exec_sql("update uro_kegiatanilmiah set acc = '1' where id_kegiatanilmiah = '$key'");
	}else if($act == 'undoacc'){
		$sql_exec = $db->exec_sql("update uro_kegiatanilmiah set acc = '0' where id_kegiatanilmiah = '$key'");
	}
	

	ob_end_flush()
?>