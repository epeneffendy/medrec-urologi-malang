<?php


    include('includes/configs.php');
	include('includes/db_class.php');
	include('includes/functions.php');
	include('includes/ui_functions.php');
	
	date_default_timezone_set('Asia/Jakarta');

	$db = new mysqlDB(db_host, db_un, db_pwd, db_name);
	
	if(isset($_GET['q'])){
		$param = strtolower(($_GET['q'])); 
		$query = "select u.nama as nama_ppd, id_ppd FROM uro_ppd p
		JOIN mr_user u ON u.id_user = p.id_user 
		WHERE LOWER(id_ppd) LIKE '%$param%' OR  LOWER(nama) LIKE '%$param%' ORDER BY nama LIMIT 10";
		$rs = $db->exec_sql($query);
		
		$data = array();
		while($row = mysql_fetch_array($rs)){
			$data[] = $row;
		}

		echo json_encode($data);
              //echo $data;

	}
	
?>
