<?
  if($sub_key != ''){ 
?>
<table width="100%" class="form-table" border=0>

<tr>
  <td><strong>Daftar Pemeriksaan Penunjang</strong></td>
</tr>
<tr>
 <td><div id="hasil_penunjang" name="hasil_radiologi"></div></td>
    <script type="text/javascript">
				getPenunjang();
	  			function getPenunjang(){
			        $.ajax({
			            type: "POST",
			            url: 'hasil_penunjang.php',
			            data: {id_rm : '<?php echo $sub_key;?>'},
			            timeout: 50000,
			            
			            success: function(data) {
			                $("#hasil_penunjang").html(data);
			            },
			            
			            error: function(obj,err) {
			                if(err == "timeout") {
			                    alert("Proses pemuatan data timeout, coba ulangi sekali lagi.");
			                }
			            }
			        });
			    }
				function deletePenunjang(id){
					  if(confirm("Apakah anda yakin untuk menghapus data ini?"))  { 
			            $.ajax({
			                type: "POST",
			                data: {act_addpenunjang: 'delete', sub_key : '<?php echo $sub_key; ?>', id_pp: id},
			                url: "page_exec/detail_pop_addpenunjang_exec.php",
			                timeout: 50000,
			                
			                success: function(data) {alert(data);
			                   getPenunjang();
			                }
			            });
			        }

				}
				
				</script>
    
</tr>

      <tr>
        <td width="*">
            <button class="btn btn-primary" a href="javascript:void(0)" onCLick="addPenunjang()"><i class="icon-pencil"></i> Tambah Data </button>
        </td> 
      </tr> 
      <script type="text/javascript">
      			function addPenunjang(){
      
				      var key = $("#sub_key").val();
				      //alert(key);
				     // var detail_data = $("#frm_detail").serializeArray();

				       $('#modalPenunjang').modal('show');

				        $.ajax({
				            type: "POST",
				            url: "pop_tambahpenunjang_new.php",
				            data: {key : '<?php echo $sub_key; ?>'},
				            timeout: 50000,
				            
				            success: function(data) {
				                $("#pop_data1").html(data);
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
      <aside id="modalPenunjang" class="modal panoramic hide fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
          <h3>Tambah Data Pemeriksaan Penunjang</h3>
        </div>
        <div class="modal-body">
          <div id="pop_data1"></div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-danger" data-dismiss="modal">Close</button>
          <button class="btn btn-primary" onCLick="SimpanPenunjang()">Save changes</button>
        </div>
      </aside>
       <!----<aside id="viewPhoto" class="modal panoramic hide fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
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
      </aside>-->
<script type="text/javascript">
	
	function editPenunjang(id){
		 var key = $("#sub_key").val();
	      //alert(key);
	     // var detail_data = $("#frm_detail").serializeArray();

	       $('#modalPenunjang').modal('show');

	        $.ajax({
	            type: "POST",
	            url: "pop_tambahpenunjang_new.php",
	            data: {key : '<?php echo $sub_key; ?>', id_pp : id},
	            timeout: 50000,
	            
	            success: function(data) {
	                $("#pop_data1").html(data);
	            },
	            
	            error: function(obj,err) {
	                if(err == "timeout") {
	                    alert("Proses pemuatan data timeout, coba ulangi sekali lagi.");
	                }
	            }
	        });

	}
	function cetakPDF(id){
		var key = '<?php echo $key; ?>';
		var sub_key = '<?php echo $sub_key; ?>';
		//alert(id)
		location.href = "export_pp.php?key="+key+"&sub_key="+sub_key+"&id_pp="+id;
	}
	/*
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
	}*/
</script>
<? }?>
