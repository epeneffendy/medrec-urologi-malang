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
	$table = "rm_tindakan"; //Table Data
	$table2 = "rm_operatortindakan"; //Table Data


	$act = strip_tags($_POST['act_tindakan']); //act_det
	$key = $_POST['id_tindakan']; 

	// script simpan
	$record['id_rekammedis'] 	= $_POST['id_rekammedis'];
	$record['status_tindakan'] 	= $_POST['status_tindakan'];
	$record['tindakan'] 		= $_POST['tindakan'];
	$record['tgl_tindakan'] 	= formatDate($_POST['tgl_tindakan']);
	
	$a_operator = $_POST['id_operator'];
	$a_status = $_POST['status_op'];

	

	if($act=='save') // TAMBAH DATA
	{
		if($key == ''){
			$query = $db->mysql_insert_array($table, $record); //Insert Data
			$do = $db->exec_sql($query);
			$key = $db->last_inserted_id();

			if($a_operator){
				$sql_op = "insert into rm_operatortindakan (id_tindakan,id_ppd,status_operator) values ";
				for ($i=0; $i < count($a_operator); $i++) { 
					$sql_op .= "('".$key."','".$a_operator[$i]."','".$a_status[$i]."'), ";
				}

				if(substr($sql_op,-2) == ', ')
							$sql_op = substr($sql_op,0,strlen($sql_op)-2);
			}

			//echo $sql_op;

			$do2 = $db->exec_sql($sql_op);
		}else{
			$query = $db->mysql_update_array($table, $record,"where id_tindakan = '$key'"); // Edit Data
			$do = $db->exec_sql($query);

			$do_delete = $db->exec_sql("delete from rm_operatortindakan where id_tindakan = '$key'");

			if($a_operator){
				$sql_op = "insert into rm_operatortindakan (id_tindakan,id_ppd,status_operator) values ";
				for ($i=0; $i < count($a_operator); $i++) { 
					$sql_op .= "('".$key."','".$a_operator[$i]."','".$a_status[$i]."'), ";
				}
				if(substr($sql_op,-2) == ', ')
							$sql_op = substr($sql_op,0,strlen($sql_op)-2);
			}
			$do2 = $db->exec_sql($sql_op);
		}
		
		//exit();
		if(mysql_errno() == 0){
			echo 'success';
		}else{
			echo 'fail';
		}
	}elseif($act == 'delete'){
		$query = "delete from $table where id_tindakan = '$key'"; // Edit Data
		$do = $db->exec_sql($query);

		$query2 = "delete from $table2 where id_tindakan = '$key'"; // Edit Data
		$do2 = $db->exec_sql($query2);

		if(mysql_errno() == 0){
			echo 'success';
		}else{
			echo 'fail';
		}
	}
	

	ob_end_flush()
?>