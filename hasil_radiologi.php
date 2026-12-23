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

      $sub_key = $_POST['sub_key'];
      $kode_field = $_POST['kode_field'];

      //echo "select * from rm_radiologi where id_rekapmedis = '$sub_key' and tipe_radiologi = '$kode_field'";

      $sql_r =  $db->exec_sql("select * from rm_radiologi where id_rekapmedis = '$sub_key' and tipe_radiologi = '$kode_field'");
	 // $sql_tgl =  $db->exec_sql("select distinct(tanggal) from rm_radiologi where id_rekapmedis = '$sub_key' and tipe_radiologi = '$kode_field'");
		//$rw_tgl = mysql_fetch_array($sql_tgl);
?>
<table width="95%" border="1px" >
	<tr style="background-color:#f0f0f0;">
            <td style="padding:2px;" width="10%" align="center">Tanggal</td>
		<td style="padding:2px;" width="10%" align="center">Aksi</td>
		<td style="padding:2px;" width="40%" align="center">Foto</td>
		<td style="padding:2px;" align="center">Keterangan</td>
		<td style="padding:2px;" width="10%" align="center">Status</td>
	</tr>
      <?php  
            $i = 0;
            while($rw_det = mysql_fetch_array($sql_r)){ $i++;
      ?>
	<tr>
        <!--Tanggal-->
		<?php 
		
		//$count=count($rw_det['tanggal']);
		
		?>
		<td style="padding:2px;">
		<?php
		//if($count==1){?>
		<?php 
		echo formatDate($rw_det['tanggal']); ?>
		<?php //} ?>
		</td>
		<!--Aksi--> 
		<td style="padding:2px;" align="center">
	<?php 
      $a_filess = explode(', ',$rw_det['file_radiologi']);
      for($i = 0; $i < count($a_filess); $i++){
    ?>
			<a href="javascript:editPhotoRadiologi('<?php echo $rw_det['id_radiologi']; ?>')">Edit</a> | 
			<a href="javascript:deletePhotoRadiologi<?php echo $kode_field; ?>('<?php echo $rw_det['id_radiologi']; ?>')">Hapus</a><br>
	<? } ?>
	</td>
	
		<!--Foto--> 
		<td style="padding:2px;">
   <?php 
      $a_filess = explode(', ',$rw_det['file_radiologi']);
      for($i = 0; $i < count($a_filess); $i++){
    ?>

      <a href="javascript:viewPhotoRadiologi('<?php echo $a_filess[$i] ?>')"><?php echo $a_filess[$i]?></a><br>
     <? } ?> 

    </td>
		<!--Keterangan--> 
		<td style="padding:1px;" ><?php echo $rw_det['keterangan']; ?></td>
		<!--Status--> 
		<td style="padding:1px;" ><?php if($rw_det['status']=="1"){echo "Aktif";}else{echo "Tidak Aktif";} ?></td>
	</tr>
      <? }
	  echo $count;
	  if($i == 0){ ?>
      <tr>
            <td colspan="5" align="center">Data Tidak Ditemukan</td>
           
      </tr>
      <? } ?>
</table>