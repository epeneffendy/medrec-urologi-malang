<?php 
  session_start();
  //session_unset();
  //session_destroy();
  ini_set('show_error',true);
  
  //define('MEMCACHED_HOST','http://medicalrecord.urologimalang.com');
  //define('MEMCACHED_PORT','11211');
  
  include('includes/configs.php');
  include('includes/db_class.php');
  include('includes/functions.php');
  include('includes/route_functions.php');
  include('includes/ui_functions.php');
  include('dompdf/dompdf_config.inc.php');
  //$memcache = new Memcache;
  //$memcache->connect('localhost',11211) or die("Could not Connect");
  date_default_timezone_set('Asia/Jakarta');
  DEFINE("const_page_index", basename($_SERVER['PHP_SELF']));

  $db = new mysqlDB(db_host, db_un, db_pwd, db_name);
//  $db = new mysqlDB("127.0.0.1", "root", "root", "urologi_malang");

  $key = $_GET['key'];
  $sub_key = $_GET['sub_key'];
  $action = $_GET['act'];

  $p_tbwidth  = 800;

  
  //define all the sections here, to be use later for showing or hiding the section
  //by default, all sections are hidden unless there is a value in the subsection.
  $KP001 = false;
  $KP002 = false;
  $KP003 = false;
  $KP004 = false;
  $KP005 = false;
  $KP011 = false;

  $KP009002 = false;
  
  $KP005001 = false;
  $KP005002 = false;
  $KP005004 = false;
  $KP005008 = false;
  $KP005010 = false;
  $KP005014 = false;
  $KP005018 = false;
  $KP005021 = false;
  $KP005024 = false;
  $KP005031 = false;
  $KP005035 = false;
  $KP005036 = false;
  $KP005051 = false;
  $KP005066 = false;
  $KP005068 = false;
  $KP005077 = false;
  $KP005078 = false;
  $KP010001 = false;
  $KP010006 = false;
?>

<html>
<head>
	<title><?php echo $p_window ?></title>
	<meta http-equiv="content-type" content="text/html;charset=iso-8859-1">
	<link href="assets/css/pager.css" type="text/css" rel="stylesheet">
	<style>
		td { font-family:Verdana, Arial, Helvetica, sans-serif; font-size: 11px;}
	</style>
	<link href="assets/css/pager.css" type="text/css" rel="stylesheet">
    <script type="application/javascript">
        function hideRow(id) {
          var row = document.getElementById(id);
          row.style.display = 'none';
        }
    </script>
