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
	$sub_key = $_POST['sub_key']; 

	//Variabel Log & Page 
	$table = "pasien"; //Table Data
	$table2 = "rm_rekapmedis"; //Table Data 2
	$redir_suc = Route::urlAddress("daftar_pasien.php");
	$redir_fail = Route::urlAddress("detail_user.php");
	
	
	// Record Untuk  Pasien
	$record['kode_pasien'] = $_POST['kode_pasien'];
	$record['no_register'] = $_POST['no_register'];
	$record['nama'] = $_POST['nama'];
	$record['jk'] = $_POST['jk'];
	$record['tmplahir'] = $_POST['tmplahir'];
	$record['tgllahir'] = formatDate($_POST['tgllahir']);
	$record['umur'] = $_POST['umur'];
	$record['pekerjaan'] = $_POST['pekerjaan'];
	$record['alamat'] = $_POST['alamat'];
	$record['id_propinsi'] = $_POST['id_propinsi'];
	$record['id_kabupaten'] = $_POST['id_kabupaten'];
	$record['notelp'] = $_POST['notelp'];
	$record['nohp'] = $_POST['nohp'];
	$record['kelas'] = $_POST['kelas'];
	$record['pendidikan'] = $_POST['kode_pendidikan'];
	$record['tgl_registrasi'] = formatDate($_POST['tgl_registrasi']);
	$t_updatetime = date('Y-m-d H:i:s');
	$t_ipaddress =  $_SERVER['REMOTE_ADDR'];
	$t_username = $_SESSION['ssn_id_user'];


