  <?php 
    include("must_index.php");


  ?>
    <!-- BEGIN CONTENT CONTANER -->
<form id='frm_tbl_data' name='frm_tbl_data' action='javascript:void(null)' onsubmit='show_data(); return false;'>
<div class="container-fluid">
      <div class="row-fluid">
        <div class="span12">
          <h3 class="page-title">
            Daftar Kategori Pertanyaan
          </h3>
      <!-- BEGIN BREADCRUMBS -->
      <ul class="breadcrumb">
          <li>
              <i class="icon-home"></i><a href="?p=daftar_diagnosa">Daftar Kategori Pertanyaan</a>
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
<!-- END CONTENT CONTAINER -->
<script type="text/javascript">
    var detailpage = "<?php echo Route::urlAddress('detail_kategoripertanyaan.php') ?>";
    var ajaxpage = 'page_ajax/daftar_kategoripertanyaan_ajax.php';
    var execpage = 'page_exec/detail_kategoripertanyaan_exec.php';

    
    show_data();
</script>