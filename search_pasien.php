<?php


    include('includes/configs.php');
	include('includes/db_class.php');
	include('includes/functions.php');
	include('includes/ui_functions.php');
	
	date_default_timezone_set('Asia/Jakarta');

	$db = new mysqlDB(db_host, db_un, db_pwd, db_name);
	
	if(isset($_GET['term'])){
		$param = strtolower(($_GET['term'])); 
		$query = "select nama as value, id_pasien FROM pasien p
		WHERE LOWER(kode_pasien) LIKE '%$param%' OR  LOWER(nama) LIKE '%$param%' ORDER BY nama LIMIT 10";
		$rs = $db->exec_sql($query);

		if(mysql_num_rows($rs) != 0){
		
			$data = array();
			while($row = mysql_fetch_array($rs)){
				$data[] = $row;
			}
		}else{
			$data = array(""=>"Data Tidak Ditemukan","kode_pasien"=>"");
		}

		echo json_encode($data);
	}
	
?>
