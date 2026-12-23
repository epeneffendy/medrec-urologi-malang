<?php
	session_start();
	
	//include('../includes/configs.php');
	//include('../includes/db_class.php');
	//include('../includes/functions.php');
	//include('../includes/route_functions.php');

	$connect = mysql_connect('localhost','urologi-malang','sandi_0012');
	mysql_query("use urologi_malang");
	if($connect){echo "connect";}
	else {echo "not connect";}
	
	$id = $_GET['key'];
	$table = "pasien";
		echo "delete";
		echo $id;
		echo $table;
		$do1 = mysql_query("delete from rm_rekapmedis where id_pasien='$id'");
		$do = mysql_query("delete from pasien where id_pasien='$id'");
		
		if($do){
		echo "sukses";
		//header("Location: ../index.php?p=daftar_pasien");
		}
		else{
		echo "gagal";
		}

?>