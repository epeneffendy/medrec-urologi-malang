<?php
  
  $key = $_GET['key'];


  $sql = $db->exec_sql("select * from pasien where id_pasien = '$key'");
  $row = mysql_fetch_array($sql);


  
?>
 