</head>
<?php
    if($key != ''){
        $sql = $db->exec_sql("select * from pasien p, rm_rekapmedis r where p.id_pasien = r.id_pasien and  p.id_pasien = '$key' and r.id_rekapmedis = '$sub_key'");
        $row = mysql_fetch_array($sql) or die(mysql_error());
      }else{
          // Mendapatkan Kode Generate Otomatis
        $max_kode = mysql_fetch_array($db->exec_sql("select max(kode_pasien) as kode from pasien"));
        $get_kode = substr($max_kode['kode'], 1,6)+1;

        $row['kode_pasien'] = "P".str_pad($get_kode, 6,0, STR_PAD_LEFT);
    }
   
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
<body leftmargin="0" rightmargin="0" topmargin="0" bottommargin="0">
	<div align="center">
		<table align="center">
			<tr>
			<td align="center">
				<table>
					<tr>
					<td align="center"><font size="4">Detail Laporan Rekam Medis Pasien - <?php echo $row['nama'] ?></font></td>
					</tr>


                    <tr>
                    <td>
                        <table width="<?php echo $p_tbwidth; ?>" cellpadding="3" border="1" style="border-collapse:collapse;" align="center">
                            <tr>
                            <td colspan="2" class="HeadColumnBG">Detail Informasi Pasien</td>
                            </tr>

                            <tr style="background:#ABC5F5" height="25">
                            <td width="200" class="LeftColumnBG">Kode Pasien</td>
                            <td><?php echo $row['kode_pasien'] ?></td>
                            </tr>

                            <tr style="background:#D4E2FA" height="25">
                            <td  class="LeftColumnBG">No. Rekam Medis</td>
                            <td><?php echo $row['no_register']?></td>
                            </tr>

                            <tr style="background:#ABC5F5" height="25">
                            <td  class="LeftColumnBG">Nama</td>
                            <td><?php echo $row['nama'] ?></td>
                            </tr>

                            <tr style="background:#D4E2FA" height="25">
                            <td  class="LeftColumnBG">Alamat</td>
                            <td><?php echo $row['alamat'] ?></td>
                            </tr>

                            <tr style="background:#ABC5F5" height="25">
                            <td  class="LeftColumnBG">Propinsi</td>
                            <td><?php echo $prop['nama_propinsi'] ?></td>
                            </tr>

                            <tr style="background:#D4E2FA" height="25">
                            <td  class="LeftColumnBG">Kota/Kabupaten</td>
                            <td><?php echo $kab['nama_kabupaten'] ?></td>
                            </tr>

                            <?if($row['notelp'] != NULL){?>
                            <tr style="background:#ABC5F5" height="25">
                            <td  class="LeftColumnBG">No. Telp</td>
                            <td><?php echo $row['notelp'] ?></td>
                            </tr><?}?>
							
				<?if($row['nohp'] != NULL){?>
                            <tr style="background:#D4E2FA" height="25">
                            <td  class="LeftColumnBG">No. Hp</td>
                            <td><?php echo $row['nohp'] ?></td>
                            </tr><?}?>
							
				<?if($row['tmplahir'] != NULL){?>
                            <tr style="background:#ABC5F5" height="25">
                            <td  class="LeftColumnBG" >Tempat Lahir</td>
                            <td><?php echo $row['tmplahir'] ?></td>
                            </tr><?}?>

                            <?if($row['tgllahir'] != "0000-00-00"){?>
				<tr style="background:#D4E2FA" height="25">
                            <td  class="LeftColumnBG">Tanggal Lahir</td>
                            <td><?php echo formatDate($row['tgllahir']) ?></td>
                            </tr>

                            
				<tr style="background:#ABC5F5" height="25">
                            <td  class="LeftColumnBG" >Umur</td>
                            <td><?php echo $row['umur'] ?></td>
                            </tr><?}?>

                            <?if($row['jk'] != NULL){?>
							<tr style="background:#D4E2FA" height="25">
                            <td  class="LeftColumnBG">Jenis Kelamin</td>
                            <td><?php if($row['jk'] == 'l'){
                                    echo "Laki-Laki";
                                    }elseif($row['jk'] == 'p'){
                                    echo 'Perempuan';
                                    } ?></td>
                            </tr><?}?>

                            <?if($row['nama_pendidikan'] != NULL){?>
							<tr style="background:#ABC5F5" height="25">
                            <td  class="LeftColumnBG">Pendidikan</td>
                            <td><?php echo $pend['nama_pendidikan'] ?></td>
                            </tr><?}?>

                            <?if($row['pekerjaan'] != NULL){?>
							<tr style="background:#D4E2FA" height="25">
                            <td  class="LeftColumnBG">Pekerjaan</td>
                            <td><?php echo $row['pekerjaan'] ?></td>
                            </tr><?}?>				

                            <tr style="background:#ABC5F5" height="25">
                            <td  class="LeftColumnBG">Tgl. Masuk RS</td>
                            <td><?php echo $row['tgl_masukrs'] ?></td>
                            </tr>

                            <tr style="background:#D4E2FA" height="25">
                            <td  class="LeftColumnBG">Ruangan/Kelas</td>
                            <td><?php echo $row['ruangan'] ?></td>
                            </tr>                            
                            <tr style="background:#D4E2FA" height="25">
                            <td  class="LeftColumnBG"><b>Tanggal KRS</b></td>
                            <td><?php echo $row['tgl_krs'] ?></td>
                            </tr>

                        </table>
                        <div style="height:20px"></div>
                        <br>
                        
		<?php 
		//$x = 0;
        $sql_grupform = $db->exec_sql("select * from rm_kategoripertanyaan where (1=1) order by urutan");
		while($form_grup = mysql_fetch_array($sql_grupform))
		{ 
			//$x++;
			if($form_grup['kode_kategoripertanyaan'] != 'KP007' && $form_grup['kode_kategoripertanyaan'] != 'KP006' && $form_grup['kode_kategoripertanyaan'] != 'KP011')
			{
		?>
				<table id="<?php echo $form_grup['kode_kategoripertanyaan'] ?>" width="<?php echo $p_tbwidth; ?>" border="1" cellspacing="0" cellpadding="4" class="NoneGridStyle ">
					<tr>
					   <td colspan="2" align="center" class="HeadColumnBG"><strong><?php echo $form_grup['nama_kategori']?></strong></td>
					</tr>

			<?php
                $sql_apertanyaan =  $db->exec_sql("select kode_pertanyaan, p.kode_kategoripertanyaan, p.kode_tj, pertanyaan, pj.id_pj, textboxwidth, textareacol, textarearow, tj.id_tj, level, text_add 
                                                    FROM rm_pertanyaan p
                                                    JOIN rm_kategoripertanyaan kp ON kp.kode_kategoripertanyaan = p.kode_kategoripertanyaan
                                                    LEFT JOIN rm_tipejawaban tj ON tj.id_tj = p.kode_tj 
                                                    LEFT JOIN rm_pilihanjawaban pj ON pj.id_pj = tj.id_pj 
                                                    WHERE p.kode_kategoripertanyaan = '$form_grup[kode_kategoripertanyaan]'
                                                    order by kode_pertanyaan, kode_kategoripertanyaan");
                
  					$counter = 1;
                
                
				//foreach($a_pertanyaan[$form_grup['kode_kategoripertanyaan']] as $q)
                while($form_apertanyaan = mysql_fetch_array($sql_apertanyaan))
				{ 

					//$sql_cek2= "select * from rm_resultrekapmedis where id_rekapmedis ='".$sub_key."' and kode_pertanyaan = '".$form_apertanyaan['kode_pertanyaan']."'";
					//$c = mysql_fetch_array($db->exec_sql($sql_cek2));
					//if($c['id_ij'] != '' || $c['valtext'] !='')
					//{
						$padd = ($form_apertanyaan['level']*15)+4;
						//$padd = 15;
        				if ($form_apertanyaan['level'] == 1) $bold = 'bold';  else $bold = '';
					if ($counter % 2 == 0){
						$warna = '#D4E2FA';
					} else {
						$warna = '#ABC5F5';
					}
						echo "<tr id=\"".$form_apertanyaan['kode_pertanyaan']."\" style=\"background:$warna\" height=\"25\">";
			?>
						<td class="LeftColumnBG" width="30%" style="vertical-align:text-top;padding-left:<?php echo $padd; ?>px;font-weight:<?php echo $bold; ?>"><?php echo $form_apertanyaan['pertanyaan']; ?></td>
						<td style="padding-left:<?php echo $padd; ?>px;">
		
			<?php
					// value dari setiap pertanyaan
						$a_itemq = array();
                        $sql_res = $db->exec_sql("select kode_pertanyaan, id_rekapmedis, ij.id_ij, ij.valstring, valtext, text_after  FROM rm_resultrekapmedis r 
                                                    LEFT JOIN rm_itemjawaban ij ON r.id_ij = ij.id_ij
                                                    WHERE kode_pertanyaan = '".$form_apertanyaan['kode_pertanyaan']."' AND
                                                    id_rekapmedis = '".$sub_key."'");
                        $a_result = mysql_fetch_array($sql_res);
                    
                    
                        //echo $form_apertanyaan['kode_pertanyaan'];
                    
                        $a_itemanswer = array();


                        $sql_item = "select a.id_ij,a.valstring, sub, text_after from rm_itemjawaban a where a.id_tj = '".$form_apertanyaan['id_tj']."'";
                        $rs_item = $db->exec_sql($sql_item);
                        while($row_item = mysql_fetch_array($rs_item)){
                            $a_itemanswer[$row_item['id_ij']][$form_apertanyaan['kode_pertanyaan']] = $row_item['valstring']."__".$row_item['sub']."__".$row_item['text_after'];
                        }
						
						foreach($a_itemanswer as $key_item => $val) 
						{
							//echo $val[$form_apertanyaan['kode_pertanyaan']];
							if($val[$form_apertanyaan['kode_pertanyaan']]) 
							{
								$a_itemq[$key_item] = $val[$form_apertanyaan['kode_pertanyaan']]; // ubah array dr 2 D menjadi array 1 D
								//$kodepilihan = $z['kodepilihan'];
							}
						}
						//end foreach($a_item as $key_item => $val) {
						//print_r($a_result[$form_apertanyaan['kode_pertanyaan']]['id_ij']);
						// echo $a_ress[$form_apertanyaan['kode_pertanyaan']]['id'];
                               
                    
                        
                        if ((empty($a_result['valtext'])) and (empty($a_result['valstring'])) and (empty($a_result['text_after'])) and (empty($a_result['id_ij']))
                        ) {
                            if ($form_apertanyaan['kode_pertanyaan'] != 'KP009002' and $form_apertanyaan['kode_pertanyaan'] != 'KP005001' and
                                $form_apertanyaan['kode_pertanyaan'] != 'KP005002' and $form_apertanyaan['kode_pertanyaan'] != 'KP005008' and
                                //$form_apertanyaan['kode_pertanyaan'] != 'KP005003' and $form_apertanyaan['kode_pertanyaan'] != 'KP005009' and
                                $form_apertanyaan['kode_pertanyaan'] != 'KP005004' and $form_apertanyaan['kode_pertanyaan'] != 'KP005010' and
                                $form_apertanyaan['kode_pertanyaan'] != 'KP005014' and $form_apertanyaan['kode_pertanyaan'] != 'KP005018' and
                                $form_apertanyaan['kode_pertanyaan'] != 'KP005021' and $form_apertanyaan['kode_pertanyaan'] != 'KP005024' and
                                $form_apertanyaan['kode_pertanyaan'] != 'KP005031' and $form_apertanyaan['kode_pertanyaan'] != 'KP005035' and
                                $form_apertanyaan['kode_pertanyaan'] != 'KP005036' and $form_apertanyaan['kode_pertanyaan'] != 'KP005051' and
                                $form_apertanyaan['kode_pertanyaan'] != 'KP005066' and $form_apertanyaan['kode_pertanyaan'] != 'KP005068' and
                                $form_apertanyaan['kode_pertanyaan'] != 'KP005077' and $form_apertanyaan['kode_pertanyaan'] != 'KP005078') {
                            ?>
                            <script type="application/javascript">
                                hideRow('<?php echo $form_apertanyaan['kode_pertanyaan'];  ?>');
                            </script>
                            <?php
                            }
                        }
                        else {
                            //For section KP001 Keluhan Utama
                            if ($form_apertanyaan['kode_pertanyaan'] == 'KP001001' || $form_apertanyaan['kode_pertanyaan'] == 'KP001002' ||
                                $form_apertanyaan['kode_pertanyaan'] == 'KP001003' || $form_apertanyaan['kode_pertanyaan'] == 'KP001004' ||
                                $form_apertanyaan['kode_pertanyaan'] == 'KP001005' || $form_apertanyaan['kode_pertanyaan'] == 'KP001006' ||
                                $form_apertanyaan['kode_pertanyaan'] == 'KP001007' || $form_apertanyaan['kode_pertanyaan'] == 'KP001008' ||
                                $form_apertanyaan['kode_pertanyaan'] == 'KP001009' || $form_apertanyaan['kode_pertanyaan'] == 'KP001010' || 
                                $form_apertanyaan['kode_pertanyaan'] == 'KP001011' || $form_apertanyaan['kode_pertanyaan'] == 'KP001012' ||
                                $form_apertanyaan['kode_pertanyaan'] == 'KP001013' || $form_apertanyaan['kode_pertanyaan'] == 'KP001014' ||
                                $form_apertanyaan['kode_pertanyaan'] == 'KP001015' || $form_apertanyaan['kode_pertanyaan'] == 'KP001016') {
                                
                                $KP001 = true;   
                            }
                            
                            //For section KP002 Penyakit Penyerta
                            if ($form_apertanyaan['kode_pertanyaan'] == 'KP002001' || $form_apertanyaan['kode_pertanyaan'] == 'KP002002' ||
                                $form_apertanyaan['kode_pertanyaan'] == 'KP002003' || $form_apertanyaan['kode_pertanyaan'] == 'KP002004' ||
                                $form_apertanyaan['kode_pertanyaan'] == 'KP002005' || $form_apertanyaan['kode_pertanyaan'] == 'KP002006' ||
                                $form_apertanyaan['kode_pertanyaan'] == 'KP002007' || $form_apertanyaan['kode_pertanyaan'] == 'KP002008' ||
                                $form_apertanyaan['kode_pertanyaan'] == 'KP002009') {
                                
                                $KP002 = true;   
                            }
                            
                            //For section KP003 Kebiasaan
                            if ($form_apertanyaan['kode_pertanyaan'] == 'KP003001' || $form_apertanyaan['kode_pertanyaan'] == 'KP003002' ||
                                $form_apertanyaan['kode_pertanyaan'] == 'KP003003' || $form_apertanyaan['kode_pertanyaan'] == 'KP003004' ||
                                $form_apertanyaan['kode_pertanyaan'] == 'KP003005' || $form_apertanyaan['kode_pertanyaan'] == 'KP003006' ) {
                                
                                $KP003 = true;   
                            }
                            
                            //For section KP004 Pemeriksaan Fisik
                            if ($form_apertanyaan['kode_pertanyaan'] == 'KP004001' || $form_apertanyaan['kode_pertanyaan'] == 'KP004002' ||
                                $form_apertanyaan['kode_pertanyaan'] == 'KP004003' || $form_apertanyaan['kode_pertanyaan'] == 'KP004004' ||
                                $form_apertanyaan['kode_pertanyaan'] == 'KP004005' || $form_apertanyaan['kode_pertanyaan'] == 'KP004006' ||
                                $form_apertanyaan['kode_pertanyaan'] == 'KP004007' || $form_apertanyaan['kode_pertanyaan'] == 'KP004008' ||
                                $form_apertanyaan['kode_pertanyaan'] == 'KP004009' || $form_apertanyaan['kode_pertanyaan'] == 'KP004010' || 
                                $form_apertanyaan['kode_pertanyaan'] == 'KP004011' || $form_apertanyaan['kode_pertanyaan'] == 'KP004012' ||
                                $form_apertanyaan['kode_pertanyaan'] == 'KP004013' || $form_apertanyaan['kode_pertanyaan'] == 'KP004014' ) {
                                
                                $KP004 = true;   
                            }
                            
                            if ($form_apertanyaan['kode_pertanyaan'] == 'KP009003' || $form_apertanyaan['kode_pertanyaan'] == 'KP009004') {
                                $KP009002 = true;
                            }
                            
                            //For section KP005 Status Urologi
                            if ($form_apertanyaan['kode_pertanyaan'] == 'KP005005' || $form_apertanyaan['kode_pertanyaan'] == 'KP005006' || 
                                $form_apertanyaan['kode_pertanyaan'] == 'KP005007') {
                                
                                $KP005004 = true;   
                            }
													
							
							
							
							
							
							
							
							
							
							
							
							
							
							
							
							
							
							
							
							
							
							
							
							
							
							
							
							
                            
                            if ($form_apertanyaan['kode_pertanyaan'] == 'KP005011' || $form_apertanyaan['kode_pertanyaan'] == 'KP005012' || 
                                $form_apertanyaan['kode_pertanyaan'] == 'KP005013') {
                                
                                $KP005010 = true;   
                            }
                            
                            if ($form_apertanyaan['kode_pertanyaan'] == 'KP005009' || $KP005010) {
                                
                                $KP005008 = true;   
                            }
                            
                            if ($form_apertanyaan['kode_pertanyaan'] == 'KP005003' || $KP005004) {
                                
                                $KP005002 = true;   
                            }
                            
                            if ($KP005002 || $KP005004 || $KP005008 || $KP005010) {
                                $KP005001 = true;
                            }
                            
                            if ($form_apertanyaan['kode_pertanyaan'] == 'KP005015' || $form_apertanyaan['kode_pertanyaan'] == 'KP005016' || 
                                $form_apertanyaan['kode_pertanyaan'] == 'KP005017') {
                                
                                $KP005014 = true;   
                            }
                            
                            if ($form_apertanyaan['kode_pertanyaan'] == 'KP005022' || $form_apertanyaan['kode_pertanyaan'] == 'KP005023') {
                                
                                $KP005021 = true;   
                            }
                            
                            if ($form_apertanyaan['kode_pertanyaan'] == 'KP005025' || $form_apertanyaan['kode_pertanyaan'] == 'KP005026' || 
                                $form_apertanyaan['kode_pertanyaan'] == 'KP005027' || $form_apertanyaan['kode_pertanyaan'] == 'KP005028') {
                                
                                $KP005024 = true;   
                            }
                            
                            if ($form_apertanyaan['kode_pertanyaan'] == 'KP005019' || $form_apertanyaan['kode_pertanyaan'] == 'KP005020' || 
                                $KP005021 || $KP005024) {
                                
                                $KP005018 = true;   
                            }
                            
                            if ($form_apertanyaan['kode_pertanyaan'] == 'KP005032' || $form_apertanyaan['kode_pertanyaan'] == 'KP005033' || 
                                $form_apertanyaan['kode_pertanyaan'] == 'KP005034') {
                                
                                $KP005031 = true;   
                            }
                            
                            if ($form_apertanyaan['kode_pertanyaan'] == 'KP005037' || $form_apertanyaan['kode_pertanyaan'] == 'KP005038' ||
                                $form_apertanyaan['kode_pertanyaan'] == 'KP005039' || $form_apertanyaan['kode_pertanyaan'] == 'KP005040' ||
                                $form_apertanyaan['kode_pertanyaan'] == 'KP005041' || $form_apertanyaan['kode_pertanyaan'] == 'KP005042' ||
                                $form_apertanyaan['kode_pertanyaan'] == 'KP005043' || $form_apertanyaan['kode_pertanyaan'] == 'KP005044' ||
                                $form_apertanyaan['kode_pertanyaan'] == 'KP005045' || $form_apertanyaan['kode_pertanyaan'] == 'KP005046' || 
                                $form_apertanyaan['kode_pertanyaan'] == 'KP005047' || $form_apertanyaan['kode_pertanyaan'] == 'KP005048' ||
                                $form_apertanyaan['kode_pertanyaan'] == 'KP005049' || $form_apertanyaan['kode_pertanyaan'] == 'KP005050' ) {
                                
                                $KP005036 = true;   
                            }
                            
                            if ($form_apertanyaan['kode_pertanyaan'] == 'KP005052' || $form_apertanyaan['kode_pertanyaan'] == 'KP005053' ||
                                $form_apertanyaan['kode_pertanyaan'] == 'KP005054' || $form_apertanyaan['kode_pertanyaan'] == 'KP005055' ||
                                $form_apertanyaan['kode_pertanyaan'] == 'KP005056' || $form_apertanyaan['kode_pertanyaan'] == 'KP005057' ||
                                $form_apertanyaan['kode_pertanyaan'] == 'KP005058' || $form_apertanyaan['kode_pertanyaan'] == 'KP005059' ||
                                $form_apertanyaan['kode_pertanyaan'] == 'KP005060' || $form_apertanyaan['kode_pertanyaan'] == 'KP005061' || 
                                $form_apertanyaan['kode_pertanyaan'] == 'KP005062' || $form_apertanyaan['kode_pertanyaan'] == 'KP005063' ||
                                $form_apertanyaan['kode_pertanyaan'] == 'KP005064' || $form_apertanyaan['kode_pertanyaan'] == 'KP005065' ) {
                                
                                $KP005051 = true;   
                            }
                            
                            if ($KP005036 || $KP005051 ) {
                                
                                $KP005035 = true;   
                            }
                            
                            if ($form_apertanyaan['kode_pertanyaan'] == 'KP005069' || $form_apertanyaan['kode_pertanyaan'] == 'KP005070' ||
                                $form_apertanyaan['kode_pertanyaan'] == 'KP005071' || $form_apertanyaan['kode_pertanyaan'] == 'KP005072' ||
                                $form_apertanyaan['kode_pertanyaan'] == 'KP005073' || $form_apertanyaan['kode_pertanyaan'] == 'KP005074' ) {
                                
                                $KP005068 = true;   
                            }
                            
                            if ($form_apertanyaan['kode_pertanyaan'] == 'KP005067' || $form_apertanyaan['kode_pertanyaan'] == 'KP005075' ||
                                $form_apertanyaan['kode_pertanyaan'] == 'KP005076' || $KP005068) {
                                
                                $KP005066 = true;   
                            }
                            
                            if ($form_apertanyaan['kode_pertanyaan'] == 'KP005079' || $form_apertanyaan['kode_pertanyaan'] == 'KP005080' ||
                                $form_apertanyaan['kode_pertanyaan'] == 'KP005081' || $form_apertanyaan['kode_pertanyaan'] == 'KP005082' ||
                                $form_apertanyaan['kode_pertanyaan'] == 'KP005083' ) {
                                
                                $KP005078 = true;   
                            }
                            
                            if ($KP005078) {
                                $KP005077 = true;   
                            }
                            
                            if ($KP005001 || $KP005018 || $KP005035 || $KP005066 || $KP005031 || $form_apertanyaan['kode_pertanyaan'] == 'KP005029' ||
                                $form_apertanyaan['kode_pertanyaan'] == 'KP005030' ) {
                                $KP005 = true;
                            }
                            
                            if ($form_apertanyaan['kode_pertanyaan'] == 'KP010007' || $form_apertanyaan['kode_pertanyaan'] == 'KP010008' ||
                                $form_apertanyaan['kode_pertanyaan'] == 'KP010009' ) {
                                
                                $KP010006 = true;
                            }
                            
                            if ($form_apertanyaan['kode_pertanyaan'] == 'KP010002' || $form_apertanyaan['kode_pertanyaan'] == 'KP010003' ||
                                $form_apertanyaan['kode_pertanyaan'] == 'KP010004' || $form_apertanyaan['kode_pertanyaan'] == 'KP010005' ||
                                $form_apertanyaan['kode_pertanyaan'] == 'KP010010' || $form_apertanyaan['kode_pertanyaan'] == 'KP010011' ||
                                $form_apertanyaan['kode_pertanyaan'] == 'KP010012' || $KP010006 ) {
                                
                                $KP010001 = true;   
                            }
                            
                            
                        }

                    
                    
						if($form_apertanyaan['id_pj'] == 2)
						{ //TextBox  
							//echo $a_txtans[$form_apertanyaan['kode_pertanyaan']]['txt'];
                            echo $a_result['valtext'];
						}else if($form_apertanyaan['id_pj'] == 3)
						{ //TextArea
							//echo $a_txtans[$form_apertanyaan['kode_pertanyaan']]['txt'];
                            echo $a_result['valtext'];
						}else if($form_apertanyaan['id_pj'] == 4)
						{ // Radio Button
							//echo $a_radioans[$form_apertanyaan['kode_pertanyaan']]['id_rTXT'];
                            echo $a_result['valstring']."  <em>".$a_result['text_after']."</em>"; 
						}else if($form_apertanyaan['id_pj'] == 5)
						{ // Dropdown / Select
							//echo $a_selectans[$form_apertanyaan['kode_pertanyaan']]['valstring']; 
                            echo $a_result['valstring'];
						}else if($form_apertanyaan['id_pj'] == 6)
						{ // CheckBox
                            $chkbx = array();
							while ($myres = mysql_fetch_array( $sql_res)){
                            $chkbx[] = $myres['valstring']."  ".$myres['valtext']." <em>".$myres['text_after']."</em>";
							} 
							foreach($chkbx as $o)
							{    
								echo $o."; ";
							}
							 //print_r($chkbx); 
						}
							//print_r($a_itemq);
							// echo $a_radioans[$form_apertanyaan['kode_pertanyaan']]['id_r'];

			?>
					&nbsp;&nbsp;<em> <?php echo $form_apertanyaan['text_add']; ?> <em>
					
						</td>
						</tr>
						<?php $counter++; ?>
						
						<input type="hidden" name="kodepertanyaan[]" id="kodepertanyaan" value="<?php echo $form_apertanyaan['kode_pertanyaan']; ?>">
				<?php }//while
                
                if (!$KP001) {
                ?>
                            <script type="application/javascript">
                                hideRow('KP001');
                            </script>
                <?php
                
                }
                
                if (!$KP002) {
                ?>
                            <script type="application/javascript">
                                hideRow('KP002');
                            </script>
                <?php
                
                }
                
                if (!$KP003) {
                ?>
                            <script type="application/javascript">
                                hideRow('KP003');
                            </script>
                <?php
                
                }
                
                if (!$KP004) {
                ?>
                            <script type="application/javascript">
                                hideRow('KP004');
                            </script>
                <?php
                
                }
                                
                if (!$KP009002) {
                ?>
                            <script type="application/javascript">
                                hideRow('KP009002');
                                hideRow('KP009003');
                                hideRow('KP009004');
                            </script>
                <?php
                
                }
                
                if (!$KP005002) {
                ?>
                            <script type="application/javascript">
                                hideRow('KP005002');
                            </script>
                <?php
                
                }
                
                if (!$KP005004) {
                ?>
                            <script type="application/javascript">
                                hideRow('KP005004');
                            </script>
                <?php
                
                }
                
                if (!$KP005008) {
                ?>
                            <script type="application/javascript">
                                hideRow('KP005008');
                            </script>
                <?php
                
                }
                

                if (!$KP005010) {
                ?>
                            <script type="application/javascript">
                                hideRow('KP005010');
                            </script>
                <?php
                
                }
                                
                if (!$KP005001) {
                ?>
                            <script type="application/javascript">
                                hideRow('KP005001');
                            </script>
                <?php
                
                }
                
                if (!$KP005014) {
                ?>
                            <script type="application/javascript">
                                hideRow('KP005014');
                            </script>
                <?php
                
                }
                
                if (!$KP005024) {
                ?>
                            <script type="application/javascript">
                                hideRow('KP005024');
                            </script>
                <?php
                
                }
                
                if (!$KP005021) {
                ?>
                            <script type="application/javascript">
                                hideRow('KP005021');
                            </script>
                <?php
                
                }
                
                if (!$KP005018) {
                ?>
                            <script type="application/javascript">
                                hideRow('KP005018');
                            </script>
                <?php
                
                }
                
                if (!$KP005031) {
                ?>
                            <script type="application/javascript">
                                hideRow('KP005031');
                            </script>
                <?php
                
                }
                
                if (!$KP005035) {
                ?>
                            <script type="application/javascript">
                                hideRow('KP005035');
                            </script>
                <?php
                
                }
                
                if (!$KP005036) {
                ?>
                            <script type="application/javascript">
                                hideRow('KP005036');
                            </script>
                <?php
                
                }
                
                if (!$KP005051) {
                ?>
                            <script type="application/javascript">
                                hideRow('KP005051');
                            </script>
                <?php
                
                }
                
                if (!$KP005068) {
                ?>
                            <script type="application/javascript">
                                hideRow('KP005068');
                            </script>
                <?php
                
                }
                
                if (!$KP005066) {
                ?>
                            <script type="application/javascript">
                                hideRow('KP005066');
                            </script>
                <?php
                
                }
                
                if (!$KP005078) {
                ?>
                            <script type="application/javascript">
                                hideRow('KP005078');
                            </script>
                <?php
                
                }
                
                if (!$KP005077) {
                ?>
                            <script type="application/javascript">
                                hideRow('KP005077');
                            </script>
                <?php
                
                }
                
                if (!$KP005) {
                ?>
                            <script type="application/javascript">
                                hideRow('KP005');
                            </script>
                <?php
                
                }
                
                if (!$KP010006) {
                ?>
                            <script type="application/javascript">
                                hideRow('KP010006');
                            </script>
                <?php
                
                }
                
                if (!$KP010001) {
                ?>
                            <script type="application/javascript">
                                hideRow('KP010');
                            </script>
                <?php
                
                }


                ?>
			
			
			</table>
			<div style="height:20px"></div>


<?php 
	// FORM KHUSUS RADIOLOGI 
	} elseif ($form_grup['kode_kategoripertanyaan'] == 'KP007') {
?>








<!-- end tampilan informasi tambahan -->
<h3>Pemeriksaan Penunjang<br/></h3>
<?php
//get id pemeriksaan penunjang
   $get_pp = $db->exec_sql("select * from ms_pp where id_rekapmedis = '$sub_key'");   
   $countpp = 1;
   while ($fetch_pp= mysql_fetch_array($get_pp)){
	   $id_penunjang = $fetch_pp['id_pp'];
	   
	//SQL Pemeriksaan Penunjang
	$exec_pp="SELECT * FROM ms_pp
		LEFT JOIN pp_darah_lengkap ON pp_darah_lengkap.ID_PP ='$id_penunjang'
		LEFT JOIN pp_elektrolit ON pp_elektrolit.ID_PP ='$id_penunjang'
		LEFT JOIN pp_faal_ginjal ON pp_faal_ginjal.ID_PP ='$id_penunjang'
		LEFT JOIN pp_faal_hepar ON pp_faal_hepar.ID_PP ='$id_penunjang'
		LEFT JOIN pp_gas_darah ON pp_gas_darah.ID_PP ='$id_penunjang'
		LEFT JOIN pp_gula_darah ON pp_gula_darah.ID_PP ='$id_penunjang'
		LEFT JOIN pp_kultur ON pp_kultur.ID_PP ='$id_penunjang'
		LEFT JOIN pp_penanda_tumor ON pp_penanda_tumor.ID_PP ='$id_penunjang'
		LEFT JOIN pp_periksa_urine ON pp_periksa_urine.ID_PP ='$id_penunjang'
		LEFT JOIN pp_sitologi_urine ON pp_sitologi_urine.ID_PP ='$id_penunjang'
		LEFT JOIN pp_umum ON pp_umum.ID_PP ='$id_penunjang'
		WHERE ms_pp.id_pp ='$id_penunjang'";
	$sql_pp= $db->exec_sql($exec_pp);
	$row_pp= mysql_fetch_array($sql_pp); ?>    
    <table width="<?php echo $p_tbwidth; ?>" border="1" cellspacing="0" cellpadding="4" class="NoneGridStyle ">
				<tr>
					<td colspan="2" align="center" class="HeadColumnBG"><strong>Pemeriksaan Penunjang ke-<?php echo $countpp; ?></strong></td>
				</tr>              
				<tr style="background:#ABC5F5">
					<td class="LeftColumnBG" width="30%" style="vertical-align:text-top"><b>Tanggal</b></td>
					<td><? echo $row_pp['tanggal']; ?></td>
				</tr>
                <? if($row_pp['PH'] != NULL){ ?>  
				<tr style="background:#ABC5F5">
					<td class="LeftColumnBG" width="30%" style="vertical-align:text-top"><b>pH Urine</b></td>
					<td><? echo $row_pp['PH']; ?></td>
				</tr>	
                <? } if($row_pp['BJ'] != NULL){ ?>			
				<tr style="background:#ABC5F5">
					<td class="LeftColumnBG" style="vertical-align:text-top"><b>BJ Urine</b></td>
					<td><? echo $row_pp['BJ']; ?></td>
				</tr>
                <? } ?>	 
                <? if($row_pp['ERITROSIT'] != NULL || $row_pp['LEKOSIT'] != NULL || $row_pp['EPITEL'] != NULL){ ?>                			
				<tr style="background:#ABC5F5">
					<td class="LeftColumnBG"  style="vertical-align:text-top"><b>Sedimen Urine</b></td>
					<td>&nbsp;</td>
				</tr><?}?>
                <? if($row_pp['ERITROSIT'] != NULL){ ?>  
                <tr style="background:#D4E2FA">
					<td class="LeftColumnBG"  style="vertical-align:text-top">&nbsp;&nbsp;Eritrosit</td>
					<td><? echo $row_pp['ERITROSIT']; ?> /LPB</td>
				</tr>
                <? } if($row_pp['LEKOSIT'] != NULL){ ?>  
                <tr style="background:#D4E2FA">
					<td class="LeftColumnBG"  style="vertical-align:text-top">&nbsp;&nbsp;Leukosit</td>
					<td><? echo $row_pp['LEKOSIT']; ?> /LPB</td>
				</tr>
                <?} if($row_pp['EPITEL'] != NULL){ ?>  
                <tr style="background:#D4E2FA">
					<td class="LeftColumnBG"  style="vertical-align:text-top">&nbsp;&nbsp;Epitel</td>
					<td><? echo $row_pp['EPITEL']; ?> /LPB</td>
				</tr> <?}?>   
                <? if($row_pp['PH_GAS_DARAH'] != NULL || $row_pp['PA_CO2'] != NULL || $row_pp['PA_O2'] != NULL || $row_pp['BIKARBONAT'] != NULL || $row_pp['O2_SATURASI'] != NULL || $row_pp['BASE_EXCESS'] != NULL){ ?>            
                <tr style="background:#ABC5F5">
					<td class="LeftColumnBG"  style="vertical-align:text-top"><b>Analisa Gas Darah</b></td>
					<td>&nbsp;</td>
				</tr>
                <? } if($row_pp['PH_GAS_DARAH'] != NULL){ ?>
                <tr style="background:#D4E2FA">
					<td class="LeftColumnBG"  style="vertical-align:text-top">&nbsp;&nbsp;pH</td>
					<td><? echo $row_pp['PH_GAS_DARAH']; ?></td>
				</tr>
                <? } if($row_pp['PA_CO2'] != NULL){ ?>
                <tr style="background:#D4E2FA">
					<td class="LeftColumnBG"  style="vertical-align:text-top">&nbsp;&nbsp;Pa CO2</td>
					<td><? echo $row_pp['PA_CO2']; ?>  mmHg</td>
				</tr>
                <? } if($row_pp['PA_O2'] != NULL){ ?>
                <tr style="background:#D4E2FA">
					<td class="LeftColumnBG"  style="vertical-align:text-top">&nbsp;&nbsp;Pa O2</td>
					<td><? echo $row_pp['PA_O2']; ?>  mmHg</td>
				</tr>
                <? } if($row_pp['BIKARBONAT'] != NULL){ ?>
                <tr style="background:#D4E2FA">
					<td class="LeftColumnBG"  style="vertical-align:text-top">&nbsp;&nbsp;Bikarbonat</td>
					<td><? echo $row_pp['BIKARBONAT']; ?>  m mol/I</td>

				</tr>
                <? } if($row_pp['O2_SATURASI'] != NULL){ ?>
                <tr style="background:#D4E2FA">
					<td class="LeftColumnBG"  style="vertical-align:text-top">&nbsp;&nbsp;O2 Saturasi</td>
					<td><? echo $row_pp['O2_SATURASI']; ?>%</td>
				</tr>
                <? } if($row_pp['BASE_EXCESS'] != NULL){ ?>
                <tr style="background:#D4E2FA">
					<td class="LeftColumnBG"  style="vertical-align:text-top">&nbsp;&nbsp;Base Excess</td>
					<td><? echo $row_pp['BASE_EXCESS']; ?>  m mol/I</td>
				</tr><?}?>
                <? if($row_pp['PUASA'] != NULL || $row_pp['2JAM_PP'] != NULL || $row_pp['ACAK'] != NULL){ ?>  
                <tr style="background:#ABC5F5">
					<td class="LeftColumnBG"  style="vertical-align:text-top"><b>Kadar Gula Darah</b></td>
					<td>&nbsp;</td>
				</tr><? } if($row_pp['PUASA'] != NULL){?>
                <tr style="background:#D4E2FA">
					<td class="LeftColumnBG"  style="vertical-align:text-top">&nbsp;&nbsp;Puasa</td>
					<td><? echo $row_pp['PUASA']; ?>  mg/dl</td>
				</tr><? } if($row_pp['2JAM_PP'] != NULL){?>
                <tr style="background:#D4E2FA">
					<td class="LeftColumnBG"  style="vertical-align:text-top">&nbsp;&nbsp;2 Jam PP</td>
					<td><? echo $row_pp['2JAM_PP']; ?>  mg/dl</td>
				</tr><? } if($row_pp['ACAK'] != NULL){?>
                <tr style="background:#D4E2FA">
					<td class="LeftColumnBG"  style="vertical-align:text-top">&nbsp;&nbsp;Acak</td>
					<td><? echo $row_pp['ACAK']; ?>  mg/dl</td>
				</tr><?}?>
                <? if($row_pp['HB'] != NULL || $row_pp['LEUKOSIT'] != NULL || $row_pp['TROMBOSIT'] != NULL || $row_pp['HITUNG_JENIS'] != NULL){ ?>
                <tr style="background:#ABC5F5">
					<td class="LeftColumnBG"  style="vertical-align:text-top"><b>Darah Lengkap</b></td>
					<td>&nbsp;</td>
				</tr><? } if($row_pp['HB'] != NULL){?>
                <tr style="background:#D4E2FA">
					<td class="LeftColumnBG"  style="vertical-align:text-top">&nbsp;&nbsp;Hb</td>
					<td><? echo $row_pp['HB']; ?>  gr/dl</td>
				</tr><? } if($row_pp['LEUKOSIT'] != NULL){?>
                <tr style="background:#D4E2FA">
					<td class="LeftColumnBG"  style="vertical-align:text-top">&nbsp;&nbsp;Leukosit</td>
					<td><? echo $row_pp['LEUKOSIT']; ?>  /&micro;l</td>
				</tr><? } if($row_pp['TROMBOSIT'] != NULL){?>
                <tr style="background:#D4E2FA">
					<td class="LeftColumnBG"  style="vertical-align:text-top">&nbsp;&nbsp;Trombosit</td>
					<td><? echo $row_pp['TROMBOSIT']; ?>  /&micro;l</td>
				</tr><? } if($row_pp['HITUNG_JENIS'] != NULL){?>
                <tr style="background:#D4E2FA">
					<td class="LeftColumnBG"  style="vertical-align:text-top">&nbsp;&nbsp;Hitung Jenis</td>
					<td><? echo $row_pp['HITUNG_JENIS']; ?> %</td>
				</tr><?}?>
                <? if($row_pp['SGOT'] != NULL || $row_pp['SGPT'] != NULL || $row_pp['ALKALI_FOSFATASE'] != NULL || $row_pp['ALBUMIN'] != NULL){ ?>
                <tr style="background:#ABC5F5">
					<td class="LeftColumnBG"  style="vertical-align:text-top"><b>Faal Hepar</b></td>
					<td>&nbsp;</td>
				</tr><? } if($row_pp['SGOT'] != NULL){?>
                <tr style="background:#D4E2FA">
					<td class="LeftColumnBG"  style="vertical-align:text-top">&nbsp;&nbsp;SGOT</td>
					<td><? echo $row_pp['SGOT']; ?>  U/L</td>
				</tr><? } if($row_pp['SGPT'] != NULL){?>
                <tr style="background:#D4E2FA">
					<td class="LeftColumnBG"  style="vertical-align:text-top">&nbsp;&nbsp;SGPT</td>
					<td><? echo $row_pp['SGPT']; ?>  U/L</td>
				</tr><? } if($row_pp['ALKALI_FOSFATASE'] != NULL){?>
                <tr style="background:#D4E2FA">
					<td class="LeftColumnBG"  style="vertical-align:text-top">&nbsp;&nbsp;Alkali Fosfatase</td>
					<td><? echo $row_pp['ALKALI_FOSFATASE']; ?></td>
				</tr><? } if($row_pp['ALBUMIN'] != NULL){?>
                <tr style="background:#D4E2FA">
					<td class="LeftColumnBG"  style="vertical-align:text-top">&nbsp;&nbsp;Albumin</td>
					<td><? echo $row_pp['ALBUMIN']; ?>  g/dl</td>
				</tr><?}?>
                <? if($row_pp['PSA'] != NULL || $row_pp['AFP'] != NULL || $row_pp['BHCG'] != NULL || $row_pp['LDH'] != NULL || $row_pp['CEA'] != NULL || $row_pp['TUMOR_LAIN'] != NULL){ ?>
                <tr style="background:#ABC5F5">
					<td class="LeftColumnBG"  style="vertical-align:text-top"><b>Penanda Tumor</b></td>
					<td>&nbsp;</td>
				</tr><? } if($row_pp['PSA'] != NULL){?>
                <tr style="background:#D4E2FA">
					<td class="LeftColumnBG"  style="vertical-align:text-top">&nbsp;&nbsp;PSA</td>
					<td><? echo $row_pp['PSA']; ?>  ng/mL</td>
				</tr><? } if($row_pp['AFP'] != NULL){?>
                <tr style="background:#D4E2FA">
					<td class="LeftColumnBG"  style="vertical-align:text-top">&nbsp;&nbsp;AFP</td>
					<td><? echo $row_pp['AFP']; ?>  ng/mL</td>
				</tr><? } if($row_pp['BHCG'] != NULL){?>
                <tr style="background:#D4E2FA">
					<td class="LeftColumnBG"  style="vertical-align:text-top">&nbsp;&nbsp;B-HCG</td>
					<td><? echo $row_pp['BHCG']; ?>  ng/mL</td>
				</tr><? } if($row_pp['LDH'] != NULL){?>
                <tr style="background:#D4E2FA">
					<td class="LeftColumnBG"  style="vertical-align:text-top">&nbsp;&nbsp;LDH</td>
					<td><? echo $row_pp['LDH']; ?></td>
				</tr><? } if($row_pp['CEA'] != NULL){?>
                <tr style="background:#D4E2FA">
					<td class="LeftColumnBG"  style="vertical-align:text-top">&nbsp;&nbsp;CEA</td>
					<td><? echo $row_pp['CEA']; ?></td>
				</tr><? } if($row_pp['TUMOR_LAIN'] != NULL){?>
                <tr style="background:#D4E2FA">
					<td class="LeftColumnBG"  style="vertical-align:text-top">&nbsp;&nbsp;Lain-lain</td>
					<td><? echo $row_pp['TUMOR_LAIN']; ?></td>
				</tr><?}?>
                <? if($row_pp['KREATININ'] != NULL || $row_pp['UREUM'] != NULL || $row_pp['ASAM_URAT'] != NULL || $row_pp['KLIRENS'] != NULL){ ?>
                <tr style="background:#ABC5F5">
					<td class="LeftColumnBG"  style="vertical-align:text-top"><b>Faal Ginjal</b></td>
					<td>&nbsp;</td>
				</tr><? } if($row_pp['KREATININ'] != NULL){?>
                <tr style="background:#D4E2FA">
					<td class="LeftColumnBG"  style="vertical-align:text-top">&nbsp;&nbsp;Kreatinin</td>
					<td><? echo $row_pp['KREATININ']; ?>  mg/dl</td>
				</tr><? } if($row_pp['UREUM'] != NULL){?>
                <tr style="background:#D4E2FA">
					<td class="LeftColumnBG"  style="vertical-align:text-top">&nbsp;&nbsp;Ureum/BUN</td>
					<td><? echo $row_pp['UREUM']; ?>  mg/dl</td>
				</tr><? } if($row_pp['ASAM_URAT'] != NULL){?>
                <tr style="background:#D4E2FA">
					<td class="LeftColumnBG"  style="vertical-align:text-top">&nbsp;&nbsp;Asam Urat</td>
					<td><? echo $row_pp['ASAM_URAT']; ?>  mg/dl</td>
				</tr><? } if($row_pp['KLIRENS'] != NULL){?>
                <tr style="background:#D4E2FA">
					<td class="LeftColumnBG"  style="vertical-align:text-top">&nbsp;&nbsp;Klirens</td>
					<td><? echo $row_pp['KLIRENS']; ?>  ml?detik</td>
				</tr><?}?>
                <? if($row_pp['NATRIUM'] != NULL || $row_pp['KALIUM'] != NULL || $row_pp['KLORIDA'] != NULL){ ?>  
                <tr style="background:#ABC5F5">
					<td class="LeftColumnBG"  style="vertical-align:text-top"><b>Elektrolit</b></td>
					<td>&nbsp;</td>
				</tr><? } if($row_pp['NATRIUM'] != NULL){?>
                <tr style="background:#D4E2FA">
					<td class="LeftColumnBG"  style="vertical-align:text-top">&nbsp;&nbsp;Natrium</td>
					<td><? echo $row_pp['NATRIUM']; ?>  m mol/L</td>
				</tr><? } if($row_pp['KALIUM'] != NULL){?>
                <tr style="background:#D4E2FA">
					<td class="LeftColumnBG"  style="vertical-align:text-top">&nbsp;&nbsp;Kalium</td>
					<td><? echo $row_pp['KALIUM']; ?>  m mol/L</td>
				</tr><? } if($row_pp['KLORIDA'] != NULL){?>
                <tr style="background:#D4E2FA">
					<td class="LeftColumnBG"  style="vertical-align:text-top">&nbsp;&nbsp;Klorida</td>
					<td><? echo $row_pp['KLORIDA']; ?>  m mol/L</td>
				</tr><?}?>
                 <? if($row_pp['SITOLOGI_URINE1'] != NULL || $row_pp['SITOLOGI1'] != NULL || $row_pp['SITOLOGI_URINE2'] != NULL || $row_pp['SITOLOGI2'] != NULL || $row_pp['SITOLOGI_URINE3'] != NULL || $row_pp['SITOLOGI3'] != NULL){ ?>  
                <tr style="background:#ABC5F5">
					<td class="LeftColumnBG"  style="vertical-align:text-top"><b>Sitologi Urine</b></td>
					<td>&nbsp;</td>
				</tr><? } if($row_pp['SITLOGI_URINE1'] != NULL || $row_pp['SITOLOGI1'] != NULL){?>
                <tr style="background:#D4E2FA">
					<td class="LeftColumnBG"  style="vertical-align:text-top">&nbsp;&nbsp;Sitologi Urine I</td>
					<td><? echo $row_pp['SITOLOGI_URINE1']; ?>&nbsp;&nbsp; | <? echo $row_pp['SITOLOGI1']; ?></td>
				</tr><? } if($row_pp['SITOLOGI_URINE2'] != NULL || $row_pp['SITOLOGI2'] != NULL){?>
                <tr style="background:#D4E2FA">
					<td class="LeftColumnBG"  style="vertical-align:text-top">&nbsp;&nbsp;Sitologi Urine II</td>
					<td><? echo $row_pp['SITOLOGI_URINE2']; ?>&nbsp;&nbsp; | <? echo $row_pp['SITOLOGI2']; ?></td>
				</tr><? } if($row_pp['SITLOGI_URINE3'] != NULL || $row_pp['SITOLOGI3'] != NULL){?>
                <tr style="background:#D4E2FA">
					<td class="LeftColumnBG"  style="vertical-align:text-top">&nbsp;&nbsp;Sitologi Urine III</td>
					<td><? echo $row_pp['SITOLOGI_URINE3']; ?>&nbsp;&nbsp; | <? echo $row_pp['SITOLOGI3']; ?></td>
				</tr><?}?>
                <? if($row_pp['ANALISA_SEMEN'] != NULL){ ?>  
				<tr style="background:#ABC5F5">
					<td class="LeftColumnBG" width="30%" style="vertical-align:text-top"><b>Analisa Semen</b></td>
					<td><? echo $row_pp['ANALISA_SEMEN']; ?></td>
				</tr><? } if($row_pp['FGSI_SCORE'] != NULL){ ?>			
				<tr style="background:#ABC5F5">
					<td class="LeftColumnBG" style="vertical-align:text-top"><b>FGSI Score</b></td>
					<td><? echo $row_pp['FGSI_SCORE']; ?></td>
				</tr><? } ?>
                <? if($row_pp['EKG'] != NULL){ ?>  
				<tr style="background:#ABC5F5">
					<td class="LeftColumnBG" width="30%" style="vertical-align:text-top"><b>EKG</b></td>
					<td><? echo $row_pp['EKG']; ?></td>
				</tr><? } if($row_pp['FAAL_PARU'] != NULL){ ?>			
				<tr style="background:#ABC5F5">
					<td class="LeftColumnBG" style="vertical-align:text-top"><b>Faal Paru</b></td>
					<td><? echo $row_pp['FAAL_PARU']; ?></td>
				</tr><? } ?>
                <? if($row_pp['U_BAKTERI'] != NULL || $row_pp['U_SENSITIF'] != NULL || $row_pp['D_BAKTERI'] != NULL || $row_pp['D_SENSITIF'] != NULL || $row_pp['P_BAKTERI'] != NULL || $row_pp['P_SENSITIF'] != NULL){ ?>  
                <tr style="background:#ABC5F5">
					<td class="LeftColumnBG"  style="vertical-align:text-top"><b>Kultur</b></td>
					<td>&nbsp;</td>
				</tr><? } if($row_pp['U_BAKTERI'] != NULL){?>
                <tr style="background:#D4E2FA">
					<td class="LeftColumnBG"  style="vertical-align:text-top">&nbsp;&nbsp;URINE : Bakteri</td>
					<td><? echo $row_pp['U_BAKTERI']; ?></td>
				</tr><? } if($row_pp['U_SENSITIF'] != NULL){?>
                <tr style="background:#D4E2FA">
					<td class="LeftColumnBG"  style="vertical-align:text-top">&nbsp;&nbsp;URINE : Sensitif terhadap</td>
					<td><? echo $row_pp['U_SENSITIF']; ?></td>
				</tr><? } if($row_pp['D_BAKTERI'] != NULL){?>
                <tr style="background:#D4E2FA">
					<td class="LeftColumnBG"  style="vertical-align:text-top">&nbsp;&nbsp;DARAH : Bakteri</td>
					<td><? echo $row_pp['D_BAKTERI']; ?></td>
                </tr><? } if($row_pp['D_SENSITIF'] != NULL){?>
                <tr style="background:#D4E2FA">
					<td class="LeftColumnBG"  style="vertical-align:text-top">&nbsp;&nbsp;DARAH : Sensitif terhadap</td>
					<td><? echo $row_pp['D_SENSITIF']; ?></td>
                </tr><? } if($row_pp['P_BAKTERI'] != NULL){?>
                <tr style="background:#D4E2FA">
					<td class="LeftColumnBG"  style="vertical-align:text-top">&nbsp;&nbsp;PUS : Bakteri</td>
					<td><? echo $row_pp['P_BAKTERI']; ?></td>
                </tr><? } if($row_pp['P_SENSITIF'] != NULL){?>
                <tr style="background:#D4E2FA">
					<td class="LeftColumnBG"  style="vertical-align:text-top">&nbsp;&nbsp;PUS : Sensitif terhadap</td>
					<td><? echo $row_pp['P_SENSITIF']; ?></td>
				</tr><?}?>
                <? if($row_pp['ANALISA_BATU'] != NULL){ ?>  
				<tr style="background:#ABC5F5">
					<td class="LeftColumnBG" width="30%" style="vertical-align:text-top"><b>Analisa Batu</b></td>
					<td><? echo $row_pp['ANALISA_BATU']; ?></td>
				</tr><? } if($row_pp['EHS_SCORE'] != NULL){ ?>			
				<tr style="background:#ABC5F5">
					<td class="LeftColumnBG" style="vertical-align:text-top"><b>EHS Score</b></td>
					<td><? echo $row_pp['EHS_SCORE']; ?></td>
				</tr><? } ?>
                <? if($row_pp['KARNOFSKY'] != NULL){ ?>  
				<tr style="background:#ABC5F5">
					<td class="LeftColumnBG" width="30%" style="vertical-align:text-top"><b>Karnofsky Score</b></td>
					<td><? echo $row_pp['KARNOFSKY']; ?></td>
				</tr><? } if($row_pp['LAIN'] != NULL){ ?>			
				<tr style="background:#ABC5F5">
					<td class="LeftColumnBG" style="vertical-align:text-top"><b>Lain-lain</b></td>
					<td><? echo $row_pp['LAIN']; ?></td>
				</tr><? } ?>		
                <? $countpp++; ?>
		</table>
    <br/>
<?php
	}
?>











 	<table width="<?php echo $p_tbwidth; ?>" border="1" cellspacing="0" cellpadding="4" class="NoneGridStyle ">
		<tr>
		<td colspan="2" align="center" class="HeadColumnBG"><strong><?php echo $form_grup['nama_kategori'] ?></strong></td>
		</tr>
<?php
		$sql_getradiologi = "select * from ms_radiologi where (1=1) order by urutan"; 
		$exe_getradiologi = $db->exec_sql($sql_getradiologi);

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
            //print_r ($a_answerradio);
		}

?>		
 		<tr style="background:#ABC5F5">
			<td><strong>U.S.G.</strong></td>
			<td></td>
		</tr>
<?php	
		$i = 0;
		while($rw_r = mysql_fetch_array($exe_getradiologi)) {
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
                        <td width="33%" id="fieldnama1" style="padding-left:20px;vertical-align:top;" ><strong><?php echo $rw_r['nama_field']?></strong></td>
                        <td width="*">
                            <table width="100%" border=1>
							<tr>
								<td>Tanggal</td><td>Foto</td><td>Keterangan</td>
							</tr>
                                
                                <?php
                                        $lihat_hasilgambar = $db->exec_sql("select * from rm_radiologi where id_rekapmedis = '$sub_key' and status='1' and tipe_radiologi='".$rw_r['kode_field']."'");
                                        
                                        while ($lihat_hasilgambar1 = mysql_fetch_array($lihat_hasilgambar)) {
											if($lihat_hasilgambar1['status']!='')
											{                                ?>											
                                            <tr>
                                                <td><?php echo formatDate($lihat_hasilgambar1['tanggal']); ?></td>
                                                <td><img src="upload/radiologi/<?php echo $lihat_hasilgambar1['file_radiologi']; ?>?<?php echo $rand; ?>" width="80%"></td>
                                                <td><?php echo $lihat_hasilgambar1['keterangan']; ?></td>
                                            </tr>
                                    <?php
										}
                                        }
                                    ?>
                            </table>	
                    </td>        
                    </tr> 
                <?php } ?>
    <?
            } elseif($rw_r['tipe'] == 'tb') {
    ?>      			
                   <?php if($a_answerradio[$rw_r['kode_field']]['ans'] != '') { ?>

                        <?php echo "<tr style=\"background:$warna\" height=\"20\">"; ?>
                            <td width="14%" style="padding-left:40px;vertical-align:top;" ><?php echo $rw_r['nama_field']?></td>
                            <td width="*" style="padding-left:40px;">
                        <?php echo $a_answerradio[$rw_r['kode_field']]['ans']; ?>
                            </td>
                        </tr>
                    <?php } ?>
    <?php	  
            } elseif($rw_r['tipe'] == 'yt') { 
    ?>
                   <?php if($a_answerradio[$rw_r['kode_field']]['ans'] !='') { ?>
                   <?php echo "<tr style=\"background:$warna\" height=\"20\">"; ?>
                        <td width="14%" style="padding-left:40px;vertical-align:top;" ><?php echo $rw_r['nama_field']?></td>
                            <td width="*" style="padding-left:40px;">
                    <?php echo $a_answerradio[$rw_r['kode_field']]['ans']; ?>
                            </td>
                        </tr>
<?php
                    }
                }
?>

		<input type="hidden" name="kode_field[]" value="<?php echo $rw_r['kode_field']; ?>">
<?php
		}
?>
                     
</table> 
<div style="height:20px"></div>       
            
            
            


<?php }// End Of Radiologi

    //form khusus Keadaan Fisik
	else if($form_grup['kode_kategoripertanyaan'] == 'KP011') {
        $sql_keadaan="SELECT * FROM rm_keadaan WHERE id_rekapmedis='$sub_key'";
        $exe_keadaan=$db->exec_sql($sql_keadaan);
        $war_ked=1;
        
?>
        <table id="<?php echo $form_grup['kode_kategoripertanyaan']; ?>" width="<?php echo $p_tbwidth; ?>" border="1" cellspacing="0" cellpadding="4" class="NoneGridStyle ">
		<tr>
		<td colspan="3" align="center" class="HeadColumnBG"><strong><?php echo $form_grup['nama_kategori'] ?></strong></td>
		</tr>
        <tr style="background:#D4E2FA" height="25">
			
            <td width="14%" style="padding-left:40px;vertical-align:top;" ><strong>Tanggal</strong></td>
            <td width="14%" style="padding-left:40px;vertical-align:top;" ><strong>Foto</strong></td>
            <td width="14%" style="padding-left:40px;vertical-align:top;" ><strong>Keterangan</strong></td>
            
        				</tr>
        <?php
		  while($row_keadaan=mysql_fetch_array($exe_keadaan)) {
			$war_ked++;
			if ($war_ked % 2 == 0){
                $warna = '#D4E2FA';
            } else {
                $warna = '#ABC5F5';
            }
            if($row_keadaan['active'] == 1){
			     $rand = mt_rand(0,9999);
                 $KP011 = true;
        ?>
               <?php echo "<tr style=\"background:$warna\" height=\"25\">"; ?>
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
                			
			<?php }?>

		 <?php }?> 
        </table> 
<div style="height:20px"></div> 
<?php }//End of Keadaan Fisik 
        
