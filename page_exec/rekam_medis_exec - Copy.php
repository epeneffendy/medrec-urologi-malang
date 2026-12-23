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
	$table = "pasien"; //Table Data
	$table2 = "rm_rekapmedis"; //Table Data 2
	$redir_suc = Route::urlAddress("daftar_user.php");
	$redir_fail = Route::urlAddress("detail_user.php");
	
	
	
	$record['kode_reg'] = $_POST['kode_reg'];
	$record['nama'] = $_POST['nama'];
	$record['jk'] = $_POST['jk'];
	$record['alamat'] = $_POST['alamat'];
	$record['notelp'] = $_POST['notelp'];
	$record['nohp'] = $_POST['nohp'];
	$record['kelas'] = $_POST['kelas'];
	$record['tglmrs'] = formatDate($_POST['tglmrs']);

	$query1 = $db->mysql_insert_array($table, $record); //Insert Data
	$do1 = $db->exec_sql($query1);
	$id_pasien = $db->last_inserted_id();

	$record2['id_pasien'] = $id_pasien;
	$record2['tgl_masukrs'] = $_POST['tglmrs'];

	$query2 = $db->mysql_insert_array($table2, $record2); //Insert Data
	$do2 = $db->exec_sql($query2);
	$id_rm = $db->last_inserted_id();



	// Start Keluhan Utama
	$a_keluhan_utama_item = $_POST['keluhan_utama'];
	foreach($a_keluhan_utama_item as $val){
		$sql_sa =  $db->exec_sql("insert into rm_keluhanutama_2 (id_rekapmedis, kd_soal, valstring) VALUES ('".$id_rm."','".$val."','".$_POST['txt_'.$val]."');");
	}
	$lk = $db->exec_sql("insert into rm_keluhanutama_2 (id_rekapmedis, kd_soal, valstring) VALUES ('".$id_rm."','lamakeluhan','".$_POST['lamakeluhan']."');");
	$pp = $db->exec_sql("insert into rm_keluhanutama_2 (id_rekapmedis, kd_soal, valstring) VALUES ('".$id_rm."','perjalananpenyakit','".$_POST['perjalananpenyakit']."');");
	// End Keluhan Utama


	
	$act = strip_tags($_POST['act']);
	$key = $_POST['key']; 
	// script simpan
	
	
/*
	if($act=='save') // TAMBAH DATA
	{
		if($key == ''){
			$query = $db->mysql_insert_array($table, $record); //Insert Data
			$do = $db->exec_sql($query);
			$key = $db->last_inserted_id();

			if($_POST['id_hakakses'] == '3'){
				$record2['id_user'] = $key;
				$record2['tahunmasuk'] = $_POST['tahunmasuk'];
				$record2['semester'] = $_POST['semester'];

				$query2 = $db->mysql_insert_array($table2, $record2); //Insert Data
				$do2 = $db->exec_sql($query2);
			}
		}else{
			$query = $db->mysql_update_array($table, $record,"where id_user = '$key'"); // Edit Data
			$do = $db->exec_sql($query);

			if($_POST['id_hakakses'] == '3'){
				$record2['id_user'] = $key;
				$record2['tahunmasuk'] = $_POST['tahunmasuk'];
				$record2['semester'] = $_POST['semester'];



				$del_data = $db->exec_sql("delete from $table2 where id_user = '$key'"); //Delete Data
				$query2 = $db->mysql_insert_array($table2, $record2); //Insert Data
				$do2 = $db->exec_sql($query2);
			}
		}
		
		//exit();
		if(mysql_errno() == 0){
			header("Location: ../$redir_suc");
		}else{
			header("Location: ../$redir_fail");
		}
	}
	*/

	ob_end_flush()
?>