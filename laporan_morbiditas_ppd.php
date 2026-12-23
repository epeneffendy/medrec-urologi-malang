  <?php 
    include("must_index.php");
  ?>
    <!-- BEGIN CONTENT CONTANER -->
<form id='frm_tbl_data' name='frm_tbl_data' action='javascript:void(null)' onsubmit='show_data(); return false;'>
<div class="container-fluid">
      <div class="row-fluid">
        <div class="span12">
          <h3 class="page-title">
            Laporan Morbiditas PPDS
          </h3>
      <!-- BEGIN BREADCRUMBS -->
      <ul class="breadcrumb">
          <li>
              <i class="icon-home"></i><a href="?p=laporan_morbiditas_ppd">Laporan Morbiditas PPDS</a>
          </li>
      </ul>
      <!-- END BREADCRUMBS -->
        </div>
      </div>
      <div class="row-fluid">
      <div class="span12">
      <div class="social-box">
        <div class="alert alert-error" id="msgbox" style="display:none;">
            <button data-dismiss="alert" class="close" type="button">×</button>
            <strong>PERHATIAN!!!</strong> Data tidak ada.
          </div>

          <div class="header">
             Nama PPDS :   <input type="text" name="nama_ppd" id="nama_ppd" aria-controls="editable"> 
             <input type="hidden" name="id_ppd" id="id_ppd"> 
             <img src="assets/img/icons/stuttgart-icon-pack/16x16/search.png" onClick="goView()"> 
          </div>
          <div class="body">
              <div id="view_laporan"></div>
          </div>
        </div>
      </div>
      </div>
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
      var id_ppd = $("#id_ppd").val();

       arrvar = new Array();
        formattgl = /^(0[1-9]|[1-2][0-9]|3[0-1])-(0[1-9]|1[0-2])-\d{4}$/;
        arrvar[0] = new Array(); arrvar[1] = new Array(); arrvar[2] = new Array();
        arrvar[0][0] = "nama_ppd"; arrvar[1][0] = false; arrvar[2][0] = true;
        arrvar[0][1] = "id_ppd"; arrvar[1][1] = false; arrvar[2][1] = true;
       
        

        
        if(arrCekField(arrvar)){

             // alert(id_ppd);
              $.ajax({
                    type: "POST",
                    data: {key: id_ppd},
                    url: "page_ajax/detail_laporan_ppd_ajax.php",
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

     function goExportPDF(){
        document.getElementById("frm_tbl_data").target = "_blank";
        document.getElementById("frm_tbl_data").method = "post";
        document.getElementById("frm_tbl_data").action = 'export_laporan_morbiditas_ppd.php';
        document.getElementById("frm_tbl_data").submit();

    }


     $("#nama_ppd").autocomplete({
        source: "cari_ppd.php",
        minLength: 1,
        select: function(event, ui) {
            $('#nama_ppd').val(ui.item.value);
            $('#id_ppd').val(ui.item.id_ppd);
        }
    });
</script>