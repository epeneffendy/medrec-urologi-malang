<?php 
    session_start();


    
    //ini_set('show_error',true);
    
    include('../includes/configs.php');
    include('../includes/db_class.php');
    include('../includes/functions.php');
    
    date_default_timezone_set('Asia/Jakarta');

    $db = new mysqlDB(db_host, db_un, db_pwd, db_name);


    $key =$_POST['key'];

    $sql_pertanyaan = $db->exec_sql("select p.*, tj.nama_tj FROM rm_pertanyaan p 
    LEFT JOIN rm_tipejawaban tj ON tj.id_tj = p.kode_tj 
    WHERE kode_kategoripertanyaan = '$key' order by infoleft");

?>
<table class="table table-striped table-bordered">
<thead>
    <tr>
        <th width="15%">Kode Pertanyaan </th>
        <th>Pertanyaan </th>
        <th width="20%">Tipe Jawaban</th>
        <th width="10%">Aksi</th>
    </tr>
</thead>
<tbody>
    <?php 
        $i = 0;
        while($rw_det = mysql_fetch_array($sql_pertanyaan)){ $i++;
            $padd = ($rw_det['level']*15)+4;
    ?>
        <tr>
            <td style="padding-left:<?php echo $padd; ?>px;"><?php echo $rw_det['kode_pertanyaan'] ?></td>
            <td style="padding-left:<?php echo $padd; ?>px;"><?php echo $rw_det['pertanyaan'] ?></td>
            <td><?php echo $rw_det['nama_tj'] ?></td>
            <td align="center">


                <img src="assets/img/icons/stuttgart-icon-pack/16x16/edit.png" style="cursor:pointer" title="Edit" onCLick="editPertanyaan('<?php echo $rw_det['kode_pertanyaan'] ?>')">
                <img src="assets/img/icons/stuttgart-icon-pack/16x16/basket.png" style="cursor:pointer" title="Hapus" onCLick="goDeletePop('<?php echo $rw_det['kode_pertanyaan'] ?>')">
                <img src="assets/img/icons/stuttgart-icon-pack/16x16/plus.png" style="cursor:pointer" title="Tambah Sub Pertanyaan" onCLick="goAddChild('<?php echo $rw_det['kode_pertanyaan'] ?>')">
            </td>
        </tr>
    <? }if($i == 0){ ?>
        <tr>
            <td colspan="4" align="center"> Data Tidak ditemukan</td>
        </tr>
    <? } ?>
</tbody>
</table>