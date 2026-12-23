  <?php 
    include("must_index.php");

     $a_statusdiagnosa = arrStatusDiagnosa();
   
    $p_data = "Diagnosa";



    $key = $_POST['key'];

    if($key != ''){
        $sql = $db->exec_sql("select * from uro_diagnosa where id_diagnosa = '$key'");

        $row = mysql_fetch_array($sql);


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
              <i class="icon-home"></i><a href="?p=daftar_diagnosa">Daftar Diagnosa</a> >  <?php echo $page_title; ?>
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
              <label class="control-label">ICD. <font color="red"> * </font></label>
              <div class="controls">
                <?php echo ctrlUi::createTextBox('icd',$row['icd'],'span6',10,20,true,''); ?>
              </div>
           </div>
           <div class="control-group">
              <label class="control-label">Nama <font color="red"> * </font></label>
              <div class="controls">
                <?php echo ctrlUi::createTextBox('nama',$row['nama'],'span6',100,70,true,''); ?>
              </div>
           </div>
           <div class="control-group">
              <label class="control-label">Asal</label>
              <div class="controls">
                 <?php echo ctrlUi::createSelect('asal',$a_statusdiagnosa,$row['asal'],'span6',true,'',true,'none'); ?>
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
    var listpage = "<?php echo Route::urlAddress('daftar_diagnosa.php'); ?>"
    var execpage = "page_exec/detail_diagnosa_exec.php";

    function goSave(){
        arrvar = new Array();
        formattgl = /^(0[1-9]|[1-2][0-9]|3[0-1])-(0[1-9]|1[0-2])-\d{4}$/;
        arrvar[0] = new Array(); arrvar[1] = new Array(); arrvar[2] = new Array();
        arrvar[0][0] = "icd"; arrvar[1][0] = false; arrvar[2][0] = true;
        arrvar[0][1] = "nama"; arrvar[1][1] = false; arrvar[2][1] = true;

        

        
        if(arrCekField(arrvar)){
           goSimpan();
        }

    }
</script>