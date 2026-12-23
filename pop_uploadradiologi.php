<?php
 session_start();

    $mode = htmlspecialchars($_POST['mode']);


    include('includes/configs.php');
    include('includes/db_class.php');
    include('includes/functions.php');
    include('includes/ui_functions.php');
    include('includes/route_functions.php');
    
    date_default_timezone_set('Asia/Jakarta');

    $db = new mysqlDB(db_host, db_un, db_pwd, db_name);

    $p_data = 'Photo Radiologi';
	$a_active=array("1"=>"Aktif", "0"=>"Tidak Aktif");
    $kode_field = $_POST['kode_field'];
    $key = $_POST['key'];

    $id_radiologi = $_POST['id_radiologi'];
    if($id_radiologi != ''){
        $page_title = 'Edit '.$p_data;

        $sql = $db->exec_sql("select * from rm_radiologi where id_radiologi = '$id_radiologi'");
        $row = mysql_fetch_array($sql);

        $kode_field = $row['tipe_radiologi'];
       

    }

    $a_filess = explode(', ',$row['file_radiologi']);

    $rando = mt_rand(0,9999);

?>
<form id='frm_radiologifotoupload' name='frm_radiologifotoupload' method="POST" enctype="multipart/form-data">
<table>
    <tr>
        <td width="14%" style="padding-left:20px;vertical-align:top;" >Tanggal</td>
        <td width="*">
             <?php echo ctrlUi::createDatePicker('tanggal',formatDate($row['tanggal']),'form-input',15,20,true,''); ?>
             <? /*
            <div class="fileupload fileupload-new" data-provides="fileupload">
             
                <div class="fileupload-preview thumbnail" style="width: 200px; height: 150px;"><img src="upload/radiologi/<?php echo $row['file_radiologi'] ?>?<?php echo $rando;?>" /></div>
                
                <div>
                    <span class="btn btn-file">
                        <span class="fileupload-new">Select image</span>
                        <span class="fileupload-exists">Change</span>
                        <input type="file" name="file_radiologi[]" id="file_radiologi" multiple="multiple"/>
                    </span>
                    <a href="#" class="btn fileupload-exists" data-dismiss="fileupload">Remove</a>
                </div>
            </div>
            */ ?>
             <!-- BEGIN DROPZONE SECTION -->
                <div class="row-fluid">
                  <div class="span12">
                    <div class="social-box">
                      <div class="header">
                        <h4>Upload Foto</h4>
                      </div>
                      <div class="body">
                          <div class="fallback">
                             <input type="file" name="file_radiologi[]" id="file_radiologi" multiple="multiple"/>
                             <br>

                            <?php 
                                if($id_radiologi != ''){ 
                                    for($i = 0; $i < count($a_filess); $i++){
                            ?>
                                        <em><?php echo $a_filess[$i]; ?></em><br>
                            <? 
                                    }
                                }

                            ?>
                          </div>
                        
                      </div>
                    </div>
                  </div>
                </div>

            Keterangan : <?php echo ctrlUi::createTextBox('keterangan',$row['keterangan'],'span8',100,20,true,''); ?><br/>
			Status : <?php echo ctrlUi::createRadio('status',$a_active,$row['status'],430,true,false,$add); ?>
        </td>
        
        
      </tr> 
</table>
<input type="hidden" name="id_rekapmedis" id="id_rekapmedis" value="<?php echo $key; ?>">
<input type="hidden" name="tipe_radiologi" id="tipe_radiologi" value="<?php echo $kode_field; ?>">
    <input type="hidden" name="id_radiologi" id="id_radiologi" value="<?php echo $id_radiologi; ?>">
    <input type="hidden" name="act_uploadradiologi" id="act_uploadradiologi">
</form>

<script type="text/javascript">
    
    var execpage_pop = "page_exec/detail_pop_uploadradiologi_exec.php";
    //var tipe_radiologi = $("#tipe_radiologi").val();
    function SimpanPhotoRadiologi(){
        arrvar = new Array();
        formattgl = /^(0[1-9]|[1-2][0-9]|3[0-1])-(0[1-9]|1[0-2])-\d{4}$/;
        arrvar[0] = new Array(); arrvar[1] = new Array(); arrvar[2] = new Array(); arrvar[3] = new Array();
		arrvar[0][0] = "tanggal"; arrvar[1][0] = false; arrvar[2][0] = true; arrvar[3][0] = true;
        arrvar[0][1] = "file_radiologi"; arrvar[1][1] = false; arrvar[2][1] = true; arrvar[3][1] = true;
        arrvar[0][2] = "keterangan"; arrvar[1][2] = false; arrvar[2][2] = true; arrvar[3][2] = true;
		arrvar[0][3] = "status"; arrvar[1][3] = false; arrvar[2][2] = true; arrvar[3][3] = true;

		//if(arrCekFieldAlert(arrvar)){
               //goSimpan();
           
                $("#act_uploadradiologi").val("saved");


                var fd = new FormData();
                var file_data = $('input[type="file"]')[0].files; // for multiple files
                for(var i = 0;i<file_data.length;i++){
                    fd.append("file_"+i, file_data[i]);
                }
                var other_data = $('#frm_radiologifotoupload').serializeArray();
                $.each(other_data,function(key,input){
                    fd.append(input.name,input.value);
                });
                // var detail_data = new FormData();
                //var frm_data = $("#frm_radiologifotoupload").serializeArray();
               
               // detail_data.append( 'file', $( '#file_radiologi' )[0].files[0] );

           //var detail_data = new FormData($(this)[0]);
           // alert(fd);
             $.ajax({
                type: "POST",
                url: execpage_pop,
                data: fd,
                async: false,
                timeout: 20000,
                
                success: function(data) {alert(data);
                    if(data == 'success'){
                        $('#modalUploadRadiologi').modal('hide');

                        getRadiologi<?php echo $kode_field; ?>();
                    }
                },
                
                
                contentType: false,
                processData: false,
            });

        //}
    }

    function keluar(){
        $('#modalUploadRadiologi').modal('hide');
    }
</script>