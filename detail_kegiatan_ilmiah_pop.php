<?php 
    session_start();

    $mode = htmlspecialchars($_POST['mode']);
    if($mode == 'detail_popup'){


    include('includes/configs.php');
    include('includes/db_class.php');
    include('includes/functions.php');
    include('includes/route_functions.php');
    include('includes/ui_functions.php');

    $db = new mysqlDB(db_host, db_un, db_pwd, db_name);

    $key = $_POST['key'];

    if($key != ''){
        $sql = $db->exec_sql("select * from uro_kegiatanilmiah where id_kegiatanilmiah = '$key'");
      
        $row = mysql_fetch_array($sql);


        $page_title = 'Edit '.$p_data;
    }
?>
<form id='frm_detail' name='frm_detail' action='javascript:void(null)'>

    <div class="mr-panel grid_8">
        <div class="mr-panel-header">
            <span class="mr-i-24 i-user">Detail Kegiatan Ilmiah</span>
        </div>
        <div class="mr-panel-body">
            <table width="700px" class="form-table">
                <tr>
                    <td class="leftTd" width="25%">Semester</td>
                    <td><?php echo $row['semester'] ?></td>
                </tr>
                <tr>
                    <td class="leftTd" width="25%">Tanggal</td>
                    <td><?php echo $row['tanggal'] ?></td>
                </tr>
                <tr>
                    <td class="leftTd" width="25%">Nama Kegiatan</td>
                    <td><?php echo $row['namakegiatan'] ?></td>
                </tr>
                <tr>
                    <td class="leftTd" width="25%">Tipe Kegiatan</td>
                    <td><?php if($row['tipekegiatan'] == 'pb') echo 'Pembacaan Bimbingan Operasi'; elseif($row['tipekegiatan'] == 'pj') echo 'Pembacaan Jurnal'; elseif($row['tipekegiatan'] == 'si') echo 'Seminar Ilmiah'; ?></td>
                </tr>
                <?php if($row['tipekegiatan'] == 'si'){ ?>
                <tr>
                    <td class="leftTd" width="25%">Lingkup Kegiatan</td>
                    <td><?php if($row['lingkup'] == 'I') echo 'Internasional'; elseif($row['lingkup'] == 'N') echo 'Nasional'; elseif($row['lingkup'] == 'L') echo 'Lokal'; ?></td>
                </tr>
                <tr>
                    <td class="leftTd" width="25%">Tipe Seminar</td>
                    <td><?php if($row['tipeseminar'] == 'PD') echo 'Podium'; elseif($row['tipeseminar'] == 'PI') echo 'Presentasi Ilmiah'; elseif($row['tipeseminar'] == 'P') echo 'Poster'; ?></td>
                </tr>
                <?php } ?>
                <tr>
                    <td class="leftTd" width="25%">Status</td>
                    <td><?php echo ($row['acc'] == '1' ? 'Sudah ACC' : 'Belum ACC') ?></td>
                </tr>

            </table>
            <div class="div-form-button">
            <?php if($row['acc'] != '1' && $_SESSION['ssn_id_hakakses'] != '3'){ ?>
                <input class="mr-button green mr-i-24 i-save"  type="button" value="ACC" onCLick= "goACC('<?php echo $key; ?>')" >
            <? }elseif($row['acc'] == '1' and $_SESSION['ssn_id_hakakses'] == '1'){ ?>
                <input class="mr-button red mr-i-24 i-acces-denied-sign" type="button" value="Batal ACC" onClick="undoACC('<?php echo $key; ?>')">
            <? } ?>
            <input class="mr-button red mr-i-24 i-acces-denied-sign" type="button" value="Tutup" onClick="tutup()">
            </div>
        </div>
    </div>
    <input type="hidden" name="key" id="key" value="<?php echo $key; ?>">
    <input type="hidden" name="act" id="act">
</form>

<script type="text/javascript">
    var listpage = "<?php echo Route::urlAddress('daftar_diagnosa.php'); ?>"
    var execpage = "page_exec/detail_kegiatan_ilmiah_exec.php";

    function goSave(){
        arrvar = new Array();
        formattgl = /^(0[1-9]|[1-2][0-9]|3[0-1])-(0[1-9]|1[0-2])-\d{4}$/;
        arrvar[0] = new Array(); arrvar[1] = new Array(); arrvar[2] = new Array();
        arrvar[0][0] = "icd"; arrvar[1][0] = false; arrvar[2][0] = true;
        arrvar[0][1] = "nama"; arrvar[1][1] = false; arrvar[2][1] = true;

        

        
        if(arrCekField(arrvar)){
           goSimpan();
        }

    }
    function goACC(id){
         $.ajax({
            type: "POST",
            data: {act: 'acc', key: id},
            url: execpage,
            timeout: 20000,
            
            success: function(data) {
                $('#myModal').modal('hide');
            },
            
            error: function(obj,err) {
                if(err == "timeout") {
                    alert("Proses pemuatan data timeout, coba ulangi sekali lagi.");
                }
            }
        });
    }
     function undoACC(id){
         $.ajax({
            type: "POST",
            data: {act: 'undoacc', key: id},
            url: execpage,
            timeout: 20000,
            
            success: function(data) {
                $('#myModal').modal('hide');
            },
            
            error: function(obj,err) {
                if(err == "timeout") {
                    alert("Proses pemuatan data timeout, coba ulangi sekali lagi.");
                }
            }
        });
    }
    function tutup(){
        $('#myModal').modal('hide');
    }
</script>
<?php }else{ ?>
    restricted area
<?php } ?>
                