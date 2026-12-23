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
	

	$sql = "select ki.*, p.id_ppd, u.nama FROM uro_kegiatanilmiah ki, uro_ppd p, mr_user u 
		WHERE ki.id_ppd = p.id_ppd 
		AND p.id_user = u.id_user and p.id_ppd = '".$_POST['id_ppd']."'";

	if($_POST['tanggalawal'] != '' && $_POST['tanggalakhir'] != ''){
		$sql .= " and tanggal between '".formatDate($_POST['tanggalawal'])."' and '".formatDate($_POST['tanggalakhir'])."' ";
	}


	$sql_dt = $db->exec_sql($sql);
	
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
							<th>No.</th>
							<th id='ki__namakegiatan' class='can_sort center'>Nama Kegiatan <?php echo ($sort_arr[0]=='ki__namakegiatan'?$sort_icon:'') ?></th>
							<th id='ki__tipekegiatan' class='can_sort'>Tipe Kegiatan <?php echo ($sort_arr[0]=='ki__tipekegiatan'?$sort_icon:'') ?></th>
							<th id='ki__tanggal' class='can_sort'>Tanggal <?php echo ($sort_arr[0]=='ki__tanggal'?$sort_icon:'') ?> </th>
							<th id='ki__semester' class='can_sort'>Semester <?php echo ($sort_arr[0]=='ki__semester'?$sort_icon:'') ?></th>
							
						</tr>
					</thead>
					<tbody>
<?php 
				$i = 0;
				while($row = mysql_fetch_array($sql_dt))
				{$i++;
?>

					
						<tr onclick='$(".selected_row").removeClass("selected_row"); $(this).addClass("selected_row"); '>
							<td><?php echo $i; ?></td>
							<td class='word_wrap' width="40%"><?php echo $row['namakegiatan'] ?></td>
							<td class='no_wrap'><?php if($row['tipekegiatan'] == 'pb') echo 'Pembacaan Bimbingan Operasi'; elseif($row['tipekegiatan'] == 'pj') echo 'Pembacaan Jurnal'; elseif($row['tipekegiatan'] == 'si') echo 'Seminar Ilmiah'; ?></td>
							<td class='word_wrap'><?php echo formatDate($row['tanggal']) ?></td>
							<td class='word_wrap'><?php echo $row['semester'] ?></td>
							
						</tr>
<?php 
					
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

    <div id="report_data"></div>

    <input type="hidden" name="key" id="key" value="<?php echo $key; ?>">
    <input type="hidden" name="act" id="act">
</form>