if (!$KP011) {
?>
            <script type="application/javascript">
                hideRow('KP011');
            </script>
<?php

}


    }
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
//$num = mysql_num_rows($sql_diag);
		//echo $num;
?> 
        
        
        
        <!--tampilan untuk form Diagnosis-->
		<? if($row_diag['awal1'] != NULL || $row_diag['awal2'] != NULL || $row_diag['awal3'] != NULL || $row_diag['utama'] != NULL || $row_diag['sekunder1'] != NULL || $row_diag['sekunde2'] != NULL || $row_diag['sekunde3']!=NULL || $row_diag['komplikasi1'] != NULL || $row_diag['komplikasi2'] != NULL || $row_diag['komplikasi3']!=NULL) {?>
			<table width="<?php echo $p_tbwidth; ?>" border="1" cellspacing="0" cellpadding="4" class="NoneGridStyle ">
				<tr>
					<td colspan="2" align="center" class="HeadColumnBG"><strong>Diagnosis</strong></td>
				</tr>
				<?if($row_diag['awal1'] != NULL || $row_diag['awal2'] != NULL || $row_diag['awal3'] != NULL){?>
				<tr style="background:#ABC5F5">
					<td class="LeftColumnBG" width="30%" style="vertical-align:text-top">Awal</td>
					<td>
						<?php echo $row_diag['awal1']; ?><br>
						<?php echo $row_diag['awal2']; ?><br>
						<?php echo $row_diag['awal3']; ?>
					</td>
				</tr>
				<?}
				if($row_diag['utama'] != NULL){
				?>
				<tr style="background:#D4E2FA">
					<td class="LeftColumnBG" width="30%" style="vertical-align:text-top">Utama </td>
					<td>
						<?php echo $row_diag['utama']; ?>
					</td>
				</tr>
				<? }
				if($row_diag['sekunder1'] != NULL || $row_diag['sekunde2'] != NULL || $row_diag['sekunde3']!=NULL){
				?>
				<tr style="background:#ABC5F5">
					<td class="LeftColumnBG" style="vertical-align:text-top">Sekunder</td>
						<td>
							<?php echo $row_diag['sekunder1']; ?><br>
							<?php echo $row_diag['sekunder2']; ?><br>
							<?php echo $row_diag['sekunder3']; ?>
						</td>
				</tr>
				<? }
				if($row_diag['komplikasi1'] != NULL || $row_diag['komplikasi2'] != NULL || $row_diag['komplikasi3']!=NULL){
				?>
				<tr style="background:#D4E2FA">
					<td class="LeftColumnBG"  style="vertical-align:text-top">Komplikasi  </td>
						<td>
							<?php echo $row_diag['komplikasi1']; ?><br>
							<?php echo $row_diag['komplikasi2']; ?><br>
							<?php echo $row_diag['komplikasi3']; ?>
						</td>
				</tr>
				<?}?>
		</table><?}
		else{
			echo "";
		}
		
		?>
			
        
 <!--tampilan untuk form terapi-->
		<?if($row_terapi['tipe_terapi'] != NULL || $row_terapi['rencana_tindakan'] != NULL || $row_terapi['antibiotik'] != NULL || $row_terapi['analgesik'] != NULL || $row_terapi['lain_lain'] != NULL){?>
			<div style="height:20px"></div>
			<table width="<?php echo $p_tbwidth; ?>" border="1" cellspacing="0" cellpadding="4" class="NoneGridStyle ">
				<tr>
					<td colspan="2" align="center" class="HeadColumnBG"><strong>Terapi</strong></td>
				</tr>
				<?if($row_terapi['tipe_terapi'] != NULL){?>
				<tr style="background:#ABC5F5">
					<td class="LeftColumnBG" width="30%" style="vertical-align:text-top">Tipe Terapi</td>
					<td>
						<?php if($row_terapi['tipe_terapi'] == 'O'){ echo 'Operatif'; }elseif($row_terapi['tipe_terapi'] == 'K'){echo "Konservatif";} ?>     
					</td>
				</tr><?}
				if($row_terapi['rencana_tindakan'] != NULL){?>
				<tr style="background:#D4E2FA"> 
					<td class="LeftColumnBG" width="30%" style="vertical-align:text-top">Rencana Tindakan </td>
					<td>
						<?php echo $row_terapi['rencana_tindakan']; ?>
					</td>
				</tr><?}
				if($row_terapi['antibiotik'] != NULL){
				?>
				<tr style="background:#ABC5F5">
					<td class="LeftColumnBG" style="vertical-align:text-top">Antibiotik</td>
					<td>
						<?php echo $row_terapi['antibiotik']; ?>
					</td>
				</tr><?}
				if($row_terapi['analgesik'] != NULL){
				?>
	 			<tr style="background:#D4E2FA">
					<td class="LeftColumnBG"  style="vertical-align:text-top">Analgesik  </td>
					<td>
						<?php echo $row_terapi['analgesik']; ?>
					</td>
				</tr><?}
				if($row_terapi['lain_lain'] != NULL){
				?>
	   			<tr style="background:#ABC5F5"> 
					<td class="LeftColumnBG"  style="vertical-align:text-top">Lain-Lain  </td>
					<td>
						<?php echo $row_terapi['lain_lain']; ?>
					</td>
				</tr><?}?>
		</table> <div style="height:20px"></div>    <?}?>
			   
