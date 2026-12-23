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
            <form id='frm_detail' name='frm_detail' action='javascript:void(null)'  class="form-horizontal">
             
            <div class="control-group">
              <label class="control-label">Jenis Morbiditas <font color="red"> * </font></label>
              <div class="controls">
                <?php echo ctrlUi::createTextBox('nama',$row['nama'],'span6',100,60,true,''); ?>
              </div>
           </div>
           <div class="control-group">
              <label class="control-label">Tipe <font color="red"> * </font></label>
              <div class="controls">
                <?php echo ctrlUi::createSelect('tipe',$a_tipemorbid,$row['tipe'],'span6',true,'',false); ?>
              </div>
           </div>
            <div class="control-group">
              <label class="control-label">Level <font color="red"> * </font></label>
              <div class="controls">
                <?php echo ctrlUi::createSelect('level',$a_levelmorbid,$row['level'],'span6',true,'',false); ?>
              </div>
           </div>
           <div class="control-group">
              <label class="control-label">Level <font color="red"> * </font></label>
              <div class="controls">
                <?php echo ctrlUi::createSelect('nilai',$a_nilaimorbid,$row['nilai'],'span6',true,'',false); ?>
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

   
<!-- END CONTENT CONTAINER -->
<script type="text/javascript">
    var listpage = "<?php echo Route::urlAddress('daftar_morbid.php'); ?>"
    var execpage = "page_exec/detail_morbid_exec.php";

    function goSave(){
        arrvar = new Array();
        formattgl = /^(0[1-9]|[1-2][0-9]|3[0-1])-(0[1-9]|1[0-2])-\d{4}$/;
        arrvar[0] = new Array(); arrvar[1] = new Array(); arrvar[2] = new Array();
        arrvar[0][0] = "nama"; arrvar[1][0] = false; arrvar[2][0] = true;
        arrvar[0][1] = "tipe"; arrvar[1][1] = false; arrvar[2][1] = true;
        arrvar[0][2] = "level"; arrvar[1][2] = false; arrvar[2][2] = true;
        arrvar[0][3] = "nilai"; arrvar[1][3] = false; arrvar[2][3] = true;

        

        
        if(arrCekField(arrvar)){
           goSimpan();
        }

    }
</script>