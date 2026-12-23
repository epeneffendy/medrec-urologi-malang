<?php 
    include('must_index.php');

    $a_tipekegiatan = arrTipeKegiatanIlmiah();
    $a_lingkupkegiatan = arrLingkupKegiatan();
    $a_tipeseminar = arrTipeSeminar();

    $p_data = "Morbiditas";



    $key = $_POST['key'];

    if($key != ''){
        $sql = $db->exec_sql("select pm.*, u.nama as nama_ppd, m.nama FROM uro_ppd_morbid pm, uro_ppd p, mr_user u , uro_morbid m
        WHERE pm.id_ppd = p.id_ppd 
        AND p.id_user = u.id_user 
        AND pm.id_morbid = m.id_morbid and id_ppd_morbid = '$key'");

        $row = mysql_fetch_array($sql);

       

        $page_title = 'Edit '.$p_data;
    }else{
        $page_title = 'Tambah '.$p_data;
    }

    $a_morbid = array();
    $sql_mor = $db->exec_sql("select * from uro_morbid where (1=1)");
    while($dt = mysql_fetch_array($sql_mor)){
        $a_morbid[$dt['id_morbid']] = $dt['nama'];
    }
?>
<form id='frm_detail' name='frm_detail' action='javascript:void(null)'>

    <div class="mr-panel grid_8">
        <div class="mr-panel-header">
            <span class="mr-i-24 i-user"><?php echo $page_title; ?></span>
        </div>
        <div class="mr-panel-body">
            <div class="mr-panel-toolbar top clearfix">
                 <ul style="float:left">
                    <li><a href="javascript:void(0)" class="mr-ic-16 ic-disk" onClick="goSave()">Simpan</a></li>
                </ul>
                <ul style="float:right;">
                    <li><a href="javascript:void(0)" class="mr-ic-16 ic-arrow-left" onClick="backToList()">Kembali</a></li>
                   
                </ul>
            </div>
            <div class="mr-form-message error" id="msgbox" style="display:none;">
                Data Belum terisi lengkap.
            </div>
            <table width="80%" class="form-table">
                <?php if($_SESSION['ssn_id_hakakses'] == '1'){ ?>
                <tr>
                    <td class="leftTd" width="25%">Nama PPD <font color="red"> * </font></td>
                    <td>
                        <?php echo ctrlUi::createTextBox('nama_ppd',$row['nama_ppd'],'form-input',40,40,true,'readonly'); ?>
                        &nbsp;
                        <?php if($key == ''){ ?>
                            <img src="styles/icons/16/user.png" style="cursor:pointer;" onClick="popPPD()">
                        <? } ?>   
                        </td>
                    <input type="hidden" name="id_ppd" id="id_ppd" value="<?php echo $row['id_ppd'] ?>">
                </tr>
                <? }else{ ?>
                    <tr>
                        <td class="leftTd" width="25%">Nama PPD <font color="red"> * </font></td>
                        <td>
                           <?php echo ctrlUi::createTextBox('nama_ppd',getDataPPD('nama'),'form-input',40,40,true,$read); ?>
                            <input type="hidden" name="id_ppd" id="id_ppd" value="<?php echo $_SESSION['ssn_id_ppd'] ?>">
                        </td>
                    </tr>
                    
                <? } ?>
                <tr>
                    <td class="leftTd" width="25%">Tanggal <font color="red"> * </font></td>
                    <td><?php echo ctrlUi::createDatePicker('tanggal',formatDate($row['tanggal']),'form-input',10,10,true,''); ?></td>
                </tr>
                <tr>
                    <td class="leftTd">Tipe Morbid <font color="red"> * </font></td>
                    <td><?php echo ctrlUi::createSelect('id_morbid',$a_morbid,$row['id_morbid'],'form-input',true,'',false,''); ?></td>
                </tr>
                <tr>
                    <td class="leftTd">Uraian </td>
                    <td><?php echo ctrlUi::createTextArea('uraian',$row['uraian'],'form-input',5,50,true,''); ?></td>
                </tr>
                
            </table>
            <div class="div-form-button">

                <input class="mr-button green mr-i-24 i-save"  type="button" value="Simpan" onCLick= "goSave()" >
                <input class="mr-button red mr-i-24 i-acces-denied-sign" type="button" value="Batal" onClick="goBatal()">
            </div>
        </div>
    </div>
    <input type="hidden" name="key" id="key" value="<?php echo $key; ?>">
    <input type="hidden" name="act" id="act">
</form>

<script type="text/javascript">
    var listpage = "<?php echo Route::urlAddress('daftar_morbiditas_pendidikan.php'); ?>"
    var execpage = "page_exec/detail_morbiditas_pendidikan_exec.php";

    function goSave(){
        arrvar = new Array();
        formattgl = /^(0[1-9]|[1-2][0-9]|3[0-1])-(0[1-9]|1[0-2])-\d{4}$/;
        arrvar[0] = new Array(); arrvar[1] = new Array(); arrvar[2] = new Array();
        arrvar[0][0] = "id_ppd"; arrvar[1][0] = false; arrvar[2][0] = true;
        arrvar[0][1] = "nama"; arrvar[1][1] = false; arrvar[2][1] = true;

        

        
        if(arrCekField(arrvar)){
           goSimpan();
        }

    }

    function getSi(val){
        if(val == 'si')
            $(".si").show();
        else
            $(".si").hide();
    }
    function popPPD(){
         $.ajax({
            type: "POST",
            data: {mode: 'ppd_pop'},
            url: "pop_ppd_morbid.php",
            timeout: 20000,
            
            success: function(data) {
                jQuery.facebox(data);
            },
            
            error: function(obj,err) {
                if(err == "timeout") {
                    alert("Proses pemuatan data timeout, coba ulangi sekali lagi.");
                }
            }
        });
    }
</script>

                