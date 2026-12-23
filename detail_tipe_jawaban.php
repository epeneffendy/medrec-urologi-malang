<?php 
    include('must_index.php');

    $a_tipemorbid = arrTipeMorbid();
    $a_levelmorbid = arrLevelMorbid();
    $a_nilaimorbid = arrNilaiMorbid();

    $p_data = "Tipe Jawaban";

    $key = $_POST['key'];


    if($key != ''){
        $sql = $db->exec_sql("select * from rm_tipejawaban tj, rm_pilihanjawaban pj where tj.id_pj = pj.id_pj and tj.id_tj = '$key'");
        $row = mysql_fetch_array($sql);

        $page_title = 'Edit '.$p_data;

        $sql_item = "select id_ij ,valstring, sub, text_after from rm_itemjawaban where id_tj='$key'";
        $rs_item = $db->exec_sql($sql_item);
            
        $a_item = array();
        while($row_item = mysql_fetch_array($rs_item)) {
            $a_item[$row_item['id_ij']]['valstring'] = $row_item['valstring'];
            $a_item[$row_item['id_ij']]['sub'] = $row_item['sub'];
            $a_item[$row_item['id_ij']]['text_after'] = $row_item['text_after'];
        }


    }else{
        $page_title = 'Tambah '.$p_data;
    }


    //label contoh utk msr
    $a_contoh = array(1 => 'option 1', 2 => 'option 2', 3 => 'option 3');

   
    
    $sql_pj = $db->exec_sql("select * from rm_pilihanjawaban where (1=1)");

    $a_pilihan = array();
    $a_pilih = array();

    while($row_pilihan = mysql_fetch_array($sql_pj)) {
        $a_pilihan[$row_pilihan['id_pj']] = $row_pilihan['nama_pj'];
        $a_pilih[$row_pilihan['id_pj']]['namapilihan'] = $row_pilihan['nama_pj'];
        $a_pilih[$row_pilihan['id_pj']]['ket'] = $row_pilihan['ket'];
    }
        
    $radio_pilih = ctrlui::createRadio('id_pj',$a_pilihan,$row['id_pj'],true,false,'onClick="showPilihan(this.value)"');



   
    $a_sub = array("TB"=>"Text Box");
    $a_ordinal = array('T' => 'Tanpa Urutan','Y' => 'Urutan');
   
?>
    <!-- BEGIN CONTENT CONTANER -->

