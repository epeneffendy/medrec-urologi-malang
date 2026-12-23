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


    $a_eo = arrEo();
    $a_tindakan = arrTindakan();

   
    if($mode == 'tambahtindakan' or $mode = 'edittindakan'){

    $arr_statusaktif = arrStatusAktif();

    $p_data = "Tindakan ";


    $id_tindakan = $_POST['id_tindakan'];


    $key_td = $_POST['key'];
    //echo $subkey_td = $_GET['sub_key'];

    if($id_tindakan != ''){
        $page_title = 'Edit '.$p_data;

        $sql = $db->exec_sql("select  rt.*, concat(tindakan,' | ',t.nama) AS nama_tindakan FROM rm_tindakan rt 
        JOIN uro_terapi t ON rt.tindakan = t.id_terapi  
        where id_tindakan = '$id_tindakan'");

        $row = mysql_fetch_array($sql);

        $sql_operator = $db->exec_sql("select o.id_tindakan,o.id_ppd, u.nama, status_operator FROM rm_operatortindakan o, uro_ppd p, mr_user u
        WHERE p.id_ppd = o.id_ppd 
        AND p.id_user = u.id_user  and id_tindakan = '$id_tindakan'");
       

    }



?>

<link href="assets/css/jquery.autocomplete.css" rel="stylesheet"></script>
<style>
.ac_over .search_content{color:#fff;}
</style>

<form id='frm_tindakan' name='frm_tindakan' action='javascript:void(null)'>

    <div class="mr-panel grid_8">
        
        <div class="mr-panel-body">
            
            <div class="mr-form-message error" id="msgbox" style="display:none;">
                Data Belum terisi lengkap.
            </div>
            <table width="700px" class="form-table">
                <tr>
                    <td class="leftTd" width="25%">E/O <font color="red"> * </font> </td>
                     <td><?php echo ctrlUi::createSelect('status_tindakan',$a_eo,$row['status_tindakan'],'span4',true,'',true); ?></td>
                </tr>
                <tr>
                    <td class="leftTd" width="25%">Tindakan <font color="red"> * </font></td>
                    <td><?php echo ctrlUi::createTextBox('txt_tindakan',$row['nama_tindakan'],'span4',40,40,true); ?>
                        <input type="hidden" name="tindakan" id="tindakan" value="<?php echo $row['tindakan'] ?>">
                    </td>
                </tr>
                <tr>
                    <td class="leftTd">Tanggal</td>
                    <td><?php echo ctrlUi::createDatePicker('tgl_tindakan',formatDate($row['tgl_tindakan']),'span4',15,20,true,''); ?></td>
                </tr>

              <tr>
                    <td class="leftTd" width="25%">Operator </td>
                    <td>
                       <?php echo ctrlui::createTextBox('txt_operator','','form-input',255,50,true,''); ?>
                        <input type="hidden" name="operator" id="operator" value="">
                        <?php echo ctrlUi::createSelect('tindakan_op',$a_tindakan,'','span4',true,'',true); ?>
                         <img src="assets/img/icons/stuttgart-icon-pack/16x16/plus.png" onClick="goAdd()" style="cursor:pointer;"> 
                    </td>
                </tr>

                <tr>
                    <td class="leftTd" width="25%">Operator </td>
                    <td>

                           <table id="tb_op">
                            <tr>
                                <td></td>
                                <td></td>
                            </tr>
                            <?php  if($id_tindakan != ''){ ?>
                            <?php while($p = mysql_fetch_array($sql_operator)){ ?>
                            <tr>
                                <td><strong>- <?php echo $p['nama'] ?></strong>
                                    <input type="hidden" name="id_operator[]" id="id_operator[]" value="<?php echo $p['id_ppd'] ?>">
                                </td>
                                <td><strong> ::: 
                                <?php 
                                    if($p['status_operator'] == 'A')
                                        echo 'Asistensi';
                                    elseif($p['status_operator'] == 'M')
                                        echo 'Mandiri';
                                    elseif($p['status_operator'] == 'D')
                                        echo 'Dengan Pendamping';
                                ?></strong>
                                <input type="hidden" name="status_op[]" id="status_op[]" value="<?php echo $p['status_operator'] ?>">
                                </td>
                            </tr>
                            <?php } } ?>
                          </table>


                    </td>
                </tr>
                <tr>
                    <td class="leftTd">Deskripsi</td>
                    <td><?php echo ctrlUi::createTextArea('deskripsi',$row['deskripsi'],'span4',5,20,true,''); ?></td>
                </tr>                
 

               
                
            </table>
           
        </div>
    </div>
    <input type="hidden" name="id_rekammedis" id="id_rekammedis" value="<?php echo $key_td; ?>">
    <input type="hidden" name="id_tindakan" id="id_tindakan" value="<?php echo $id_tindakan; ?>">
    <input type="hidden" name="act_tindakan" id="act_tindakan">

    

</form>
<script src="assets/js/jquery.autocomplete.js" type="text/javascript"></script>
<script type="text/javascript">
	
	var execpage_pop = "page_exec/detail_pop_tindakan_exec.php";
 	
    $('#txt_tindakan').autocomplete(
        'cari_tindakan.php', 
        {

            parse: function(data){  
                    var parsed = [];
                    for (var i=0; i < data.length; i++) {
                        parsed[i] = {
                            data: data[i],
                            value: data[i].nama // nama field yang dicari
                        };
                    }
                    return parsed;
            },
            formatItem: function(data,i,max){ 
                var str = '<div class="search_content">';
                str += data.nama;
                str += '</div>';
                return str;
            },
            width: 330, 
            dataType: 'json' 
        })
        .result( 
            function(event,data,formated){
                $('#txt_tindakan').val(data.nama);
                $('#tindakan').val(data.id_tindakan);
                
               
            }
    );

    $('#txt_operator').autocomplete(
        'cari_operator.php', 
        {

            parse: function(data){ 
                    var parsed = [];
                    for (var i=0; i < data.length; i++) {
                        parsed[i] = {
                            data: data[i],
                            value: data[i].operator // nama field yang dicari
                        };
                    }
                    return parsed;
            },
            formatItem: function(data,i,max){ 
                var str = '<div class="search_content">';
                str += data.nama_ppd;
                str += '</div>';
                return str;
            },
            width: 330, 
            dataType: 'json' 
        })
        .result( 
            function(event,data,formated){
                $('#txt_operator').val(data.nama_ppd);
                $('#operator').val(data.id_ppd);
                
               
            }
    );
    
    function goAdd(){
        var txt_operator = $("#txt_operator").val();
        var operator =  $("#operator").val();
        var tindakan_op =  $("#tindakan_op").val();

        if(tindakan_op == 'A'){
            var txt_tindak = 'Asistensi';
        }else if(tindakan_op == 'M'){
            var txt_tindak = 'Mandiri';
        }else if(tindakan_op == 'D'){
            var txt_tindak = 'Dengan Pendamping';
        }

        var ht = '';
        ht += '<tr>';
        ht += '<td> <strong> - '+txt_operator+'</strong><input type="hidden" name="id_operator[]" id="id_operator[]" value="'+operator+'"></td>';
        ht += '<td> <strong>  :::  '+txt_tindak+'</strong><input type="hidden" name="status_op[]" id="status_op[]" value="'+tindakan_op+'"></td>';
        ht += '</tr>'
        
        

        $('#tb_op tr:last').after(ht);

        document.getElementById("txt_operator").value = '';
        document.getElementById("operator").value = '';
        document.getElementById("tindakan_op").value = '';
    }

       

	function simpanPertanyaan(){
		$("#act_tindakan").val("save");

		var detail_data = $("#frm_tindakan").serializeArray();

		 $.ajax({
            type: "POST",
            url: execpage_pop,
            data: detail_data,
            timeout: 20000,
            
            success: function(data) {alert(data);
                if(data == 'success'){
                	$('#myModal').modal('hide');

                    getTindakan();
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
		$('#myModal').modal('hide');
	}



</script>
 <? }else{ ?>
Restricted Area

 <? } ?>


