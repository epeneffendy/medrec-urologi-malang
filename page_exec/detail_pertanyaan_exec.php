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

	
	//Variabel Log & Page 
	$table = "rm_pertanyaan"; //Table Data


	$act = $_POST['act_det'];
	$key = $_POST['key_det']; 

	// script simpan
	$record['kode_pertanyaan'] = $_POST['kode_pertanyaan'];
	$record['kode_kategoripertanyaan'] = $_POST['kode_kategoripertanyaan'];
	$record['parent_kodepertanyaan'] = $_POST['parent_kodepertanyaan'];
	$record['kode_tj'] = $_POST['kode_tj'];
	$record['pertanyaan'] = $_POST['pertanyaan'];
	$record['text_add'] = $_POST['text_add'];
	

	

	
	if($act=='save') // TAMBAH DATA
	{
		if($key == ''){
			

				$record['parent_kodepertanyaan'] = $_POST['parent_kodepertanyaan'];
			
				if($record['parent_kodepertanyaan'] == '') {
					$max_inforight = mysql_fetch_array($db->exec_sql("select max(inforight) as inforight from rm_pertanyaan where kode_kategoripertanyaan = '".$record['kode_kategoripertanyaan']."'"));

					$record['level'] = 1;
					$record['infoleft'] = $max_inforight['inforight']+1;
					$record['inforight'] = $max_inforight['inforight']+2;
					
				}else{
			
					$parent =  mysql_fetch_array($db->exec_sql("select level,infoleft, inforight from $table where kode_pertanyaan = '".$record['parent_kodepertanyaan']."'"));
					
						$record['level'] = $parent['level'] + 1;
					
						//print_r($parent);
			
					$ok_ir = $db->exec_sql("update $table set inforight = inforight+2 where inforight >= '".$parent['inforight']."' and kode_kategoripertanyaan = '".$record['kode_kategoripertanyaan']."'");
					
						$ok_il = $db->exec_sql("update $table set infoleft = infoleft+2 where infoleft > '".$parent['inforight']."' and kode_kategoripertanyaan = '".$record['kode_kategoripertanyaan']."'");
						
							$record['level'] = $parent['level']+1;
							$record['infoleft'] = $parent['inforight'];
							$record['inforight'] = $parent['inforight']+1;

							
							
					
				}

				//print_r($record);

				$query = $db->mysql_insert_array($table, $record); //Insert Data
				$do = $db->exec_sql($query);
				$key = $db->last_inserted_id();

		}else{
			$query = $db->mysql_update_array($table, $record,"where kode_pertanyaan = '$key'"); // Edit Data
			$do = $db->exec_sql($query);
		}
		
		
		if(mysql_errno() == 0){
			echo 'success';
		}else{
			echo 'fail';
		}
	}else if($act == 'delete'){
		

		$rw_right = mysql_fetch_array($db->exec_sql("select inforight from $table where kode_pertanyaan = '$key'"));
		$right = $rw_right['inforight'];
		
			if(!empty($right)) {
				$ok_ur = $db->exec_sql("update $table set inforight = inforight - 2 where inforight >= '$right'");
				$ok_ul = $db->exec_sql("update $table set infoleft = infoleft - 2 where infoleft > '$right'");
				
			
				$sql_delete = $db->exec_sql("delete from $table where kode_pertanyaan = '$key'");
				
			}

		if(mysql_errno() == 0){
			echo 'success';
		}
		
	}
	

	ob_end_flush()
?>