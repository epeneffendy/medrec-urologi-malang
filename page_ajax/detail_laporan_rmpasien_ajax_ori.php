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

	//print_r($_POST);
	if($_POST['tgl_awal'] != '' && $_POST['tgl_akhir'] != ''){
		$sql_add = " and tgl_masukrs between '".formatDate($_POST['tgl_awal'])."' and '".formatDate($_POST['tgl_akhir'])."' ";
	}
	
	$sql = "select  p.id_pasien, no_register,rm.id_rekapmedis, kode_rm, alamat, rm.id_pasien, p.nama AS nama_pasien, notelp, nohp, tgl_masukrs FROM rm_rekapmedis rm 
	LEFT JOIN pasien p ON p.id_pasien = rm.id_pasien where (1=1)".$sql_add;
	$sql .= " order by p.nama";
	

	

	$sql_dt = $db->exec_sql($sql);



	
?>
<form id='frm_detail_report' name='frm_detail_report'>

  <div class="row-fluid">
      <div class="span12">
      <div class="social-box">
          <div class="header">
             Daftar Rekam Medis Tanggal <?php echo $_POST['tgl_awal'];  ?> s/d <?php echo $_POST['tgl_akhir'];  ?>
          </div>
          <div class="body">
              <table class="table table-striped table-bordered">
				<thead>
					<tr>
						<th>No.</th>
						<th>Kode Reg. </th>
						<th>Nama Pasien</th>
						<th>Alamat</th>
						<th>No. Telp</th>
						<th>Tanggal Masuk RS</th>
						<th>Aksi</th>
					</tr>
				</thead>
				<tbody>
					<?php
						$i = 0;
				        while($rw_det = mysql_fetch_array($sql_dt)){ $i++;
				    ?>
				        <tr>
				            <td><?php echo $i; ?></td>
				            <td><?php echo $rw_det['no_register'] ?></td>
				            <td><?php echo $rw_det['nama_pasien'] ?></td>
				            <td><?php echo $rw_det['alamat'] ?></td>
				            <td><?php echo $rw_det['notelp'] ?> - <?php echo $rw_det['nohp'] ?></td>
				            <td><?php echo $rw_det['tgl_masukrs'] ?></td>
				            <td align="center">


				                <img src="assets/img/icons/stuttgart-icon-pack/16x16/edit.png" style="cursor:pointer" title="Lihat Data" onClick="goDetailRm('<?php echo $rw_det['id_pasien'] ?>','<?php echo $rw_det['id_rekapmedis'] ?>')">
				               
				            </td>
				        </tr>
				    <? }if($i == 0){ ?>
				        <tr>
				            <td colspan="4" align="center"> Data Tidak ditemukan</td>
				        </tr>
				    <? } ?>
				</tbody>
			</table>
              
          </div>
          <div class="form-actions">
              <button class="btn btn-primary" type="button" onClick="goExportPDF()">Export PDF</button>
          </div>
            
        </div>
      </div>
      </div>
</form>
