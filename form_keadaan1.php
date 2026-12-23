<?
  if($sub_key != ''){ 
?>
<table width="100%" class="form-table" border=0>

<tr>
  <td><strong>Keadaan Fisik</strong></td>
</tr>
<tr>
 <td><div id="hasil_fisik" name="hasil_fisik"></div></td>
    <script type="text/javascript">
	hasil_fisik();
	function hasil_fisik(){
		$.ajax({
			        type: "POST",
			        url: 'hasil_fisik.php',
			        data: {id_rm : '<?php echo $sub_key;?>'},
			        timeout: 50000,
			           
			        success: function(data) {
			             $("#hasil_fisik").html(data);
			         },
			            
			        error: function(obj,err) {
			            if(err == "timeout") {
			                   alert("Proses pemuatan data timeout, coba ulangi sekali lagi.");
			             }
			         }
			   });		
		}
		
		function deleteKeadaan(id){
			if(confirm("Apakah anda yakin untuk menghapus data ini?"))  { 
			            $.ajax({
			                type: "POST",
			                data: {act_keadaan: 'delete', id_rekapmedis : '<?php echo $sub_key; ?>', id_keadaan: id},
			                url: "page_exec/detail_addFisik_exec.php",
			                timeout: 50000,
			                
			                success: function(data) {alert(data);
			                   hasil_fisik();
			                }
			            });
			        }
			
			}		
				
				</script>
    
</tr>

      <tr>
        <td width="*">
            <button class="btn btn-primary" a href="javascript:void(0)" onCLick="addFisik()"><i class="icon-pencil"></i> Tambah Data </button>
        </td> 
      </tr> 
      <script type="text/javascript">
      			function addFisik(){
      
				      var key = $("#sub_key").val();
				      //alert(key);
				     // var detail_data = $("#frm_detail").serializeArray();

				       $('#modalAddKeadaan').modal('show');

				        $.ajax({
				            type: "POST",
				            url: "pop_keadaanfisik.php",
				            data: {key : '<?php echo $sub_key; ?>'},
				            timeout: 50000,
				            
				            success: function(data) {
				                $("#pop_addkeadaan").html(data);
				            },
				            
				            error: function(obj,err) {
				                if(err == "timeout") {
				                    alert("Proses pemuatan data timeout, coba ulangi sekali lagi.");
				                }
				            }
				        });
				    }
					
      		</script>
      	
<?
    //}
?>

<?
  //}
?>
                     
</table>  

 <!-- Upload Foto --->
     <aside id="modalAddKeadaan" class="modal panoramic hide fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
          <h3>Tambah Foto Keadaan Fisik</h3>
        </div>
        <div class="modal-body">
          <div id="pop_addkeadaan"></div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-danger" data-dismiss="modal">Close</button>
          <button class="btn btn-primary" onCLick="SimpanKeadaan()">Save</button>
        </div>
      </aside>
      <aside id="modalEditKeadaan" class="modal panoramic hide fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
          <h3>Edit Foto Keadaan Fisik</h3>
        </div>
        <div class="modal-body">
          <div id="edit_keadaan"></div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-danger" data-dismiss="modal">Close</button>
          <button class="btn btn-primary" onCLick="UpdateKeadaan()">Save Changes</button>
        </div>
      </aside>
      <!-----Lihat Foto----->
       <aside id="viewPhotoFisik" class="modal panoramic hide fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
          <h3>Foto</h3>
        </div>
        <div class="modal-body">
          <div id="view_photo_Fisik"></div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-danger" data-dismiss="modal">Close</button>
          
        </div>
      </aside>
<script type="text/javascript">
	
	function editKeadaan(id){
		 var key = $("#sub_key").val();
	      //alert(key);
	     // var detail_data = $("#frm_detail").serializeArray();

	       $('#modalEditKeadaan').modal('show');

	        $.ajax({
	            type: "POST",
	            url: "pop_editkeadaan.php",
	            data: {id_rm : '<?php //echo $sub_key; ?>', id_k : id},
	            timeout: 50000,
	            
	            success: function(data) {
	                $("#edit_keadaan").html(data);
	            },
	            
	            error: function(obj,err) {
	                if(err == "timeout") {
	                    alert("Proses pemuatan data timeout, coba ulangi sekali lagi.");
	                }
	            }
	        });

	}
		
	function viewPhotoFisik(file){
		//alert(file);
		$('#viewPhotoFisik').modal('show');

	    // $("#view_photo").html('<img src="upload/radiologi/'+file+'" width="90%">');
		//alert(file);
	     $.ajax({
	            type: "POST",
	            url: "lihat_foto_fisik.php",
	            data: {nama_file : file},
	            timeout: 50000,
	            
	            success: function(data) {
	                $("#view_photo_Fisik").html(data);
	            },
	            
	            error: function(obj,err) {
	                if(err == "timeout") {
	                    alert("Proses pemuatan data timeout, coba ulangi sekali lagi.");
	                }
	            }
	        });
	}
</script>
<? }?>
