<?php 
    include('must_index.php');

    $a_tipemorbid = arrTipeMorbid();
    $a_levelmorbid = arrLevelMorbid();
    $a_nilaimorbid = arrNilaiMorbid();

    $p_data = "Morbiditas";



    $key = $_POST['key'];

    if($key != ''){
      $sql = $db->exec_sql("select  id_ppd_morbid, pm.tanggal,uraian, pm.id_ppd, u.nama as nama_ppd, pm.id_morbid, m.nama as nama_morbid FROM uro_ppd_morbid  pm, uro_morbid m, uro_ppd p, mr_user u 
      WHERE pm.id_morbid = m.id_morbid 
      AND pm.id_ppd = p.id_ppd
      AND p.id_user = u.id_user and id_ppd_morbid = '$key'");

        $row = mysql_fetch_array($sql);


        $page_title = 'Edit '.$p_data;
    }else{
        $page_title = 'Tambah '.$p_data;
    }


    $sql_morbid = $db->exec_sql("select * from uro_morbid where (1=1) order by nama");
    $a_morbid = array();
    while($rw_morbid = mysql_fetch_array($sql_morbid)){
      $a_morbid[$rw_morbid['id_morbid']] = $rw_morbid['nama'];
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
              <i class="icon-home"></i><a href="?p=daftar_morbiditas">Daftar Morbidditas</a> >  <?php echo $page_title; ?>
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
             <?php include('alert_input.php'); ?>
             <div class="control-group">
              <label class="control-label">Nama PPDS <font color="red"> * </font></label>
              <div class="controls">
                <?php echo ctrlUi::createTextBox('nama',$row['nama_ppd'],'span6',100,60,true,''); ?>
                <input type="hidden" name="id_ppd" id="id_ppd" value="<?php echo $row['id_ppd'] ?>">
              </div>
           </div>
           <div class="control-group">
              <label class="control-label">Tanggal <font color="red"> * </font></label>
              <div class="controls">
                <?php echo ctrlUi::createDatePicker('tanggal',formatDate($row['tanggal']),'span6',100,60,true,''); ?>
              </div>
           </div>
            <div class="control-group">
              <label class="control-label">Tipe Morbid</label>
              <div class="controls">
                <?php echo ctrlUi::createSelect('id_morbid',$a_morbid,$row['id_morbid'],'span6',true,''); ?>
              </div>
           </div>
            <div class="control-group">
              <label class="control-label">Uraian<font color="red"> * </font></label>
              <div class="controls">
                <?php echo ctrlUi::createTextArea('uraian',$row['uraian'],'span6',5,60,true,''); ?>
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
    var listpage = "<?php echo Route::urlAddress('daftar_morbiditas.php'); ?>"
    var execpage = "page_exec/detail_morbiditas_exec.php";

    function goSave(){
        arrvar = new Array();
        formattgl = /^(0[1-9]|[1-2][0-9]|3[0-1])-(0[1-9]|1[0-2])-\d{4}$/;
        arrvar[0] = new Array(); arrvar[1] = new Array(); arrvar[2] = new Array();
        arrvar[0][0] = "nama"; arrvar[1][0] = false; arrvar[2][0] = true;
        arrvar[0][1] = "tanggal"; arrvar[1][1] = false; arrvar[2][1] = true;
        arrvar[0][2] = "id_morbid"; arrvar[1][2] = false; arrvar[2][2] = true;
        arrvar[0][3] = "uraian"; arrvar[1][3] = false; arrvar[2][3] = true;

        

        
        if(arrCekField(arrvar)){
           goSimpan();
        }

    }

     $("#nama").autocomplete({
        source: "cari_ppd.php",
        minLength: 1,
        select: function(event, ui) {
            $('#nama').val(ui.item.value);
            $('#id_ppd').val(ui.item.id_ppd);
        }
    });
</script>