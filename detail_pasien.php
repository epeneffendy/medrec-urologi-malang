<?php

  session_start();
  //session_unset();
  //session_destroy();
  ini_set('show_error',true);
  
  error_reporting(E_ERROR | E_WARNING | E_PARSE);
  
  include('includes/configs.php');
  include('includes/db_class.php');
  include('includes/functions.php');
  include('includes/route_functions.php');
  include('includes/ui_functions.php');

  date_default_timezone_set('Asia/Jakarta');
  DEFINE("const_page_index", basename($_SERVER['PHP_SELF']));

  $db = new mysqlDB(db_host, db_un, db_pwd, db_name);


  $key = $_GET['key'];
  $action = $_GET['act'];


  $sql_pasien = $db->exec_sql("select * from pasien where id_pasien = '$key'");
  $row_pasien = mysql_fetch_array($sql_pasien);
  $nama_pasien = $row_pasien['nama'];
   

  //Generate Navigation Bar
  $sql_rm = $db->exec_sql("select * FROM rm_rekapmedis WHERE id_pasien = '$key'");
  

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
    <link href="assets/plugins/bootstrap.fileupload/bootstrap-fileupload.min.css?v1.2.0" rel="stylesheet">
    <link href="assets/css/demo.css?v1.2.0" rel="stylesheet">
    <link href="assets/plugins/jquery.simplecolorpicker/jquery.simplecolorpicker.css?v1.2.0" rel="stylesheet">
    <link href="assets/css/themes/social.theme-blue.css?v1.2.0" rel="stylesheet" id="theme">
    <link href="assets/css/twitter-bootstrap/bootstrap-responsive.css?v1.2.0" rel="stylesheet">
    <!-- BEGIN STYLE CODE FOR THE CURRENT PAGE -->

    <script src="assets/plugins/jquery/jquery-1.7.1.min.js"></script>
    <script src="assets/plugins/jquery.ui/jquery-ui-1.10.1.custom.min.js?v1.2.0"></script>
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
      .errorsign{
            border: solid 1px #FF4242;
            background: #FFDFDF;   
        }

  </style>
    <!-- END STYLE CODE FOR THE CURRENT PAGE -->

    <style>

       input[type="text"].errorsign{
            border: solid 1px #FF4242;
            background: #FFDFDF;   
        }
        

        select.errorsign { 
          padding: 5px;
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

</head>    
<body>
    <!-- We add the sidebar-full class to the wrapper
    This is necessary for padding on left the navbar and
    the bady content -->
    <div class="wraper">
      <!-- /////////////////////////////////////////////////////////////////////// -->
    <!-- We indicate to the social sidebar that we want to use
    the full width mode -->
    <aside class="social-sidebar auto-hide">
      <!-- START the use settings section -->
      <div class="user-settings">
        <div class="arrow"></div>
        <!-- User Setting title -->
        <h3 class="user-settings-title">Settings shortcuts</h3>
        <!-- User Setting Content -->
        <div class="user-settings-content">
          <!-- It's not necessary any extra class to indicate
          the content of user setting option in the menu -->
          <a href="#my-profile">
            <div class="icon">
              <i class="icon-user"></i>
            </div>
            <div class="title">My Profile</div>
            <div class="content">View your profile</div>
          </a>
          <a href="#view-messages">
            <div class="icon">
              <i class="icon-envelope-alt"></i>
            </div>
            <div class="title">View Messages</div>
            <div class="content">You have <strong>17</strong> new messages</div>
          </a>
          <a href="#view-pending-tasks">
            <div class="icon">
              <i class="icon-tasks"></i>
            </div>

            <div class="title">View Tasks</div>
            <div class="content">You have <strong>8</strong> pending tasks</div>
          </a>
        </div><!-- /User Setting Content -->
        <!-- User settng Footer -->
        <div class="user-settings-footer">
          <a href="#more-settings">See more settings</a>
        </div>
      </div>
      <!-- END the use settings section -->
      <!-- Now we have se social sidebar content -->
      <!-- We use nanoScroller, then it's necessary the
      basic markup structure for this plugin
      http://jamesflorentino.github.io/nanoScrollerJS/ -->
      <div class="social-sidebar-content nano">
        <div class="content">
          <!-- The user name and avatar section -->
          <div class="user">
             <img class="avatar" width="25" height="25" src="assets/img/avatars/f-30x30.png" >
              <span><?php echo $_SESSION['ssn_nama']; ?></span>
            <!-- This is the trigger for the user settings menu -->
            <i class="icon-user trigger-user-settings"></i>
          </div>

          <!-- BEGIN NAVIGATION CONTROLS -->
          <div class="navigation-sidebar">
            <i class="switch-sidebar-icon icon-chevron-left"></i>
            <i class="switch-sidebar-full icon-chevron-right"></i>
            <span>Navigation</span>
          </div>
          <!-- END NAVIGATION CONTROLS -->

          <!-- The search field section -->
          <div class="search-sidebar">
            <img src="assets/img/icons/stuttgart-icon-pack/32x32/search.png" alt="Search">
            <form class="search-sidebar-form">
              <input type="text" class="search-query input-block-level" placeholder="Search">
            </form>
          </div>
          <div class="clearfix"></div>
          <!-- START the menu content section -->
          <section class="menu">
            <!-- We use accordion for the menu -->
            <div class="accordion" id="accordion2">
              <!-- If you want that a top item activated you must add the active
              class as shown in the next line and add the opened class next to
              the accordion-toggle class -->
              <?php if($key != ''){ ?>
              <div class="accordion-group active">
                <div class="accordion-heading">
                  <!-- ... and opened -->
                  <a class="accordion-toggle opened" data-toggle="collapse" data-parent="#accordion2" href="#collapse-form-stuff">
                    <img src="assets/img/icons/stuttgart-icon-pack/32x32/sitemap.png" alt="Form Stuff">
                    <span>Riwayat MRS </span>
                    <!-- You can add a badge -->
                    <!-- <span class="badge">3</span> -->
                    <!-- or an arrow -->
                    <span class="arrow"></span>
                  </a>
                </div>
                <!-- The top item children -->
                <ul id="collapse-form-stuff" class="accordion-body collapse nav nav-list collapse in">
                  <!-- An active child -->
                  <?php $i = 0; while($row_nav = mysql_fetch_array($sql_rm)){ $i++; ?>
                    <li><a href="detail_pasien.php?key=<?php echo $key; ?>&sub_key=<?php echo $row_nav['id_rekapmedis']; ?>">MRS Ke. <?php echo $i; ?></a></li>
                  <?php } ?>
                  
                </ul>
              </div>

              
               <!-- BEGIN ACCORDION GROUP -->
                  <div class="accordion-group ">
                    <!-- BEGIN ACCORDION HEADING -->
                    <div class="accordion-heading">
                        <a class="accordion-toggle" href="detail_pasien.php?key=<?php echo $key; ?>&act=add">
                        <img src="assets/img/icons/stuttgart-icon-pack/32x32/plus.png" alt="Form Stuff">
                    <span>Tambah Rekam Medis </span>
                  
                        </a>
                    </div>
                    <!-- END ACCORDION HEADING -->
                     
                  </div>
                  <!-- END ACCORDION GROUP -->
                  <? }else{ ?>

                    <div class="accordion-group ">
                    <!-- BEGIN ACCORDION HEADING -->
                    <div class="accordion-heading">
                        <a class="accordion-toggle " data-toggle="collapse" href="javascript:void(0)" onClick="goSave()">
                        <img src="assets/img/icons/stuttgart-icon-pack/32x32/save.png" alt="Simpan">
                    <span>Simpan </span>
                  
                        </a>
                    </div>
                    <!-- END ACCORDION HEADING -->
                     
                  </div>

                  <? } ?>

                  <div class="accordion-group ">
                    <!-- BEGIN ACCORDION HEADING -->
                    <div class="accordion-heading">
                        <a class="accordion-toggle "  href="index.php?p=daftar_pasien">
                        <img src="assets/img/icons/stuttgart-icon-pack/32x32/sign-out.png">
                    <span>Kembali Ke Daftar </span>
                  
                        </a>
                    </div>
                    <!-- END ACCORDION HEADING -->
                     
                  </div>

            </div>
          </section>
          <!-- END the menu content section -->
        </div>
      </div>
    </aside>
    <!-- /////////////////////////////////////////////////////////////////////// -->
    <header>
      <nav class="navbar navbar-blue navbar-fixed-top social-navbar">
       <div class="navbar-inner">
         <div class="container-fluid">
          <!-- This is the button that shows the social sidebar in tablets an phones -->
          <!-- Responsive navbar -> http://twitter.github.io/bootstrap/components.html#navbar -->
          <a class="btn btn-navbar" data-toggle="collapse" data-target=".social-sidebar">
           <span class="icon-bar"></span>
           <span class="icon-bar"></span>
           <span class="icon-bar"></span>
         </a>
         <a class="brand" href="#">
          Detail Pasien - <?php echo $nama_pasien; ?></a>


          <!-- BEGIN PANEL TEMPLATE SETTINGS TRIGGER -->
        <ul class="nav pull-right ">
          <li><a id="template-settings" href="#"><i class="icon-cog"></i></a></li>
          <li class="dropdown">
              <a href="#" class="dropdown-toggle" data-toggle="dropdown"><i class="icon-caret-down"></i></a>
              <ul class="dropdown-menu">
                
                <li><a href="logout.php"><i class="icon-off"></i> Log Out</a></li>
                <li class="divider"></li>
               
                </ul>
            </li>
        </ul>
        <!-- END PANEL TEMPLATE SETTINGS TRIGGER -->
        </div>


      </div>


    </nav>


  </header>
  <div id="main">
    <div class="container-fluid">
      <div class="row-fluid">
        <div class="span12">
          <h3 class="page-title">
            Detail Pasien
          </h3>
          <ul class="breadcrumb">
            <li>
              <i class="icon-home"></i>
              <a href="index.php?p=daftar_pasien">Daftar Pasien</a>
              <span class="icon-angle-right"></span>
            </li>
            <li><a href="#">Data Pasien</a>
            </li>
          </ul>
        </div>
      </div>
    </div>
    <div class="container-fluid">
      <div class="row-fluid">
        <div class="span12">
        <?php
          $sub_key = $_GET['sub_key'];
          
          if($sub_key != ''|| $key == '' || $action == 'add')
            include('rm_rekammedis.php');
          else
            echo "Untuk melihat Rekap Medis Pasien Pilih Riwayat Pasien pada panel kiri.";
        ?>
        </div>
      </div>
    </div>
  </div>
</div>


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
            App.init();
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