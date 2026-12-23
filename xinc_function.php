<?php
	session_start();

	$key = $_POST['key'];
	
	switch($key) {
		case 'chpropinsi':	chPropinsi();	break;
		case 'chkabupaten':	chKabupaten();	break;
		case 'chkecamatan':	chKecamatan();	break;
		//case 'chkelurahan':	chKelurahan();	break;
	}


	function chPropinsi() {
		include('includes/configs.php');
		include('includes/db_class.php');
		include('includes/functions.php');

		date_default_timezone_set('Asia/Jakarta');

		$db = new mysqlDB(db_host, db_un, db_pwd, db_name);
	
		$arg = $_POST['arg'];

		$id_propinsi = $_POST['id_propinsi'];
		//Ambil data untuk Select
		$sql_kab = $db->exec_sql("select id_kabupaten, nama_kabupaten from lv_kabupaten where substring(id_kabupaten,1,2) = '$id_propinsi' order by nama_kabupaten");
?>
		<select id="id_kabupaten" name="id_kabupaten" class="form-input" onChange="chKabupaten(this.value)">
			<option value=""> - Pilih Kabupaten - </option>
			<? while($k = mysql_fetch_array($sql_kab)) { ?>
				<option value="<?php echo $k['id_kabupaten']?>"><? echo $k['nama_kabupaten'] ?></option>
			<? } ?>
		</select>
	<? } ?>

<?php
	function chKabupaten() {
		include('includes/configs.php');
		include('includes/db_class.php');
		include('includes/functions.php');

		date_default_timezone_set('Asia/Jakarta');

		$db = new mysqlDB(db_host, db_un, db_pwd, db_name);
	
		$arg = $_POST['arg'];

		$id_kabupaten = $_POST['id_kabupaten'];
		//Ambil data untuk Select
		$sql_kab = $db->exec_sql("select id_kecamatan, nama_kecamatan from lv_kecamatan where substring(id_kecamatan,1,4) = '$id_kabupaten' order by nama_kecamatan");
?>
		<select id="id_kecamatan" name="id_kecamatan" class="form-input" onChange="chKecamatan(this.value)">
			<option value=""> - Pilih Kecamatan - </option>
			<? while($k = mysql_fetch_array($sql_kab)) { ?>
				<option value="<?php echo $k['id_kecamatan']?>"><? echo $k['nama_kecamatan'] ?></option>
			<? } ?>
		</select>
	<? } ?>	

	<?php
	function chKecamatan() {
		include('includes/configs.php');
		include('includes/db_class.php');
		include('includes/functions.php');

		date_default_timezone_set('Asia/Jakarta');

		$db = new mysqlDB(db_host, db_un, db_pwd, db_name);
	
		$arg = $_POST['arg'];

		$id_kecamatan = $_POST['id_kecamatan'];
		//Ambil data untuk Select
		$sql_kab = $db->exec_sql("select id_kelurahan, nama_kelurahan from lv_kelurahan where substring(id_kelurahan,1,6) = '$id_kecamatan' order by nama_kelurahan");
?>
		<select id="id_kelurahan" name="id_kelurahan" class="form-input">
			<option value=""> - Pilih Kelurahan - </option>
			<? while($k = mysql_fetch_array($sql_kab)) { ?>
				<option value="<?php echo $k['id_kelurahan']?>"><? echo $k['nama_kelurahan'] ?></option>
			<? } ?>
		</select>
	<? } ?>	