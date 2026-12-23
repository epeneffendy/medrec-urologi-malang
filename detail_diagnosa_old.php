<?php 
    include('must_index.php');

    $a_statusdiagnosa = arrStatusDiagnosa();
   
    $p_data = "Diagnosa";



    $key = $_POST['key'];

    if($key != ''){
        $sql = $db->exec_sql("select * from uro_diagnosa where id_diagnosa = '$key'");

        $row = mysql_fetch_array($sql);


        $page_title = 'Edit '.$p_data;
    }else{
        $page_title = 'Tambah '.$p_data;
    }
?>
<form id='frm_detail' name='frm_detail' action='javascript:void(null)'>

   <div id="main">
                <!-- BEGIN CONTENT CONTANER -->
                <div class="container-fluid">
                        <div class="row-fluid">
        <div class="span12">
            <h3 class="page-title">
                Form elements
            </h3>
            <!-- BEGIN BREADCRUMBS -->
                <ul class="breadcrumb">
                    <li>
                        <i class="icon-home"></i>
                        <a href="../dashboard.html">Dashboard</a>
                                <span class="icon-angle-right"></span>
                            </li>
                                        <li><a href="#"> Form Stuff</a><span class="icon-angle-right"></span></li>
                                        <li><a href="elements.html">Elements</a></li>

                </ul>
                <!-- END BREADCRUMBS -->
        </div>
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
                <tr>
                    <td class="leftTd" width="25%">ICD <font color="red"> * </font></td>
                    <td><?php echo ctrlUi::createTextBox('icd',$row['icd'],'form-input',10,20,true,''); ?></td>
                </tr>
                <tr>
                    <td class="leftTd">Nama  <font color="red"> * </font></td>
                    <td><?php echo ctrlUi::createTextBox('nama',$row['nama'],'form-input',100,70,true,''); ?></td>
                </tr>
                <tr>
                    <td class="leftTd">Asal </td>
                    <td><?php echo ctrlUi::createSelect('asal',$a_statusdiagnosa,$row['asal'],'form-input',true,'',true,'none'); ?></td>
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
    var listpage = "<?php echo Route::urlAddress('daftar_diagnosa.php'); ?>"
    var execpage = "page_exec/detail_diagnosa_exec.php";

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
</script>

                