<?php 
  $p = $_GET['p'];
?>
<!-- BEGIN SIDEBAR -->
  <aside class="social-sidebar">

    <!-- BEGIN USER SETTINGS -->
    <div class="user-settings">
      <?php /*
        <div class="arrow"></div>
        <h3 class="user-settings-title">Settings shortcuts</h3>
        <div class="user-settings-content">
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
        </div>
        <div class="user-settings-footer">
            <a href="#more-settings">See more settings</a>
        </div>
        */?>
    </div>
    <!-- END USER SETTINGS -->
    
    <!-- BEGIN SIDEBAR CONTENT -->
    <div class="social-sidebar-content">
        <div class="scrollable">
            <!-- BEGIN USER INFO SECTION -->
            <div class="user">
              <img class="avatar" width="25" height="25" src="assets/img/avatars/f-30x30.png" >
              <span><?php echo $_SESSION['ssn_nama']; ?></span>
              <i class="icon-user trigger-user-settings"></i>
            </div>
            <!-- END USER INFO SECTION -->
            <!-- BEGIN NAVIGATION CONTROLS -->
            <div class="navigation-sidebar">
              <i class="switch-sidebar-icon icon-chevron-left"></i>
              <i class="switch-sidebar-full icon-chevron-right"></i>
              <span>Navigation</span>
            </div>
            <!-- END NAVIGATION CONTROLS -->
            <!-- BEGIN SEARCH SIDEBAR FORM -->
            <div class="search-sidebar">
              <img src="assets/img/icons/stuttgart-icon-pack/32x32/search.png" alt="Search">
              <form class="search-sidebar-form">
                <input type="text" class="search-query input-block-level" placeholder="Search">
              </form>
            </div>
            <!-- END SEARCH SIDEBAR FORM -->
            <!-- BEGIN MENU SECTION -->
            <section class="menu">
                <!-- BEGIN ACCORDION SECTION -->
                <div class="accordion" id="accordion2">

                  <!-- BEGIN ACCORDION GROUP -->
                  <div class="accordion-group <?php echo ($p == 'home' ? 'active' : '') ?>">
                    <!-- BEGIN ACCORDION HEADING -->
                    <div class="accordion-heading">
                    <a class="accordion-toggle <?php echo ($p == 'home' ? 'opened' : '') ?>" href="?p=home">
                    <img src="assets/img/icons/stuttgart-icon-pack/32x32/home.png" alt="Dashboard">
                    <span>Beranda </span>
                        </a>
                    </div>
                    <!-- END ACCORDION HEADING -->
                  </div>
                  <!-- END ACCORDION GROUP -->


                   <!-- BEGIN ACCORDION GROUP -->
                  <div class="accordion-group <?php echo ($p == 'daftar_pasien' || $p == 'cari_pasien' ? 'active' : '') ?>">
                    <!-- BEGIN ACCORDION HEADING -->
                    <div class="accordion-heading">
                      <a class="accordion-toggle <?php echo ($p == 'daftar_pasien' || $p == 'cari_pasien' ? 'opened' : '') ?>" data-toggle="collapse" data-parent="#accordion2" href="#collapse-pasien">
                        <img src="assets/img/icons/stuttgart-icon-pack/32x32/my-account.png" alt="Pasien">
                      <span>Pasien </span><span class="arrow"></span>
                        </a>
                    </div>
                    <!-- END ACCORDION HEADING -->
                                            <!-- BEGIN MENU LIST ITEMS -->
                        <ul id="collapse-pasien" class="accordion-body nav nav-list collapse ">
                          <li><a href="?p=daftar_pasien">Daftar Pasien</a></li>
                          <li><a href="detail_pasien.php">Tambah Rekam Medis</a></li>
                           <li><a href="?p=cari_pasien">Cari Pasien</a></li>
                        </ul>
                        <!-- END MENU LIST ITEMS -->
                  </div>
                  <!-- END ACCORDION GROUP -->

                  

                  <!-- BEGIN ACCORDION GROUP -->
                  <div class="accordion-group <?php echo ($p == 'daftar_kategoripertanyaan' || $p == 'daftar_tipe_jawaban' ? 'active' : '') ?>">
                    <!-- BEGIN ACCORDION HEADING -->
                    <div class="accordion-heading">
                      <a class="accordion-toggle <?php echo ($p == 'daftar_kategoripertanyaan' || $p == 'daftar_tipe_jawaban' ? 'opened' : '') ?>" data-toggle="collapse" data-parent="#accordion2" href="#collapse-tables">
                        <img src="assets/img/icons/stuttgart-icon-pack/32x32/attibutes.png" alt="Tables">
                      <span>Form Medis </span><span class="arrow"></span>
                        </a>
                    </div>
                    <!-- END ACCORDION HEADING -->
                                            <!-- BEGIN MENU LIST ITEMS -->
                        <ul id="collapse-tables" class="accordion-body nav nav-list collapse ">
                          <li><a href="?p=daftar_kategoripertanyaan">Kategori Pertanyaan</a></li>
                          <li><a href="?p=daftar_tipe_jawaban">Tipe Jawaban</a></li>

                        </ul>
                        <!-- END MENU LIST ITEMS -->
                  </div>
                  <!-- END ACCORDION GROUP -->

                  <!-- BEGIN ACCORDION GROUP -->
                  <div class="accordion-group <?php echo ($p == 'daftar_kegiatan_ilmiah' || $p == 'daftar_morbiditas' || $p == 'daftar_resumesemester' ? 'active' : '') ?>">
                    <!-- BEGIN ACCORDION HEADING -->
                    <div class="accordion-heading">
                      <a class="accordion-toggle <?php echo ($p == 'daftar_kegiatan_ilmiah' || $p == 'daftar_morbiditas' || $p == 'daftar_resumesemester' ? 'opened' : '') ?>" data-toggle="collapse" data-parent="#accordion2" href="#collapse-pendidikan">
                        <img src="assets/img/icons/stuttgart-icon-pack/32x32/attibutes.png" alt="Pendidikan">
                      <span>Pendidikan </span><span class="arrow"></span>
                        </a>
                    </div>
                    <!-- END ACCORDION HEADING -->
                                            <!-- BEGIN MENU LIST ITEMS -->
                        <ul id="collapse-pendidikan" class="accordion-body nav nav-list collapse ">
                          <li><a href="?p=daftar_kegiatan_ilmiah">Kegiatan Ilmiah</a></li>
                          <li><a href="?p=daftar_morbiditas">Morbiditas</a></li>
                          
                           <li><a href="?p=daftar_resumesemester">Resume Semester</a></li>

                        </ul>
                        <!-- END MENU LIST ITEMS -->
                  </div>
                  <!-- END ACCORDION GROUP -->



                  <!-- BEGIN ACCORDION GROUP -->
                  <div class="accordion-group <?php echo ($p == 'laporan_rmpasien' || $p == 'laporan_morbiditas_ppd' ? 'active' : '') ?>">
                    <!-- BEGIN ACCORDION HEADING -->
                    <div class="accordion-heading">
                        <a class="accordion-toggle <?php echo ($p == 'laporan_rmpasien' || $p == 'laporan_morbiditas_ppd' ? 'opened' : '') ?>" data-toggle="collapse" data-parent="#accordion2" href="#collapse-laporan">
                        <img src="assets/img/icons/stuttgart-icon-pack/32x32/featured.png" alt="Form Stuff">
                    <span>Laporan </span>
                    <span class="arrow"></span>
                        </a>
                    </div>
                    <!-- END ACCORDION HEADING -->
                      <!-- BEGIN MENU LIST ITEMS -->
                        <ul id="collapse-laporan" class="accordion-body nav nav-list collapse "> 
                          <li><a href="?p=laporan_rmpasien">Laporan Rekam Medis Pasien</a></li>
                           <li><a href="?p=laporan_morbiditas_ppd">Laporan Morbiditas</a></li>
                          <?php /*
                            <li><a href="?p=laporan_kegiatanilmiah">Laporan Kegiatan Ilmiah</a></li>
                            <li><a href="?p=laporan_ppds">Laporan PPDS</a></li>
                          */?>
                          
                        </ul>
                        <!-- END MENU LIST ITEMS -->
                  </div>
                  <!-- END ACCORDION GROUP -->

                  


                         
                  <!-- BEGIN ACCORDION GROUP -->
                  <div class="accordion-group <?php echo ($p == 'daftar_diagnosa' || $p == 'daftar_terapi' || $p == 'daftar_morbid' || $p == 'daftar_publikasi_ilmiah' ? 'active' : '') ?>">
                    <!-- BEGIN ACCORDION HEADING -->
                    <div class="accordion-heading">
                        <a class="accordion-toggle <?php echo ($p == 'daftar_diagnosa' || $p == 'daftar_terapi' || $p == 'daftar_morbid' || $p == 'daftar_publikasi_ilmiah' ? 'opened' : '') ?>" data-toggle="collapse" data-parent="#accordion2" href="#collapse-form-stuff">
                        <img src="assets/img/icons/stuttgart-icon-pack/32x32/invoice.png" alt="Form Stuff">
                    <span>Data Master </span>
                    <span class="arrow"></span>
                        </a>
                    </div>
                    <!-- END ACCORDION HEADING -->
                      <!-- BEGIN MENU LIST ITEMS -->
                        <ul id="collapse-form-stuff" class="accordion-body nav nav-list collapse "> 
                          <li><a href="?p=daftar_diagnosa">Daftar Diagnosa</a></li>
                          <li><a href="?p=daftar_terapi">Daftar Terapi</a></li>
                          <li><a href="?p=daftar_morbid">Daftar Morbiditas</a></li>
                          <!--<li><a href="?p=daftar_publikasi_ilmiah">Publikasi Ilmiah</a></li>-->
                        </ul>
                        <!-- END MENU LIST ITEMS -->
                  </div>
                  <!-- END ACCORDION GROUP -->




                  <!-- BEGIN ACCORDION GROUP -->
                  <div class="accordion-group ">
                    <!-- BEGIN ACCORDION HEADING -->
                    <div class="accordion-heading">
                                              <a class="accordion-toggle " data-toggle="collapse" data-parent="#accordion2" href="#collapse-layouts">
                                              <img src="assets/img/icons/stuttgart-icon-pack/32x32/settings.png" alt="Layouts">
                    <span>Settings </span><span class="arrow"></span>
                        </a>
                    </div>
                    <!-- END ACCORDION HEADING -->
                                            <!-- BEGIN MENU LIST ITEMS -->
                        <ul id="collapse-layouts" class="accordion-body nav nav-list collapse ">
                          <?php if($_SESSION['ssn_id_hakakses'] == '1'){ ?>
                            <li><a href="?p=daftar_user">User</a></li> 
                            <li><a href="?p=daftar_hakakses">Hak Akses</a></li>
                          <? } ?>
                            <li><a href="logout.php">Log Out</a></li>

                        </ul>

                        <!-- END MENU LIST ITEMS -->
                  </div>
                  <!-- END ACCORDION GROUP -->
                  

                </div>
                <!-- END ACCORDION SECTION -->
              </section>
            <!-- END MENU SECTION -->

        </div>


    </div>
<!-- END SIDEBAR CONTENT -->
</aside>
  <!-- END SIDEBAR -->