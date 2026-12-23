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
	$table = "rm_tipejawaban"; //Table Data
	$redir_suc = Route::urlAddress("daftar_tipe_jawaban.php");
	$redir_fail = Route::urlAddress("detail_tipejawaban.php");
	
	

	$act = strip_tags($_POST['act']);
	$key = $_POST['key']; 
	// script simpan
	$record['id_pj'] = $_POST['id_pj'];
	$record['nama_tj'] = $_POST['nama_tj'];
	

	$record['textboxwidth'] = $_POST['textboxwidth'];
	$record['textareacol'] = $_POST['textareacol'];
	$record['textarearow'] = $_POST['textarearow'];
	$record['selectsize'] = $_POST['selectsize'];
	$record['selectwidth'] = $_POST['selectwidth'];
	$record['add_text'] = $_POST['add_text'];
	
	if($act=='save') // TAMBAH DATA
	{
		if($key == ''){
			$query = $db->mysql_insert_array($table, $record); //Insert Data
			$do = $db->exec_sql($query);
			$key = $db->last_inserted_id();

			if($_POST['id_pj'] >= 4){

				$arr_valstring=$_POST['valstring'];
				$arr_sub=$_POST['sub'];
				$arr_text=$_POST['text_after'];

				$ai = array();
		
				foreach($arr_valstring as $k => $val) {
					if($val != '')
						$ai[$k]['valstring'] = $val;
				}
				
				foreach($arr_sub as $k2 => $val2) {
					if($val2 != '')
						$ai[$k2]['sub'] = $val2;
				}

				foreach($arr_text as $k3 => $val3) {
					if($val3 != '')
						$ai[$k3]['text_after'] = $val3;
				}

				
				
				if(!empty($ai)) {
					$q_ai="insert into rm_itemjawaban (id_tj,valstring,sub,text_after) VALUES ";
						$insertstr = "";
						foreach($ai AS $j => $val3) {					
							
								
							if (strlen($insertstr)>0)
							$insertstr .=  ", ";
							
							$insertstr .=  "('" . $key . "','" . $val3['valstring'] . "','".$val3['sub']."','".$val3['text_after']."')"; 
						}
						$q_ai .= $insertstr;

							
						$do = $db->exec_sql($q_ai);
				}
			}

		}else{
			$query = $db->mysql_update_array($table, $record,"where id_tj = '$key'"); // Edit Data
			$do = $db->exec_sql($query);


			$del_ai = $db->exec_sql("delete from rm_itemjawaban where id_tj = '$key'");


			if($_POST['id_pj'] >= 4){

				$arr_valstring=$_POST['valstring'];
				$arr_sub=$_POST['sub'];
				$arr_text=$_POST['text_after'];
				$ai = array();
		
				foreach($arr_valstring as $k => $val) {
					if($val != '')
						$ai[$k]['valstring'] = $val;
				}
				
				foreach($arr_sub as $k2 => $val2) {
					if($val2 != '')
						$ai[$k2]['sub'] = $val2;
				}

				foreach($arr_text as $k3 => $val3) {
					if($val3 != '')
						$ai[$k3]['text_after'] = $val3;
				}
				
				
				if(!empty($ai)) {
					$q_ai="insert into rm_itemjawaban (id_tj,valstring,sub,text_after) VALUES ";
						$insertstr = "";
						foreach($ai AS $j => $val3) {					
							if($val3['sub'] == '')
								$val3['sub'] = '0';
								
							if (strlen($insertstr)>0)
							$insertstr .=  ", ";
							
							$insertstr .=  "('" . $key . "','" . $val3['valstring'] . "','".$val3['sub']."','".$val3['text_after']."')"; 
						}
						$q_ai .= $insertstr;


							
						$do = $db->exec_sql($q_ai);
				}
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