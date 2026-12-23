  <?php 
    include("must_index.php");
  ?>
    <!-- BEGIN CONTENT CONTANER -->
<form id='frm_tbl_data' name='frm_tbl_data' class="form-horizontal" action='javascript:void(null)' onsubmit='show_data(); return false;'>
<div class="container-fluid">
      <div class="row-fluid">
        <div class="span12">
          <h3 class="page-title">
            Laporan Rekam Medis Pasien
          </h3>
      <!-- BEGIN BREADCRUMBS -->
      <ul class="breadcrumb">
          <li>
              <i class="icon-home"></i><a href="?p=laporan_morbiditas_ppd">Laporan Rekam Medis Pasien</a>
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
            <div class="alert alert-error" id="msgbox" style="display:none;">
            <button data-dismiss="alert" class="close" type="button">×</button>
            <strong>PERHATIAN!!!</strong> Tanggal Awal dan Akhir Harus terisi.
          </div>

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
              <div class="control-group">
              <label class="control-label">Umur</label>
              <div class="controls">
                  <select name="usia1" class="" id="usia1">
                      <option value="All">Semua</option>
                      <?php
                      $usia = range(0,100);
                      foreach($usia as $umur){
                          ?>
                          <option value="<?= $umur?>"><?= $umur;?></option>
                      <?php }?>
                  </select>
                  sampai
                  <select name="usia2" class="" id="usia2">
                      <option value="All">Semua</option>
                      <?php
                      $usia = range(0,100);
                      foreach($usia as $umur){
                          ?>
                          <option value="<?= $umur?>"><?= $umur;?></option>
                      <?php }?>
                  </select>
                  Jenis Kelamin
                  <select name="kelamin" id="kelamin">
                      <option value="All">Semua</option>
                      <option value="p">Perempuan</option>
                      <option value="l">Laki-laki</option>
                  </select>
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


       arrvar = new Array();
        formattgl = /^(0[1-9]|[1-2][0-9]|3[0-1])-(0[1-9]|1[0-2])-\d{4}$/;
        arrvar[0] = new Array(); arrvar[1] = new Array(); arrvar[2] = new Array();
        arrvar[0][0] = "tgl_awal"; arrvar[1][0] = false; arrvar[2][0] = true;
        arrvar[0][1] = "tgl_akhir"; arrvar[1][1] = false; arrvar[2][1] = true;
       

        
        if(arrCekField(arrvar)){
           var detail_data = $("#frm_tbl_data").serializeArray();

           // alert(id_ppd);
            $.ajax({
                  type: "POST",
                  data: detail_data,
                  url: "page_ajax/detail_laporan_rmpasien_ajax.php",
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

    /*
     $("#nama_ppd").autocomplete({
        source: "cari_ppd.php",
        minLength: 1,
        select: function(event, ui) {
            $('#nama_ppd').val(ui.item.value);
            $('#id_ppd').val(ui.item.id_ppd);
        }
    });
  */
</script>