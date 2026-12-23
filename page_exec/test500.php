<?php

	include('../includes/configs.php');
	include('../includes/db_class.php');
	include('../includes/functions.php');
	include('../includes/route_functions.php');

	date_default_timezone_set('Asia/Jakarta');

	$db = new mysqlDB(db_host, db_un, db_pwd, db_name);


	$a=4;
	for($i=0;$i<=500;$i++){$a++;
		$ex = $db->exec_sql("insert into pasien (no_register,kode_pasien,nama) values ('".rand(3000,9000)."','P00".$a."','Supono".rand(1,10000)."');");
	}
?>