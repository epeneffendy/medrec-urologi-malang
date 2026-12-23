<?php 
    
  session_start();
  //session_unset();
  //session_destroy();
  ini_set('show_error',true);
  
  include('includes/configs.php');
  include('includes/db_class.php');
  include('includes/functions.php');
  include('includes/route_functions.php');
  include('includes/ui_functions.php');
  //include('dompdf/dompdf_config.inc.php');
  date_default_timezone_set('Asia/Jakarta');
  DEFINE("const_page_index", basename($_SERVER['PHP_SELF']));

  $db = new mysqlDB(db_host, db_un, db_pwd, db_name);


  $key = $_GET['key'];
  $action = $_GET['act'];

  $p_tbwidth = 800;


  $sql_pasien = $db->exec_sql("select * from pasien where id_pasien = '$key'");
  $row_pasien = mysql_fetch_array($sql_pasien);
  $nama_pasien = $row_pasien['nama'];
   

  //Generate Navigation Bar
  $sql_rm = $db->exec_sql("select * FROM rm_rekapmedis WHERE id_pasien = '$key'");
  
    
    $a_jeniskelamin = arrJenisKelamin();
    $a_kelas = arrKelas();
    $a_keadaanplg = arrKeadaanPlg();
    $a_tipeterapi = arrTipeTerapi();

    $sql_grupform = $db->exec_sql("select * from rm_kategoripertanyaan where (1=1) order by urutan");
    $sql_grupform2 = $db->exec_sql("select * from rm_kategoripertanyaan where (1=1) order by urutan");


    $sql_pertanyaan = "select kode_pertanyaan, p.kode_kategoripertanyaan, p.kode_tj, pertanyaan, pj.id_pj, textboxwidth, textareacol, textarearow, tj.id_tj, level, text_add FROM rm_pertanyaan p
    JOIN rm_kategoripertanyaan kp ON kp.kode_kategoripertanyaan = p.kode_kategoripertanyaan
    LEFT JOIN rm_tipejawaban tj ON tj.id_tj = p.kode_tj 
    LEFT JOIN rm_pilihanjawaban pj ON pj.id_pj = tj.id_pj order by infoleft ";
    $query_pertanyaan = $db->exec_sql($sql_pertanyaan);
    $a_pertanyaan = array();
    while ($row_p = mysql_fetch_array($query_pertanyaan)) {
        $a_pertanyaan[$row_p['kode_kategoripertanyaan']][$row_p['kode_pertanyaan']]['kode'] = $row_p['kode_pertanyaan'];
        $a_pertanyaan[$row_p['kode_kategoripertanyaan']][$row_p['kode_pertanyaan']]['pertanyaan'] = $row_p['pertanyaan'];
        $a_pertanyaan[$row_p['kode_kategoripertanyaan']][$row_p['kode_pertanyaan']]['level'] = $row_p['level'];
        $a_pertanyaan[$row_p['kode_kategoripertanyaan']][$row_p['kode_pertanyaan']]['id_pj'] = $row_p['id_pj'];
        $a_pertanyaan[$row_p['kode_kategoripertanyaan']][$row_p['kode_pertanyaan']]['textboxwidth'] = $row_p['textboxwidth'];
        $a_pertanyaan[$row_p['kode_kategoripertanyaan']][$row_p['kode_pertanyaan']]['textareacol'] = $row_p['textareacol'];
        $a_pertanyaan[$row_p['kode_kategoripertanyaan']][$row_p['kode_pertanyaan']]['textarearow'] = $row_p['textarearow'];
        $a_pertanyaan[$row_p['kode_kategoripertanyaan']][$row_p['kode_pertanyaan']]['text_add'] = $row_p['text_add'];
    

        $sql_item = "select a.id_ij,a.valstring, sub, text_after from rm_itemjawaban a where a.id_tj = '".$row_p['id_tj']."'";
        $rs_item = $db->exec_sql($sql_item);
        while($row_item = mysql_fetch_array($rs_item)){
            $a_itemanswer[$row_item['id_ij']][$row_p['kode_pertanyaan']] = $row_item['valstring']."__".$row_item['sub']."__".$row_item['text_after'];
           
           
        }

    }
	//print_r($a_itemanswer);
	//print_r($a_pertanyaan);
    $sub_key = $_GET['sub_key'];
    //echo "select * from pasien p, rm_rekapmedis r where p.id_pasien = r.id_pasien and  p.id_pasien = '$key'";
    if($key != ''){
      $sql = $db->exec_sql("select * from pasien p, rm_rekapmedis r where p.id_pasien = r.id_pasien and  p.id_pasien = '$key'");
        $row = mysql_fetch_array($sql);
      }else{
          // Mendapatkan Kode Generate Otomatis
        $max_kode = mysql_fetch_array($db->exec_sql("select max(kode_pasien) as kode from pasien"));
        $get_kode = substr($max_kode['kode'], 1,6)+1;

        $row['kode_pasien'] = "P".str_pad($get_kode, 6,0, STR_PAD_LEFT);
      }

    if($sub_key != ''){
        
        $sql_res = $db->exec_sql("select kode_pertanyaan, id_rekapmedis, ij.id_ij, ij.valstring, valtext, text_after  FROM rm_resultrekapmedis r 
        LEFT JOIN rm_itemjawaban ij ON r.id_ij = ij.id_ij
        WHERE id_rekapmedis = '".$sub_key."'");
   
        $a_result = array();
        $a_subresult = array();
        while($res = mysql_fetch_array($sql_res)){
            $a_result[$res['kode_pertanyaan']]['id_ij'][] = $res['id_ij']."__".$res['valtext']."__".$res['text_after']; //CheckBox
            $a_result[$res['kode_pertanyaan']]['id_ijTXT'][] = $res['valstring']."  ".$res['valtext']." <em>".$res['text_after']."</em>"; //CheckBox
            $a_radioans[$res['kode_pertanyaan']]['id_r'] = $res['id_ij']."__".$res['valtext']."__".$res['text_after']; //radio
            $a_radioans[$res['kode_pertanyaan']]['id_rTXT'] = $res['valstring']."  <em>".$res['text_after']."</em>"; //radio
            $a_selectans[$res['kode_pertanyaan']]['id'] = $res['id_ij']; //Select 
            $a_selectans[$res['kode_pertanyaan']]['valstring'] = $res['valstring']; //Select asnwer valstring
            $a_txtans[$res['kode_pertanyaan']]['txt'] = $res['valtext']; //Text 

            //$a_result[$res['kode_pertanyaan']]['jawaban'][] = $res['valstring'];

            //echo "select * from rm_resultrekapmedis where id_ij = '".$res['id_ij']."' and kode_pertanyaan = '".$res['kode_pertanyaan']."'";
            //$sql_sub = $db->exec_sql("select * from rm_resultrekapmedis where id_ij = '".$res['id_ij']."' and kode_pertanyaan = '".$res[//'kode_pertanyaan']."'");
            //while($sub_res = mysql_fetch_array($sql_sub)){
            //    echo $a_subresult[$sub_res['id_ij']][$res['kode_pertanyaan']] = $sub_res['valtext'];
          //  }
        }

        // print_r($a_radioans);
        $sql_terapi = $db->exec_sql("select * from rm_terapi where id_rekammedis = '$sub_key'");
        $row_terapi = mysql_fetch_array($sql_terapi);

        $sql_diag = $db->exec_sql("select d.*,
        da1.nama AS awal1, 
        da2.nama AS awal2,
        da3.nama AS awal3,
        du.nama AS utama,
        ds1.nama AS sekunder1,
        ds2.nama AS sekunder2,
        ds3.nama AS sekunder3,
        dk1.nama AS komplikasi1,
        dk2.nama AS komplikasi2,
        dk3.nama AS komplikasi3
        FROM rm_diagnosis d
        LEFT JOIN uro_diagnosa da1 ON da1.id_diagnosa = d.diag_awal1 
        LEFT JOIN uro_diagnosa da2 ON da2.id_diagnosa = d.diag_awal2 
        LEFT JOIN uro_diagnosa da3 ON da3.id_diagnosa = d.diag_awal3 
        LEFT JOIN uro_diagnosa du ON du.id_diagnosa = d.diag_utama 
        LEFT JOIN uro_diagnosa ds1 ON ds1.id_diagnosa = d.diag_sekunder1 
        LEFT JOIN uro_diagnosa ds2 ON ds2.id_diagnosa = d.diag_sekunder2 
        LEFT JOIN uro_diagnosa ds3 ON ds3.id_diagnosa = d.diag_sekunder3
        LEFT JOIN uro_diagnosa dk1 ON dk1.id_diagnosa = d.diag_komplikasi1 
        LEFT JOIN uro_diagnosa dk2 ON dk2.id_diagnosa = d.diag_komplikasi2 
        LEFT JOIN uro_diagnosa dk3 ON dk3.id_diagnosa = d.diag_komplikasi3
        WHERE id_rekapmedis = '$sub_key'");
        $row_diag = mysql_fetch_array($sql_diag);


        $sql_l = $db->exec_sql("select  r.*, u.nama AS nama_ppd, m.nama AS nama_supervisor FROM rm_rekapmedis r
        LEFT JOIN uro_ppd p ON p.id_ppd = r.id_ppds 
        LEFT JOIN mr_user u ON u.id_user = p.id_user 
        LEFT JOIN mr_user m ON m.id_user = r.id_supervisor 
        WHERE r.id_rekapmedis = '$sub_key'");

        $row_data = mysql_fetch_array($sql_l);

		//sql untuk form tindakan
        $sql_tindakan = "select  rt.*, t.nama AS nama_tindakan FROM rm_tindakan rt 
        JOIN uro_terapi t ON rt.tindakan = t.id_terapi  
        where  id_rekammedis = '$sub_key' ";
        $do_tindakan = $db->exec_sql($sql_tindakan);


          $sql_operator = $db->exec_sql("select o.id_tindakan,o.id_ppd, u.nama, status_operator FROM rm_operatortindakan o, uro_ppd p, mr_user u
          WHERE p.id_ppd = o.id_ppd 
          AND p.id_user = u.id_user ");
          $a_operator = array();
          while($op = mysql_fetch_array($sql_operator)){
              if($op['status_operator'] == 'A')
                  $op['status_operator'] = 'Asistensi';
              elseif($op['status_operator'] == 'M')
                  $op['status_operator'] =  'Mandiri';
              elseif($op['status_operator'] == 'D')
                  $op['status_operator'] =  'Dengan Pendamping';
              $a_operator[$op['id_tindakan']][] = $op['nama'].' -- '.$op['status_operator'];
          }
        //end untuk form tindakan
		
		
		//sql untuk form diskusi
		$sql_diskusi= "select * FROM rm_diskusi WHERE id_rekapmedis = '$sub_key'";
		$do_diskusi = $db->exec_sql($sql_diskusi);
		//end untuk form diskusi
			
		//sql untuk form informasi tambahan
			$sql_infotambahan= "select tgl_krs, keadaan_plg, keterangan FROM rm_rekapmedis WHERE id_rekapmedis= '$sub_key'";
			$do_infotambahan= $db->exec_sql($sql_infotambahan);
			$row_infotambahan = mysql_fetch_array($do_infotambahan);

		//end sql untuk informasi tambahan
		
			
		//sql untuk validasi
			$sql_validasi="";
			$do_validasi="";
		//end untuk sql validasi
    }
    //echo "select * from rm_rekapmedis where id_rekapmedis = '$sub_key' and user_id = '".$_SESSION['ssn_id_user']."'";
    //Cek Pengisi 
    $sql_cek = $db->exec_sql("select * from rm_rekapmedis where id_rekapmedis = '$sub_key' and (user_id = '".$_SESSION['ssn_id_user']."' OR id_supervisor = '".$_SESSION['ssn_id_user']."')");
    $cek_dt = mysql_num_rows($sql_cek);
	
	
	//Provinsi & Kecamatan
    $id_propinsi = $row['id_propinsi'];
	$id_kabupaten = $row['id_kabupaten'];
     
	$sql_prop = $db->exec_sql("SELECT nama_propinsi FROM lv_propinsi WHERE id_propinsi = '$id_propinsi'");
	$prop=mysql_fetch_array($sql_prop);
	
	$sql_kab = $db->exec_sql("SELECT nama_kabupaten FROM lv_kabupaten WHERE id_kabupaten = '$id_kabupaten'");
	$kab=mysql_fetch_array($sql_kab);
	
	//Pendidikan
	$sql_pend= $db->exec_sql("SELECT * FROM lv_pendidikan WHERE kode_pendidikan = '".$row['pendidikan']."'");
    $pend=mysql_fetch_array($sql_pend);               
?>

<html>
<head>
	<title><?= $p_window ?></title>
	<meta http-equiv="content-type" content="text/html;charset=iso-8859-1">
	<style>
		td { font-family:Verdana, Arial, Helvetica, sans-serif; font-size: 11px;}
	</style>
    <link href="assets/css/pager.css" type="text/css" rel="stylesheet">
</head>

<body leftmargin="0" rightmargin="0" topmargin="0" bottommargin="0">
	<div align="center">
		<table align="center">
			<tr>
			<td align="center">
				<table>
					<tr>
					<td align="center"><font size="4">Detail Laporan Rekam Medis Pasien - <?php echo $nama_pasien; ?></font></td>
					</tr>

				</table>
			</td>
			</tr>
			
			<tr>
			<td>
				<table width="<?= $p_tbwidth; ?>" cellpadding="3" border="1" style="border-collapse:collapse;" align="center">
					<tr>
					<td colspan="2" class="HeadColumnBG">Detail Informasi Pasien</td>
					</tr>
					
					<tr style="background:#ABC5F5" height="25">
					<td width="200" class="LeftColumnBG">Kode Pasien</td>
					<td><?= $row['kode_pasien'] ?></td>
					</tr>
  
					<tr style="background:#D4E2FA" height="25">
					<td  class="LeftColumnBG">No. Rekam Medis</td>
					<td><?= $row['kode_pasien']?></td>
					</tr>
					
					<tr style="background:#ABC5F5" height="25">
					<td  class="LeftColumnBG">Nama</td>
					<td><?= $row['nama'] ?></td>
					</tr>
   
					<tr style="background:#D4E2FA" height="25">
					<td  class="LeftColumnBG">Alamat</td>
					<td><?= $row['alamat'] ?></td>
					</tr>
                    
                    <tr style="background:#ABC5F5" height="25">
					<td  class="LeftColumnBG">Propinsi</td>
					<td><?= $prop['nama_propinsi'] ?></td>
					</tr>
  
					<tr style="background:#D4E2FA" height="25">
					<td  class="LeftColumnBG">Kota/Kabupaten</td>
					<td><?= $kab['nama_kabupaten'] ?></td>
					</tr>

					<tr style="background:#ABC5F5" height="25">
					<td  class="LeftColumnBG">No. Telp</td>
					<td><?= $row['notelp'] ?></td>
					</tr>
  
					<tr style="background:#D4E2FA" height="25">
					<td  class="LeftColumnBG">No. Hp</td>
					<td><?= $row['nohp'] ?></td>
					</tr>

					<tr style="background:#ABC5F5" height="25">
					<td  class="LeftColumnBG" >Tempat Lahir</td>
					<td><?= $row['tmplahir'] ?></td>
					</tr>
  
					<tr style="background:#D4E2FA" height="25">
					<td  class="LeftColumnBG">Tanggal Lahir</td>
					<td><?= $row['tgllahir'] ?></td>
					</tr>
  
					<tr style="background:#ABC5F5" height="25">
					<td  class="LeftColumnBG" >Umur</td>
					<td><?= $row['umur'] ?></td>
					</tr>

					<tr style="background:#D4E2FA" height="25">
					<td  class="LeftColumnBG">Jenis Kelamin</td>
					<td><?php if($row['jk'] == 'l'){
							echo "Laki-Laki";
							}elseif($row['jk'] == 'p'){
							echo 'Perempuan';
							} ?></td>
					</tr>

					<tr style="background:#ABC5F5" height="25">
					<td  class="LeftColumnBG">Pendidikan</td>
					<td><?= $pend['nama_pendidikan'] ?></td>
					</tr>
					
					<tr style="background:#D4E2FA" height="25">
					<td  class="LeftColumnBG">Pekerjaan</td>
					<td><?= $row['pekerjaan'] ?></td>
					</tr>				
				
					<tr style="background:#ABC5F5" height="25">
					<td  class="LeftColumnBG">Tgl. Masuk RS</td>
					<td><?= $row['tgl_masukrs'] ?></td>
					</tr>
  
					<tr style="background:#D4E2FA" height="25">
					<td  class="LeftColumnBG">Ruangan/Kelas</td>
					<td><?= $row['ruangan'] ?></td>
					</tr>

				</table>
				<div style="height:20px"></div>
				<br>
				
		<?php 
		$x = 0;
		while($form_grup = mysql_fetch_array($sql_grupform))
		{ 
			$x++;
			if($form_grup['kode_kategoripertanyaan'] != 'KP007' && $form_grup['kode_kategoripertanyaan'] != 'KP006' && $form_grup['kode_kategoripertanyaan'] != 'KP011')
			{
		?>
				<table width="<?= $p_tbwidth; ?>" border="1" cellspacing="0" cellpadding="4" class="NoneGridStyle ">
					<tr>
					<td colspan="2" align="center" class="HeadColumnBG"><strong><?php echo $form_grup['nama_kategori'] ?></strong></td>
					</tr>

			<?php 
				if($a_pertanyaan[$form_grup['kode_kategoripertanyaan']] == '')
					$a_pertanyaan[$form_grup['kode_kategoripertanyaan']] = array();

				
  					$counter = 1;
				foreach($a_pertanyaan[$form_grup['kode_kategoripertanyaan']] as $q)
				{ 

					$sql_cek2= "select * from rm_resultrekapmedis where id_rekapmedis ='".$sub_key."' and kode_pertanyaan = '".$q['kode']."'";
					$c = mysql_fetch_array($db->exec_sql($sql_cek2));
					//if($c['id_ij'] != '' || $c['valtext'] !='')
					//{
						$padd = ($q['level']*15)+4;
						//$padd = 15;
        				if ($q['level'] == 1) $bold = 'bold';  else $bold = '';
					if ($counter % 2 == 0){
						$warna = '#D4E2FA';
					} else {
						$warna = '#ABC5F5';
					}
						echo "<tr style=\"background:$warna\" height=\"25\">";
			?>
						<td class="LeftColumnBG" width="30%" style="vertical-align:text-top;padding-left:<?php echo $padd; ?>px;font-weight:<?php echo $bold; ?>"><?php echo $q['pertanyaan']; ?></td>
						<td style="padding-left:<?php echo $padd; ?>px;">
		
			<?php
					// value dari setiap pertanyaan
						$a_itemq = array();
						
						foreach($a_itemanswer as $key_item => $val) 
						{
							//echo $val[$q['kode']];
							if($val[$q['kode']]) 
							{
								$a_itemq[$key_item] = $val[$q['kode']]; // ubah array dr 2 D menjadi array 1 D
								//$kodepilihan = $z['kodepilihan'];
							}
						}
						//end foreach($a_item as $key_item => $val) {
						//print_r($a_result[$q['kode']]['id_ij']);
						// echo $a_ress[$q['kode']]['id'];
						
						if($q['id_pj'] == 2)
						{ //TextBox  
							echo $a_txtans[$q['kode']]['txt']; 
						}else if($q['id_pj'] == 3)
						{ //TextArea
							echo $a_txtans[$q['kode']]['txt'];          
						}else if($q['id_pj'] == 4)
						{ // Radio Button
							echo $a_radioans[$q['kode']]['id_rTXT'];
						}else if($q['id_pj'] == 5)
						{ // Dropdown / Select
							echo $a_selectans[$q['kode']]['valstring']; 
						}else if($q['id_pj'] == 6)
						{ // CheckBox
							foreach($a_result[$q['kode']]['id_ijTXT'] as $o)
							{    
								echo $o."<br>";
							}	
							// print_r();
						}
							//print_r($a_itemq);
							// echo $a_radioans[$q['kode']]['id_r'];

						if($q['kode'] == 'KP004008')
						{
			?>

			<?php  
						}

			?>
					&nbsp;&nbsp;<em> <?php echo $q['text_add']; ?> <em>
					
						</td>
						</tr>
						<?php $counter++; ?>
						
						<input type="hidden" name="kodepertanyaan[]" id="kodepertanyaan" value="<?php echo $q['kode']; ?>">
				<? }//}?>
			
			
			</table>
			<div style="height:20px"></div>


<?php 
	// FORM KHUSUS RADIOLOGI 
	}else if($form_grup['kode_kategoripertanyaan'] == 'KP007') { 
?> 
	<table width="<?= $p_tbwidth; ?>" border="1" cellspacing="0" cellpadding="4" class="NoneGridStyle ">
		<tr>
		<td colspan="2" align="center" class="HeadColumnBG"><strong><?php echo $form_grup['nama_kategori'] ?></strong></td>
		</tr>
<?php
		$sql_getradiologi = "select * from ms_radiologi where (1=1) order by urutan"; 
		$exe_getradiologi = $db->exec_sql($sql_getradiologi);

		//$sql_cekradiologi = "select * from rm_radiologi where id_rekapmedis = '".$sub_key."' and id_radiologi = '".['kode'].""
		//$d = mysql_fetch_array($db->exec_sql($sql_cekradiologi));
		//$a_ya = array("ya"=>"Ya", "tidak"=>"Tidak");

		if($sub_key != '')
		{
        
			$q_radio = $db->exec_sql("select * from rm_radiologi where id_rekapmedis = '$sub_key'");
			$a_answerradio = array();
			while ($dt_r = mysql_fetch_array($q_radio)) {
			$a_answerradio[$dt_r['tipe_radiologi']]['tanggal'] = $dt_r['tanggal'];
			//print_r ($a_answerradio);
			$a_answerradio[$dt_r['tipe_radiologi']]['keterangan'] = $dt_r['keterangan'];
			$a_answerradio[$dt_r['tipe_radiologi']]['file'] = $dt_r['file_radiologi'];
			$a_answerradio[$dt_r['tipe_radiologi']]['ans'] = $dt_r['ans_radio'];
			//echo formatDate($a_answerradio[$dt_r['tipe_radiologi']]['tanggal'])."\n";
			}
		}
        //print_r ($a_answerradio);
        //echo 'sapi='.$a_answerradio['KP007001']['tanggal'];
?>
		<tr style="background:#ABC5F5">
			<td><strong>U.S.G.</strong></td>
			<td></td>
		</tr>
<?php
		$i = 0;
		while($rw_r = mysql_fetch_array($exe_getradiologi)){
		$i++;
  		if ($i % 2 == 0){
			$warna = '#ABC5F5';
		} else {
			$warna = '#D4E2FA';
		}
		if($rw_r['tipe'] == 'file')
		{
			if($a_answerradio[$rw_r['kode_field']]['tanggal'] !='')
			{		
				echo "<tr style=\"background:$warna\" height=\"20\">";
?>
    				<td width="33%" style="padding-left:20px;vertical-align:top;" ><strong><?php echo $rw_r['nama_field']?></strong></td>
        			<td width="*">
						<table width="100%" border=1>
							<tr>
								<td>Tanggal</td><td>Foto</td><td>Keterangan</td>
							</tr>
							<?php
									$lihat_hasilgambar = $db->exec_sql("select * from rm_radiologi where id_rekapmedis = '$sub_key' and status='1' and tipe_radiologi='".$rw_r['kode_field']."'");
									while ($lihat_hasilgambar1 = mysql_fetch_array($lihat_hasilgambar)) {
								?>
										<tr>
											<td><?php echo formatDate($lihat_hasilgambar1['tanggal']); ?></td>
											<td><img src="upload/radiologi/<?php echo $lihat_hasilgambar1['file_radiologi']; ?>?<?php echo $rand; ?>" width="80%"></td>
											<td><?php echo $lihat_hasilgambar1['keterangan']; ?></td>
										</tr>
								<?php
									}
								?>
						</table>	
       			</td>        
				</tr> 
			<?}?>
<?
		}elseif($rw_r['tipe'] == 'tb')
			{
?>      			
			   <? if($a_answerradio[$rw_r['kode_field']]['ans'] != '')
			      { ?>
				
					<?php echo "<tr style=\"background:$warna\" height=\"20\">"; ?>
        				<td width="14%" style="padding-left:40px;vertical-align:top;" ><?php echo $rw_r['nama_field']?></td>
        				<td width="*" style="padding-left:40px;">
             					<?php echo $a_answerradio[$rw_r['kode_field']]['ans']; ?>
        				</td>
					</tr>
				<?}?>
<?			}elseif($rw_r['tipe'] == 'yt')
			{ 
?>
			   <? if($a_answerradio[$rw_r['kode_field']]['ans'] !='')
				{ ?>
				<?php echo "<tr style=\"background:$warna\" height=\"20\">"; ?>
       				<td width="14%" style="padding-left:40px;vertical-align:top;" ><?php echo $rw_r['nama_field']?></td>
        				<td width="*" style="padding-left:40px;">
        	     				<?php echo $a_answerradio[$rw_r['kode_field']]['ans']; ?>
        				</td>
					</tr>
<?
				}
			}
?>

		<input type="hidden" name="kode_field[]" value="<?php echo $rw_r['kode_field']; ?>">
<?
		}
?>
                     
</table> 
<div style="height:20px"></div>

<? }// End Of Radiologi

//form khusus Keadaan Fisik
	else if($form_grup['kode_kategoripertanyaan'] == 'KP011') {
		$sql_keadaan="SELECT * FROM rm_keadaan WHERE id_rekapmedis='$sub_key'";
		$exe_keadaan=$db->exec_sql($sql_keadaan);
		$war_ked=1;
		?>
        <table width="<?= $p_tbwidth; ?>" border="1" cellspacing="0" cellpadding="4" class="NoneGridStyle ">
		<tr>
		<td colspan="3" align="center" class="HeadColumnBG"><strong><?php echo $form_grup['nama_kategori'] ?></strong></td>
		</tr>
        <tr style=\"background:#D4E2FA\" height=\"25\">";
			
			<td width="14%" style="padding-left:40px;vertical-align:top;" ><strong>Tanggal</strong></td>
            <td width="14%" style="padding-left:40px;vertical-align:top;" ><strong>Foto</strong></td>
            <td width="14%" style="padding-left:40px;vertical-align:top;" ><strong>Keterangan</strong></td>
        				</tr>
        <?
		while($row_keadaan=mysql_fetch_array($exe_keadaan)){
			$war_ked++;
			if ($war_ked % 2 == 0){
						$warna = '#D4E2FA';
					} else {
						$warna = '#ABC5F5';
					}
				
        if($row_keadaan['active'] == 1){
			$rand = mt_rand(0,9999);
			?>
               <? echo "<tr style=\"background:$warna\" height=\"25\">";
			?>
               <td width="*" style="padding-left:40px;">
        	     				<?php echo $row_keadaan['tanggal']; ?>
        				</td>
        				<td width="*" style="padding-left:40px;">
               <img id="<?php echo $rand; ?>" name="<?php echo $rand; ?>" src="upload/keadaan/<?php echo $row_keadaan['foto']; ?>?<?php echo $rand; ?>" width="80%">   
               </td>
               <td width="*" style="padding-left:40px;">
        	     				<?php echo $row_keadaan['keterangan']; ?>
        				</td>
               </tr>  
                			
			<? }
		?>
		
		 <? }?> </table> 
<div style="height:20px"></div> <? }//End of Keadaan Fisik?>

<?
} // End of Kategori Pertanyaan?>

<? 
?>

<!--tampilan untuk form Diagnosis-->

			<table width="<?= $p_tbwidth; ?>" border="1" cellspacing="0" cellpadding="4" class="NoneGridStyle ">
				<tr>
					<td colspan="2" align="center" class="HeadColumnBG"><strong>Diagnosis</strong></td>
				</tr>
				<tr style="background:#ABC5F5">
					<td class="LeftColumnBG" width="30%" style="vertical-align:text-top">Awal</td>
					<td>
						<?php echo $row_diag['awal1']; ?><br>
						<?php echo $row_diag['awal2']; ?><br>
						<?php echo $row_diag['awal3']; ?>
					</td>
				</tr>
				
				<tr style="background:#D4E2FA">
					<td class="LeftColumnBG" width="30%" style="vertical-align:text-top">Utama </td>
					<td>
						<?php echo $row_diag['utama']; ?>
					</td>
				</tr>
				
				<tr style="background:#ABC5F5">
					<td class="LeftColumnBG" style="vertical-align:text-top">Sekunder</td>
						<td>
							<?php echo $row_diag['sekunder1']; ?><br>
							<?php echo $row_diag['sekunde2']; ?><br>
							<?php echo $row_diag['sekunde3']; ?>
						</td>
				</tr>
  
				<tr style="background:#D4E2FA">
					<td class="LeftColumnBG"  style="vertical-align:text-top">Komplikasi  </td>
						<td>
							<?php echo $row_diag['komplikasi1']; ?><br>
							<?php echo $row_diag['komplikasi2']; ?><br>
							<?php echo $row_diag['komplikasi3']; ?>
						</td>
				</tr>
			</table>
			<div style="height:20px"></div>

<!--tampilan untuk form terapi-->

			<table width="<?= $p_tbwidth; ?>" border="1" cellspacing="0" cellpadding="4" class="NoneGridStyle ">
				<tr>
					<td colspan="2" align="center" class="HeadColumnBG"><strong>Terapi</strong></td>
				</tr>
				
				<tr style="background:#ABC5F5">
					<td class="LeftColumnBG" width="30%" style="vertical-align:text-top">Tipe Terapi</td>
					<td>
						<?php if($row_terapi['tipe_terapi'] == 'O'){ echo 'Operatif'; }elseif($row_terapi['tipe_terapi'] == 'K'){echo "Konservatif";} ?>     
					</td>
				</tr>
				
				<tr style="background:#D4E2FA"> 
					<td class="LeftColumnBG" width="30%" style="vertical-align:text-top">Rencana Tindakan </td>
					<td>
						<?php echo $row_terapi['rencana_tindakan']; ?>
					</td>
				</tr>
	  
				<tr style="background:#ABC5F5">
					<td class="LeftColumnBG" style="vertical-align:text-top">Antibiotik</td>
					<td>
						<?php echo $row_terapi['antibiotik']; ?>
					</td>
				</tr>
	 
				<tr style="background:#D4E2FA">
					<td class="LeftColumnBG"  style="vertical-align:text-top">Analgesik  </td>
					<td>
						<?php echo $row_terapi['analgesik']; ?>
					</td>
				</tr>
	   
				<tr style="background:#ABC5F5"> 
					<td class="LeftColumnBG"  style="vertical-align:text-top">Lain-Lain  </td>
					<td>
						<?php echo $row_terapi['lain_lain']; ?>
					</td>
				</tr>
			</table> 
			<div style="height:20px"></div>

			
<!--tampilan untuk form tindakan-->

<table width="<?= $p_tbwidth; ?>" border="0" cellspacing="0" cellpadding="4" class="NoneGridStyle ">
  <tr>
    <td colspan="5" align="center" class="HeadColumnBG"><strong>Tindakan</strong></td>
  </tr>
    
        <tr class="HeadColumnBG">
            <th>No.</th>
            <th>E/O</th>
            <th>Tindakan</th>
            <th>Tanggal</th>
            <th>Operator</th>
       
        </tr>
    
        <?
        $i = 0;
        while($row_tindakan = mysql_fetch_array($do_tindakan)){ $i++;
	if ($i % 2 == 0) {
		$warna = '#D4E2FA';
	} else {
		$warna = '#ABC5F5';
	}
        ?>
        <?php echo "<tr style=\"background:$warna\" height=\"20\">"; ?>
            <td align="center"><?php echo $i; ?></td>
            <td align="center"><?php if($row_tindakan['status_tindakan'] == 'e'){echo 'Endo';}elseif($row_tindakan['status_tindakan']=='o'){echo 'Open';}?></td>
            <td align="center"><?php echo $row_tindakan['nama_tindakan']; ?></td>
            <td align="center"><?php echo formatDate($row_tindakan['tgl_tindakan']); ?></td>
            <td align="center">
                <?php 
                if($a_operator[$row_tindakan['id_tindakan']] != ''){
                    foreach ($a_operator[$row_tindakan['id_tindakan']] as $key) {
                        echo '- '.$key.'<br>';
                    }
                }
                ?>
            </td>
        </tr>
        <? }if($i == 0){ ?>
            <?php echo "<tr style=\"background:$warna\" height=\"20\">"; ?>
                <td colspan="6" align="center"> Data Tidak Ada. </td>
            </tr>
        <? } ?>
    
</table>
<div style="height:20px"></div> 

<!-- tampilan untuk form diskusi-->
<table width="<?= $p_tbwidth; ?>" border="0" cellspacing="0" cellpadding="4" class="NoneGridStyle ">
  <tr>
    <td colspan="5" align="center" class="HeadColumnBG"><strong>Diskusi</strong></td>
  </tr>
	<tr class="HeadColumnBG">
        <th>No.</th>
        <th>Tanggal Diskusi</th>
        <th>Isi Diskusi</th>
    </tr>
	
	<?
		//mengambil nilai pada database
		$i = 0;
        while($row_diskusi = mysql_fetch_array($do_diskusi))
		{ 
			$i++;
			if ($i % 2 == 0) {
				$warna = '#D4E2FA';
			} else {
				$warna = '#ABC5F5';
			}	
    ?>
        <?php echo "<tr style=\"background:$warna\" height=\"20\">"; ?>
             <td align="center"><?php echo $i; ?></td>
             <td align="center"><?php echo formatDate($row_diskusi['tgl_diskusi']); ?></td>
			 <td align="center"><?php echo $row_diskusi['diskusi']; ?></td>
           
        </tr>
        <? }if($i == 0){ ?>
           <?php echo "<tr style=\"background:$warna\" height=\"20\">"; ?>
                <td colspan="6" align="center"> Data Tidak Ada. </td>
            </tr>
        <? } ?>
    
</table> 
<div style="height:20px"></div>

<!-- end tampilan diskusi-->

<!-- awal tampilan informasi tambahan --> 
<table width="<?= $p_tbwidth; ?>" border="1" cellspacing="0" cellpadding="4" class="NoneGridStyle ">
  <tr>
    <td colspan="5" align="center" class="HeadColumnBG"><strong>Informasi Tambahan</strong></td>
  </tr>
  
  <tr style="background:#ABC5F5">
      <td class="LeftColumnBG"  width="30%" style="vertical-align:text-top">KRS. Tanggal</td>
      <td>
         <?php echo $row_infotambahan['tgl_krs']; ?>
      </td>
  </tr>
  <tr style="background:#D4E2FA">
      <td class="LeftColumnBG"   width="30%" style="vertical-align:text-top">Keadaan Pulang</td>
      <td>
         <?php echo $row_infotambahan['keadaan_plg']; ?>
      </td>
  </tr>
  <tr style="background:#ABC5F5">
      <td class="LeftColumnBG"  width="30%" style="vertical-align:text-top">Keterangan</td>
      <td>
         <?php echo $row_infotambahan['keterangan']; ?>
      </td>
  </tr>
 
 </table>
<div style="height:20px"></div> 

<!-- end tampilan informasi tambahan -->

<!-- awal tampilan validasi --> 
<table width="<?= $p_tbwidth; ?>" border="1" cellspacing="0" cellpadding="4" class="NoneGridStyle ">
  <tr>
    <td colspan="5" align="center" class="HeadColumnBG"><strong>Validasi</strong></td>
  </tr>

   <tr style="background:#ABC5F5">
      <td class="LeftColumnBG"   width="30%" style="vertical-align:text-top">PPDS</td>
      <td><?php $a=$row_data['nama_ppd'];echo $a;//echo $row_data['nama_ppd']; ?></td>
  </tr>
  <tr style="background:#D4E2FA">
      <td class="LeftColumnBG"  width="30%" style="vertical-align:text-top">Senior Supervisor</td>
      <td><?php $x=$row_data['nama_supervisor'];echo $x;//echo $row_data['nama_supervisor']; ?></td>
  </tr>
</table> 
<div style="height:20px"></div>
<!-- end tampilan validasi-->


</td>
</tr>
</table>
<div style="height:20px">
<script>
function doit(){
if (!window.print){
alert("You need NS4.x to use this print button!")
return
}
window.print()
}
</script>
<a href="javascript:doit();window.location.reload()"><h2>Cetak</h2></a>
</div>
</div>
</body>
</html>