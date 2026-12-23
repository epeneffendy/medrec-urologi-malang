  <?php 
    include("must_index.php");


  
  
  //ini_set('show_error',true);
    $b_lalu =  str_pad(date("m")-1,2,'0',STR_PAD_LEFT);

    
    $pasien_bln = $db->exec_sql("select COUNT(*) AS bulan_ini FROM rm_rekapmedis WHERE SUBSTR(tgl_masukrs,6,2) = '".date("m")."'");
    $row_bln = mysql_fetch_array($pasien_bln);
    $pasien_bulan = $row_bln['bulan_ini'];

    $pasien_blnlalu = $db->exec_sql("select COUNT(*) AS bulan_lalu FROM rm_rekapmedis WHERE SUBSTR(tgl_masukrs,6,2) = '".$b_lalu."'");
    $row_blnlalu = mysql_fetch_array($pasien_blnlalu);
    $pasien_blnlalu = $row_blnlalu['bulan_lalu'];

     $total_rmquery = $db->exec_sql("select COUNT(*) AS total_rm FROM rm_rekapmedis WHERE (1=1)");
    $row_tot = mysql_fetch_array($total_rmquery);
    $total_rm = $row_tot['total_rm'];

    $total_pass = $db->exec_sql("select COUNT(*) AS total_pasien FROM pasien WHERE (1=1) ");
    $row_tp = mysql_fetch_array($total_pass);
    $total_pasien  = $row_tp['total_pasien'];

     $sql_keg = $db->exec_sql("select COUNT(*) AS jml_keg FROM uro_kegiatanilmiah WHERE (1=1) ");
    $row_keg = mysql_fetch_array($sql_keg);
    $total_keg  = $row_keg['jml_keg'];

    $sql_info = $db->exec_sql("select u.*, h.nama_hakakses from mr_user u, mr_hakakses h where u.id_hakakses = h.id_hakakses and u.id_user='".$_SESSION['ssn_id_user']."' ");
    $row_info = mysql_fetch_array($sql_info);


    $thisMonth = date("m");

    for($m =1;$m<=12;$m++){
      $rw = mysql_fetch_array($db->exec_sql("select COUNT(*) AS bln FROM rm_rekapmedis WHERE SUBSTR(tgl_masukrs,6,2) = '".str_pad($m,2,'0',STR_PAD_LEFT)."'"));
      $a_month[] = $rw['bln'];

    }

   



    

    $i_month = implode(',',$a_month);

    $isi = '['.$i_month.']';
    $label = "['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec']";
  ?>


    <script src="assets/rgraph/RGraph.common.core.js" ></script>
    <script src="assets/rgraph/RGraph.common.dynamic.js" ></script>
    <script src="assets/rgraph/RGraph.common.tooltips.js" ></script>
    <script src="assets/rgraph/RGraph.common.effects.js" ></script>
  <script src="assets/rgraph/RGraph.common.key.js"></script>
  <script src="assets/rgraph/RGraph.common.context.js" ></script>
    <script src="assets/rgraph/RGraph.bar.js" ></script>



    <script type="text/javascript">

     window.onload = function ()
      {
        
        // Some data that is to be shown on the bar chart. To show a stacked or grouped chart
        // each number should be an array of further numbers instead.
        var data = <?php echo $isi;?>;
        
        
        // An example of the data used by stacked and grouped charts
        // var data = [[1,5,6], [4,5,3], [7,8,9]]

        
          var bar4 = new RGraph.Bar('myCanvas',data);
      
            bar4.Set('chart.colors', ['#2A17B1', '#98ED00']); 
            bar4.Set('chart.labels', <?php echo $label; ?>);
            bar4.Set('chart.numyticks', 5);
            bar4.Set('chart.ylabels.count', 5);
            bar4.Set('chart.gutter.left', 35);
            bar4.Set('chart.variant', '3d');
            bar4.Set('chart.strokestyle', 'transparent');
            bar4.Set('chart.hmargin.grouped', 0);
            bar4.Set('chart.scale.round', true);
            bar4.Set('chart.colors', ['rgba(255,0,0,0.5)', 'rgba(0,0,255,0.5)']);
            bar4.Set('chart.events.mousemove', function (e) {e.target.style.cursor = 'pointer';});
            //bar4.Set('chart.events.click', myClick); // The myClick function is the one above
            bar4.Draw();
        
      
        var myUrl = myCanvas.toDataURL(); //getUrl From Image :D
    }


    </script>
    <!-- BEGIN CONTENT CONTANER -->
    <div class="container-fluid">
      <div class="row-fluid">
        <div class="span12">
          <h3 class="page-title">
            Dashboard
          </h3>
      <!-- BEGIN BREADCRUMBS -->
      <ul class="breadcrumb">
          <li>
              <i class="icon-home"></i><a href="?p=home">Dashboard</a>
          </li>
      </ul>
      <!-- END BREADCRUMBS -->
        </div>
      </div>

