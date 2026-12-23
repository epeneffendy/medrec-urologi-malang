<?php
	session_start();


	
	ini_set('show_error',true);
	
	include('../includes/configs.php');
	include('../includes/db_class.php');
	include('../includes/functions.php');
	include('../includes/ui_functions.php');
	
	date_default_timezone_set('Asia/Jakarta');

	$db = new mysqlDB(db_host, db_un, db_pwd, db_name);

	$p = strip_tags($_POST['p']);


	if($_POST['tanggalawal'] != '' && $_POST['tanggalakhir'] != ''){
		$sql_add = " and tanggal between '".formatDate($_POST['tanggalawal'])."' and '".formatDate($_POST['tanggalakhir'])."' ";
	}
	
	$sql = "select u.nama AS nama_ppd, m.nama as jenis_morbid, nilai, COUNT(pm.id_morbid) AS jml_kasus , tipe ,level 
	FROM uro_ppd_morbid pm, uro_ppd p, mr_user u , uro_morbid m
	WHERE pm.id_ppd = p.id_ppd 
	AND p.id_user = u.id_user 
	AND pm.id_morbid = m.id_morbid 
	AND pm.id_ppd = '".$_POST['id_ppd']."'".$sql_add." GROUP BY pm.id_morbid ";
	

	

	$sql_dt = $db->exec_sql($sql);


	$a_fixtipe = arrTipeMorbid();
	
?>
<form id='frm_detail_report' name='frm_detail_report'>

    <div class="mr-panel grid_8">
        <div class="mr-panel-header">
            <span class="mr-i-24 i-user">Laporan Kegiatan Ilmiah - <?php echo $_POST['nama'] ?></span>
        </div>
        <div class="mr-panel-body">
            <table class='tbl_data' width='100%' cellspacing='1' cellpadding='3'>
					<thead>
						<tr>
							<th width="100px">Jumlah Kasus</th>
							<th > Jenis Morbiditas</th>
							<th width="100px">Ringan </th>
							<th width="100px">Sedang   </th>
							<th width="100px">Berat </th>
							
						</tr>
					</thead>
					<tbody>
					
<?php 
				$i = 0;
				$temp_tipe = '';
				$a_tipe = array();
				while($row = mysql_fetch_array($sql_dt)){$i++;
					if($temp_tipe<>$row['tipe']){

						$temp_tipe = $row['tipe'];

						if ($temp_tipe=='1') {
							$tipe = 'Attitude';
							$a_tipe[] = $temp_tipe;
						} else if ($temp_tipe=='2') { 
							$tipe = 'Kognitif';
							$a_tipe[] = $temp_tipe;
						} else if ($temp_tipe=='3') {
							$tipe = 'Psikomotor';
							$a_tipe[] = $temp_tipe;
						} else if ($temp_tipe=='4') {
							$tipe = 'Lain-Lain';
							$a_tipe[] = $temp_tipe;
						}	
						echo '
						<tr>
							<td colspan="5"><strong>'.$tipe.'</strong></td>
						</tr>';
					}
?>	

					
						<tr onclick='$(".selected_row").removeClass("selected_row"); $(this).addClass("selected_row"); '>
							<td align="center"><?php echo $row['jml_kasus'] ?></td>
							<td class='word_wrap' width="40%"><?php echo $row['jenis_morbid'] ?></td>
							<td class='no_wrap' align="center"><?php echo ($row['level'] == '1' ? $row['nilai'] : '-') ?></td>
							<td class='word_wrap' align="center"><?php echo ($row['level'] == '2' ? $row['nilai'] : '-') ?></td>
							<td class='word_wrap' align="center"><?php echo ($row['level'] == '3' ? $row['nilai'] : '-') ?></td>
							
						</tr>
<?php 
					
				}
				//print_r($a_tipe);
				foreach($a_fixtipe as $a => $b){
					if (in_array($a, $a_tipe)=='') {

						if ($a=='1') {
							$tipe = 'Attitude';
							
						} else if ($a=='2') { 
							$tipe = 'Kognitif';
							
						} else if ($a=='3') {
							$tipe = 'Psikomotor';
							
						} else if ($a=='4') {
							$tipe = 'Lain-Lain';
							
						}
						echo '
						<tr>
							<td colspan="5"><strong>'.$tipe.'</strong></td>
						</tr>';	
						echo '
						<tr>
							<td colspan="5"> - </td>
						</tr>';
					} 
					
				}

				if($i == 0){
?>
		<tr>
			<td colspan="8" align="center"> Data Tidak Ditemukan</td>
		</tr>
	<?php } ?>
		</tbody>
		</table>
            <div class="div-form-button">
                <input class="mr-button green mr-i-24 i-pdf"  type="button" value="Cetak PDF" onCLick= "cetakPDF()" >
            </div>
        </div>
    </div>

  

    <input type="hidden" name="key" id="key" value="<?php echo $key; ?>">
    <input type="hidden" name="act" id="act">
</form>
