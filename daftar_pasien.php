  <?php 
    include("must_index.php");

  ?>
    <!-- BEGIN CONTENT CONTANER -->
<form id='frm_tbl_data' name='frm_tbl_data' action='javascript:void(null)' onsubmit='show_data(); return false;'>
<div class="container-fluid">
      <div class="row-fluid">
        <div class="span12">
          <h3 class="page-title">
            Daftar Pasien
          </h3>
      <!-- BEGIN BREADCRUMBS -->
      <ul class="breadcrumb">
          <li>
              <i class="icon-home"></i><a href="?p=daftar_pasien">Daftar Pasien</a>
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
              <strong>Pencarian:</strong>
              
			  Nama <input type="text" name="cari_nama" id="cari_nama" aria-controls="editable">
			  Alamat <input type="text" name="cari_alamat" id="cari_alamat" aria-controls="editable">
			  Umur <input type="text" name="cari" id="cari" aria-controls="editable">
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
    <input type="hidden" name="id_tipe" id="id_tipe">
</form>
<!-- END CONTENT CONTAINER -->
<script type="text/javascript">
    var dtpage = "detail_pasien.php";
    var detailpage = "detail_pasien.php";
    var ajaxpage = 'page_ajax/daftar_pasien_ajax.php';
    var rm_page = 'detail_pasien_rm.php';
	var execpage = "page_exec/detail_pasien_exec.php";
    
	show_data();


    function goDetail(id){
        //alert(id);
        document.getElementById("key").value = id;
        document.getElementById("frm_tbl_data").action = dtpage+"?key="+id;
        document.getElementById("frm_tbl_data").target = "_blank";
        document.getElementById("frm_tbl_data").method = "POST";
        document.getElementById("frm_tbl_data").submit();
    }

   function goDelete(id){
       //alert(id);
	   var r=confirm("Anda Yakin Menghapus Pasien ini?");
	   if(r==true){
        document.getElementById("key").value = id;
		document.getElementById("act").value = "delete";
		document.getElementById("frm_tbl_data").method = "post";
		document.getElementById("frm_tbl_data").action = execpage+"?key="+id;
		document.getElementById("frm_tbl_data").submit();
		}
		else{return false;}
    }

    function goRekamMedis(id){
       
        $.ajax({
            type: "POST",
            data: {key: id},
            url: rm_page,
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

</script>