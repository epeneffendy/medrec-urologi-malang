<?php include('must_index.php'); 

  //include('includes/configs.php');
  //include('includes/db_conn.php');
  //include('includes/functions.php');
  //include('includes/route_functions.php');
  //include('includes/ui_functions.php');

?>
<!DOCTYPE html>
<!--
  Product:        Social - Premium Responsive Admin Template
  Version:        v1.2.0
  Copyright:      2013 CesarLab.com
  License:        http://themeforest.net/licenses
  Live Preview:   http://go.cesarlab.com/SocialAdminTemplate
  Purchase:       http://go.cesarlab.com/PurchaseSocial
-->
<!--[if IE 8]>         <html class="no-js lt-ie9"> <![endif]-->
<!--[if gt IE 8]><!--> <html class="no-js"> <!--<![endif]-->

<head>
    <meta charset="utf-8">
    <title>Urologi Malang - Medical Record</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="">

    <link rel="shortcut icon" href="assets/img/favicon.ico?v1.2.0" />
    <link rel="icon" type="image/gif" href="assets/img/favicon.gif?v1.2.0">

    <!-- BEGIN STYLE CODES -->
    <link href="assets/css/twitter-bootstrap/bootstrap.css?v1.2.0" rel="stylesheet">
    <link href="assets/css/social-jquery-ui-1.10.0.custom.css?v1.2.0" rel="stylesheet">
    <link href="assets/css/social.css?v1.2.0" rel="stylesheet">
    <link href="assets/css/social.plugins.css?v1.2.0" rel="stylesheet">
    <link href="assets/css/social.examples.css?v1.2.0" rel="stylesheet">
    <link href="assets/css/font-awesome.css?v1.2.0" rel="stylesheet">

    <!--[if lt IE 9]>
    <link rel="stylesheet" type="text/css" href="/templates/social/assets/css/social-jquery.ui.1.10.0.ie.css"/>
    <![endif]-->

    <!-- BEGIN STYLE CODE FOR THE CURRENT PAGE -->
        <!-- END STYLE CODE FOR THE CURRENT PAGE -->
   
    <link href="assets/css/demo.css?v1.2.0" rel="stylesheet">
    <link href="assets/plugins/jquery.simplecolorpicker/jquery.simplecolorpicker.css?v1.2.0" rel="stylesheet">
    <link href="assets/css/themes/social.theme-blue.css?v1.2.0" rel="stylesheet" id="theme">
    <link href="assets/css/twitter-bootstrap/bootstrap-responsive.css?v1.2.0" rel="stylesheet">
    <!-- BEGIN STYLE CODE FOR THE CURRENT PAGE -->

    <script src="assets/plugins/jquery/jquery-1.9.1.min.js?v1.2.0"></script>
    <script src="assets/plugins/jquery.ui/jquery-ui-1.10.1.custom.min.js?v1.2.0"></script>
    <script src="assets/plugins/jquery/jquery.common.js"></script>

    <script src="assets/js/form.js" type="text/javascript"></script>
    <script src="assets/js/pager.js" type="text/javascript"></script>

    <link href="assets/css/table.css" rel="stylesheet">

    <!-- Facebox 
    <script type="text/javascript" src="assets/js/facebox.js"></script>
    <link rel="stylesheet" type="text/css" href="assets/css/facebox.css" media="screen" />
    <script type="text/javascript">
        $(document).ready(function($) {
            $('#pacebuk').facebox({
                loadingImage : 'assets/img/loading.gif',
                closeImage   : 'assets/img/closelabel.png'
            })
            
            $('a[rel*=pacebuk]').facebox({
                loadingImage : 'assets/img/loading.gif',
                closeImage   : 'assets/img/closelabel.png'
            })
        })
    </script>
