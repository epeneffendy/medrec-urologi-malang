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
	$id_rm= $_POST['key'];
	$id_keadaan = $_POST['id_keadaan'];
	$a_active=array("1"=>"Ya", "0"=>"Tidak");
	if($id_keadaan != ''){
		$exec="SELECT * FROM rm_keadaan WHERE id_keadaan='$id_keadaan'";
		$sql = $db->exec_sql($exec);
		$row = mysql_fetch_array($sql);
		}
	
	

?>

<form id='frm_fotokeadaanup' name='frm_fotokeadaanup' method="POST" enctype="multipart/form-data">
<table>
    <tr>
        <td width="14%" style="padding-left:20px;vertical-align:top;" ><strong>Tanggal</strong></td>
        <td width="*">
             <?php echo ctrlUi::createDatePicker('tanggal',formatDate($row['tanggal']),'form-input',15,20,true,''); ?>
             <? /*
           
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
                             <input type="file" name="file_fisik[]" id="file_fisik" multiple="multiple"/>
                             <br>
                             <?
							if($id_keadaan != ''){
								?><em><? echo $row['foto'];?></em><?
								}
                           ?>
                          </div>
                        
                      </div>
                    </div>
                  </div>
                </div>

            
        </td>
          
      </tr> 
      <tr>
      <td width="14%" style="padding-left:20px;vertical-align:top;" ><strong>Keterangan</strong></td>
      <td> <?php echo ctrlUi::createTextBox('keterangan',$row['keterangan'],'span8',100,20,true,''); ?></td>
      </tr>
      <tr>
      <td width="14%" style="padding-left:20px;vertical-align:top;" ><strong>Set Aktif Gambar</strong></td>
      <td><?php echo ctrlUi::createRadio('active',$a_active,$row['active'],430,true,false,$add); ?></td></td>
      </tr>
</table>
<input type="hidden" name="id_rekapmedis" id="id_rekapmedis" value="<?php echo $id_rm; ?>">
    <input type="hidden" name="id_keadaan" id="id_keadaan" value="<?php echo $id_keadaan; ?>">
    <input type="hidden" name="act_keadaan" id="act_keadaan">
    
</form>
<script type="text/javascript">
    
    var execpage_keadaan = "page_exec/detail_addFisik_exec.php";
    function SimpanKeadaan(){
		if(confirm("Apakah anda yakin untuk menyimpan data ini?")){
			$("#act_keadaan").val("save");
			var form_keadaan = new FormData();
			
			var file_data = $('input[type="file"]')[0].files; // for multiple files
                for(var i = 0;i<file_data.length;i++){
                    form_keadaan.append("file_fisik_"+i, file_data[i]);
                }
			
			var other_data = $('#frm_fotokeadaanup').serializeArray();
                $.each(other_data,function(key,input){
                    form_keadaan.append(input.name,input.value);
                });
			
			$.ajax({
				type: "POST",
                url: execpage_keadaan,
                data: form_keadaan,
                async: false,
                timeout: 20000,
				
				success: function(data) {alert(data);
                    if(data == 'success'){
                         $('#modalAddKeadaan').modal('hide');
						hasil_fisik();
                    }
                },
                                
                contentType: false,
                processData: false,
				
				});
			
			}
		}
	
	function exit_penunjang(){
        $('#modalAddKeadaan').modal('hide');
    }
		
 </script>
    