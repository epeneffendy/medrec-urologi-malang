<?php
    session_start();


    
    //ini_set('show_error',true);
    
    include('../includes/configs.php');
    include('../includes/db_class.php');
    include('../includes/functions.php');
    
    date_default_timezone_set('Asia/Jakarta');

    $db = new mysqlDB(db_host, db_un, db_pwd, db_name);

    $sub_key = $_POST['sub_key'];

    $sql = "select  rt.*, t.nama AS nama_tindakan FROM rm_tindakan rt 
    JOIN uro_terapi t ON rt.tindakan = t.id_terapi  
    where  id_rekammedis = '$sub_key' ";
    $do = $db->exec_sql($sql);


    $sql_operator = $db->exec_sql("select o.id_tindakan,o.id_ppd, u.nama, status_operator FROM rm_operatortindakan o, uro_ppd p, mr_user u
    WHERE p.id_ppd = o.id_ppd 
    AND p.id_user = u.id_user ");
    $a_operator = array();
    while($op = mysql_fetch_array($sql_operator)){
        if($op['status_operator'] == 'A')
            $op['status_operator'] = 'Asistensi';
        elseif($op['status_operator'] == 'M')
            $op['status_operator'] =  'Mandiri';
        elseif($op['status_operator'] == 'D')
            $op['status_operator'] =  'Dengan Pendamping';
        $a_operator[$op['id_tindakan']][] = $op['nama'].' -- '.$op['status_operator'];
    }

   // print_r($a_operator);




?>
<table class="table table-striped table-bordered">
    <thead>
        <tr>
            <th>No.</th>
            <th>E/O</th>
            <th>Tindakan</th>
            <th>Tanggal</th>
            <th>Operator</th>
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
            <td><?php if($rw['status_tindakan'] == 'e'){echo 'Endo';}elseif($rw['status_tindakan']=='o'){echo 'Open';}?></td>
            <td><?php echo $rw['nama_tindakan']; ?></td>
            <td><?php echo formatDate($rw['tgl_tindakan']); ?></td>
            <td>
                <?php 
                if($a_operator[$rw['id_tindakan']] != ''){
                    foreach ($a_operator[$rw['id_tindakan']] as $key) {
                        echo '- '.$key.'<br>';
                    }
                }
                ?>
            </td>
            <td class='no_wrap center' width='80px'>
                <div class="btn-group">
                  <button class="btn btn-primary">Action</button>
                  <button data-toggle="dropdown" class="btn btn-primary dropdown-toggle"><span class="caret"></span></button>
                  <ul class="dropdown-menu pull-right">
                    <li><a href="javascript:void(0)" onCLick="goEditTindakan('<?php echo $rw['id_tindakan'] ?>')"><i class="icon-pencil"></i> Edit</a></li>
                    <li><a href="javascript:void(0)" onCLick="goDeleteTindakan('<?php echo $rw['id_tindakan'] ?>')"><i class="icon-trash"></i> Delete</a></li>
                    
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