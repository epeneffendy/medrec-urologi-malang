  <?php 
    include("must_index.php");
  ?>
    <!-- BEGIN CONTENT CONTANER -->
<form id='frm_tbl_data' name='frm_tbl_data' action='javascript:void(null)' onsubmit='show_data(); return false;'>
<div class="container-fluid">
      <div class="row-fluid">
        <div class="span12">
          <h3 class="page-title">
            Daftar Kegiatan Ilmiah
          </h3>
      <!-- BEGIN BREADCRUMBS -->
      <ul class="breadcrumb">
          <li>
              <i class="icon-home"></i><a href="?p=daftar_kegiatan_ilmiah">Daftar Kegiatan Ilmiah</a>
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
              <a class="btn btn-primary" id="add-row" onClick="addData()"><i class="icon-pencil"></i> Add</a>
             </div>
             
          </div>
          <div class="body">
            <label>
              Search:
              <input type="text" name="cari" id="cari" aria-controls="editable"> 
              <img src="assets/img/icons/stuttgart-icon-pack/16x16/search.png" onClick="goFilter()"> 
              <img src="assets/img/icons/stuttgart-icon-pack/16x16/refresh.png" onClick="reset_filter_search()">

              </label>
            <div id='div_tbl_data' class='div_tbl_data'></div>
            <div id='div_pager' class='div_pager'></div>
            

          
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

<!-- sample modal content -->
      <aside id="myModal" class="modal panoramic hide fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
          <h3>Kegiatan Ilmiah</h3>
        </div>
        <div class="modal-body">
          <div id="pop_data"></div>
        </div>
        
      </aside>


<!-- END CONTENT CONTAINER -->
<script type="text/javascript">
    var detailpage = "<?php echo Route::urlAddress('detail_kegiatan_ilmiah.php') ?>";
    var ajaxpage = 'page_ajax/daftar_kegiatan_ilmiah_ajax.php';

    show_data();


    function goDetail(id){

        $('#myModal').modal('show');

         $.ajax({
            type: "POST",
            data: {mode: 'detail_popup', key: id},
            url: "detail_kegiatan_ilmiah_pop.php",
            timeout: 20000,
            
            success: function(data) {
                $("#pop_data").html(data);
            },
            
            error: function(obj,err) {
                if(err == "timeout") {
                    alert("Proses pemuatan data timeout, coba ulangi sekali lagi.");
                }
            }
        });
    }

</script>