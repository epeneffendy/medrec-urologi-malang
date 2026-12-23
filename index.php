<?php
	session_start();
	//session_unset();
	//session_destroy();
	//ini_set('show_error',true);
	//error_reporting(E_ERROR | E_WARNING | E_PARSE);
	
	error_reporting(0);
	
	include('includes/configs.php');
	include('includes/db_class.php');
	include('includes/functions.php');
	include('includes/route_functions.php');
	include('includes/ui_functions.php');

	date_default_timezone_set('Asia/Jakarta');
	DEFINE("const_page_index", basename($_SERVER['PHP_SELF']));

	
	$db = new mysqlDB(db_host, db_un, db_pwd, db_name);


	if($_SESSION['isloggedin'] == true)
	{
		$sql_data = $db->exec_sql("select * from mr_user u, mr_hakakses h where u.id_hakakses = h.id_hakakses and u.id_user = '".$_SESSION['ssn_id_user']."'");
    	$ha = mysql_fetch_array($sql_data);

    	$_SESSION['ssn_id_hakakses'] = $ha['id_hakakses'];
    	$_SESSION['ssn_nama_hakakses'] = $ha['nama_hakakses'];

		if($_SESSION['ssn_id_hakakses'] == '3'){
			$sql_ppd = $db->exec_sql("select * from uro_ppd where id_user = '".$_SESSION['ssn_id_user']."'");
			$ppd = mysql_fetch_array($sql_ppd);

			$_SESSION['ssn_id_ppd'] = $ppd['id_ppd'];
		}

	}



	//echo encodePwd('admin');


	if($_SESSION['isloggedin'] != true)
	{
		include('login.php');
	}
	else
	{
		include('main.php');
	}


?>