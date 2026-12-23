<?php
	$nama_file = $_POST['nama_file'];
	echo $nama_file;

	$rand = mt_rand(0,9999);

	
?>
<img id="<?php echo $rand; ?>" name="<?php echo $rand; ?>" src="upload/keadaan/<?php echo $nama_file; ?>?<?php echo $rand; ?>" width="90%">