if($act = 'save' || $act = 'add'){ 
	if($sub_key == ''){

		$arr_kodepertanyaan = $_POST['kodepertanyaan'];

		if($key == ''){
			$query1 = $db->mysql_insert_array($table, $record); //Insert Data
			$do1 = $db->exec_sql($query1);
			$id_pasien = $db->last_inserted_id();
		}else{
			$id_pasien = $key;
		}

			
			$max_kode = mysql_fetch_array($db->exec_sql("select MAX(SUBSTR(kode_rm,8,3)) as kode FROM rm_rekapmedis WHERE id_pasien = '".$id_pasien."'"));
			//echo "select MAX(SUBSTR(kode_rm,7,3)) as kode FROM rm_rekapmedis WHERE id_pasien = '".$id_pasien."'";
		    $get_kode = $max_kode['kode']+1;

		    $kode_rm = $_POST['kode_pasien'].str_pad($get_kode, 3,0, STR_PAD_LEFT);



			$record2['id_pasien'] = $id_pasien;
			$record2['kode_rm'] = $kode_rm;
			$record2['tgl_masukrs'] = formatDate($_POST['tgl_masukrs']);
			$record2['user_id'] = $_SESSION['ssn_id_user'];
			$record2['ruangan'] = $_POST['ruangan'];

			$record2['tgl_krs'] = formatDate($_POST['tgl_krs']);
			$record2['keadaan_plg'] = $_POST['keadaan_plg'];
			$record2['keterangan'] = $_POST['keterangan'];
			$record2['id_ppds'] = $_POST['val_ppds'];
			$record2['id_supervisor'] = $_POST['id_supervisor'];

			$record2['t_updatetime'] = date("y-m-d G:i:s");
			$record2['t_ipaddress'] = $_SERVER['REMOTE_ADDR'];
			$record2['t_username'] = $_SESSION['ssn_id_user'];

			$query2 = $db->mysql_insert_array($table2, $record2); //Insert Data
			$do2 = $db->exec_sql($query2);
			$id_rm = $db->last_inserted_id();

			//print_r($_POST);

			//echo '<br><br><br><br><br>';

			//print_r($arr_kodepertanyaan);
			//echo "<br><br><br>";
			$arr_kodeai = array();
			$arr_valtext = array();
			$arr_checkbox = array();
			$arr_prior = array();

			//if($act=='save') // TAMBAH DATA
			//{
				//if($key == ''){
					//echo 'sapi';
					$valtextans = 0;		
					foreach($arr_kodepertanyaan as $p => $x) {
						if(is_array($_POST['answer'.$x])) {//untuk isian checkbox
							
							foreach($_POST['answer'.$x] as $kode => $nilai) {
									$arr_kodeai[$nilai] = $nilai;
									
									if(!empty($_POST['txt_answer'.$x.$nilai]))
										$arr_valtext[$x.$nilai] = $_POST['txt_answer'.$x.$nilai];

									$valtextans = $nilai;																
							}
										
								$a_answerval[$x] = array('ans' => $_POST['answer'.$x],'valtext' => $arr_valtext[$x.$nilai]);	//answer
						}
						else {
							$a_answerval[$x] = array('ans' => $_POST['answer'.$x],'valtext' => $_POST['valtext'.$x]);	//answer
						}
					}
					//echo "<br><br>";
					//print_r($arr_valtext);
					//echo "<br><br>";

					$query="insert into rm_resultrekapmedis (kode_pertanyaan,id_rekapmedis,id_ij,valtext,t_updatetime,t_ipaddress,t_username) VALUES ";
					$insertstr = "";
					
					foreach($arr_kodepertanyaan as $j => $val) {
						//$value=pg_escape_string($value);

						
							if (strlen($insertstr)>0 and substr($insertstr,-2) != ', ')
								$insertstr .=  ", ";
							
								if(!empty($a_answerval[$val])) {
									
									foreach($a_answerval[$val] as  $n => $tes) {
									
										if(is_array($tes)) {//khusus checkbox
											//foreach($n as $kode => $nilai) {
											foreach($tes as $kode => $nilai) {
												if (strlen($insertstr)>0 and substr($insertstr,-2) != ', ')
													$insertstr .=  ", ";
												
													
												if($n == 'ans') {
													//echo 'valtext_'.$kode.' = '.$a_answerval[$val]['valtext'][$kode];
													//echo 'sapi'.$nilai."-".$arr_valtext[$nilai]."<br><br>";

													$insertstr .=  "('".$val."',".$id_rm.",";
													if($nilai != '')
														$insertstr .= "'" . $nilai . "',";
													else
														$insertstr .= "null,";
														
													if($arr_valtext[$val.$nilai] == '')
														$insertstr .= "null,";
													else
														$insertstr .= "'" . $arr_valtext[$val.$nilai] . "',";
													
													
													$insertstr .= "'".$t_updatetime."','".$t_ipaddress."','".$t_username."')";
												}
												
												
												
											}
										}
										else {
												
												if($n=='ans'){
													$insertstr .=  "('".$val."',".$id_rm.",";
													if($tes=='')
														$insertstr .= "null,";
													else
														$insertstr .="'".$tes."',";
													
													if($a_answerval[$val]['valtext'] == '')
														$insertstr .= "null,";
													else
														$insertstr .="'".$a_answerval[$val]['valtext']."',";
													
													$insertstr .= "'".$t_updatetime."','".$t_ipaddress."','".$t_username."')";
												}
												
										}
										
										
										
									}
								}				
							
							
						
						
						
					}
					$query .= $insertstr;
					
					if(substr($query,-2) == ', ')
						$query = substr($query,0,strlen($query)-2);

				//echo $query;
				//exit();
				
				$do_save = $db->exec_sql($query);

				//Start For Radiologi
				$arr_kodefield = $_POST['kode_field'];

				//$query_radio = "insert rm_radiologi (id_rekapmedis,tipe_radiologi,tanggal,keterangan,file_radiologi,ans_radio) VALUES ";
				$sql_radio = "";
				foreach($arr_kodefield as $q => $w) {


					//echo $_FILES['file'.$w]['name'].'<br>';
					if($_FILES['file'.$w]['name'] != ''){
						$file_ext =  getExtension($_FILES['file'.$w]['name']);
						$file_name = $id_rm.'_'.$w.$_POST['tgl'.$w].'.'.$file_ext;
						$_POST['file'.$w]=$file_name;

						$path= "../upload/radiologi/".$_POST['file'.$w];

						copy($_FILES['file'.$w]['tmp_name'], $path);

					}


					if (strlen($sql_radio)>0 and substr($sql_radio,-2) != ', ')
						$sql_radio .=  ", ";

						$sql_radio .= "('".$id_rm."','".$w."',"."'".$_POST['tgl'.$w]."',"."'".$_POST['keterangan'.$w]."',"."'".$_POST['file'.$w]."',"."'".$_POST['ans_radio'.$w]."')";

						$sql_radio .= ", ";

						//$a_ansradio[$w] = array('tgl' => $_POST['tgl'.$w],'file' => $_POST['file'.$w],'ket' => $_POST['keterangan'.$w],'ans_radio' => $_POST['ans_radio'.$w]);	//answer
				}

				$query_radio .= $sql_radio;
				if(substr($query_radio,-2) == ', ')
					$query_radio = substr($query_radio,0,strlen($query_radio)-2);
				
				$do_radiologi = $db->exec_sql($query_radio);
				//End Of Radiologi

				header("Location: ../detail_pasien.php?key=$id_pasien&sub_key=$id_rm");

	}else{
		//Delete Existing Data
		$del_result = $db->exec_sql("delete from rm_resultrekapmedis where id_rekapmedis = '$sub_key'");
		$del_terapi = $db->exec_sql("delete from rm_terapi where id_rekammedis = '$sub_key'");
		$del_diagnosis = $db->exec_sql("delete from rm_diagnosis where id_rekapmedis = '$sub_key'");
		//$del_radiologi = $db->exec_sql("delete from rm_radiologi where id_rekapmedis = '$sub_key'");

		$arr_kodepertanyaan = $_POST['kodepertanyaan'];

		
		$query1 = $db->mysql_update_array($table, $record," where id_pasien = '$key'"); //Insert Data
		$do1 = $db->exec_sql($query1);
		$id_pasien = $key;
		

			
			$max_kode = mysql_fetch_array($db->exec_sql("select MAX(SUBSTR(kode_rm,8,3)) as kode FROM rm_rekapmedis WHERE id_pasien = '".$id_pasien."'"));
			//echo "select MAX(SUBSTR(kode_rm,7,3)) as kode FROM rm_rekapmedis WHERE id_pasien = '".$id_pasien."'";
		    $get_kode = $max_kode['kode']+1;

		    $kode_rm = $_POST['kode_pasien'].str_pad($get_kode, 3,0, STR_PAD_LEFT);

		    //insert to rm_diagnosis
		    $diag['id_rekapmedis'] = $sub_key;
			$diag['diag_awal1'] = $_POST['diag_awal1'];
			$diag['diag_awal2'] = $_POST['diag_awal2'];
			$diag['diag_awal3'] = $_POST['diag_awal3'];
			$diag['diag_utama'] = $_POST['diag_utama'];
			$diag['diag_sekunder1'] = $_POST['diag_sekunder1'];
			$diag['diag_sekunder2'] = $_POST['diag_sekunder2'];
			$diag['diag_sekunder3'] = $_POST['diag_sekunder3'];
			$diag['diag_komplikasi1'] = $_POST['diag_komplikasi1'];
			$diag['diag_komplikasi2'] = $_POST['diag_komplikasi2'];
			$diag['diag_komplikasi3'] = $_POST['diag_komplikasi3'];

			$q_diag = $db->mysql_insert_array('rm_diagnosis', $diag); //Insert Data
			$do_diag = $db->exec_sql($q_diag);

			//echo '<br><br>batas diag';

		    //insert to rm_terapi
		    $terapi['id_rekammedis'] = $sub_key;
			$terapi['tipe_terapi'] = $_POST['tipe_terapi'];
			$terapi['rencana_tindakan'] = $_POST['rencana_tindakan'];
			$terapi['antibiotik'] = $_POST['antibiotik'];
			$terapi['analgesik'] = $_POST['analgesik'];
			$terapi['lain_lain'] = $_POST['lain_lain'];

			$q_terapi = $db->mysql_insert_array('rm_terapi', $terapi); //Insert Data
			$do_terapi = $db->exec_sql($q_terapi);

			//echo '<br><br>batas terapi';

		    //Insert To rm_rekammedis
			$record2['id_pasien'] = $id_pasien;
			$record2['kode_rm'] = $kode_rm;
			$record2['tgl_masukrs'] = formatDate($_POST['tgl_masukrs']);
			$record2['user_id'] = $_SESSION['ssn_id_user'];
			$record2['ruangan'] = $_POST['ruangan'];

			$record2['tgl_krs'] = formatDate($_POST['tgl_krs']);
			$record2['keadaan_plg'] = $_POST['keadaan_plg'];
			$record2['keterangan'] = $_POST['keterangan'];
			$record2['id_ppds'] = $_POST['val_ppds'];
			$record2['id_supervisor'] = $_POST['id_supervisor'];

			$record2['t_updatetime'] = date("y-m-d G:i:s");
			$record2['t_ipaddress'] = $_SERVER['REMOTE_ADDR'];
			$record2['t_username'] = $_SESSION['ssn_id_user'];

			$query2 = $db->mysql_update_array($table2, $record2,"where id_rekapmedis = '$sub_key'"); //Insert Data
			$do2 = $db->exec_sql($query2);
			$id_rm = $sub_key;

			//print_r($_POST);

			//echo '<br><br><br><br><br>';

			//print_r($arr_kodepertanyaan);
			//echo "<br><br><br>";
			$arr_kodeai = array();
			$arr_valtext = array();
			$arr_checkbox = array();
			$arr_prior = array();

			//if($act=='save') // TAMBAH DATA
			//{
				//if($key == ''){
					//echo 'sapi';
					$valtextans = 0;		
					foreach($arr_kodepertanyaan as $p => $x) {
						if(is_array($_POST['answer'.$x])) {//untuk isian checkbox
							
							foreach($_POST['answer'.$x] as $kode => $nilai) {
									$arr_kodeai[$nilai] = $nilai;
									
									if(!empty($_POST['txt_answer'.$x.$nilai]))
										$arr_valtext[$x.$nilai] = $_POST['txt_answer'.$x.$nilai];

									$valtextans = $nilai;																
							}
										
								$a_answerval[$x] = array('ans' => $_POST['answer'.$x],'valtext' => $arr_valtext[$x.$nilai]);	//answer
						}
						else {
							$a_answerval[$x] = array('ans' => $_POST['answer'.$x],'valtext' => $_POST['valtext'.$x]);	//answer
						}
					}
					//echo "<br><br>";
					//print_r($arr_valtext);
					//echo "<br><br>";

					$query="insert into rm_resultrekapmedis (kode_pertanyaan,id_rekapmedis,id_ij,valtext,t_updatetime,t_ipaddress,t_username) VALUES ";
					$insertstr = "";
					
					foreach($arr_kodepertanyaan as $j => $val) {
						//$value=pg_escape_string($value);

						
							if (strlen($insertstr)>0 and substr($insertstr,-2) != ', ')
								$insertstr .=  ", ";
							
								if(!empty($a_answerval[$val])) {
									
									foreach($a_answerval[$val] as  $n => $tes) {
									
										if(is_array($tes)) {//khusus checkbox
											//foreach($n as $kode => $nilai) {
											foreach($tes as $kode => $nilai) {
												if (strlen($insertstr)>0 and substr($insertstr,-2) != ', ')
													$insertstr .=  ", ";
												
													
												if($n == 'ans') {
													//echo 'valtext_'.$kode.' = '.$a_answerval[$val]['valtext'][$kode];
													//echo 'sapi'.$nilai."-".$arr_valtext[$nilai]."<br><br>";

													$insertstr .=  "('".$val."',".$id_rm.",";
													if($nilai != '')
														$insertstr .= "'" . $nilai . "',";
													else
														$insertstr .= "null,";
														
													if($arr_valtext[$val.$nilai] == '')
														$insertstr .= "null,";
													else
														$insertstr .= "'" . $arr_valtext[$val.$nilai] . "',";
													
													
													$insertstr .= "'".$t_updatetime."','".$t_ipaddress."','".$t_username."')";
												}
												
												
												
											}
										}
										else {
												
												if($n=='ans'){
													$insertstr .=  "('".$val."',".$id_rm.",";
													if($tes=='')
														$insertstr .= "null,";
													else
														$insertstr .="'".$tes."',";
													
													if($a_answerval[$val]['valtext'] == '')
														$insertstr .= "null,";
													else
														$insertstr .="'".$a_answerval[$val]['valtext']."',";
													
													$insertstr .= "'".$t_updatetime."','".$t_ipaddress."','".$t_username."')";
												}
												
										}
										
										
										
									}
								}				
							
							
						
						
						
					}
					$query .= $insertstr;
					
					if(substr($query,-2) == ', ')
						$query = substr($query,0,strlen($query)-2);

				//echo $query;
				//exit();
				
				$do_save = $db->exec_sql($query);



				$arr_kodefield = $_POST['kode_field'];
				//$query_radio = "insert rm_radiologi (id_rekapmedis,tipe_radiologi,ans_radio) VALUES ";
				
				$sql_radio = "";
				foreach($arr_kodefield as $q => $w) {
					$substr = substr($w,2);
					//echo $w."<br/><br/>";
					if($substr >'007015' && $_POST['ans_radio'.$w]!= ''){
						$table='rm_radiologi';
						$gabung = "KP".$substr;
						$query_radio = "UPDATE rm_radiologi SET ans_radio= '".$_POST['ans_radio'.$w]."' where tipe_radiologi='$gabung' and id_rekapmedis='$sub_key'";
						$do_radiologi = $db->exec_sql($query_radio);
						
					}
				}


				header("Location: ../detail_pasien.php?key=$key&sub_key=$sub_key");
	}
}	
		
	
	
	/*
		if(mysql_errno() == 0){
			header("Location: ../$redir_suc");
		}else{
			header("Location: ../$redir_fail");
		}
	//}
	*/




	ob_end_flush()
?>