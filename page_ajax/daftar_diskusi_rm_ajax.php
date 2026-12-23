<?php
    session_start();


    
    //ini_set('show_error',true);
    
    include('../includes/configs.php');
    include('../includes/db_class.php');
    include('../includes/functions.php');
    
    date_default_timezone_set('Asia/Jakarta');

    $db = new mysqlDB(db_host, db_un, db_pwd, db_name);

    $sub_key = $_POST['sub_key'];

    $sql = "select * FROM rm_diskusi WHERE id_rekapmedis =  '$sub_key' ";
    $do = $db->exec_sql($sql);


   
   // print_r($a_operator);




?>
<table class="table table-striped table-bordered">
    <thead>
        <tr>
            <th>No.</th>
            <th>Tanggal Diskusi</th>
            <th>Isi Diskusi</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?
        $i = 0;
        while($rw = mysql_fetch_array($do)){ $i++;
        ?>
        <tr>
            <td><?php echo $i; ?></td>
           
            <td><?php echo formatDate($rw['tgl_diskusi']); ?></td>
            <td><?php echo $rw['diskusi']; ?></td>
            
            <td class='no_wrap center' width='80px'>
                <div class="btn-group">
                  <button class="btn btn-primary">Action</button>
                  <button data-toggle="dropdown" class="btn btn-primary dropdown-toggle"><span class="caret"></span></button>
                  <ul class="dropdown-menu pull-right">
                    <li><a href="javascript:void(0)" onCLick="goEditDiskusi('<?php echo $rw['id_diskusi'] ?>')"><i class="icon-pencil"></i> Edit</a></li>
                    <li><a href="javascript:void(0)" onCLick="goDeleteDiskusi('<?php echo $rw['id_diskusi'] ?>')"><i class="icon-trash"></i> Delete</a></li>
                    
                  </ul>
                </div>  
            </td>
        </tr>
        <? }if($i == 0){ ?>
            <tr>
                <td colspan="6" align="center"> Data Tidak Ditemukan</td>
            </tr>
        <? } ?>
    </tbody>
</table>