<!--tampilan untuk form tindakan-->

<table width="<?php echo $p_tbwidth; ?>" border="0" cellspacing="0" cellpadding="4" class="NoneGridStyle ">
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
    
        <?php
        $i = 0;
        $sql_tindakan = "select  rt.*, t.nama AS nama_tindakan FROM rm_tindakan rt 
        JOIN uro_terapi t ON rt.tindakan = t.id_terapi  
        where  id_rekammedis = '$sub_key'";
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
        <?php }if($i == 0){ ?>
            <?php echo "<tr style=\"background:$warna\" height=\"20\">"; ?>
                <td colspan="6" align="center"> Data Tidak Ada. </td>
            </tr>
        <?php } ?>
    
</table>
<div style="height:20px"></div> 

<!-- tampilan untuk form diskusi-->
<table width="<?php echo $p_tbwidth; ?>" border="0" cellspacing="0" cellpadding="4" class="NoneGridStyle ">
  <tr>
    <td colspan="5" align="center" class="HeadColumnBG"><strong>Diskusi</strong></td>
  </tr>
	<tr class="HeadColumnBG">
        <th>No.</th>
        <th>Tanggal Diskusi</th>
        <th>Isi Diskusi</th>
    </tr>
	
        <?php
            //mengambil nilai pada database
            $i = 0;
            $sql_diskusi= "select * FROM rm_diskusi WHERE id_rekapmedis = '$sub_key'";
            $do_diskusi = $db->exec_sql($sql_diskusi);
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
        <?php }if($i == 0){ ?>
           <?php echo "<tr style=\"background:$warna\" height=\"20\">"; ?>
                <td colspan="6" align="center"> Data Tidak Ada. </td>
            </tr>
        <?php } ?>
    
