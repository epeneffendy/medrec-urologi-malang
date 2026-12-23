<?php
	session_start();

	include('../includes/configs.php');
	include('../includes/db_class.php');
	include('../includes/functions.php');
	include('../includes/route_functions.php');

	date_default_timezone_set('Asia/Jakarta');

	$db = new mysqlDB(db_host, db_un, db_pwd, db_name);

	//Variabel Log & Page 
	$table = "rm_radiologi"; //Table Data
	$table2 = "rm_operatortindakan"; //Table Data

	$act = strip_tags($_POST['act_uploadradiologi']); //act_det
	$key = $_POST['id_radiologi']; 

	// script simpan
	$record['id_rekapmedis'] 	= $_POST['id_rekapmedis'];
	$record['tipe_radiologi'] 	= $_POST['tipe_radiologi'];
	$record['keterangan'] 		= $_POST['keterangan'];
	//echo $record['file_radiologi'] 		= $_POST['file_radiologi'];
	$record['tanggal'] 	= formatDate($_POST['tanggal']);
	$record['status'] = $_POST['status'];

	$sql_field = $db->exec_sql("select * from ms_radiologi where kode_field = '".$record['tipe_radiologi']."'");
	$dt = mysql_fetch_array($sql_field);

	$sql_max = $db->exec_sql("select max(id_radiologi) as id_r from rm_radiologi where (1=1)");
	$cek_max = mysql_fetch_array($sql_max);
	
	if($act=='saved') // TAMBAH DATA
	{
		if($key == ''){
			$id_radio = $cek_max['id_r']+1;
			$record['file_radiologi'] = "";
			for($x = 0; $x < count($_FILES); $x++){
				if($_FILES['file_'.$x]['name'] != ''){
					$file_ext =  getExtension($_FILES['file_'.$x]['name']);
					$file_name = $x.$dt['nama_field'].'_'.$_POST['id_rekapmedis'].'_'.$_POST['tipe_radiologi'].$_POST['tanggal'].'_'.$id_radio.'.'.$file_ext;
					//$record['file_radiologi'.$x]=$file_name;

					$path= "../upload/radiologi/".$file_name;
					copy($_FILES['file_'.$x]['tmp_name'], $path);
				}
				$record['file_radiologi']=$file_name;
				$query = $db->mysql_insert_array($table, $record); //Insert Data
				$do = $db->exec_sql($query);
				$key = $db->last_inserted_id();
			}
		}else{
			$sql_e = $db->exec_sql("select * from rm_radiologi where  id_radiologi = '$key'");
			$ec = mysql_fetch_array($sql_e);
			$a_filess = explode(', ',$ec['file_radiologi']);
			$record['file_radiologi'] = "";
			//for($x = 0; $x < count($_FILES); $x++){
				if($_FILES['file_'.$x]['name'] != ''){
					$file_ext =  getExtension($_FILES['file_'.$x]['name']);
					$file_name = $a_filess[$x];
					$path= "../upload/radiologi/".$file_name;
					copy($_FILES['file_'.$x]['tmp_name'], $path);
					if (strlen($record['file_radiologi'])>0 and substr($record['file_radiologi'],-2) != ', ')
						$sql_radio .=  ", ";
					$record['file_radiologi'] .= $file_name;
					$record['file_radiologi'] .= ", ";
					
					if(substr($record['file_radiologi'],-2) == ', ')
						$record['file_radiologi'] = substr($record['file_radiologi'],0,strlen($record['file_radiologi'])-2);

					$query = $db->mysql_update_array($table, $record,"where id_radiologi = '$key'"); // Edit Data
					$do = $db->exec_sql($query);
					
				}else {
					$query="UPDATE rm_radiologi SET tanggal='".$record['tanggal']."',keterangan='".$record['keterangan']."',status='".$record['status']."' where id_radiologi = '$key'";
					$do=$db->exec_sql($query);
				}	
			//}		
		}
		
		//exit();
		if(mysql_errno() == 0){
			echo 'success';
		}else{
			echo 'fail';
		}
	}elseif($act == 'delete'){
		$query = "delete from $table where id_radiologi = '$key'"; // Edit Data
		$do = $db->exec_sql($query);


		if(mysql_errno() == 0){
			echo 'success';
		}else{
			echo 'fail';
		}
	}
	ob_end_flush()
?>