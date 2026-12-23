  <?php 
    include("must_index.php");



        $a_jeniskelamin = arrJenisKelamin();
    $a_kelas = arrKelas();
    $a_keadaanplg = arrKeadaanPlg();
    $a_tipeterapi = arrTipeTerapi();

    $sql_grupform = $db->exec_sql("select * from rm_kategoripertanyaan where (1=1) and kode_kategoripertanyaan != 'KP007' and kode_kategoripertanyaan !='KP006' and kode_kategoripertanyaan !='KP011' and kode_kategoripertanyaan !='KP010' order by urutan");
    $sql_grupform2 = $db->exec_sql("select * from rm_kategoripertanyaan where (1=1) and kode_kategoripertanyaan != 'KP007' and kode_kategoripertanyaan !='KP006' and kode_kategoripertanyaan !='KP011' and kode_kategoripertanyaan !='KP010' order by urutan");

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
        LEFT JOIN uro_diagnosa dk3 ON dk3.id_diagnosa = d.diag_komplikasi3");
        $row_diag = mysql_fetch_array($sql_diag);
	
	
	
    $sql_pertanyaan = "select * FROM rm_itemjawaban ij 
LEFT JOIN rm_tipejawaban tj ON ij.id_tj = tj.id_tj 
LEFT JOIN rm_pertanyaan p ON p.kode_tj = tj.id_tj 
WHERE tj.id_pj > 4 GROUP BY kode_pertanyaan order by infoleft ";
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
            $a_itemanswer[$row_item['id_ij']][$row_p['kode_pertanyaan']] = $row_item['valstring'];
           
           
        }

    }
  ?>
    <!-- BEGIN CONTENT CONTANER -->
<form id='frm_tbl_data' name='frm_tbl_data' class="form-horizontal" action='javascript:void(null)' onsubmit='show_data(); return false;'>
<div class="container-fluid">
      <div class="row-fluid">
        <div class="span12">
          <h3 class="page-title">
            Cari Pasien
          </h3>
      <!-- BEGIN BREADCRUMBS -->
      <ul class="breadcrumb">
          <li>
              <i class="icon-home"></i><a href="?p=cari_pasien">Cari Pasien</a>
          </li>
      </ul>
      <!-- END BREADCRUMBS -->
        </div>
      </div>
      <div class="row-fluid">
      <div class="span12">
      <div class="social-box">
          <div class="header">
             Filter Pasien
          </div>
          <div class="body">
              <div class="control-group">
                <label class="control-label">Tanggal Awal</label>
                <div class="controls">
                  <?php echo ctrlUi::createDatePicker('tgl_awal',formatDate($row['tgl_awal']),'span2',15,20,true,''); ?>
                </div>
              </div>
              <div class="control-group">
                <label class="control-label">Tanggal Akhir</label>
                <div class="controls">
                  <?php echo ctrlUi::createDatePicker('tgl_akhir',formatDate($row['tgl_akhir']),'span2',15,20,true,''); ?>
                </div>
              </div>
              
          </div>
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
                    if($form_grup_det['kode_kategoripertanyaan'] != 'KP007' && $form_grup_det['kode_kategoripertanyaan'] != 'KP006' && $form_grup_det['kode_kategoripertanyaan'] != 'KP011' && $form_grup_det['kode_kategoripertanyaan'] != 'KP010'){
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

                                  if($q['id_pj'] == 4){ // Radio Button
                                      echo ctrlUi::createRadio('answer'.$q['kode'],$a_itemq,$a_selectans[$q['kode']]['id'],true,false,'');
                                  }else if($q['id_pj'] == 5){ // Dropdown / Select
                                      echo ctrlUi::createSelect('answer'.$q['kode'],$a_itemq,$a_selectans[$q['kode']]['id'],'form-input',true,$add,true,''); 
                                  }else if($q['id_pj'] == 6){ // CheckBox
                                      echo ctrlUi::createCheckBoxDiv('answer'.$q['kode'],$a_itemq,$a_result[$q['kode']]['id_ij'],true,false,$add);
                                  }
                                  //print_r($a_itemq);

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
                  <div class="social-box"><br/>
          <div class="header">
           <strong>Diagnosis</strong>
          </div>
          <div class="body">

                         
            <table width="100%" class="form-table">
                <tr>
                    <td class="leftTd" width="20%" style="vertical-align:text-top">Silakan Ketik Kata yang dimaksud</td>
                    <td>
                        <?php echo ctrlUi::createTextBox('awal1','','form-input',30,30,true,''); ?>
                        <!--<input type="hidden" name="diag_awal1" id="diag_awal1" value="<?php //echo $row_diag['diag_awaaaaal1'] ?>">-->
                    </td>
                </tr>
            </table>


         
        </div>
      </div>
                </div>
              </div>
            </div>

            <div class="form-actions">
              <button class="btn btn-primary" type="button" onClick="goView()">Lihat Data</button>
              <button class="btn btn-danger" type="button" onClick="goReset()">Reset</button>
            </div>
        </div>
      </div>
      </div>

      <div id="view_laporan"></div>

</div>
    <input type="hidden" name="key" id="key">
    <input type="hidden" name="act" id="act">
    <input type="hidden" name="p" id="p" value="list">
    <input type='hidden' name='page' id='page' value='1'>
    <input type='hidden' name='sort_column' id='sort_column' value=''>
</form>
<!-- END CONTENT CONTAINER -->

<script type="text/javascript">
    var detailpage = "<?php echo Route::urlAddress('detail_diagnosa.php') ?>";
    var ajaxpage = 'page_ajax/daftar_diagnosa_ajax.php';
    var execpage = "page_exec/detail_diagnosa_exec.php";

    //alert(detailpage);

    function goView(){
      var detail_data = $("#frm_tbl_data").serializeArray();

     // alert(id_ppd);
      $.ajax({
            type: "POST",
            data: detail_data,
            url: "page_ajax/cari_pasien_ajax.php",
            timeout: 20000,
            
            success: function(data) {
                $("#view_laporan").html(data);
            },
            
            error: function(obj,err) {
                if(err == "timeout") {
                    alert("Proses pemuatan data timeout, coba ulangi sekali lagi.");
                }
            }
        });

    }

    function goDetailRm(id_pasien,id_rm){
        window.open("detail_pasien.php?key="+id_pasien+"&sub_key="+id_rm,"_blank");
    }

    function goExportPDF(){
        document.getElementById("frm_tbl_data").target = "_blank";
        document.getElementById("frm_tbl_data").method = "post";
        document.getElementById("frm_tbl_data").action = 'export_laporan_rmpasien.php';
        document.getElementById("frm_tbl_data").submit();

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
    /*$("#awal2").autocomplete({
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
    });*/
</script>