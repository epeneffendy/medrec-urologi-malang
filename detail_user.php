<?php 
    include('must_index.php');

    $a_tipemorbid = arrTipeMorbid();
    $a_levelmorbid = arrLevelMorbid();
    $a_nilaimorbid = arrNilaiMorbid();

    $p_data = "User";



    $key = $_POST['key'];


     $sql_hak = $db->exec_sql("select * from mr_hakakses where (1=1)");
	$a_active=array("1"=>"Aktif", "0"=>"Tidak Aktif");
    $a_hakakses = array();
    $a_hakakses[''] = 'Pilih Hak Akses';
    while($hak = mysql_fetch_array($sql_hak)){
        $a_hakakses[$hak['id_hakakses']] = $hak['nama_hakakses'];
    }



    if($key != ''){
        $sql = $db->exec_sql("select * from mr_user where id_user = '$key'");
        $row = mysql_fetch_array($sql);

        if($row['id_hakakses'] == '3'){
            $sql2 = $db->exec_sql("select * from uro_ppd where id_user = '".$row['id_user']."'");

            $row2 = mysql_fetch_array($sql2);
        }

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
              <i class="icon-home"></i><a href="?p=daftar_user">Daftar User</a> >  <?php echo $page_title; ?>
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
              <label class="control-label">Hak Akses <font color="red"> * </font></label>
              <div class="controls">
                <?php echo ctrlUi::createSelect('id_hakakses',$a_hakakses,$row['id_hakakses'],'form-input',true,'onChange="cekField()"',false); ?>
              </div>
           </div>
           <div class="control-group">
              <label class="control-label">Nama <font color="red"> * </font></label>
              <div class="controls">
               <?php echo ctrlUi::createTextBox('nama',$row['nama'],'form-input',100,70,true,''); ?>
              </div>
           </div>
            <div class="control-group">
              <label class="control-label">Alamat <font color="red"> * </font></label>
              <div class="controls">
                <?php echo ctrlUi::createTextArea('alamat',$row['alamat'],'form-input',5,40,true,''); ?>
              </div>
           </div>
           <div class="control-group">
              <label class="control-label">Tempat Lahir</label>
              <div class="controls">
               <?php echo ctrlUi::createTextBox('tmplahir',$row['tmplahir'],'form-input',100,50,true,''); ?>
              </div>
           </div>
            <div class="control-group">
              <label class="control-label">Tanggal Lahir</label>
              <div class="controls">
               <?php echo ctrlUi::createDatePicker('tgllahir',formatDate($row['tgllahir']),'form-input',10,10,true,''); ?>
              </div>
           </div>
            <div class="control-group">
              <label class="control-label">No. Telp</label>
              <div class="controls">
                <?php echo ctrlUi::createTextBox('notelp',$row['notelp'],'form-input',15,15,true,''); ?>
              </div>
           </div>
            <div class="control-group">
              <label class="control-label">No. Hp</label>
              <div class="controls">
                <?php echo ctrlUi::createTextBox('nohp',$row['nohp'],'form-input',15,15,true,''); ?>
              </div>
           </div>
           <div class="control-group">
              <label class="control-label">Tahun Masuk</label>
              <div class="controls">
                <?php echo ctrlUi::createTextBox('tahunmasuk',$row2['tahunmasuk'],'form-input',5,5,true,''); ?>
              </div>
           </div>
           <div class="control-group">
              <label class="control-label">Semester</label>
              <div class="controls">
               <?php echo ctrlUi::createTextBox('semester',$row2['semester'],'form-input',5,5,true,''); ?>
              </div>
           </div>
           <div class="control-group">
              <label class="control-label">Email</label>
              <div class="controls">
                <?php echo ctrlUi::createTextBox('email',$row['email'],'form-input',100,50,true,''); ?>
              </div>
           </div>
		   <div class="control-group">
              <label class="control-label">Status</label>
              <div class="controls">
                <?php echo ctrlUi::createRadio('status',$a_active,$row['status'],430,true,false,$add); ?>
              </div>
           </div>
            <div class="control-group">
              <label class="control-label">Username  <font color="red"> * </font></label>
              <div class="controls">
                <?php echo ctrlUi::createTextBox('uname',$row['uname'],'form-input',100,50,true,''); ?>
              </div>
           </div>
            <div class="control-group">
              <label class="control-label">Password  <font color="red"> * </font></label>
              <div class="controls">
               <?php echo ctrlUi::createTextBox('pass','','form-input',100,50,true,''); ?>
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

   

<script type="text/javascript">
    var listpage = "<?php echo Route::urlAddress('daftar_user.php'); ?>"
    var execpage = "page_exec/detail_user_exec.php";

    function goSave(){
        arrvar = new Array();
        formattgl = /^(0[1-9]|[1-2][0-9]|3[0-1])-(0[1-9]|1[0-2])-\d{4}$/;
        arrvar[0] = new Array(); arrvar[1] = new Array(); arrvar[2] = new Array();
        arrvar[0][0] = "id_hakakses"; arrvar[1][0] = false; arrvar[2][0] = true;
        arrvar[0][1] = "nama"; arrvar[1][1] = false; arrvar[2][1] = true;
        arrvar[0][2] = "uname"; arrvar[1][2] = false; arrvar[2][2] = true;
        arrvar[0][3] = "email"; arrvar[1][3] = false; arrvar[2][3] = true;
        

        
        if(arrCekField(arrvar)){
           goSimpan();
        }

    }

    function cekField(){
        var hak_akses = $("#id_hakakses").val();

        if(hak_akses == '1' || hak_akses == '2' || hak_akses == '')
            $(".ppd_field").hide();
        else
            $(".ppd_field").show();
    }

    cekField();
</script>