<div class="container-fluid">
      <div class="row-fluid">
        <div class="span12">
          <h3 class="page-title">
            <?php echo $page_title; ?>
          </h3>
      <!-- BEGIN BREADCRUMBS -->
      <ul class="breadcrumb">
          <li>
              <i class="icon-home"></i><a href="?p=daftar_tipe_jawaban">Daftar Tipe Jawaban</a> >  <?php echo $page_title; ?>
          </li>
      </ul>
      <!-- END BREADCRUMBS -->
        </div>
      </div>
      <div class="row-fluid">
      <div class="span12">
      <div class="social-box">
          <div class="header">
             <div class="btn-group hidden-phone">
                <?php echo $page_title; ?>
             </div>
             
          </div>
          <div class="body">
            <form id='frm_detail' name='frm_detail' action='javascript:void(null)'  class="form-horizontal">
             
            <table width="80%" class="form-table">
                <tr>
                    <td class="leftTd" width="25%">Nama Tipe Jawaban <font color="red"> * </font></td>
                    <td><?php echo ctrlUi::createTextBox('nama_tj',$row['nama_tj'],'span6',100,60,true,''); ?></td>
                </tr>
                <tr>
                    <td class="leftTd">Tipe Pilihan <font color="red"> * </font></td>
                    <td><?php echo  $radio_pilih; ?></td>
                </tr>
                 <tr id="tr_st" <? if($key=='' or $row['id_pj']!=2) { ?>style="display:none"<? } ?>>
                    <td class="leftTd">&nbsp;</td>
                    <td>
                        <table width="100%">
                            <tr bgcolor="#E4E4E4">
                                <td>
                                ST = Simple Text &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?= ctrlui::createTextBox('st','Simple Text dengan lebar 40 karakter','form-input','',40,true,'readOnly="true"'); ?>
                                </td>
                            </tr>
                            <tr>
                                <td>&nbsp;</td>
                            </tr>
                            <tr>
                                <td>
                                Lebar : <?= ctrlui::createTextBox('textboxwidth',$row['textboxwidth'],'form-input',4,4,true,'','Karakter'); ?>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr id="tr_ta" <? if($key=='' or $row['id_pj']!=3) { ?>style="display:none"<? } ?>>
                    <td class="leftTd">&nbsp;</td>
                    <td>
                        <table width="100%">
                            <tr bgcolor="#E4E4E4"> 
                                <td valign="top">TA = Text Area</td>
                                <td><?= ctrlui::createTextArea('ta','text area dengan cols = 30 karakter dan rows = 5','form-input',5,30,true,'readOnly="true"'); ?></td>
                            </tr>
                            <tr>
                                <td colspan="2">&nbsp;</td>
                            </tr>
                            <tr>
                                
                                <td colspan="2">
                                Cols : <?= ctrlui::createTextBox('textareacol',$row['textareacol'],'form-input',4,4,true,'','Karakter'); ?>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2">
                                Row : <?= ctrlui::createTextBox('textarearow',$row['textarearow'],'form-input',4,4,true,'','Karakter'); ?> 
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr id="tr_msr" <? if($key=='' or $row['id_pj']!=4) { ?>style="display:none"<? } ?>>
                    <td class="leftTd">&nbsp;</td>
                    <td>
                        <table width="100%">
                            <tr bgcolor="#E4E4E4"> 
            
                                <td valign="top">MSR = Multichoice Singleanswer in Radio</td>
                                <td><?= ctrlui::createRadio('contoh',$a_contoh,''); ?></td>
                            </tr>
                            <tr>
                                <td colspan="2">&nbsp;</td>
                            </tr>   
                        </table>
                    </td>
                </tr>
                <tr id="tr_msd" <? if($key=='' or $row['id_pj']!=5) { ?>style="display:none"<? } ?>>
                    <td class="leftTd">&nbsp;</td>
                    <td>
                        <table width="100%">
                            <tr bgcolor="#E4E4E4"> 
            
                                <td valign="top">MSD = Multichoice Singleanswer in Dropdown</td>
                                <td>
                                    <select name="tes2" size="1" style="width:100px">
                                        <option>option 1</option>
                                        <option>option 2</option>
                                        <option>option 3</option>
                                    </select> &nbsp; tipe 1 (rows = 1, lebar = 100 px)
                                    <br>
                                    <br>
                                    <br>
                                    <select name="tes" size="3" style="width:100px">
                                        <option>option 1</option>
                                        <option>option 2</option>
                                        <option>option 3</option>
                                    </select>&nbsp; tipe 2 (rows = 3, lebar = 100 px)
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2">&nbsp;</td>
                            </tr>
                            <tr>
                                
                                <td colspan="2">
                                Rows : <?= ctrlui::createTextBox('selectsize',$row['selectsize'],'form-input',4,4,true); ?> 
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2">
                                Lebar : <?= ctrlui::createTextBox('selectwidth',$row['selectwidth'],'form-input',4,4,true,'','Px'); ?> 
                                </td>
                            </tr>
                            
                            <tr>
                                <td colspan="2">&nbsp;</td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr id="tr_mmc" <? if($key=='' or $row['id_pj']!=6) { ?>style="display:none"<? } ?>>
                    <td class="leftTd">&nbsp;</td>
                    <td>
                        <table width="100%">
                            <tr bgcolor="#E4E4E4"> 
            
                            <td valign="top">MMC = Multichoice Multianswer in Checkbox</td>
                            <td>
                                
                                <input type="checkbox" name="chek" value="1" /> option 1
                                &nbsp;
                                <input type="checkbox" name="chek" value="2" /> option 2
                                &nbsp;
                                <input type="checkbox" name="chek" value="3" /> option 3
                                
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2">&nbsp;</td>
                            </tr>   
                        </table>
                    </td>
                </tr>
                <tr id="tr_choice" <? if($key == '' or $row['id_pj'] < 4) { ?>style="display:none"<? } ?>>
                    <td class="leftTd">&nbsp;</td>
                    <td>
                        <table width="100%">
                       
                        
                        <tr>
                            <td colspan="2">Daftar nilai jawaban untuk Multichoice</td>
                        </tr>
                        <tr bgcolor="#E4E4E4">
                            <td colspan="2">
                                <table id="tab_mmc" width="100%" cellspacing="0" cellpadding="2" >
                                  <tr>
                                    <td align="center" width="10%">No</td>
                                    <td align="center" width="50%">Label</td>
                                    <td align="center" width="20%">Sub</td>
                                    <td align="center" width="20%">Text</td>
                                    
                                  </tr>
                                  
                                  
                                  <?
                                    if($key != '' and !empty($a_item)) {
                                        $i = 0;
                                        foreach($a_item as $k => $j) {
                                            $i ++;
                                           
                                  ?>
                                    <tr>
                                    <td align="center"><?= $i; ?></td>
                                    <td align="center">
                                    <?= ctrlui::createTextBox('valstring[]',$j['valstring'],'form-input',255,50,true,'onFocus="getVal2(this)"'); ?>
                                    </td>
                                    <td align="center">
                                    <?php echo ctrlui::createSelect('sub[]',$a_sub,$j['sub'],'form-input',true,'',true,'None'); ?>
                                    </td>
                                    <td align="center">
                                    <?= ctrlui::createTextBox('text_after[]',$j['text_after'],'span12',255,50,true,''); ?>
                                     </td>
                                  </tr>
                                  <?
                                        }
                                    }
                                    else {
                                  ?>
                                  <tr id="tr_value">
                                    <td align="center">1</td>
                                    <td align="center">
                                    <?= ctrlui::createTextBox('valstring[]','','form-input',255,50,true,'onFocus="getVal2(this)"'); ?>
                                    </td>
                                    <td align="center">
                                   
                                   <?php echo ctrlui::createSelect('sub[]',$a_sub,'','form-input',true,'',true,'None'); ?>
                                    </td>
                                    <td align="center">
                                    <?= ctrlui::createTextBox('text_after[]','','span12',255,50,true,''); ?>
                                     </td>
                                  </tr>
                                  
                                  
                                  <?
                                    }
                                  ?>
                                  
                                </table>
                            </td>
                        </tr>
                        
                        </table>
                    </td>
                </tr>
            </table>
           



