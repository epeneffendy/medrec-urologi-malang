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

      $sub_key = $_POST['id_rm'];
 

      $sql_p =  $db->exec_sql("select * from ms_pp where id_rekapmedis = '$sub_key' order by tanggal");
	   
?>
<table width="800px" border="1px" >
	<tr style="background-color:#f0f0f0;">
        <td style="padding:2px;" width="10%" align="center">Tanggal</td>
		<td style="padding:2px;" width="15%" align="center">Aksi</td>
	</tr>
    
	  
	  
	 <? $i = 0;
	  while($hasil_p=mysql_fetch_array($sql_p)){ $i++;?>
      <tr>
		  <td style="padding:2px;" align="center"><? echo formatDateInd($hasil_p['tanggal']);?></td>
          <td style="padding:2px;" align="center">
                  <a href="javascript:editPenunjang('<?php echo $hasil_p['id_pp']; ?>')">Edit</a> | 
                  <a href="javascript:cetakPDF('<?php echo $hasil_p['id_pp']; ?>')">Cetak PDF</a> | 
                  <a href="javascript:deletePenunjang('<?php echo $hasil_p['id_pp']; ?>')">Hapus</a>
            </td></tr>
		  <? } 
	 if($i == 0){ ?>
     <tr>
     <td colspan="4" align="center">Data Tidak Ditemukan</td>
     </tr>  
     
      <? } ?>
</table>