<div class="row-fluid">
  <a href="index.php?p=daftar_pasien" class="icon-btn span2 offset2">
    <i class="icon-dashboard icon-2x"></i>
    <div>Rekam Medis</div>
    <span class="badge label-warning"><?php echo $total_pasien; ?></span>
  </a>
 
  <a href="index.php?p=daftar_kegiatan_ilmiah" class="icon-btn span2">
    <i class="icon-calendar icon-2x"></i>
    <div>Kegiatan Ilmiah</div>
    <span class="badge label-important"><?php echo $total_keg; ?></span>
  </a>
  <a href="index.php?p=daftar_morbiditas" class="icon-btn span2">
    <i class="icon-inbox icon-2x"></i>
    <div>Morbiditas PPDS</div>
    <span class="badge label-success badge-right">2</span>
  </a>
</div>

<div class="row-fluid">
  <div class="span6">

    <section class="social-box">
      <div class="header">
        <h4><i class="icon-bar-chart"></i> Informasi Pasien</h4>
      </div>
      <div class="body" style="text-align: center;height: 237px;padding-top: 10px;">
         <table class="table table-striped table-bordered">
            <tr>
              <td width="50%">Pasien Masuk Bulan Lalu </td>
              <td class="t_center"><?php echo $pasien_blnlalu; ?></td>

            </tr>
            <tr>
              <td width="50%">Pasien Masuk Bulan Ini </td>
              <td class="t_center"><?php echo $pasien_bulan; ?></td>

            </tr>
            <tr>
              <td>Total Rekam Medis </td>
              <td class="t_center"><?php echo $total_rm; ?></td>

            </tr>
            <tr>
              <td>Jumlah Total Pasien </td>
              <td class="t_center"><?php echo $total_pasien; ?></td>

            </tr>
          </table>
      </div>
    </section>
    
  </div>
  <div class="span6">
    <!-- justGauge Example -->
    <section class="social-box">
      <header class="header">
        <h4><i class="icon-map-marker"></i> Grafik Rekam Medis</h4>
        <div class="tools">
        </div>
      </header>
      <div class="body" style="text-align: center;height: 237px;padding-top: 10px;">
       
          <canvas  id="myCanvas" width="500px" height="237px">[No canvas support]</canvas>
        
      </div>
    </section>

   
  </div>

</div>

<div class="row-fluid">
  <div class="span6">
    <!-- Vector Map Example -->
     <section class="social-box">
      <header class="header">
        <h4><i class="icon-map-marker"></i> Informasi Detail Login</h4>
        <div class="tools">
        </div>
      </header>
      <table class="table table-striped table-bordered">
            <tr>
              <td width="30%">Nama  </td>
              <td class=""><?php echo $row_info['nama'] ?></td>

            </tr>
            <tr>
              <td width="30%">Hak Akses </td>
              <td class=""><?php echo $row_info['nama_hakakses']; ?></td>

            </tr>
            <tr>
              <td>Last Login </td>
              <td class=""><?php echo $row_info['last_login']; ?></td>

            </tr>
            <tr>
              <td>Last Login IP</td>
              <td class=""><?php echo $row_info['last_loginip']; ?></td>
            </tr>
			<tr>
              <td></td>
              <td class=""><a href='index.php?p=ubah_pass'><button class="btn btn-primary" type="button">Ubah Password</button></a></td>
            </tr>
          </table>
    </section>
  </div>
  
  
</div>


</div>
<!-- END CONTENT CONTAINER -->