  <?php 
    include("must_index.php");

  

    $sql_pj = $db->exec_sql("select * from rm_pilihanjawaban where (1=1)");

    $a_pj = array();
    while($pj = mysql_fetch_array($sql_pj)){
        $a_pj[$pj['id_pj']] = $pj['nama_pj'];
    }

  ?>
    <!-- BEGIN CONTENT CONTANER -->
<form id='frm_tbl_data' name='frm_tbl_data' action='javascript:void(null)' onsubmit='show_data(); return false;'>
<div class="container-fluid">
      <div class="row-fluid">
        <div class="span12">
          <h3 class="page-title">
            Daftar Terapi
          </h3>
      <!-- BEGIN BREADCRUMBS -->
      <ul class="breadcrumb">
          <li>
              <i class="icon-home"></i><a href="?p=daftar_diagnosa">Daftar Tipe Jawaban</a>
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
              <?php echo ctrlUi::createSelect('fill_pj',$a_pj,'','span6',true,'onChange="fillPj(this.value)"',true,'Pilih Pilihan '); ?>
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
    <input type="hidden" name="id_tipe" id="id_tipe">
</form>
<!-- END CONTENT CONTAINER -->
<script type="text/javascript">
    var detailpage = "<?php echo Route::urlAddress('detail_tipe_jawaban.php') ?>";
    var ajaxpage = 'page_ajax/daftar_tipe_jawaban_ajax.php';
    function fillPj(id_pj){
        document.getElementById("id_pj").value = id_pj;

        show_data();
    }
    show_data();
</script>