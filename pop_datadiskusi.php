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


   
    if($mode == 'tambahdiskusi' or $mode = 'editdiskusi'){

    $arr_statusaktif = arrStatusAktif();

    $p_data = "Diskusi ";


    $id_diskusi = $_POST['id_diskusi'];


    $key_td = $_POST['key'];
    //echo $subkey_td = $_GET['sub_key'];

    if($id_diskusi != ''){
        $page_title = 'Edit '.$p_data;

        $sql = $db->exec_sql("select  * from rm_diskusi where id_diskusi = '$id_diskusi'");

        $row = mysql_fetch_array($sql);

      
    }



?>

<form id='frm_diskusi' name='frm_diskusi' action='javascript:void(null)'>

    <div class="mr-panel grid_8">
        
        <div class="mr-panel-body">
            
            <div class="mr-form-message error" id="msgbox" style="display:none;">
                Data Belum terisi lengkap.
            </div>
            <table width="700px" class="form-table">
               
                <tr>
                    <td class="leftTd" width="25%">Isi Diskusi <font color="red"> * </font></td>
                    <td><?php echo ctrlUi::createTextArea('diskusi',$row['diskusi'],'span6',5,40,true); ?></td>
                </tr>
                <tr>
                    <td class="leftTd">Tanggal</td>
                    <td><?php echo ctrlUi::createDatePicker('tgl_diskusi',formatDate($row['tgl_diskusi']),'span4',15,20,true,''); ?></td>
                </tr>

            
               
                
            </table>
           
        </div>
    </div>
    <input type="hidden" name="id_rekapmedis" id="id_rekapmedis" value="<?php echo $key_td; ?>">
    <input type="hidden" name="id_diskusi" id="id_diskusi" value="<?php echo $id_diskusi; ?>">
    <input type="hidden" name="act_diskusi" id="act_diskusi">

    

</form>

<script type="text/javascript">
	
	var execpage_pop = "page_exec/detail_pop_diskusi_exec.php";
 	
   
  
   
       

	function simpanDiskusi(){
		$("#act_diskusi").val("save");

		var detail_data = $("#frm_diskusi").serializeArray();

		 $.ajax({
            type: "POST",
            url: execpage_pop,
            data: detail_data,
            timeout: 20000,
            
            success: function(data) {alert(data);
                if(data == 'success'){
                	$('#modalDiskusi').modal('hide');

                    getDiskusi();
                }else{
                	alert("Penyimpanan data gagal, silahkan coba lagi");
                }
            },
            
            error: function(obj,err) {
                if(err == "timeout") {
                    alert("Proses pemuatan data timeout, coba ulangi sekali lagi.");
                }
            }
        });
	}
	function keluar(){
		$('#modalDiskusi').modal('hide');
	}



</script>
 <? }else{ ?>
Restricted Area

 <? } ?>


