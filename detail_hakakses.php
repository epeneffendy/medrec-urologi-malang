<?php 
    include('must_index.php');

    $a_statusdiagnosa = arrStatusDiagnosa();
   
    $p_data = "Hak Akses";



    $key = $_POST['key'];

    if($key != ''){
        $sql = $db->exec_sql("select * from mr_hakakses where id_hakakses = '$key'");
        $row = mysql_fetch_array($sql);

        $sql2 = $db->exec_sql("select * from mr_hakakses_detail where id_hakakses = '$key'");
        
        $a_menuresult = array();
        while($a = mysql_fetch_array($sql2)){
            $a_menuresult[] = $a['id_menu'];
        }
        //print_r($a_menuresult);

        $page_title = 'Edit '.$p_data;
    }else{
        $page_title = 'Tambah '.$p_data;
    }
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
              <i class="icon-home"></i><a href="?p=daftar_hakakses">Daftar Hak Akses</a> >  <?php echo $page_title; ?>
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
                    <td class="leftTd" width="25%">Nama Hak Akses <font color="red"> * </font></td>
                    <td><?php echo ctrlUi::createTextBox('nama_hakakses',$row['nama_hakakses'],'form-input',10,20,true,''); ?></td>
                </tr>
                 <tr>
                    <td class="leftTd" width="25%" valign="top">Menu</td>
                    <td>
                        <?php 
                            $sql_menu = $db->exec_sql("select * from mr_menu where(1=1) order by parent_id_menu,id_menu  ");
                            while($m = mysql_fetch_array($sql_menu)){
                                if($m['level'] == '1')
                                    $pad = '&nbsp;&nbsp;';
                                else if($m['level'] == '2'){
                                    $pad = '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
                                }

                        ?>
                    <input type="checkbox" name="id_menu[]" id="<?php echo $m['id_menu']; ?>" value="<?php echo $m['id_menu']; ?>" <?php echo (in_array($m['id_menu'],$a_menuresult) != '' ? 'checked' : '') ?>><?php echo $pad;  ?><label for="<?php echo $m['id_menu'] ?>"><?php echo $m['ket']; ?></label> <br />
                        <? } ?>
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

   
<script type="text/javascript">
    var listpage = "<?php echo Route::urlAddress('daftar_hakakses.php'); ?>"
    var execpage = "page_exec/detail_hakakses_exec.php";

    function goSave(){
        arrvar = new Array();
        formattgl = /^(0[1-9]|[1-2][0-9]|3[0-1])-(0[1-9]|1[0-2])-\d{4}$/;
        arrvar[0] = new Array(); arrvar[1] = new Array(); arrvar[2] = new Array();
        arrvar[0][0] = "nama_hakakses"; arrvar[1][0] = false; arrvar[2][0] = true;
        
        

        
        if(arrCekField(arrvar)){
           goSimpan();
        }

    }
</script>