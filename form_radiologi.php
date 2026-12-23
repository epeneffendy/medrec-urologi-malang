<?php
    $sql_getradiologi = "select * from ms_radiologi where (1=1) order by urutan"; 
    $exe_getradiologi = $db->exec_sql($sql_getradiologi);

    $a_ya = array("ya"=>"Ya", "tidak"=>"Tidak");


     if($sub_key != ''){
        $q_radio = $db->exec_sql("select * from rm_radiologi where id_rekapmedis = '$sub_key'");

        $a_answerradio = array();
        while ($dt_r = mysql_fetch_array($q_radio)) {
          $a_answerradio[$dt_r['tipe_radiologi']]['tanggal'] = $dt_r['tanggal'];
          $a_answerradio[$dt_r['tipe_radiologi']]['keterangan'] = $dt_r['keterangan'];
          $a_answerradio[$dt_r['tipe_radiologi']]['file'] = $dt_r['file_radiologi'];
          $a_answerradio[$dt_r['tipe_radiologi']]['ans'] = $dt_r['ans_radio'];
        }

        //print_r($a_answerradio);

        //echo 'sapi='.$a_answerradio['KP007001']['tanggal'];
     }
?>
<table width="100%" class="form-table" border=0>
<tr>
  <td><strong>U.S.G.</strong></td>
</tr>
<?php
  while($rw_r = mysql_fetch_array($exe_getradiologi)){
    if($rw_r['tipe'] == 'file'){
?>
    
      <tr>
        <td width="14%" style="padding-left:20px;vertical-align:top;" ><strong><?php echo $rw_r['nama_field']?></strong></td>
        <td width="*">
            <button class="btn btn-primary" a href="javascript:void(0)" onCLick="uploadPhotoRadiologi<?php echo $rw_r['kode_field']; ?>()"><i class="icon-pencil"></i> Upload Photo </button>
        </td> 
      </tr> 
      <tr>
      <td></td>
      	<td>
      		<div id="hasil_radiologi<?php echo $rw_r['kode_field']; ?>" name="hasil_radiologi"></div>
      		<script type="text/javascript">
      			getRadiologi<?php echo $rw_r['kode_field']; ?>()

      			function getRadiologi<?php echo $rw_r['kode_field']; ?>(){
			        $.ajax({
			            type: "POST",
			            url: 'hasil_radiologi.php',
			            data: {sub_key : '<?php echo $sub_key; ?>', kode_field : "<?php echo $rw_r['kode_field']; ?>"},
			            timeout: 50000,
			            
			            success: function(data) {
			                $("#hasil_radiologi<?php echo $rw_r['kode_field']; ?>").html(data);
			            },
			            
			            error: function(obj,err) {
			                if(err == "timeout") {
			                    alert("Proses pemuatan data timeout, coba ulangi sekali lagi.");
			                }
			            }
			        });
			    }
			    function deletePhotoRadiologi<?php echo $rw_r['kode_field']; ?>(id){
					  if(confirm("Apakah anda yakin untuk menghapus data ini?"))  { 
			            $.ajax({
			                type: "POST",
			                data: {act_uploadradiologi: 'delete', id_radiologi: id},
			                url: "page_exec/detail_pop_uploadradiologi_exec.php",
			                timeout: 50000,
			                
			                success: function(data) {alert(data);
			                   getRadiologi<?php echo $rw_r['kode_field']; ?>();
			                }
			            });
			        }

				}
			    function uploadPhotoRadiologi<?php echo $rw_r['kode_field']; ?>(){
      
				      var key = $("#sub_key").val();
				      //alert(key);
				     // var detail_data = $("#frm_detail").serializeArray();

				       $('#modalUploadRadiologi').modal('show');

				        $.ajax({
				            type: "POST",
				            url: "pop_uploadradiologi.php",
				            data: {key : '<?php echo $sub_key; ?>', kode_field : "<?php echo $rw_r['kode_field']; ?>"},
				            timeout: 50000,
				            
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
      	</td>
      </tr>
<?
    }elseif($rw_r['tipe'] == 'tb'){
?>
        <tr>
        <td width="14%" style="padding-left:40px;vertical-align:top;" ><?php echo $rw_r['nama_field']?></td>
        <td width="*" style="padding-left:40px;">
             <?php echo ctrlUi::createTextBox('ans_radio'.$rw_r['kode_field'],$a_answerradio[$rw_r['kode_field']]['ans'],'span6',100,20,true,''); ?>
        </td>

      
      </tr>
<?}elseif($rw_r['tipe'] == 'yt'){ ?>
   <tr>
        <td width="14%" style="padding-left:40px;vertical-align:top;" ><?php echo $rw_r['nama_field']?></td>
        <td width="*" style="padding-left:40px;">
             <?php echo ctrlUi::createSelect('ans_radio'.$rw_r['kode_field'],$a_ya,$a_answerradio[$rw_r['kode_field']]['ans'],'form-input',true,'',true,'none'); ?>
        </td>


      </tr>
<?
    }
?>

<input type="hidden" name="kode_field[]" value="<?php echo $rw_r['kode_field']; ?>">
<input type="hidden" name="tipe_field<?php echo $rw_r['kode_field'] ?>" value="<?php echo $rw_r['tipe']; ?>">
<?
  }
?>
                     
</table>  

 <!-- Upload Foto -->
      <aside id="modalUploadRadiologi" class="modal panoramic hide fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
          <h3>Tambah Foto</h3>
        </div>
        <div class="modal-body">
          <div id="pop_data"></div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-danger" data-dismiss="modal">Close</button>
          <button class="btn btn-primary" onCLick="SimpanPhotoRadiologi()">Save changes</button>
        </div>
      </aside>
       <aside id="viewPhoto" class="modal panoramic hide fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
          <h3>Foto</h3>
        </div>
        <div class="modal-body">
          <div id="view_photo"></div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-danger" data-dismiss="modal">Close</button>
          
        </div>
      </aside>
<script type="text/javascript">
	
	function editPhotoRadiologi(id){
		 var key = $("#sub_key").val();
	      //alert(key);
	     // var detail_data = $("#frm_detail").serializeArray();

	       $('#modalUploadRadiologi').modal('show');

	        $.ajax({
	            type: "POST",
	            url: "pop_uploadradiologi.php",
	            data: {key : '<?php echo $sub_key; ?>', kode_field : "<?php echo $rw_r['kode_field']; ?>", id_radiologi : id},
	            timeout: 50000,
	            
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
	
	function viewPhotoRadiologi(file){
		//alert(file);
		$('#viewPhoto').modal('show');

	    // $("#view_photo").html('<img src="upload/radiologi/'+file+'" width="90%">');

	     $.ajax({
	            type: "POST",
	            url: "lihat_foto.php",
	            data: {nama_file : file},
	            timeout: 50000,
	            
	            success: function(data) {
	                $("#view_photo").html(data);
	            },
	            
	            error: function(obj,err) {
	                if(err == "timeout") {
	                    alert("Proses pemuatan data timeout, coba ulangi sekali lagi.");
	                }
	            }
	        });
	}
</script>