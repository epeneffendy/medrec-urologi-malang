<?php 

    
    $a_jeniskelamin = arrJenisKelamin();
    $a_kelas = arrKelas();
    $a_keadaanplg = arrKeadaanPlg();
    $a_tipeterapi = arrTipeTerapi();

	
	$a_kodepasien = array();
    $a_kodepasien[''] = '--Pilih Jenis Kode Pasien--';
    $sql_kodepasien = $db->exec_sql("select * from counter");
    while($kodepasien = mysql_fetch_array($sql_kodepasien)){
	$kodebaru = $kodepasien['kode'].str_pad($kodepasien['jumlah'], 6,0, STR_PAD_LEFT);
        $a_kodepasien[$kodebaru] = $kodepasien['kode'];
    }
	
    $a_kodediagnosa = array();
    $a_kodediagnosa[''] = '--Pilih Kode Diagnosa--';
    $sql_kodediagnosa = $db->exec_sql("select * from uro_diagnosa");
    while($diag = mysql_fetch_array($sql_kodediagnosa)){
        $a_kodediagnosa[$diag['id_diagnosa']] = $diag['icd']." |".$diag['nama'];
    }
	
	$a_pendidikan = array();
    $sql_pendidikan = $db->exec_sql("select * from lv_pendidikan where (1=1)");
    while($pend = mysql_fetch_array($sql_pendidikan)){
        $a_pendidikan[$pend['kode_pendidikan']] = $pend['nama_pendidikan'];
    }

    $a_propinsi = array();
    $a_propinsi[''] = '--Pilih Propinsi--';
    $sql_propinsi = $db->exec_sql("select * from lv_propinsi where (1=1) order by nama_propinsi asc");
    while($prop = mysql_fetch_array($sql_propinsi)){
        $a_propinsi[$prop['id_propinsi']] = $prop['nama_propinsi'];
    }

    $a_kabupaten = array();
    $a_kabupaten[''] = '--Pilih Kabupaten--';

    $a_kecamatan = array();
    $a_kecamatan[''] = '--Pilih Kecamatan--';

    $a_kelurahan = array();
    $a_kelurahan[''] = '--Pilih kelurahan--';
	
	
	
	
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
   // echo "select * from pasien p, rm_rekapmedis r where p.id_pasien = r.id_pasien and  p.id_pasien = '$key'";
    if($key != ''){
      $sql = $db->exec_sql("select * from pasien p, rm_rekapmedis r where p.id_pasien = r.id_pasien and  p.id_pasien = '$key'");
        $row = mysql_fetch_array($sql);
      }else{
          // Mendapatkan Kode Generate Otomatis
        //$max_kode = mysql_fetch_array($db->exec_sql("select max(kode_pasien) as kode from pasien"));
        //$get_kode = substr($max_kode['kode'], 1,6)+1;

        //$row['kode_pasien'] = "P".str_pad($get_kode, 6,0, STR_PAD_LEFT);
      }

    if($sub_key != ''){
        

        $sql_res = $db->exec_sql("select kode_pertanyaan, id_rekapmedis, ij.id_ij, ij.valstring, valtext, text_after  FROM rm_resultrekapmedis r 
        LEFT JOIN rm_itemjawaban ij ON r.id_ij = ij.id_ij
        WHERE id_rekapmedis = '$sub_key'");


        $a_result = array();
        $a_subresult = array();
        while($res = mysql_fetch_array($sql_res)){
            $a_result[$res['kode_pertanyaan']]['id_ij'][] = $res['id_ij']."__".$res['valtext']."__".$res['text_after']; //CheckBox
           $a_radioans[$res['kode_pertanyaan']]['id_r'] = $res['id_ij']."__".$res['valtext']."__".$res['text_after']; //radio
            $a_selectans[$res['kode_pertanyaan']]['id'] = $res['id_ij']; //Select 
            $a_txtans[$res['kode_pertanyaan']]['txt'] = $res['valtext']; //Text 

            //$a_result[$res['kode_pertanyaan']]['jawaban'][] = $res['valstring'];

            //echo "select * from rm_resultrekapmedis where id_ij = '".$res['id_ij']."' and kode_pertanyaan = '".$res['kode_pertanyaan']."'";
           // $sql_sub = $db->exec_sql("select * from rm_resultrekapmedis where id_ij = '".$res['id_ij']."' and kode_pertanyaan = '".$res[//'kode_pertanyaan']."'");
            //while($sub_res = mysql_fetch_array($sql_sub)){
           //     echo $a_subresult[$sub_res['id_ij']][$res['kode_pertanyaan']] = $sub_res['valtext'];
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


        //daftar combo box
        $id_propinsi = substr($row['id_kabupaten'],0,2);
        $id_kabupaten = $row['id_kabupaten'];
        //$id_kecamatan = substr($row['id_kelurahan'],0,6);
        //$id_kelurahan = substr($row['id_kelurahan'],0,8);
        
        $a_kabupaten = array();
        $a_kabupaten[''] = '--Pilih Kabupaten--';
        $sql_kabupaten = $db->exec_sql("select * from lv_kabupaten where substring(id_kabupaten,1,2) = '$id_propinsi' order by nama_kabupaten asc");
        while($kab = mysql_fetch_array($sql_kabupaten)){
            $a_kabupaten[$kab['id_kabupaten']] = $kab['nama_kabupaten'];
        }

        $a_kecamatan = array();
        $a_kecamatan[''] = '--Pilih Kecamatan--';
        $sql_kecamatan = $db->exec_sql("select * from lv_kecamatan where substring(id_kecamatan,1,4) = '$id_kabupaten' order by nama_kecamatan asc");
        while($kec = mysql_fetch_array($sql_kecamatan)){
            $a_kecamatan[$kec['id_kecamatan']] = $kec['nama_kecamatan'];
        }
        $a_kelurahan = array();
        $a_kelurahan[''] = '--Pilih Kelurahan--';
        $sql_kelurahan = $db->exec_sql("select * from lv_kelurahan where substring(id_kelurahan,1,6) = '$id_kecamatan' order by nama_kelurahan asc");
        while($kel = mysql_fetch_array($sql_kelurahan)){
            $a_kelurahan[$kel['id_kelurahan']] = $kel['nama_kelurahan'];
        }	
		

    }

    //echo "select * from rm_rekapmedis where id_rekapmedis = '$sub_key' and user_id = '".$_SESSION['ssn_id_user']."'";

    //Cek Pengisi 
    $sql_cek = $db->exec_sql("select * from rm_rekapmedis where id_rekapmedis = '$sub_key' and (user_id = '".$_SESSION['ssn_id_user']."' OR id_supervisor = '".$_SESSION['ssn_id_user']."')");
    $cek_dt = mysql_num_rows($sql_cek);
    
?>
 <?php include('alert_input.php'); ?>
<?php
  if($cek_dt == 0 && $key != '' && $sub_key != '' && $_SESSION['ssn_id_hakakses'] != 1 && $_SESSION['ssn_id_hakakses'] != 2){
?>
<font color="red">PERHATIAN : Anda hanya bisa melihat data ini!!</font>
<?php } ?>
<form id='frm_detail' name='frm_detail' action='javascript:void(null)' enctype="multipart/form-data" class="form-horizontal">
     <div class="span12">
      <div class="social-box">
          <div class="header">
             Detail Informasi Pasien             
          </div>
		  
          <div class="body"> 
          <?php if($key == ''){ ?>
		  <div class="control-group">
              <label class="control-label">Kode Awal</label>
              <div class="controls">
              
                  <?php                   echo ctrlUi::createSelect('kode_awal',$a_kodepasien,'','span6',true,' onChange="chKodePasien(this.value)"',false);               
				 // } 
			  //else{
				  //echo ctrlUi::createSelect('id_propinsi',$a_propinsi,$row['propinsi'],'span6',true,' onChange="chPropinsi(this.value)"',false);
				  //}
			  ?>
              </div>
           </div>
		   <?php } ?>                     
            <div class="control-group">
              <label class="control-label">Kode Pasien <font color="red"> * </font></label>
              <div class="controls">
                <?php echo ctrlUi::createTextBox('kode_pasien',$row['kode_pasien'],'span6',10,20,true,'readonly'); ?>
              </div>
           </div>
           <div class="control-group">
              <label class="control-label">No. Rekam Medis <font color="red"> * </font></label>
              <div class="controls">
                <?php echo ctrlUi::createTextBox('no_register',$row['no_register'],'span6',10,20,true,$add); ?>
              </div>
           </div>
           <div class="control-group">
              <label class="control-label">Nama <font color="red"> * </font></label>
              <div class="controls">
               <?php echo ctrlUi::createTextBox('nama',$row['nama'],'span6',100,70,true,$add); ?>
              </div>
           </div>
	    <div class="control-group">
              <label class="control-label">Alamat</label>
              <div class="controls">
                <?php echo ctrlUi::createTextArea('alamat',$row['alamat'],'span6',5,50,true,$add); ?>
              </div>
           </div>
		   <div class="control-group">
              <label class="control-label">Propinsi</label>
              <div class="controls">
              <?php //if($row['propinsi'] == ''){ ?>
                  <?php echo ctrlUi::createSelect('id_propinsi',$a_propinsi,$row['id_propinsi'],'span6',true,' onChange="chPropinsi(this.value)"',false);               
				 // } 
			  //else{
				  //echo ctrlUi::createSelect('id_propinsi',$a_propinsi,$row['propinsi'],'span6',true,' onChange="chPropinsi(this.value)"',false);
				  //}
			  ?>
              </div>
           </div>

           <div class="control-group">
              <label class="control-label">Kabupaten / Kota</label>
              <div class="controls">
                <span id="kab">
                 <?php // if($row['kabupaten'] == ''){ ?>
                  <?php 
	  				  echo ctrlUi::createSelect('id_kabupaten',$a_kabupaten,$row['id_kabupaten'],'span6',true,'',false); ?>
             	<? //} 
				?>
                </span>
                <span id="kab_ajax"></span>
              </div>
           </div>
		   <div class="control-group">
              <label class="control-label">No. Telp</label>
              <div class="controls">
                <?php echo ctrlUi::createTextBox('notelp',$row['notelp'],'span6',15,20,true,$add); ?>
              </div>
           </div>
            <div class="control-group">
              <label class="control-label">No. HP</label>
              <div class="controls">
                <?php echo ctrlUi::createTextBox('nohp',$row['nohp'],'span6',15,20,true,$add); ?>
              </div>
           </div>
		   <div class="control-group">
              <label class="control-label">Tempat Lahir </label>
              <div class="controls">
                <?php echo ctrlUi::createTextBox('tmplahir',$row['tmplahir'],'span6',100,70,true,$add); ?>
              </div>
           </div>
		   <div class="control-group">
              <label class="control-label">Tanggal Lahir</label>
              <div class="controls">
                <?php echo ctrlUi::createDatePicker('tgllahir',formatDate($row['tgllahir']),'span2',15,20,true,' onchange="HitungUmur(this.value)"'); ?>
              </div>
           </div>
		   <div class="control-group">
              <label class="control-label">Umur</label>
              <div class="controls">
                <?php echo ctrlUi::createTextBox('umur',$row['umur'],'span6',15,20,true,'readonly'); ?>
              </div>
           </div>
		   <div class="control-group">
              <label class="control-label">Jenis Kelamin  <font color="red"> * </font></label>
              <div class="controls">
                <?php echo ctrlUi::createRadio('jk',$a_jeniskelamin,$row['jk'],430,true,false,$add); ?>
              </div>
           </div>
		   <div class="control-group">
              <label class="control-label">Pendidikan </label>
              <div class="controls">
               <?php echo ctrlUi::createSelect('kode_pendidikan',$a_pendidikan,$row['pendidikan'],'span6',true,'',false); ?>
              </div>
           </div>
		   <div class="control-group">
              <label class="control-label">Pekerjaan </label>
              <div class="controls">
                <?php echo ctrlUi::createTextBox('pekerjaan',$row['pekerjaan'],'span6',100,70,true,$add); ?>
              </div>
           </div>
		   <div class="control-group">
              <label class="control-label">Tanggal Masuk RS</label>
              <div class="controls">
                <?php echo ctrlUi::createDatePicker('tgl_masukrs',formatDate($row_data['tgl_masukrs']),'span2',15,20,true,$add); ?>
              </div>
           </div>
           <div class="control-group">
              <label class="control-label">Ruangan/Kelas</label>
              <div class="controls">
                <?php echo ctrlUi::createTextBox('ruangan',$row_data['ruangan'],'span6',15,20,true,$add); ?>
              </div>
           </div>
        </div>
      </div>
      </div> 


<?php  if($key != '' && $sub_key != '')
{ ?>

<div class="social-box" id="tabdrop">
          <div class="header">
            <h4><?php echo $nama_pasien; ?></h4>
          </div>
          <div class="body">
            
            <div class="well">
              <div class="tabbable">
                <ul class="nav nav-tabs">
                  <?php 
                    $x = 0;
                    while($form_grup = mysql_fetch_array($sql_grupform)){ $x++;
                  ?>
                    <li <?php if($x == 1){ echo 'class="active"';} ?>><a href="#<?php echo $form_grup['kode_kategoripertanyaan'] ?>" data-toggle="tab"><?php echo $form_grup['nama_kategori'] ?> </a></li>
                  <?} ?>
                   
                </ul>
                <div class="tab-content">
                <?php 
                  $y = 0;
                  while($form_grup_det = mysql_fetch_array($sql_grupform2)){$y++;
                    if($form_grup_det['kode_kategoripertanyaan'] != 'KP007' && $form_grup_det['kode_kategoripertanyaan'] != 'KP006' && $form_grup_det['kode_kategoripertanyaan'] != 'KP011'){
                ?>  

                  <div class="tab-pane <?php if($y == 1){ echo 'active';} ?>" id="<?php echo $form_grup_det['kode_kategoripertanyaan'] ?>">
                    <table width="100%" class="form-table">
                      <?php 
                          if($a_pertanyaan[$form_grup_det['kode_kategoripertanyaan']] == '')
                              $a_pertanyaan[$form_grup_det['kode_kategoripertanyaan']] = array();

                       
                          foreach($a_pertanyaan[$form_grup_det['kode_kategoripertanyaan']] as $q){ 
                              $padd = ($q['level']*15)+4;
                             if ($q['level'] == 1) $bold = 'bold';  else $bold = '';
                             
                      ?>
                      <tr>
                          <td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:<?php echo $padd; ?>px;font-weight:<?php echo $bold; ?>"><?php echo $q['pertanyaan']; ?></td>
                          <td style="padding-left:<?php echo $padd; ?>px;">
                              <?php

                                  $a_itemq = array();

                                  foreach($a_itemanswer as $key_item => $val) {
                                      //echo $val[$q['kode']];
                                      if($val[$q['kode']]) {
                                          $a_itemq[$key_item] = $val[$q['kode']]; // ubah array dr 2 D menjadi array 1 D
                                          //$kodepilihan = $z['kodepilihan'];
                                       }
                                  }//end foreach($a_item as $key_item => $val) {
                          

                                      //print_r($a_result[$q['kode']]['id_ij']);

                                     // echo $a_ress[$q['kode']]['id'];

                                  if($q['id_pj'] == 2){ //TextBox
                                      echo ctrlUi::createTextBox('valtext'.$q['kode'],$a_txtans[$q['kode']]['txt'],'form-input',$q['textboxwidth'],$q['textboxwidth'],true,$add); 
                                  }else if($q['id_pj'] == 3){ //TextArea
                                      echo ctrlUi::createTextArea('valtext'.$q['kode'],$a_txtans[$q['kode']]['txt'],'form-input',$q['textarearow'],$q['textareacol'],true,$add);
                                  }else if($q['id_pj'] == 4){ // Radio Button
                                      echo ctrlUi::createRadioRm('answer'.$q['kode'],$a_itemq,$a_radioans[$q['kode']]['id_r'],true,false,'');
                                  }else if($q['id_pj'] == 5){ // Dropdown / Select
                                      echo ctrlUi::createSelectRm('answer'.$q['kode'],$a_itemq,$a_selectans[$q['kode']]['id'],'form-input',true,$add,true,''); 
                                  }else if($q['id_pj'] == 6){ // CheckBox
                                      echo ctrlUi::createCheckBoxDivRm('answer'.$q['kode'],$a_itemq,$a_result[$q['kode']]['id_ij'],true,false,$add);
                                  }
                                  //print_r($a_itemq);
                                 // echo $a_radioans[$q['kode']]['id_r'];

                                  if($q['kode'] == 'KP004008'){
                              ?>

                              <?php  
                                  }

                              ?>
                              <?php echo $q['text_add']; ?>
                          </td>
                      </tr>
                      <input type="hidden" name="kodepertanyaan[]" id="kodepertanyaan" value="<?php echo $q['kode']; ?>">
                      <? } ?>
                  </table>
                  </div>

                 <? } } ?>
                 <div class="tab-pane <?php if($y == 1){ echo 'active';} ?>" id="KP006">
                    <?php include("form_penunjang.php"); ?>
                  </div>
                  <div class="tab-pane <?php if($y == 1){ echo 'active';} ?>" id="KP007">
                    <?php include("form_radiologi.php"); ?>
                  </div>
                  <div class="tab-pane <?php if($y == 1){ echo 'active';} ?>" id="KP011">
                    <?php include("form_keadaan1.php"); ?>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>



<?php /* Diagnosis Rekam Medis Pasien */ ?>
      <div class="social-box">
          <div class="header">
           Diagnosis
          </div>
          <div class="body">
			<div class="control-group">
              <label class="control-label">Jenis </label>
              <div class="controls">
              
                  <?php echo ctrlUi::createSelect('diagnosa',$a_kodediagnosa,$row['kode_pasien'],'span6',true,'',false);               
				 // } 
			  //else{
				  //echo ctrlUi::createSelect('id_propinsi',$a_propinsi,$row['propinsi'],'span6',true,' onChange="chPropinsi(this.value)"',false);
				  //}
			  ?>
              </div>
           </div>
                         
            <table width="100%" class="form-table">
                <tr>
                    <td class="leftTd" width="20%" style="vertical-align:text-top">Kerja</td>
                    <td>
                        <?php echo ctrlUi::createTextBox('awal1',$row_diag['awal1'],'form-input',30,30,true,''); ?>
                        <input type="hidden" name="diag_awal1" id="diag_awal1" value="<?php echo $row_diag['diag_awal1'] ?>">
                   
                    </td>
                </tr>
                <tr>
                    <td class="leftTd" width="25%" style="vertical-align:text-top">Utama </td>
                    <td>
                        <?php echo ctrlUi::createTextBox('utama',$row_diag['utama'],'form-input',30,30,true,''); ?>
                        <input type="hidden" name="diag_utama" id="diag_utama" value="<?php echo $row_diag['diag_utama'] ?>">
                    </td>
                </tr>
                <tr>
                    <td class="leftTd" style="vertical-align:text-top">Sekunder</td>
                    <td>
                       <?php echo ctrlUi::createTextBox('sekunder1',$row_diag['sekunder1'],'form-input',30,30,true,''); ?>
                       <input type="hidden" name="diag_sekunder1" id="diag_sekunder1" value="<?php echo $row_diag['diag_sekunder1'] ?>">
                        <?php echo ctrlUi::createTextBox('sekunder2',$row_diag['sekunder2'],'form-input',30,30,true,''); ?>
                        <input type="hidden" name="diag_sekunder2" id="diag_sekunder2" value="<?php echo $row_diag['diag_sekunder2'] ?>">
                        <?php echo ctrlUi::createTextBox('sekunder3',$row_diag['sekunder3'],'form-input',30,30,true,''); ?>
                        <input type="hidden" name="diag_sekunder3" id="diag_sekunder3" value="<?php echo $row_diag['diag_sekunder3'] ?>">
                    </td>
                </tr>
                <tr>
                    <td class="leftTd"  style="vertical-align:text-top">Komplikasi  </td>
                    <td>
                       <?php echo ctrlUi::createTextBox('komplikasi1',$row_diag['komplikasi1'],'form-input',30,30,true,''); ?>
                        <input type="hidden" name="diag_komplikasi1" id="diag_komplikasi1" value="<?php echo $row_diag['diag_komplikasi1'] ?>">
                        <?php echo ctrlUi::createTextBox('komplikasi2',$row_diag['komplikasi2'],'form-input',30,30,true,''); ?>
                        <input type="hidden" name="diag_komplikasi2" id="diag_komplikasi2" value="<?php echo $row_diag['diag_komplikasi2'] ?>">
                        <?php echo ctrlUi::createTextBox('komplikasi3',$row_diag['komplikasi3'],'form-input',30,30,true,''); ?>
                         <input type="hidden" name="diag_komplikasi3" id="diag_komplikasi3" value="<?php echo $row_diag['diag_komplikasi3'] ?>">
                    </td>
                </tr>
                
            </table>


         
        </div>
      </div>
<?php /* end of diagnosis rekam medis pasien*/?>

<?php /* Start Of Terapi*/ ?>
      <div class="social-box">
          <div class="header">
           Terapi
          </div>
          <div class="body">
            <div class="control-group">
              <label class="control-label">Tipe Terapi </label>
              <div class="controls">
                <?php echo ctrlUi::createSelect('tipe_terapi',$a_tipeterapi,$row_terapi['tipe_terapi'],'span6',10,20,true,''); ?>
              </div>
            </div>

           <div class="control-group">
              <label class="control-label">Rencana Tindakan </label>
              <div class="controls">
                <?php echo ctrlUi::createTextArea('rencana_tindakan',$row_terapi['rencana_tindakan'],'span6',5,20,true,''); ?>
              </div>
           </div>

           <div class="control-group">
              <label class="control-label">Antibiotik </label>
              <div class="controls">
                <?php echo ctrlUi::createTextBox('antibiotik',$row_terapi['antibiotik'],'span6',100,20,true,''); ?>
              </div>
            </div>

            <div class="control-group">
              <label class="control-label">Analgesik </label>
              <div class="controls">
                <?php echo ctrlUi::createTextBox('analgesik',$row_terapi['analgesik'],'span6',100,20,true,''); ?>
              </div>
            </div>

             <div class="control-group">
              <label class="control-label">Lain-Lain </label>
              <div class="controls">
                <?php echo ctrlUi::createTextBox('lain_lain',$row_terapi['lain_lain'],'span6',100,20,true,''); ?>
              </div>
            </div>


          </div>
      </div>

<?php /* End Of Terapi*/ ?>

    <div class="row-fluid">
      <div class="span12">
      <div class="social-box">
          <div class="header"> 
             <div class="btn-group hidden-phone">
              <a class="btn btn-primary" data-toggle="modal" id="add-row" href="javascript:void(0);" onCLick="addTindakan()" title="Tambah Tindakan"><i class="icon-pencil"></i> Add</a>
             </div>&nbsp;&nbsp;<strong>Tindakan</strong>
             
          </div>
          <div class="body">
             <div id="div_tindakan"></div>
          </div>
        </div>
      </div>
      </div>

      <div class="row-fluid">
      <div class="span12">
      <div class="social-box">
          <div class="header">
             <div class="btn-group hidden-phone">
              <a class="btn btn-primary" data-toggle="modal" id="add-row" href="javascript:void(0);" onCLick="addDiskusi()" title="Tambah Tindakan"><i class="icon-pencil"></i> Add</a>
             </div>&nbsp;&nbsp;<strong>Diskusi</strong>
             
          </div>
          <div class="body">
             <div id="div_diskusi"></div>
          </div>
        </div>
      </div>
      </div>


      <!-- TIndakan -->
      <aside id="myModal" class="modal panoramic hide fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
          <h3>Tambah Tindakan</h3>
        </div>
        <div class="modal-body">
          <div id="pop_dataTindakan"></div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-danger" data-dismiss="modal">Close</button>
          <button class="btn btn-primary" onCLick="simpanPertanyaan()">Save changes</button>
        </div>
      </aside>

      <!-- Diskusi -->
      <aside id="modalDiskusi" class="modal panoramic hide fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
          <h3>Tambah Diskusi</h3>
        </div>
        <div class="modal-body">
          <div id="pop_datadiskusi"></div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-danger" data-dismiss="modal">Close</button>
          <button class="btn btn-primary" onCLick="simpanDiskusi()">Save changes</button>
        </div>
      </aside>






  

      <div class="row-fluid">
      <div class="span6">
      <div class="social-box">
          <div class="header">
             Informasi Tambahan
             
          </div>
          <div class="body">
              <table width="100%" class="form-table">
                <tr>
                    <td class="leftTd">KRS. Tanggal  </td>
                    <td>
                        <?php echo ctrlUi::createDatePicker('tgl_krs',formatDate($row_data['tgl_krs']),'form-input',15,20,true,''); ?>
                    </td>
                </tr>
                <tr>
                    <td class="leftTd">Keadaan Pulang  </td>
                    <td>
                        <?php echo ctrlUi::createSelect('keadaan_plg',$a_keadaanplg,$row_data['keadaan_plg'],'form-input',true,'',true,'none'); ?>
                    </td>
                </tr>
                <tr>
                    <td class="leftTd">Keterangan  </td>
                    <td>
                        <?php echo ctrlUi::createTextArea('keterangan',$row_data['keterangan'],'form-input',6,50,true,''); ?>
                    </td>
                </tr>
            </table>
          </div>
        </div>
      </div>
      <div class="span6">
      <div class="social-box">
          <div class="header">
             Validasi 
             
          </div>
          <div class="body">
              <table width="100%" class="form-table">
                <tr>
                    <td class="leftTd">PPDS</td>
                    <td>
                       <?php echo ctrlUi::createTextBox1('ppds',$row_data['nama_ppd'],'form-input',30,30,true,$add); ?>
                       <input type="hidden" name="val_ppds" id="val_ppds" value="<?php echo $row_data['id_ppds'] ?>" >
                    </td>
                </tr>
                <tr>
                    <td class="leftTd">Senior Supervisor </td>
                    <td>
                        <?php echo ctrlUi::createTextBox1('supervisor',$row_data['nama_supervisor'],'form-input',30,30,true,$add); ?>
                        <input type="hidden" name="id_supervisor" id="id_supervisor" value="<?php echo $row_data['id_supervisor'] ?>">
                    </td>
                </tr>
            </table>
          </div>
        </div>
      </div>


      </div>


  <? } ?>

<div class="form-actions">
<?php
  if($cek_dt == 1 || $key == '' || $_SESSION['ssn_id_hakakses'] == 1 || $_SESSION['ssn_id_hakakses'] == 2){ 
?>
  <button class="btn btn-primary" type="button" onClick="goSave()">Simpan</button>
  <button class="btn btn-danger" type="button">Cancel</button>
  <?php } ?>
  <button class="btn btn-primary" type="button" onCLick="goView()">View</button>
</div>


  <input type="hidden" name="key" id="key" value="<?php echo $_GET['key']; ?>">
  <input type="hidden" name="sub_key" id="sub_key" value="<?php echo $sub_key; ?>">
  <input type="hidden" name="act" id="act" value="<?php echo $_GET['act']; ?>">
    </form>
    <script type="text/javascript">
    	function chKodePasien(kode) {
    		
    		document.getElementById("kode_pasien").value = kode;

    	}
	function chPropinsi(id_propinsi){
      //var id_propinsi = document.getElementById("id_propinsi").value;
  
      $.ajax({
        type: "POST",
        url: "xinc_function.php",
        data: "key=chpropinsi&id_propinsi="+id_propinsi,
        timeout: 50000,
        
        success: function(result) {//alert(result);
          $("#kab").hide();
          $("#kab_ajax").html(result);
        },
        
        error: function(obj,err) {
          if(err == "timeout") {
            alert("Proses pemuatan data wilayah timeout, coba ulangi sekali lagi.");
          }
        }
      });
    }
    function chKabupaten(id_kabupaten){
      //var id_propinsi = document.getElementById("id_propinsi").value;
  
      $.ajax({
        type: "POST",
        url: "xinc_function.php",
        data: "key=chkabupaten&id_kabupaten="+id_kabupaten,
        timeout: 50000,
        
        success: function(result) {//alert(result);
          $("#kec").hide();
          $("#kec_ajax").html(result);
        },
        
        error: function(obj,err) {
          if(err == "timeout") {
            alert("Proses pemuatan data wilayah timeout, coba ulangi sekali lagi.");
          }
        }
      });
    }
	
	
	

    var listpage = "<?php echo Route::urlAddress('daftar_pasien.php'); ?>"
    var execpage = "page_exec/rekam_medis_exec.php";


     
    //Inisialisasi Javascript Form Rekap Medis
    //Penghitungan Rumus
      $('#valtextKP004007').blur(function() {
            var tb = $("#valtextKP004006").val();
            var bb = $("#valtextKP004007").val();
		
	     var llp =  0.007184 * (bb ^ 0.425) * (tb ^ 0.725);
            var bbmi = bb / ((tb/100)*2);
	    
	     //lp = 0.007184 * (bb ^ 0.425) * (tb ^ 0.725);
            //bmi = bb / ((tb/100)*2);
		
	     lp = llp.toFixed(2);
	     bmi = bbmi.toFixed(2);

            $("#valtextKP004008").val(lp);
            $("#valtextKP004009").val(bmi);
      });

$('#valtextKP004013').blur(function() {
		
            var eye = parseInt($("#valtextKP004011").val());
            var verbal = parseInt( $("#valtextKP004012").val());
			var move = parseInt($("#valtextKP004013").val());
				
	     var gcs1 =  eye+verbal+move;
            	    
	     //lp = 0.007184 * (bb ^ 0.425) * (tb ^ 0.725);
            //bmi = bb / ((tb/100)*2);
		
	      

            $("#valtextKP004010").val(gcs1);
           
      });
//Perhitungan Rumus END--------------------------------


    function goSave(){

      if(confirm("Apakah Anda yakin menyimpan data ini?")){
        arrvar = new Array();
        formattgl = /^(0[1-9]|[1-2][0-9]|3[0-1])-(0[1-9]|1[0-2])-\d{4}$/;
        arrvar[0] = new Array(); 
		arrvar[1] = new Array(); 
		arrvar[2] = new Array();
        arrvar[0][0] = "no_register"; arrvar[1][0] = false; arrvar[2][0] = true;
        arrvar[0][1] = "nama"; arrvar[1][1] = false; arrvar[2][1] = true;
        arrvar[0][2] = "alamat"; arrvar[1][2] = false; arrvar[2][2] = true;
        arrvar[0][3] = "tgl_masukrs"; arrvar[1][3] = formattgl; arrvar[2][3] = true;
        arrvar[0][4] = "jk"; arrvar[1][4] = false; arrvar[2][4] = true;

        
        if(arrCekField(arrvar)){
           goSimpan();
        }

      }

    }

    



    
    getTindakan();

    function getTindakan(){

        var sub_key  = $("#sub_key").val();

        $.ajax({
            type: "POST",
            url: "page_ajax/daftar_tindakan_rm_ajax.php",
            data: {sub_key : sub_key},
            timeout: 20000,
            
            success: function(data) {
                $("#div_tindakan").html(data);
            },
            
            error: function(obj,err) {
                if(err == "timeout") {
                    alert("Proses pemuatan data timeout, coba ulangi sekali lagi.");
                }
            }
        });
    }

    function addTindakan(){
      
      var key = $("#sub_key").val();
     // alert(key);
     // var detail_data = $("#frm_detail").serializeArray();

       $('#myModal').modal('show');

        $.ajax({
            type: "POST",
            url: "pop_terapirm.php",
            data: {key : key},
            timeout: 20000,
            
            success: function(data) {
                $("#pop_dataTindakan").html(data);
            },
            
            error: function(obj,err) {
                if(err == "timeout") {
                    alert("Proses pemuatan data timeout, coba ulangi sekali lagi.");
                }
            }
        });
    }

    function goEditTindakan(id_tindakan){
     // alert(id_tindakan);
      var key = $("#sub_key").val();

     // alert(key);
     // var detail_data = $("#frm_detail").serializeArray();

       $('#myModal').modal('show');

        $.ajax({
            type: "POST",
            url: "pop_terapirm.php",
            data: {key : key, id_tindakan : id_tindakan},
            timeout: 20000,
            
            success: function(data) {
                $("#pop_dataTindakan").html(data);
            },
            
            error: function(obj,err) {
                if(err == "timeout") {
                    alert("Proses pemuatan data timeout, coba ulangi sekali lagi.");
                }
            }
        });
    }


    getDiskusi();

    function getDiskusi(){

        var sub_key  = $("#sub_key").val();

        $.ajax({
            type: "POST",
            url: "page_ajax/daftar_diskusi_rm_ajax.php",
            data: {sub_key : sub_key},
            timeout: 20000,
            
            success: function(data) {
                $("#div_diskusi").html(data);
            },
            
            error: function(obj,err) {
                if(err == "timeout") {
                    alert("Proses pemuatan data timeout, coba ulangi sekali lagi.");
                }
            }
        });
    }

    function addDiskusi(){
      
      var key = $("#sub_key").val();
     // alert(key);
     // var detail_data = $("#frm_detail").serializeArray();

       $('#modalDiskusi').modal('show');

        $.ajax({
            type: "POST",
            url: "pop_datadiskusi.php",
            data: {key : key},
            timeout: 20000,
            
            success: function(data) {
                $("#pop_datadiskusi").html(data);
            },
            
            error: function(obj,err) {
                if(err == "timeout") {
                    alert("Proses pemuatan data timeout, coba ulangi sekali lagi.");
                }
            }
        });
    }

    function goEditDiskusi(id_diskusi){
     // alert(id_diskusi);
      var key = $("#sub_key").val();

     // alert(key);
     // var detail_data = $("#frm_detail").serializeArray();

       $('#modalDiskusi').modal('show');

        $.ajax({
            type: "POST",
            url: "pop_datadiskusi.php",
            data: {key : key, id_diskusi : id_diskusi},
            timeout: 20000,
            
            success: function(data) {
                $("#pop_datadiskusi").html(data);
            },
            
            error: function(obj,err) {
                if(err == "timeout") {
                    alert("Proses pemuatan data timeout, coba ulangi sekali lagi.");
                }
            }
        });
    }
    function goDeleteDiskusi(id_diskusi){
        if(confirm("Apakah anda yakin untuk menghapus data ini?"))  { 
            $.ajax({	
                type: "POST",
                data: {act_diskusi: 'delete', id_diskusi : id_diskusi},
                url: "page_exec/detail_pop_diskusi_exec.php",
                timeout: 20000,
                
                success: function(data) { alert(data);
                    getDiskusi();
                }
            });
        }
    }
    function goDeleteTindakan(id_tindakan){
        if(confirm("Apakah anda yakin untuk menghapus data ini?"))  { 
            $.ajax({
                type: "POST",
                data: {act_tindakan: 'delete', id_tindakan: id_tindakan},
                url: "page_exec/detail_pop_tindakan_exec.php",
                timeout: 20000,
                
                success: function(data) { alert(data);
                    getTindakan();
                }
            });
        }
    }

/* function goDelete(id_user){
        if(confirm("Apakah anda yakin untuk menghapus data ini?"))  { 
            $.ajax({
                type: "POST",
                data: {act: 'delete', id_user: id_user},
                url: "page_exec/detail_user_exec.php",
                timeout: 20000,
                
                success: function(data) { alert(data);
                   // getTindakan();
                }
            });
        }
    }*/

    function viewImage(){
        var k = document.getElementById("key").value;
        var s = document.getElementById("sub_key").value;
        win = window.open("pop_imgmapper.php?key="+k+"&sub_key="+s,"popup_mapper","width=740,height=450,scrollbars=1,top=100,left=100");
        win.focus();
    }


    // AutoComplete Diagnosa
    $("#awal1").autocomplete({
        source: "cari_diagnosis.php",
        minLength: 1,
        select: function(event, ui) {
            $('#awal1').val(ui.item.value);
            $('#diag_awal1').val(ui.item.iddiagnosa);
        }
    });
    $("#awal2").autocomplete({
        source: "cari_diagnosis.php",
        minLength: 1,
        select: function(event, ui) {
            $('#awal2').val(ui.item.value);
            $('#diag_awal2').val(ui.item.iddiagnosa);
        }
    });
    $("#awal3").autocomplete({
        source: "cari_diagnosis.php",
        minLength: 1,
        select: function(event, ui) {
            $('#awal3').val(ui.item.value);
            $('#diag_awal3').val(ui.item.iddiagnosa);
        }
    });
    $("#utama").autocomplete({
        source: "cari_diagnosis.php",
        minLength: 1,
        select: function(event, ui) {
            $('#utama').val(ui.item.value);
            $('#diag_utama').val(ui.item.iddiagnosa);
        }
    });

     $("#sekunder1").autocomplete({
        source: "cari_diagnosis.php",
        minLength: 1,
        select: function(event, ui) {
            $('#sekunder1').val(ui.item.value);
            $('#diag_sekunder1').val(ui.item.iddiagnosa);
        }
    });
    $("#sekunder2").autocomplete({
        source: "cari_diagnosis.php",
        minLength: 1,
        select: function(event, ui) {
            $('#sekunder2').val(ui.item.value);
            $('#diag_sekunder2').val(ui.item.iddiagnosa);
        }
    });
    $("#sekunder3").autocomplete({
        source: "cari_diagnosis.php",
        minLength: 1,
        select: function(event, ui) {
            $('#sekunder3').val(ui.item.value);
            $('#diag_sekunder3').val(ui.item.iddiagnosa);
        }
    });

     $("#komplikasi1").autocomplete({
        source: "cari_diagnosis.php",
        minLength: 1,
        select: function(event, ui) {
            $('#komplikasi1').val(ui.item.value);
            $('#diag_komplikasi1').val(ui.item.iddiagnosa);
        }
    });
    $("#komplikasi2").autocomplete({
        source: "cari_diagnosis.php",
        minLength: 1,
        select: function(event, ui) {
            $('#komplikasi2').val(ui.item.value);
            $('#diag_komplikasi2').val(ui.item.iddiagnosa);
        }
    });
    $("#komplikasi3").autocomplete({
        source: "cari_diagnosis.php",
        minLength: 1,
        select: function(event, ui) {
            $('#komplikasi3').val(ui.item.value);
            $('#diag_komplikasi3').val(ui.item.iddiagnosa);
        }
    });

$("#ppds").autocomplete({
        source: "cari_ppd.php",
        minLength: 1,
        select: function(event, ui) {
            $('#ppds').val(ui.item.value);
            $('#val_ppds').val(ui.item.id_ppd);
        }
    });

$("#supervisor").autocomplete({
        source: "cari_supervisor.php",
        minLength: 1,
        select: function(event, ui) {
            $('#supervisor').val(ui.item.value);
            $('#id_supervisor').val(ui.item.id_user);
        }
    });




    function goView(){
        var key = document.getElementById("key").value;
        var sub_key = document.getElementById("sub_key").value;
        
        //document.getElementById("key").value = id;
        //document.getElementById("frm_detail").action = "view_test.php?key="+key+"&sub_key="+sub_key+"&act=view";
        //document.getElementById("frm_detail").target = "_blank";
        //document.getElementById("frm_detail").method = "POST";
        //document.getElementById("frm_detail").submit();
        
		window.open("view_test.php?key="+key+"&sub_key="+sub_key+"&act=view","_blank");
    }
    
	var tgllahir = $('#tgllahir').val();
    
    	if(tgllahir != ''){
      	var thn = tgllahir.substr(6,4);
      	var bln = Number(tgllahir.substr(3,2))-1;
     	var hri = tgllahir.substr(0,2);
      	var hasil = thn+bln+hri;

    

      	var today=new Date();
      	var age=today.getFullYear()-thn;
      	if(today.getMonth()<bln || (today.getMonth()==bln && today.getDate()<hri)){age--;}
      	$('#umur').val(age);
    	}

	function HitungUmur(tgl){

      	var thn = tgl.substr(6,4);
     	var bln = Number(tgl.substr(3,2))-1;
      	var hri = tgl.substr(0,2);
       var hasil = thn+bln+hri;    

      	var today=new Date();
      	var age=today.getFullYear()-thn;
      	if(today.getMonth()<bln || (today.getMonth()==bln && today.getDate()<hri)){age--;}
      	$('#umur').val(age);

   	}
</script>