-->

  <link href="assets/plugins/jquery.jqvmap/jqvmap.css?v1.2.0" rel="stylesheet">
  <style>
      #g1, #g2, #g3 {
        width:200px; height:160px;
        display: inline-block;
        /*margin: 5px;*/
      }

  </style>
    <!-- END STYLE CODE FOR THE CURRENT PAGE -->

    <style>
        .wraper #main{
            margin-top: 40px;
        }
       

    .tabbable .nav-tabs,
    .tabbable .nav-pills {
      position: relative;
    }
    </style>
    <!-- END STYLE CODES -->
    <!-- Le HTML5 shim, for IE6-8 support of HTML5 elements -->
    <!--[if lt IE 9]>
      <script src="/templates/social/assets/plugins/html5shiv.js"></script>
    <![endif]-->

    <!--[if lte IE 8]>
        <script src="/templates/social/assets/plugins/respond/respond.min.js"></script>
        <script language="javascript" src="/templates/social/assets/plugins/jquery.flot/excanvas.min.js"></script>
    <![endif]-->
>
    <!-- END STYLE CODE FOR THE CURRENT PAGE -->

    <style>
        .wraper #main{
            margin-top: 40px;
        }
        input[type="text"].errorsign{
            border: solid 1px #FF4242;
            background: #FFDFDF;   
        }
        select.errorsign { 
          padding: 5px;
        }
    </style>
    <!-- END STYLE CODES -->
    <!-- Le HTML5 shim, for IE6-8 support of HTML5 elements -->
    <!--[if lt IE 9]>
      <script src="/templates/social/assets/plugins/html5shiv.js"></script>
    <![endif]-->

    <!--[if lte IE 8]>
        <script src="/templates/social/assets/plugins/respond/respond.min.js"></script>
        <script language="javascript" src="/templates/social/assets/plugins/jquery.flot/excanvas.min.js"></script>
    <![endif]-->

</head>
<body>
<!-- BEGIN WRAPER -->
<div class="wraper">
  <?php include("inc_sidebar.php"); //Sidebar Menu?>
<header>
  <?php include("inc_navbar.php"); ?>
</header>
<!-- BEGIN MAIN CONTAINER -->
<div id="main">
<?php 
        $p = $_GET['p'];
        if($p == 'home') include 'home.php';
        elseif($p == 'ubah_pass') include 'change_password.php';
        elseif($p == 'daftar_pasien') include 'daftar_pasien.php';
        elseif($p == 'detail_pasien') include 'detail_pasien.php';
        elseif($p == 'detail_pasien_rm') include 'detail_pasien_rm.php';
        elseif($p == 'daftar_diagnosa') include 'daftar_diagnosa.php';
        elseif($p == 'detail_diagnosa') include 'detail_diagnosa.php';
        elseif($p == 'daftar_terapi') include 'daftar_terapi.php';
        elseif($p == 'detail_terapi') include 'detail_terapi.php';
        elseif($p == 'daftar_morbid') include 'daftar_morbid.php';
        elseif($p == 'detail_morbid') include 'detail_morbid.php';
        elseif($p == 'daftar_user') include 'daftar_user.php';
        elseif($p == 'detail_user') include 'detail_user.php';
        elseif($p == 'daftar_kategoripertanyaan') include 'daftar_kategoripertanyaan.php';
        elseif($p == 'detail_kategoripertanyaan') include 'detail_kategoripertanyaan.php';
        elseif($p == 'daftar_pertanyaan_medis') include 'daftar_pertanyaan_medis.php';
        elseif($p == 'detail_pertanyaan_medis') include 'detail_pertanyaan_medis.php';
        elseif($p == 'daftar_tipe_jawaban') include 'daftar_tipe_jawaban.php';
        elseif($p == 'detail_tipe_jawaban') include 'detail_tipe_jawaban.php';
        elseif($p == 'rekam_medis') include 'rekam_medis.php';
        elseif($p == 'daftar_hakakses') include 'daftar_hakakses.php';
        elseif($p == 'detail_hakakses') include 'detail_hakakses.php';
        elseif($p == 'daftar_kegiatan_ilmiah') include 'daftar_kegiatan_ilmiah.php';
        elseif($p == 'detail_kegiatan_ilmiah') include 'detail_kegiatan_ilmiah.php';
        elseif($p == 'daftar_morbiditas') include 'daftar_morbiditas.php';
        elseif($p == 'detail_morbiditas') include 'detail_morbiditas.php';
        elseif($p == 'laporan_morbiditas_ppd') include 'laporan_morbiditas_ppd.php';
        elseif($p == 'laporan_kegiatanilmiah') include 'laporan_kegiatanilmiah.php';
        elseif($p == 'laporan_morbiditas') include 'laporan_morbiditas.php';
        //elseif($p == 'daftar_publikasi_ilmiah') include 'daftar_publikasi_ilmiah.php';
        //elseif($p == 'detail_publikasi_ilmiah') include 'detail_publikasi_ilmiah.php';
        elseif($p == 'lihat_rekapmedis') include 'lihat_rekapmedis.php';
        elseif($p == 'detail_rekammedis_pasien') include 'detail_rekammedis_pasien.php';
        elseif($p == 'cari_tindakan') include 'cari_tindakan.php';
        elseif($p == 'tambah_rekam_medis') include 'tambah_rekam_medis.php';
        elseif($p == 'daftar_resumesemester') include 'daftar_resumesemester.php';
        elseif($p == 'detail_resume') include 'detail_resume.php';
        elseif($p == 'cari_pasien') include 'cari_pasien.php';
        elseif($p == 'laporan_rmpasien') include 'laporan_rmpasien.php';
        else include 'home.php';