</table> 
<div style="height:20px"></div>        
<!-- end tampilan diskusi-->

<?php
//		//sql untuk form informasi tambahan
        $sql_infotambahan= "select tgl_krs, keadaan_plg, keterangan FROM rm_rekapmedis WHERE id_rekapmedis= '$sub_key'";
        $do_infotambahan= $db->exec_sql($sql_infotambahan);
        $row_infotambahan = mysql_fetch_array($do_infotambahan);
		if($row_infotambahan['tgl_krs']!='' && $row_infotambahan['keadaan_plg']!='' && $row_infotambahan['keterangan']!=''){
//		//end sql untuk informasi tambahan
?>
<!-- awal tampilan informasi tambahan --> 
<table width="<?php echo $p_tbwidth; ?>" border="1" cellspacing="0" cellpadding="4" class="NoneGridStyle ">
  <tr>
    <td colspan="5" align="center" class="HeadColumnBG"><strong>Informasi Tambahan</strong></td>
  </tr>
    
<?php if($row_infotambahan['tgl_krs']!=''){
?>
  <tr style="background:#ABC5F5">
      <td class="LeftColumnBG"  width="30%" style="vertical-align:text-top">KRS. Tanggal</td>
      <td>
         <?php echo $row_infotambahan['tgl_krs']; ?>
      </td>
  </tr>
<?php }
	if($row_infotambahan['keadaan_plg']!=''){
?>
<?
                            if ($row['keadaan_plg'] == "T") $keadaanPul = "Tetap";
							elseif ($row['keadaan_plg'] == "S" ) $keadaanPul = "Sembuh";
							elseif ($row['keadaan_plg'] == "M" ) $keadaanPul = "Membaik";
							elseif ($row['keadaan_plg'] == "N" ) $keadaanPul = "Meninggal";
							elseif ($row['keadaan_plg'] == "P" ) $keadaanPul = "Pulang Paksa";
							?>
  <tr style="background:#D4E2FA">
      <td class="LeftColumnBG"   width="30%" style="vertical-align:text-top">Keadaan Pulang</td>
      <td>
         <?php echo $keadaanPul; ?>
      </td>
  </tr>
<?php }
	if($row_infotambahan['keterangan']!=''){
?>
  <tr style="background:#ABC5F5">
      <td class="LeftColumnBG"  width="30%" style="vertical-align:text-top">Keterangan</td>
      <td>
         <?php echo $row_infotambahan['keterangan']; ?>
      </td>
  </tr>
<?php }}
?>
 
 </table>
