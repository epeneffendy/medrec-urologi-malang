  <?php 
    include("must_index.php");


    $sql_hakakses = $db->exec_sql("select * from mr_hakakses where (1=1)");
    $a_hakakses = array();
    while($rw = mysql_fetch_array($sql_hakakses)){
        $a_hakakses[$rw['id_hakakses']] = $rw['nama_hakakses'];
    }
  ?>
    <!-- BEGIN CONTENT CONTANER -->
<form id='frm_tbl_data' name='frm_tbl_data' action='javascript:void(null)' onsubmit='show_data(); return false;'>
<div class="container-fluid">
      <div class="row-fluid">
        <div class="span12">
          <h3 class="page-title">
            Daftar User
          </h3>
      <!-- BEGIN BREADCRUMBS -->
      <ul class="breadcrumb">
          <li>
              <i class="icon-home"></i><a href="?p=daftar_user">Daftar User</a>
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
              <?php echo ctrlUi::createSelect('fill_tipe',$a_hakakses,'','form-input',true,'onChange="fillTipe(this.value)"',true,'Pilih Tipe'); ?>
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
    <input type="hidden" name="id_hakakses" id="id_hakakses">
</form>
<!-- END CONTENT CONTAINER -->
<script type="text/javascript">
    var detailpage = "<?php echo Route::urlAddress('detail_user.php') ?>";
    var ajaxpage = 'page_ajax/daftar_user_ajax.php';
     var execpage = "page_exec/detail_user_exec.php";
     
    function fillTipe(id_hakakses){
        document.getElementById("id_hakakses").value = id_hakakses;

        show_data();
    }
    show_data();
</script>