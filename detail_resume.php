  <?php 
   include("must_index.php");


   $key = $_POST['key'];
   $sql_ppd = $db->exec_sql("select * from uro_ppd p, mr_user u where u.id_user = p.id_user and id_ppd = '$key'");
   $rw_ppd = mysql_fetch_array($sql_ppd);

   //Endo
  $sql_endo = "select id_ppd, t.tindakan, icopim, ut.nama AS nama_tindakan, status_tindakan, status_operator, t.tgl_tindakan FROM rm_operatortindakan o
  LEFT JOIN rm_tindakan t ON t.id_tindakan = o.id_tindakan 
  LEFT JOIN uro_terapi ut ON ut.id_terapi = t.id_tindakan 
  where id_ppd = '$key' and status_tindakan = 'e'";
  $do_endo = $db->exec_sql($sql_endo);

 $sql_open = "select id_ppd, t.tindakan, icopim, ut.nama AS nama_tindakan, status_tindakan, status_operator, t.tgl_tindakan FROM rm_operatortindakan o
  LEFT JOIN rm_tindakan t ON t.id_tindakan = o.id_tindakan 
  LEFT JOIN uro_terapi ut ON ut.id_terapi = t.id_tindakan 
  where id_ppd = '$key' and status_tindakan = 'o'";
  $do_open = $db->exec_sql($sql_open);

$sql_keg = "select k.id_ppd,u.nama, namakegiatan, COUNT(k.id_ppd) AS jml_kegiatanilmiah FROM uro_kegiatanilmiah k 
LEFT JOIN uro_ppd p ON p.id_ppd = k.id_ppd 
LEFT JOIN mr_user u ON u.id_user = p.id_user
where k.id_ppd = '$key' 
GROUP BY k.id_ppd ";
  $do_keg = $db->exec_sql($sql_keg);




  ?>
    <!-- BEGIN CONTENT CONTANER -->
<form id='frm_tbl_data' name='frm_tbl_data' action='javascript:void(null)' onsubmit='show_data(); return false;'>
<div class="container-fluid">
      <div class="row-fluid">
        <div class="span12">
          <h3 class="page-title">
            Resume Semester PPDS
          </h3>
      <!-- BEGIN BREADCRUMBS -->
      <ul class="breadcrumb">
          <li>
              <i class="icon-home"></i><a href="?p=daftar_resumesemester">Resume Semester PPDS</a>
          </li>
      </ul>
      <!-- END BREADCRUMBS -->
        </div>
      </div>
      <div class="row-fluid">
      <div class="span12">
      <div class="social-box">
          <div class="header">
             <strong>Nama PPDS : <?php echo $rw_ppd['nama']; ?></strong>
          </div>
          <div class="body">
              <strong>Kegiatan PPDS : Endo Urologi</strong>
              <table class="table table-striped table-bordered">
                <thead>
                <tr >
                  <th rowspan="2" class="t_center">PROSEDUR INTI UROLOGI</th>
                  <th rowspan="2" class="t_center">ICOPIM</th>
                  <th colspan="3" class="t_center">PENGALAMAN TINDAKAN</th>
                </tr>
                <tr>
                  <th class="t_center">A</th>
                  <th class="t_center">MP</th>
                  <th class="t_center">MT</th>
                </tr>
              </thead>
              <tbody>
                <?php $ce=0; while($e = mysql_fetch_array($do_endo)){ $ce++; ?>
                <tr>
                  <td class="t_center"><?php echo $e['nama_tindakan']; ?></td>
                  <td class="t_center"><?php echo $e['icopim']; ?></td>
                  <td class="t_center">1</td>
                  <td class="t_center">0</td>
                  <td class="t_center">0</td>
                </tr>
                <?php } if($ce == 0){ ?>
                <tr>
                  <td colspan="6" class="t_center">Data Tidak Ditemukan</td>
                </tr>
                <?php } ?>
              </tbody>
              </table>


              <br><br>


              <strong>Kegiatan PPDS : Open Urologi</strong>
              <table class="table table-striped table-bordered">
                <thead>
                <tr >
                  <th rowspan="2" class="t_center">PROSEDUR INTI UROLOGI</th>
                  <th rowspan="2" class="t_center">ICOPIM</th>
                  <th colspan="3" class="t_center">PENGALAMAN TINDAKAN</th>
                </tr>
                <tr>
                  <th class="t_center">A</th>
                  <th class="t_center">MP</th>
                  <th class="t_center">MT</th>
                </tr>
              </thead>
              <tbody>
                <?php $co = 0; while($o = mysql_fetch_array($do_open)){ $co++;?>
                <tr>
                  <td class="t_center"><?php echo $o['nama_tindakan']; ?></td>
                  <td class="t_center"><?php echo $o['icopim']; ?></td>
                  <td class="t_center">0</td>
                  <td class="t_center">0</td>
                  <td class="t_center">0</td>
                </tr>
                <?php }if($co == 0){ ?>
                <tr>
                  <td colspan="6" class="t_center">Data Tidak Ditemukan</td>
                </tr>
                <?php } ?>
              </tbody>
              </table>

              <br><br>


              <strong>Kegiatan Ilmiah PPDS</strong>
              <table class="table table-striped table-bordered">
                <thead>
                <tr >
                  <th class="t_center">Kegiatan Ilmiah</th>
                  <th class="t_center">Jumlah</th>
                  
                </tr>
              </thead>
              <tbody>
                <?php $ck = 0; while($k = mysql_fetch_array($do_keg)){ $ck++;?>
                <tr>
                  <td width="75%"><?php echo $k['namakegiatan']; ?></td>
                  <td class="t_center"><?php echo $k['jml_kegiatanilmiah']; ?></td>

                </tr>
                <?php }if($ck == 0){ ?>
                <tr>
                  <td colspan="6" class="t_center">Data Tidak Ditemukan</td>
                </tr>
                <?php } ?>
              </tbody>
              </table>
          </div>
        </div>
      </div>
      </div>
</div>
    <input type="hidden" name="key" id="key">
    <input type="hidden" name="act" id="act">
</form>
<!-- END CONTENT CONTAINER -->
<script type="text/javascript">
    


     
</script>