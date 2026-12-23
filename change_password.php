<?php 
    include('must_index.php');

	$sql_info = $db->exec_sql("select u.*, h.nama_hakakses from mr_user u, mr_hakakses h where u.id_hakakses = h.id_hakakses and u.id_user='".$_SESSION['ssn_id_user']."' ");
    $row_info = mysql_fetch_array($sql_info);
	
?>
    <!-- BEGIN CONTENT CONTANER -->

<div class="container-fluid">
  <form onSubmit="return validateForm()" action='page_exec/change_password_exec.php' enctype="multipart/form-data" method='post' name='formku'>
      <div class="row-fluid">
        <div class="span12">
          <h3 class="page-title">
            Ubah Password <?php echo $row_info['nama']?>
          </h3>
      <!-- BEGIN BREADCRUMBS -->
      <ul class="breadcrumb">
          <li>
              <i class="icon-home"></i><a href="index.php"> Beranda</a> > Ubah Password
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
              <label class="control-label">Nama <font color="red"> * </font></label>
              <div class="controls">
                <?php echo ctrlUi::createTextBox('nama',$row_info['nama'],'span6',10,20,true,'readonly'); ?>
              </div>
           </div>
           <div class="control-group">
              <label class="control-label">Password Lama<font color="red"> * </font></label>
              <div class="controls">
			  <?php $pass=decodePwd($row_info['pass']);?>
                <?php echo ctrlUi::createTextBox('passwordlama',$pass,'span6',100,50,true,'readonly'); ?>
              </div>
           </div>
		   <div class="control-group">
              <label class="control-label">Password Baru<font color="red"> * </font></label>
              <div class="controls">
                <input type="password" class="span6" placeholder="Type Password" name="passbaru" id="passbaru">
              </div>
           </div>
            <div class="control-group">
              <label class="control-label">Konfirmasi Password Baru<font color="red"> * </font></label>
              <div class="controls">
                <input type="password" class="span6" placeholder="Confirm Password" name="confpassbaru" id="confpassbaru">
              </div>
           </div>
          </div>
          <div class="form-actions">
              <button type="submit" class="btn btn-primary">Simpan</button>
              <button type="button" onClick="goBatal()" class="btn btn-danger">Batal</button>
           </div>
        </div>
      </div>
      </div>
    <input type="hidden" name="key" id="key" value="<?php echo $key; ?>">
    <input type="hidden" name="act" id="act">
  </form>


</div>
<!-- END CONTENT CONTAINER -->
<script type="text/javascript">
	var execpage = "page_exec/change_password_exec.php";

    var ajaxpage2 = "page_ajax/daftar_pertanyaan_ajax.php";

    var send_data = $("#frm_detail").serializeArray();
        //alert(send_data);

    function validateForm(){
		var newpass=$('#passbaru').val();
		var confnewpass=$('#confpassbaru').val();
		
		if (formku.passbaru.value != formku.confpassbaru.value) 
		{ 
			alert("Password tidak sama");
			return false;
		}
    }
    
</script>
