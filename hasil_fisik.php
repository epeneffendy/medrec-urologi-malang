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
	  $sql_k =  $db->exec_sql("select * from rm_keadaan where id_rekapmedis = '$sub_key' order by tanggal");
	  
?>
<table width="800px" border="1px" >
	<tr style="background-color:#f0f0f0;">
        <td style="padding:2px;" width="10%" align="center">Tanggal</td>
		<td style="padding:2px;" width="15%" align="center">Foto</td>
        <td style="padding:2px;" width="15%" align="center">Keterangan</td>
        <td style="padding:2px;" width="15%" align="center">Aktif/Tidak</td>
        <td style="padding:2px;" width="15%" align="center">Aksi</td>
        
     </tr>
     
<? $i=0;
	 while($hasil_k=mysql_fetch_array($sql_k)){ $i++;?>
	 <tr>
		  <td style="padding:2px;" align="center"><? 
			echo formatDateInd($hasil_k['tanggal']);
		  //} ?></td>
          <td style="padding:2px;" align="center"><a href="javascript:viewPhotoFisik('<?php echo $hasil_k['foto']; ?>')"><?php echo $hasil_k['foto']; ?></a></td>
          
          
          
          <td style="padding:2px;" align="center"><? echo $hasil_k['keterangan'];?></td>
          <td style="padding:2px;" align="center">
          <? 
		  if($hasil_k['active'] == '1'){echo "Aktif";}
		  else {echo "Tidak";}
		  ?>
          </td>
          <td style="padding:2px;" align="center">
                  <a href="javascript:editKeadaan('<?php echo $hasil_k['id_keadaan']; ?>')">Edit</a> | 
                  <a href="javascript:deleteKeadaan('<?php echo $hasil_k['id_keadaan']; ?>')">Hapus</a>
            </td>
          
      </tr>
		  <? } 
	 if($i == 0){ ?>
     <tr>
     <td colspan="5" align="center">Data Tidak Ditemukan</td>
     </tr>       
     
     <? } ?>
</table>