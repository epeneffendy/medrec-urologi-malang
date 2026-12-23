<?php 
    include('must_index.php');

    $a_tipekegiatan = arrTipeKegiatanIlmiah();
    $a_lingkupkegiatan = arrLingkupKegiatan();
    $a_tipeseminar = arrTipeSeminar();
    $a_lulus = arrLulus();

    $p_data = "Kegiatan Ilmiah";



    $key = $_POST['key'];

    if($key != ''){
        $sql = $db->exec_sql("select ki.*, p.id_ppd, u.nama, pas.nama as nama_pasien, ki.id_pasien FROM uro_kegiatanilmiah ki, uro_ppd p, mr_user u , pasien pas
        WHERE ki.id_ppd = p.id_ppd 
        AND p.id_user = u.id_user 
        and pas.id_pasien = ki.id_pasien 
        and id_kegiatanilmiah = '$key'");

        $row = mysql_fetch_array($sql);

        if($_SESSION['ssn_id_hakakses'] == '3'){
            $read = 'readonly';
        }

        $page_title = 'Edit '.$p_data;
    }else{
        $page_title = 'Tambah '.$p_data;
    }
?>
    <!-- BEGIN CONTENT CONTANER -->


 
<div class="container-fluid">
      <div class="row-fluid">

        <div class="span12">
          <h3 class="page-title">
            <?php echo $page_title; ?>
          </h3>
      <!-- BEGIN BREADCRUMBS -->
      <ul class="breadcrumb">
          <li>
              <i class="icon-home"></i><a href="?p=daftar_kegiatan_ilmiah">Daftar Kegiatan Ilmiah</a> >  <?php echo $page_title; ?>
          </li>
      </ul>
      <!-- END BREADCRUMBS -->
        </div>
      </div>
      <div class="row-fluid">
      <div class="span12">
      <div class="social-box">

          <div class="header">
             <div class="btn-group hidden-phone">
                <?php echo $page_title; ?>
             </div>
             
          </div>
          <div class="body">
            <form id='frm_detail' name='frm_detail' action='javascript:void(null)'  class="form-horizontal">
              <?php include('alert_input.php'); ?>
             <?php if($_SESSION['ssn_id_hakakses'] == '1'){ ?>
            <div class="control-group">
              <label class="control-label">Nama PPDS <font color="red"> * </font></label>
              <div class="controls">
                <?php echo ctrlUi::createTextBox('nama',$row['nama'],'span6',100,60,true,''); ?>
                <input type="hidden" name="id_ppd" id="id_ppd" value="<?php echo $row['id_ppd'] ?>">
              </div>
           </div>
            <? }else{ ?>
              <div class="control-group">
              <label class="control-label">Nama PPDS <font color="red"> * </font></label>
              <div class="controls">
                <?php echo ctrlUi::createTextBox('nama',getDataPPD('nama'),'span6',40,40,true,$read); ?>
                            <input type="hidden" name="id_ppd" id="id_ppd" value="<?php echo $_SESSION['ssn_id_ppd'] ?>">
              </div>
           </div>
           <?}?>
          <div class="control-group">
              <label class="control-label">Semester <font color="red"> * </font></label>
              <div class="controls">
                <?php echo ctrlUi::createTextBox('semester',$row['semester'],'span6',100,60,true,''); ?>
                
              </div>
           </div>


           <div class="control-group">
              <label class="control-label">Tanggal <font color="red"> * </font></label>
              <div class="controls">
                <?php echo ctrlUi::createDatePicker('tanggal',formatDate($row['tanggal']),'span6',10,10,true,''); ?>
              </div>
           </div>
            <div class="control-group">
              <label class="control-label">Nama Kegiatan - Judul<font color="red"> * </font></label>
              <div class="controls">
                <?php echo ctrlUi::createTextArea('namakegiatan',$row['namakegiatan'],'span6',5,40,true,''); ?>
              </div>
           </div>
           <div class="control-group">
              <label class="control-label">Tipe Kegiatan <font color="red"> * </font></label>
              <div class="controls">
                <?php echo ctrlUi::createSelect('tipekegiatan',$a_tipekegiatan,$row['tipekegiatan'],'span6',true,'onChange="getSi(this.value)"',false,''); ?>
              </div>
           </div>

           <div class="control-group si" <?php if($key == '' or $row['tipekegiatan'] != 'si'){  ?>style="display:none" <?php } ?>>
              <label class="control-label">Lingkup Kegiatan</label>
              <div class="controls">
                <?php echo ctrlUi::createSelect('lingkup',$a_lingkupkegiatan,$row['lingkup'],'span6',true,'',false,''); ?>
              </div>
           </div>

           <div class="control-group si" <?php if($key == '' or $row['tipekegiatan'] != 'si'){  ?>style="display:none" <?php } ?>>
              <label class="control-label">Tipe Seminar</label>
              <div class="controls">
                <?php echo ctrlUi::createSelect('tipeseminar',$a_tipeseminar,$row['tipeseminar'],'span6',true,'',false,''); ?>
              </div>
           </div>

           <div class="control-group p3" <?php if($key == '' or $row['tipekegiatan'] != 'p3'){  ?>style="display:none" <?php } ?>>
              <label class="control-label">Perawat</label>
              <div class="controls">
                <?php echo ctrlUi::createTextBox('perawat',$row['perawat'],'span6',100,60,true,''); ?>
              </div>
           </div>

           <div class="control-group p3" <?php if($key == '' or $row['tipekegiatan'] != 'p3'){  ?>style="display:none" <?php } ?>>
              <label class="control-label">Staff Pengajar</label>
              <div class="controls">
                 <?php echo ctrlUi::createTextBox('staff',$row['staff'],'span6',100,60,true,''); ?>
              </div>
           </div>

            <div class="control-group p3" <?php if($key == '' or $row['tipekegiatan'] != 'p3'){  ?>style="display:none" <?php } ?>>
              <label class="control-label">Pasien</label>
              <div class="controls">
                <?php echo ctrlUi::createTextBox('nama_pasien',$row['nama_pasien'],'span6',100,60,true,''); ?>
                <input type="hidden" name="id_pasien" id="id_pasien" value="<?php echo $row['id_pasien'] ?>">
              </div>
           </div>

           <div class="control-group">
              <label class="control-label">Pre-Test</label>
              <div class="controls">
                <?php echo ctrlUi::createSelect('pretest',$a_lulus,$row['pretest'],'span6',true,'',true,''); ?>
                Nilai
                <?php echo ctrlUi::createTextBox('pretest_nilai',$row['pretest_nilai'],'span2',100,60,true,''); ?>
              </div>
           </div>

           <div class="control-group">
              <label class="control-label">Post-Test </label>
              <div class="controls">
                <?php echo ctrlUi::createSelect('posttest',$a_lulus,$row['posttest'],'span6',true,'',true,''); ?>
                Nilai
                <?php echo ctrlUi::createTextBox('posttest_nilai',$row['posttest_nilai'],'span2',100,60,true,''); ?>
              </div>
           </div>

           <div class="control-group">
              <label class="control-label">Ujian Akhir Stase</label>
              <div class="controls">
                <?php echo ctrlUi::createSelect('uas',$a_lulus,$row['uas'],'span6',true,'',true,''); ?>
                Nilai
                <?php echo ctrlUi::createTextBox('uas_nilai',$row['uas_nilai'],'span2',100,60,true,''); ?>
              </div>
           </div>

           <div class="control-group">
              <label class="control-label">Osce</label>
              <div class="controls">
                <?php echo ctrlUi::createSelect('osce',$a_lulus,$row['osce'],'span6',true,'',true,''); ?>
                Nilai
                <?php echo ctrlUi::createTextBox('osce_nilai',$row['osce_nilai'],'span2',100,60,true,''); ?>
              </div>
           </div>

           <div class="control-group">
              <label class="control-label">Mini Ce-Ex</label>
              <div class="controls">
                <?php echo ctrlUi::createSelect('minice',$a_lulus,$row['minice'],'span6',true,'',true,''); ?>
                Nilai
                <?php echo ctrlUi::createTextBox('minice_nilai',$row['minice_nilai'],'span2',100,60,true,''); ?>
              </div>
           </div>
           


             
          
          </div>
          <div class="form-actions">
              <button type="button" onCLick="goSave()" class="btn btn-primary">Simpan</button>
              <button type="button" onClick="goBatal()" class="btn btn-danger">Batal</button>
           </div>
            <input type="hidden" name="key" id="key" value="<?php echo $key; ?>">
            <input type="hidden" name="act" id="act">
          </form>
        </div>
      </div>
      </div>
</div>


<script type="text/javascript">
    var listpage = "<?php echo Route::urlAddress('daftar_kegiatan_ilmiah.php'); ?>"
    var execpage = "page_exec/detail_kegiatan_ilmiah_exec.php";

    $(function() {
      $(document.body).find("#pretest_nilai,#posttest_nilai,#uas_nilai,#osce_nilai,#minice_nilai").onlyNum({point: true});
    });

   

    function goSave(){
        arrvar = new Array();
        formattgl = /^(0[1-9]|[1-2][0-9]|3[0-1])-(0[1-9]|1[0-2])-\d{4}$/;
        arrvar[0] = new Array(); arrvar[1] = new Array(); arrvar[2] = new Array();
        arrvar[0][0] = "id_ppd"; arrvar[1][0] = false; arrvar[2][0] = true;
        arrvar[0][1] = "nama"; arrvar[1][1] = false; arrvar[2][1] = true;
        arrvar[0][2] = "namakegiatan"; arrvar[1][2] = false; arrvar[2][2] = true;
        arrvar[0][3] = "tanggal"; arrvar[1][3] = false; arrvar[2][3] = true;
        arrvar[0][4] = "semester"; arrvar[1][4] = false; arrvar[2][4] = true;

        

        
        if(arrCekField(arrvar)){
           goSimpan();
        }

    }

    function getSi(val){
        if(val == 'si'){
            $(".si").show();
        }else if(val == 'p3'){
            $(".p3").show();
        }else{
            $(".si").hide();
            $(".p3").hide();
        }
    }
    function popPPD(){
         $.ajax({
            type: "POST",
            data: {mode: 'ppd_pop'},
            url: "pop_ppd.php",
            timeout: 20000,
            
            success: function(data) {
                jQuery.facebox(data);
            },
            
            error: function(obj,err) {
                if(err == "timeout") {
                    alert("Proses pemuatan data timeout, coba ulangi sekali lagi.");
                }
            }
        });
    }

    $("#nama").autocomplete({
        source: "cari_ppd.php",
        minLength: 1,
        select: function(event, ui) {
            $('#nama').val(ui.item.value);
            $('#id_ppd').val(ui.item.id_ppd);
        }
    });

    $("#nama_pasien").autocomplete({
        source: "search_pasien.php",
        minLength: 1,
        select: function(event, ui) {
            $('#nama_pasien').val(ui.item.value);
            $('#id_pasien').val(ui.item.kode_pasien);
        }
    });

    



   

</script>
