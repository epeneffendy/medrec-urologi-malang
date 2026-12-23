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

	
	

	$arr_kodepertanyaan = $_POST['kodepertanyaan'];

	$arr_kodeai = array();
	$arr_valtext = array();
	$arr_checkbox = array();
	$arr_prior = array();

	//if($act=='save') // TAMBAH DATA
	//{
		//if($key == ''){
			//echo 'sapi';
		$valtextans = 0;		
		foreach($arr_kodepertanyaan as $p => $x) {
			if(is_array($_POST['answer'.$x])) {//untuk isian checkbox
				
				foreach($_POST['answer'.$x] as $kode => $nilai) {
						$arr_kodeai[$nilai] = $nilai;
						if(!empty($_POST['txt_answer'.$x]))
							$arr_prior[$nilai] = $_POST['txt_answer'.$x][$nilai];		
						$valtextans = $nilai;																
				}
				if($_POST['txt_answer'.$x] != '')
					$arr_valtext[$valtextans] = $_POST['txt_answer'.$x];				
					$a_answerval[$x] = array('ans' => $_POST['answer'.$x],'valtext' => $arr_valtext[$valtextans]);	//answer

			}
			else {
				$a_answerval[$x] = array('ans' => $_POST['answer'.$x],'valtext' => $_POST['valtext'.$x]);	//answer
			}
		}
		$sql_fill = "";

		foreach($arr_kodepertanyaan as $j => $val) {
						//$value=pg_escape_string($value);

						
							if (strlen($sql_fill)>0 and substr($sql_fill,-2) != '||')
								$sql_fill .=  "||";
							
								if(!empty($a_answerval[$val])) {
									
									foreach($a_answerval[$val] as  $n => $tes) {
									
										if(is_array($tes)) {//khusus checkbox
											//foreach($n as $kode => $nilai) {
											foreach($tes as $kode => $nilai) {
												if (strlen($sql_fill)>0 and substr($sql_fill,-2) != '||')
													$sql_fill .=  "||";
												
													
												if($n == 'ans') {
													//echo 'valtext_'.$kode.' = '.$a_answerval[$val]['valtext'][$kode];
													//echo 'sapi'.$nilai."-".$arr_valtext[$nilai]."<br><br>";
													if($nilai != '')
														$sql_fill .=  "(kode_pertanyaan = '".$val."' && id_ij = '".$nilai."')";
												}
												
												
												
											}
										}
										else {
												
												if($n=='ans'){
													if($tes != '')
														$sql_fill .=  "(kode_pertanyaan = '".$val."' && id_ij = '".$tes."')";
													
												}
										}
									}
								}				
							
							
						
						
						
					}

				if(substr($sql_fill,-2) == '||')
					$sql_fill = 'and '.substr($sql_fill,0,strlen($sql_fill)-2);
				


	$sql_filter = "select * from rm_resultrekapmedis where (1=1) ".$sql_fill.' group by id_rekapmedis';
	$exe_filter = $db->exec_sql($sql_filter);
	$a_idrm = array();
	while ($d = mysql_fetch_array($exe_filter)) {
		$a_idrm[] = $d['id_rekapmedis'];
	}

	//print_r($a_idrm);
	$idrm = implode(',', $a_idrm);
	if($idrm == null)
		$idrm = 'null';

	//print_r($_POST);
	if($_POST['tgl_awal'] != '' && $_POST['tgl_akhir'] != ''){
	
		
		$sql_add = " and tgl_masukrs between '".formatDate($_POST['tgl_awal'])."' and '".formatDate($_POST['tgl_akhir'])."'";
	}
	if($_POST['awal1']!=''){
	$diagnosis=$_POST['awal1'];
	$hasil = explode("|", $diagnosis);
	
	$drdiag="select id_diagnosa from uro_diagnosa where icd ='".$hasil[0]."'";
	$drdiag1 = $db->exec_sql($drdiag);
	$drdiag2 = mysql_fetch_array($drdiag1);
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
								<th>No. Telp / HP</th>
								<th>Tanggal Masuk RS</th>
								<th>Ruangan</th>
								<th>Aksi</th>
							</tr>
						</thead>
						<tbody>
											
						<?php
							$diag="select id_rekapmedis from rm_diagnosis where diag_awal1 like '%".$drdiag2[0]."%' or diag_awal2 like '%".$drdiag2[0]."%' or diag_awal3 like '%".$drdiag2[0]."%' or diag_utama like '%".$drdiag2[0]."%' or diag_sekunder1 like '%".$drdiag2[0]."%' or diag_sekunder2 like '%".$drdiag2[0]."%' or diag_sekunder3 like '%".$drdiag2[0]."%' or  diag_komplikasi1 like '%".$drdiag2[0]."%' or diag_komplikasi2 like '%".$drdiag2[0]."%' or diag_komplikasi3 like '%".$drdiag2[0]."%'";
							
							$diagnos = $db->exec_sql($diag);
							$i = 0;
							while($diag_array = mysql_fetch_array($diagnos)){
							//echo $diag_array;
							
							$sql = "select  p.id_pasien, no_register,rm.id_rekapmedis, kode_rm, alamat, rm.id_pasien, p.nama AS nama_pasien, notelp, nohp, tgl_masukrs, ruangan FROM pasien p
							LEFT JOIN rm_rekapmedis rm ON p.id_pasien = rm.id_pasien where (1=1) and rm.id_rekapmedis='".$diag_array[0]."' ".$sql_add;
							$sql .= " and id_rekapmedis in ($idrm)";
							$sql .= " order by p.nama";
							$sql;

							$sql_dt = $db->exec_sql($sql);
								
							
							while($rw_det = mysql_fetch_array($sql_dt)){ $i++;
						?>	
								<tr>
									<td><?php echo $i; ?></td>
									<td><?php echo $rw_det['no_register'] //$rw_det['no_register'] ?></td>
									<td><?php echo $rw_det['nama_pasien'] ?></td>
									<td><?php echo $rw_det['alamat'] ?></td>
									<td><?php if ($rw_det['notelp']==''){
												echo $rw_det['nohp'];; 
											  }else{
												echo $rw_det['notelp']."-".$rw_det['nohp'];
											  }?></td>
									<td><?php echo $rw_det['tgl_masukrs'] ?></td>
									<td><?php echo $rw_det['ruangan'] ?></td>
									<td align="center">


										<img src="assets/img/icons/stuttgart-icon-pack/16x16/edit.png" style="cursor:pointer" title="Lihat Data" onClick="goDetailRm('<?php echo $rw_det['id_pasien'] ?>','<?php echo $rw_det['id_rekapmedis'] ?>')">
									   
									</td>
								</tr>
							<?php }
							}
						?>
						</tbody>
					</table>
				  </div>
				</div>
			  </div>
			  </div>
		</form>
					<?php
	}
	else if ($_POST['awal1']==''){
		$sql = "select  p.id_pasien, no_register,rm.id_rekapmedis, kode_rm, alamat, rm.id_pasien, p.nama AS nama_pasien, notelp, nohp, tgl_masukrs, ruangan FROM pasien p
		LEFT JOIN rm_rekapmedis rm ON p.id_pasien = rm.id_pasien where (1=1) ".$sql_add;
		$sql .= " and id_rekapmedis in ($idrm)";
		$sql .= " order by p.nama";
		$sql;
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
								<th>No. Telp / HP</th>
								<th>Tanggal Masuk RS</th>
								<th>Ruangan</th>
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
				            <td><?php echo $rw_det['no_register'] //$rw_det['no_register'] ?></td>
				            <td><?php echo $rw_det['nama_pasien'] ?></td>
				            <td><?php echo $rw_det['alamat'] ?></td>
				            <td><?php if ($rw_det['notelp']==''){
										echo $rw_det['nohp'];; 
									  }else{
										echo $rw_det['notelp']."-".$rw_det['nohp'];
									  }?></td>
				            <td><?php echo $rw_det['tgl_masukrs'] ?></td>
				            <td><?php echo $rw_det['ruangan'] ?></td>
				            <td align="center">


				                <img src="assets/img/icons/stuttgart-icon-pack/16x16/edit.png" style="cursor:pointer" title="Lihat Data" onClick="goDetailRm('<?php echo $rw_det['id_pasien'] ?>','<?php echo $rw_det['id_rekapmedis'] ?>')">
				               
				            </td>
				        </tr>
				    <?php }if($i == 0){ //echo $hasil[0].'|'.$hasil[1]?>
				        <tr>
				            <td colspan="9" align="center"> Data Tidak ditemukan</td>
				        </tr>
				    <?php }
	}
					?>
				</tbody>
			</table>
          </div>
        </div>
      </div>
      </div>
</form>