<div style="height:20px"></div> 


<!-- awal tampilan validasi --> 
<?php
        $sql_l = $db->exec_sql("select  r.*, u.nama AS nama_ppd, m.nama AS nama_supervisor FROM rm_rekapmedis r
        LEFT JOIN uro_ppd p ON p.id_ppd = r.id_ppds 
        LEFT JOIN mr_user u ON u.id_user = p.id_user 
        LEFT JOIN mr_user m ON m.id_user = r.id_supervisor 
        WHERE r.id_rekapmedis = '$sub_key'");

        $row_data = mysql_fetch_array($sql_l);
		
		if($row_data['nama_ppd']!='' || $row_data['nama_supervisor']!=''){
			if($row_data['nama_ppd']!=''){
?>
<table width="<?php echo $p_tbwidth; ?>" border="1" cellspacing="0" cellpadding="4" class="NoneGridStyle ">
  <tr>
    <td colspan="5" align="center" class="HeadColumnBG"><strong>Validasi</strong></td>
  </tr>

   <tr style="background:#ABC5F5">
      <td class="LeftColumnBG"   width="30%" style="vertical-align:text-top">PPDS</td>
      <td><?php $a=$row_data['nama_ppd'];echo $a;//echo $row_data['nama_ppd']; ?></td>
  </tr>
  <?php 	}
			if($row_data['nama_supervisor']!='')
			{
  ?>
  <tr style="background:#D4E2FA">
      <td class="LeftColumnBG"  width="30%" style="vertical-align:text-top">Senior Supervisor</td>
      <td><?php $x=$row_data['nama_supervisor'];echo $x;//echo $row_data['nama_supervisor']; ?></td>
  </tr>
  <?php }}
  ?>
</table> 
<div style="height:20px"></div>
<!-- end tampilan validasi-->        
        
        
        
        
        
				</table>
			</td>
			</tr>
        </table>
</script>
<a href="javascript:window.print()"><h2>Cetak</h2></a>
    </div>
</body>
</html>
