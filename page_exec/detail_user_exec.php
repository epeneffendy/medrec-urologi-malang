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
	$table = "mr_user"; //Table Data
	$table2 = "uro_ppd"; //Table Data 2
	$redir_suc = Route::urlAddress("daftar_user.php");
	$redir_fail = Route::urlAddress("detail_user.php");
	
	

	$act = strip_tags($_POST['act']);
	$key = $_POST['key']; 
	// script simpan
	$record['id_hakakses'] = $_POST['id_hakakses'];
	$record['nama'] = $_POST['nama'];
	$record['alamat'] = $_POST['alamat'];
	$record['tgllahir'] = formatDate($_POST['tgllahir']);
	$record['tmplahir'] = $_POST['tmplahir'];
	$record['notelp'] = $_POST['notelp'];
	$record['nohp'] = $_POST['nohp'];
	$record['email'] = $_POST['email'];
	$record['uname'] = $_POST['uname'];
	$record['status'] = $_POST['status'];
	if($_POST['pass'] != '')
		$record['pass'] = encodePwd($_POST['pass']);

	

	if($act=='save') // TAMBAH DATA
	{
		if($key == ''){
			$query = $db->mysql_insert_array($table, $record, $status); //Insert Data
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
	}elseif($act == 'delete'){
		$query3 = "delete from $table where id_user = '$key'"; // Edit Data
		$do3 = $db->exec_sql($query3);

		$query4 = "delete from $table2 where id_user = '$key'"; // Edit Data
		$do4 = $db->exec_sql($query4);

		

		if(mysql_errno() == 0){
			echo "<script language=\"Javascript\">\n";
			echo "confirmed = window.alert('Data Sukses dihapus');";
			echo "if (confirmed)";
			echo "{";
			echo "window.location = 'http://medicalrecord.urologimalang.com/?p=daftar_user';";
			echo "}";
			echo "else ";
			echo "{";
			echo "window.location = 'http://medicalrecord.urologimalang.com/?p=daftar_user';";
			echo "}";
			echo "</script>";
		}else{
			echo 'fail';
		}
	}
	

	ob_end_flush()
?>