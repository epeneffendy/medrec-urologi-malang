<?php 
    include('must_index.php');

    $arr_statusaktif = arrStatusAktif();

    $p_data = "Kategori Pertanyaan ";



    $key = $_POST['key'];

    if($key != ''){
        $sql = $db->exec_sql("select * from rm_kategoripertanyaan where kode_kategoripertanyaan = '$key'");

        $row = mysql_fetch_array($sql);


        $page_title = 'Edit '.$p_data;


       

    }else{
        $page_title = 'Tambah '.$p_data;


        $max_kode = mysql_fetch_array($db->exec_sql("select max(kode_kategoripertanyaan) as kode from rm_kategoripertanyaan"));
        $get_kode = substr($max_kode['kode'], 2,3)+1;

        $row['kode_kategoripertanyaan'] = "KP".str_pad($get_kode, 3,0, STR_PAD_LEFT);
       

    }
?>
    <!-- BEGIN CONTENT CONTANER -->

<div class="container-fluid">
  <form id='frm_detail' name='frm_detail' action='javascript:void(null)'  class="form-horizontal">
      <div class="row-fluid">
        <div class="span12">
          <h3 class="page-title">
            <?php echo $page_title; ?>
          </h3>
      <!-- BEGIN BREADCRUMBS -->
      <ul class="breadcrumb">
          <li>
              <i class="icon-home"></i><a href="?p=daftar_kategoripertanyaan">Daftar Kategori Pertanyaan</a> >  <?php echo $page_title; ?>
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
            
             
            <div class="control-group">
              <label class="control-label">Kode Kategori <font color="red"> * </font></label>
              <div class="controls">
                <?php echo ctrlUi::createTextBox('kode_kategoripertanyaan',$row['kode_kategoripertanyaan'],'span6',10,20,true,'readonly'); ?>
              </div>
           </div>
           <div class="control-group">
              <label class="control-label">Nama Kategori <font color="red"> * </font></label>
              <div class="controls">
                <?php echo ctrlUi::createTextBox('nama_kategori',$row['nama_kategori'],'span6',100,50,true,''); ?>
              </div>
           </div>
            <div class="control-group">
              <label class="control-label">Status </label>
              <div class="controls">
                <?php echo ctrlui::createRadio('status',$arr_statusaktif,$row['status'],'300',true,false,''); ?>
              </div>
           </div>
           
           


             
          
          </div>
          <div class="form-actions">
              <button type="button" onCLick="goSave()" class="btn btn-primary">Simpan</button>
              <button type="button" onClick="goBatal()" class="btn btn-danger">Batal</button>
           </div>
            
        </div>
      </div>
      </div>

      <?php if($key != ''){ ?>
    <div class="row-fluid">
      <div class="span12">
      <div class="social-box">
          <div class="header">
             <div class="btn-group hidden-phone">
              <a class="btn btn-primary" data-toggle="modal" id="add-row" onClick="tambahPertanyaan()"><i class="icon-pencil"></i> Add</a>
             </div>
             
          </div>
          <div class="body">
            <div id="div_pertanyaan">

            </div>
          </div>
        </div>
      </div>
      </div>
  <? } ?>
    <input type="hidden" name="key" id="key" value="<?php echo $key; ?>">
    <input type="hidden" name="act" id="act">
  </form>


</div>

<!-- sample modal content -->
<aside id="myModal" class="modal panoramic hide fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-header">
    <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
    <h3>Tambah Pertanyaan</h3>
  </div>
  <div class="modal-body">
    <div id="pop_data"></div>
  </div>
  <div class="modal-footer">
    <button class="btn btn-danger" data-dismiss="modal">Close</button>
    <button class="btn btn-primary" onCLick="simpanPertanyaan()">Save changes</button>
  </div>
</aside>
                       

<!-- END CONTENT CONTAINER -->
<script type="text/javascript">
    var listpage = "<?php echo Route::urlAddress('daftar_kategoripertanyaan.php'); ?>"
    var execpage = "page_exec/detail_kategoripertanyaan_exec.php";


    var ajaxpage2 = "page_ajax/daftar_pertanyaan_ajax.php";


     var send_data = $("#frm_detail").serializeArray();
        //alert(send_data);
       

    getDetailPertanyaan();

    function getDetailPertanyaan(){

        $.ajax({
            type: "POST",
            url: ajaxpage2,
            data: send_data,
            timeout: 20000,
            
            success: function(data) {
                $("#div_pertanyaan").html(data);
            },
            
            error: function(obj,err) {
                if(err == "timeout") {
                    alert("Proses pemuatan data timeout, coba ulangi sekali lagi.");
                }
            }
        });
    }


    function goSave(){
        arrvar = new Array();
        formattgl = /^(0[1-9]|[1-2][0-9]|3[0-1])-(0[1-9]|1[0-2])-\d{4}$/;
        arrvar[0] = new Array(); arrvar[1] = new Array(); arrvar[2] = new Array();
        arrvar[0][0] = "nama_kategori"; arrvar[1][0] = false; arrvar[2][0] = true;

        if(arrCekField(arrvar)){
           goSimpan();
        }

    }
    function tambahPertanyaan(){
        var key_id = $("#key").val();

        $('#myModal').modal('show');


        $.ajax({
            type: "POST",
            data: {mode: 'tambahpertanyaan', kode_kategoripertanyaan: key_id},
            url: "pop_tambahpertanyaan.php",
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
     function editPertanyaan(key_id2){
        var key_id = $("#key").val();

        $('#myModal').modal('show');

        $.ajax({
            type: "POST",
            data: {mode: 'editPertanyaan', kode_kategoripertanyaan: key_id, key_det : key_id2},
            url: "pop_tambahpertanyaan.php",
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
    function goDeletePop(key_det){
        if(confirm("Apakah anda yakin untuk menghapus data ini?"))  { 
            $.ajax({
                type: "POST",
                data: {act_det: 'delete', key_det: key_det},
                url: "page_exec/detail_pertanyaan_exec.php",
                timeout: 20000,
                
                success: function(data) {alert(data);
                    getDetailPertanyaan();
                }
            });
        }
    }
    function goAddChild(parent_key){
        var key_id = $("#key").val();

        $('#myModal').modal('show');
        
        $.ajax({
            type: "POST",
            data: {mode: 'editPertanyaan', kode_kategoripertanyaan: key_id, parent_key : parent_key},
            url: "pop_tambahpertanyaan.php",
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
