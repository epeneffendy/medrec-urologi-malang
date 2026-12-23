<?php
	session_start();

	
	
	//ini_set('show_error',true);
	
	include('../includes/configs.php');
	include('../includes/db_class.php');
	include('../includes/functions.php');
	
	date_default_timezone_set('Asia/Jakarta');

	$db = new mysqlDB(db_host, db_un, db_pwd, db_name);

	$a_tipemorbid = arrTipeMorbid();


	$id = $_POST['key'];


	$sql = $db->exec_sql("select COUNT(pm.id_morbid) AS jml_kasus, SUM(nilai) AS nilai, id_ppd_morbid, m.tipe, m.level, pm.id_ppd, u.nama AS nama_ppd, pm.tanggal, pm.uraian, pm.id_morbid, m.nama AS nama_morbid 
	FROM uro_ppd_morbid pm, uro_morbid m, uro_ppd p, mr_user u 
	WHERE pm.id_morbid = m.id_morbid AND pm.id_ppd = p.id_ppd AND p.id_user = u.id_user  
	AND pm.id_ppd = '$id' group by pm.id_morbid");

	


	$a_morbid = array();
	while($rw = mysql_fetch_array($sql)){
		$a_morbid[$rw['tipe']][$rw['id_ppd_morbid']]['jml_kasus'] = $rw['jml_kasus'];
		$a_morbid[$rw['tipe']][$rw['id_ppd_morbid']]['nama_morbid'] = $rw['nama_morbid'];
		$a_morbid[$rw['tipe']][$rw['id_ppd_morbid']]['uraian'] = $rw['uraian'];
		$a_morbid[$rw['tipe']][$rw['id_ppd_morbid']]['nilai'] = $rw['nilai'];
	}

	//print_r($a_morbid);

	$sql_total = $db->exec_sql("select SUM(nilai) AS total_nilai, u.nama AS nama_ppd 
	FROM uro_ppd_morbid pm, uro_morbid m, uro_ppd p, mr_user u 
	WHERE pm.id_morbid = m.id_morbid AND pm.id_ppd = p.id_ppd AND p.id_user = u.id_user AND pm.id_ppd = '$id'");
	$rw_tot = mysql_fetch_array($sql_total);

?>

<table class="table table-striped table-bordered">
	<tr>
		<td><strong>Nilai</strong></td>
		<td><strong>Jml Kasus</strong></td>
		<td><strong>Jenis Morbiditas</strong></td>
		<td><strong>Uraian</strong></td>
	</tr>	
	<?php foreach($a_tipemorbid as $key => $val){ ?>
	<tr>
		<td colspan="4"><strong><?php echo $val; ?></strong></td>
	</tr>
		<?php
			if($a_morbid[$key] != ''){ 
			foreach($a_morbid[$key] as $a => $b){ 
		?>
			<tr>
				<td class="t_center"><?php echo $b['nilai']; ?></td>
				<td class="t_center"><?php echo $b['jml_kasus']; ?></td>
				<td><?php echo $b['nama_morbid']; ?></td>
				<td><?php echo $b['uraian']; ?></td>
			</tr>

		<?php } }?>

	<?php } ?>
	<tr>
		<td class="t_center"><strong><?php echo $rw_tot['total_nilai'];?></strong></td>
		<td colspan="3"><strong>Total Nilai</strong></td>

	</tr>	
</table> 

<div class="form-actions">
              <button class="btn btn-primary" type="button" onClick="goExportPDF()">Export PDF</button>
          </div>