<table id="tab_template" style="display:none">
    <tr>
                        <td align="center"></td>
                        <td align="center">
                        <input type="text" name="valstring[]" id="valstring" class="form-input" maxlength="255" size="50" onFocus="getVal2(this)">
                        </td>
                        <td align="center">
                        <?php echo ctrlui::createSelect('sub[]',$a_sub,'','form-input',true,'',true,'None'); ?>
                        
                        </td>
                        <td align="center">
                                    <?= ctrlui::createTextBox('text_after[]','','span12',255,50,true,''); ?>
                                     </td>
                      </tr>
</table>

             
          
          </div>
          <div class="form-actions">
            
              <button type="button" onCLick="goSave()" class="btn btn-primary">Simpan</button>
              <button type="button" onClick="goBatal()" class="btn btn-danger">Batal</button>
           </div>
            <input type="hidden" name="key" id="key" value="<?php echo $key; ?>">
            <input type="hidden" name="act" id="act">
          </form>
        </div>
      </div>
      </div>
</div>

   
<!-- END CONTENT CONTAINER -->
<script type="text/javascript">
    var listpage = "<?php echo Route::urlAddress('daftar_tipe_jawaban.php'); ?>"
    var execpage = "page_exec/detail_tipe_jawaban_exec.php";

    function goSave(){
        arrvar = new Array();
        formattgl = /^(0[1-9]|[1-2][0-9]|3[0-1])-(0[1-9]|1[0-2])-\d{4}$/;
        arrvar[0] = new Array(); arrvar[1] = new Array(); arrvar[2] = new Array();
        arrvar[0][0] = "nama"; arrvar[1][0] = false; arrvar[2][0] = true;
        arrvar[0][1] = "tipe"; arrvar[1][1] = false; arrvar[2][1] = true;
        arrvar[0][2] = "level"; arrvar[1][2] = false; arrvar[2][2] = true;
        arrvar[0][3] = "nilai"; arrvar[1][3] = false; arrvar[2][3] = true;

        

        
        if(arrCekField(arrvar)){
           goSimpan();
        }

    }

function getVal2(elem) {
    var tr = $(elem).parents("tr").eq(0);
    var last_tr;
    var last_child;
    var tes = tr.children("td:eq(0)").html();//ambil nomor di tr trakhir
    var tes3;
    var nilai;  
    
   
    var tr2 = $(elem).parents("tr").eq(0).is(":last-child");//ngecek apakah dia anak terakhir
    
    if(tr2) {
        var tes2 = parseInt(tes) + 1;//nomor berikutny
        tes3 = tes2 + 1;
        
    
        $("#tab_template td:eq(0)").html(tes2);
        $($("#tab_template tbody").html()).insertAfter(tr);     
    }
    
}

    function showPilihan(kodepilih) {
   
    if(kodepilih == '1') {      
        $("#tr_ta").hide();
        $("#tr_msr").hide();
        $("#tr_msd").hide();
        $("#tr_mmc").hide();
        $("#tr_st").hide();
        $("#tr_choice").hide();
        $("#ispriority").hide();
        
    }else if(kodepilih == '2') {     
        $("#tr_ta").hide();
        $("#tr_msr").hide();
        $("#tr_msd").hide();
        $("#tr_mmc").hide();
        $("#tr_st").show();
        $("#tr_choice").hide();
        $("#ispriority").hide();
        
    }
    else if(kodepilih == '3') {     
        $("#tr_msr").hide();
        $("#tr_msd").hide();
        $("#tr_mmc").hide();
        $("#tr_st").hide();
        $("#tr_ta").show();
        $("#tr_choice").hide();
        $("#ispriority").hide();
        
    }
    else if(kodepilih == '4') {
        $("#tr_ta").hide();
        $("#tr_msd").hide();
        $("#tr_mmc").hide();
        $("#tr_st").hide();
        $("#tr_msr").show();
        $("#tr_choice").show();
        $("#ispriority").hide();
        
    }
    else if(kodepilih == '5') {
        $("#tr_msr").hide();
        $("#tr_ta").hide();
        $("#tr_mmc").hide();
        $("#tr_st").hide();
        $("#tr_msd").show();
        $("#tr_choice").show();
        $("#ispriority").hide();
   
    }
    else if(kodepilih == '6') {
        $("#tr_msr").hide();
        $("#tr_ta").hide();
        $("#tr_msd").hide();
        $("#tr_st").hide();
        $("#tr_mmc").show();
        $("#tr_choice").show();
        $("#ispriority").removeAttr('disabled');
             
    }
}
</script>