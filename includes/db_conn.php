<?php
	$db = new mysqli(db_host, db_un, db_pwd, db_name);
	if ($db->connect_errno) {
	    echo "Failed to connect to MySQL: (" . $db->connect_errno . ") " . $db->connect_error;
	}



	

?>


