<?php
	session_start();
	ob_start();

	include('includes/configs.php');
	include('includes/db_conn.php');
	include('includes/functions.php');
	
	
	
	$un = escapeStr($_POST['txtUsername']);
	$pwd = escapeStr($_POST['txtPassword']);
	

		$q = $db->query("select * from mr_user where uname = '$un' and pass = '".encodePwd($pwd)."' and status = '1'");

		
		$_SESSION['msg_login'] = 'Username / password  tidak valid.';
		if($q)
		{
			//echo mysqli_num_rows($q);
			//exit();
			if(mysqli_num_rows($q) > 0){
				$dt = mysqli_fetch_assoc($q);
				
				session_unset();
				session_start();
				$_SESSION['ssn_id_user'] = $dt['id_user'];
				$_SESSION['ssn_nama'] = $dt['nama'];
				$_SESSION['ssn_id_hakakses'] = $dt['id_hakakses'];

				$_SESSION['isloggedin'] = true;
				
				
				$_SESSION['fail'] = 0;
				$_SESSION['msg_login'] = '';
	
				//$log = createLog($_SESSION['id_login'],'', 'Login Ke Aplikasi', '', '');
			}
		}
		/*
		if($_SESSION['msg_login']!='')
		{
			$q = $db->exec_sql("select * from login l where l.un = '".$un."' and l.pwd = '".encodePwd($pwd)."' and l.status='1' and l.superadmin='1'");
			if($q)
			{
				if(mysql_num_rows($q) > 0){
					$dt = mysql_fetch_array($q);
				
					session_unset();
					session_start();
					$_SESSION['ssn_id'] = session_id();
					$_SESSION['ssn_id_login'] = $dt['id_login'];
					$_SESSION['id_login'] = $dt['id_login'];
				
					$_SESSION['fail'] = 0;
					$_SESSION['msg_login'] = '';

					$log = createLog($_SESSION['id_login'],'', 'Login Ke Aplikasi', '', '');
				}
			}
		}
		*/
		$_SESSION['fail']++;
	

	header("location: index.php");
	
	ob_end_flush();
?>