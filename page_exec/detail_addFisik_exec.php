<?
session_start();
	
	//ob_start();
	//ini_set('show_error',true);
	
	include('../includes/configs.php');
	include('../includes/db_class.php');
	include('../includes/functions.php');
	include('../includes/route_functions.php');

	date_default_timezone_set('Asia/Jakarta');

	$db = new mysqlDB(db_host, db_un, db_pwd, db_name);
	
	$sql_max = $db->exec_sql("select max(id_keadaan) as id_k from rm_keadaan where (1=1)");
	$cek_max = mysql_fetch_array($sql_max);
	
	$act_f = strip_tags($_POST['act_keadaan']);
	//echo $act_f;
	$id_rm = $_POST['id_rekapmedis'];
	$id_keadaan = $_POST['id_keadaan'];
	$jum = count($_FILES);
	$tanggal=formatDate($_POST['tanggal']);
	$keterangan=$_POST['keterangan'];
	$active = $_POST['active'];
	//echo $keterangan;
	if($act_f == 'save'){
			$id_keadaan=$cek_max['id_k']+1;
			for($i=0;$i<$jum;$i++){
				//Foto
				if($_FILES['file_fisik_'.$i]['name'] != ""){
					$file_ext=getExtension($_FILES['file_fisik_'.$i]['name']);
					$file_name=$i.$sub_key."_".$tanggal."_".$id_keadaan.".".$file_ext;
			
					$path= "../upload/keadaan/".$file_name;
					basename($_FILES['file_fisik_'.$i]['name']);
					move_uploaded_file($_FILES['file_fisik_'.$i]['tmp_name'], $path);
					}
				$foto=$file_name;
				//echo $foto;
				$query="INSERT INTO rm_keadaan VALUES('','$id_rm','$tanggal','$foto','$keterangan','$active')";
				$do=$db->exec_sql($query);
				}
			
			
		if(mysql_errno() == 0){
			echo 'success';
		}else{
			echo 'fail';
		}
		}
	elseif($act_f=="delete"){
		$select= $db->exec_sql("select * from rm_keadaan where id_keadaan= '$id_keadaan'");
		$fetch=mysql_fetch_array($select);
		$file_name = $fetch['foto'];
		$path = $_SERVER['DOCUMENT_ROOT'].'/upload/keadaan/'.$file_name;
		echo $path;
		
		unlink($path);
		
		$query = "delete from rm_keadaan where id_keadaan = '$id_keadaan'"; // Edit Data
		$do = $db->exec_sql($query);
		
		
		
		if(mysql_errno() == 0){
			echo 'success';
		}else{
			echo 'fail';
		}
		}
	elseif($act_f == 'edit'){
			//Foto
			$sql_e = $db->exec_sql("select * from rm_keadaan where  id_keadaan = '$id_keadaan'");
			$ec = mysql_fetch_array($sql_e);
			
			if($_FILES['file_fisik_0']['name'] != ''){
				$file_ext =  getExtension($_FILES['file_fisik_0']['name']);
				$file_name = $ec['foto'];
				$foto=$file_name;

				$path= "../upload/keadaan/".$foto;

				copy($_FILES['file_fisik_0']['tmp_name'], $path);
				
				$query="UPDATE rm_keadaan SET tanggal='$tanggal',foto='$foto',keterangan='$keterangan',active=$active WHERE id_keadaan='$id_keadaan'";
				$do=$db->exec_sql($query);
			}
			else{
				$query="UPDATE rm_keadaan SET tanggal='$tanggal',keterangan='$keterangan',active=$active WHERE id_keadaan='$id_keadaan'";
				$do=$db->exec_sql($query);
				}
								
				
		
		if(mysql_errno() == 0){
			echo 'success';
		}else{
			echo 'fail';
		}
	
		}
		
		ob_end_flush()
?>