?>
<?php include("inc_footer.php"); ?>
</div>
<!-- END MAIN CONTAINER -->
</div>
<!-- END WRAPER -->

<?php include("inc_settingpanel.php"); ?>
    <!-- BEGIN JAVASCRIPT CODES -->
    <!-- BEGIN GENERAL JAVASCRIPT CODE -->
            
    <script src="assets/plugins/jquery.ui.touch-punch/jquery.ui.touch-punch.js?v1.2.0"></script>
    <script src="assets/plugins/twitter-bootstrap/bootstrap.js?v1.2.0"></script>

    <!--[if lte IE 8]>
    <script src="/templates/social/assets/plugins/placeholders/placeholders.min.js"></script>
    <![endif]-->

        <script src="assets/plugins/holder/holder.js?v1.2.0"></script>
            <script src="assets/plugins/jquery.slimscroll/jquery.slimscroll.min.js?v1.2.0"></script>
    <script src="assets/plugins/jquery.cookie/jquery.cookie.js?v1.2.0"></script>
    <script src="assets/plugins/jquery.simplecolorpicker/jquery.simplecolorpicker.js?v1.2.0"></script>

    <script src="assets/plugins/jquery.ui.chatbox/jquery.ui.chatbox.js?v1.2.0"></script>
    <script src="assets/js/chatboxManager.js?v1.2.0"></script>
    <script src="assets/plugins/jquery.livefilter/jquery.livefilter.js"></script>

    <script src="assets/js/extents.js?v1.2.0"></script>
    <script src="assets/js/app.js?v1.2.0"></script>
    <script src="assets/js/panel.js?v1.2.0"></script>
    <script src="assets/js/sidebar.js?v1.2.0"></script>

    <script>
    /*<![CDATA[*/
        $(function() {
            
            Panel.init({ urlThemes: 'assets/css/themes/social.theme-'});
            SideBar.init({shortenOnClickOutside: false});
        });
    /*]]>*/
    </script>

    <!-- END GENERAL JAVASCRIPT CODE -->

    <!-- BEGIN JAVASCRIPT CODES FOR THE CURRENT PAGE -->


  

    <script src="assets/plugins/jquery.sparkline/jquery.sparkline.min.js?v1.2.0"></script>
    <script src="assets/plugins/jquery.gritter/jquery.gritter.min.js?v1.2.0"></script>
    <script src="assets/plugins/bootstrap.daterangepicker/moment.js?v1.2.0"></script>
    <script src="assets/plugins/bootstrap.daterangepicker/daterangepicker.js?v1.2.0"></script>
    <script src="assets/plugins/jquery.pulsate/jquery.pulsate.min.js?v1.2.0"></script>
    <script src="assets/plugins/bootstrap.fileupload/bootstrap-fileupload.min.js"></script>
    <script src="assets/plugins/bootstrap.tabdrop/bootstrap-tabdrop.js?v1.2.0"></script>
    <script>
    $('#tabdrop .nav-tabs').tabdrop();
    </script>
    <!--[if lte IE 8]><script language="javascript" type="text/javascript" src="/templates/social/assets/plugins/jquery.flot/excanvas.min.js"></script><![endif]-->

   

    

    <!-- END JAVASCRIPT CODES FOR THE CURRENT PAGE -->
    <!-- END JAVASCRIPT CODES -->





  </body>

</html>
