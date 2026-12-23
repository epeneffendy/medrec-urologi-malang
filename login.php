<?php 
  session_start();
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
  <link href="assets/css/social.css?v1.2.0" rel="stylesheet">
  <link href="assets/css/font-awesome.css?v1.2.0" rel="stylesheet">
  <link href="assets/css/twitter-bootstrap/bootstrap-responsive.css?v1.2.0" rel="stylesheet">

  <style type="text/css">
  body {
    padding-top: 40px;
    padding-bottom: 40px;
    background-color: #96a6d6;
  }
  </style>


  <style>
  .wraper #main{
    margin-top: 40px;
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
        <!-- BEGIN FORMS CONTAINER -->
        <div class="container">
          <!-- BEGIN LOGIN FORM -->
            <form class="form-login" method="post" action="login_exec.php">
            <h2 class="form-heading">Silahkan Log in</h2>
             <h7 align="center"><?php echo $_SESSION['msg_login']; ?></h7>
            <input type="text" class="input-block-level" placeholder="Username" name="txtUsername" id="txtUsername">
            <input type="password" class="input-block-level" placeholder="Password" name="txtPassword" id="txtPassword">
            
            <div class="row-fluid">
              <label class="checkbox span6">
                <input type="checkbox" value="remember-me"> Remember me
              </label>
              <button class="btn btn-primary pull-right span6" type="submit">Log in</button>
            </div>
            <div class="forget-password">
              <p class="text-center">Lupa Password? <a href="#" id="link-forgot">Klik di sini untuk reset password</a></p>
            </div>
            
          </form>
          <!-- END LOGIN FORM -->
          
          <!-- BEGIN FORGOT PASSWORD FORM -->
          <form class="form-forgot hide" method="get" action="http://cesarlab.com/templates/social/demo/dashboard.html">
            <h2 class="form-heading">Forgot password</h2>

            <p>Enter your email address to reset your password</p>

            <div class="input-prepend input-fullwidth">
              <span class="add-on"><i class="icon-envelope-alt"></i></span>
              <div class="input-wrapper">
                <input type="text" placeholder="Email"/>
              </div>
            </div>

            <div class="form-actions">
              <button class="btn btn-primary btn-back" type="button"><i class="icon-angle-left"></i> Back</button>
              <button class="btn btn-success pull-right" type="button">Send</button>
            </div>
          </form>
          <!-- END FORGOT PASSWORD FORM -->
          <!-- BEGIN FOOTER -->
          <div class="form-footer-copyright">
            2023 © Powered By - Urologi RSSA Malang
          </div>
          <!-- END FOOTER -->
        </div>
        <!-- END FORMS CONTAINER -->

        <!-- BEGIN JAVASCRIPT CODES -->
        <script src="assets/plugins/jquery/jquery-1.9.1.min.js?v1.2.0"></script>
        <script src="assets/js/login.js?v1.2.0"></script>

        <script>
        $(function() {
          Login.init()
        });
        </script>
        <!-- END JAVASCRIPT CODES -->





      </body>

      </html>
