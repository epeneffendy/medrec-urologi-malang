<?php 
    session_start();

    $mode = htmlspecialchars($_POST['mode']);


    include('includes/configs.php');
	include('includes/db_class.php');
	include('includes/functions.php');
	include('includes/ui_functions.php');
	
	date_default_timezone_set('Asia/Jakarta');

	$db = new mysqlDB(db_host, db_un, db_pwd, db_name);

   
    if($mode == 'tambahpertanyaan' or $mode = 'editpertanyaan'){

    $arr_statusaktif = arrStatusAktif();

    $p_data = "Kategori Pertanyaan ";


    $key = $_POST['key_det'];
    $parent_key = $_POST['parent_key'];
   	$kode_kategoripertanyaan = $_POST['kode_kategoripertanyaan'];

    if($key != ''){
        $page_title = 'Edit '.$p_data;

        $sql = $db->exec_sql("select * from rm_pertanyaan where kode_pertanyaan = '$key'");

        $row = mysql_fetch_array($sql);


       

    }else{
        $page_title = 'Tambah '.$p_data;


       

        $max_kode = mysql_fetch_array($db->exec_sql("select max(kode_pertanyaan) as kode from rm_pertanyaan where kode_kategoripertanyaan = '$kode_kategoripertanyaan'"));

 

       $get_kode = substr($max_kode['kode'], 5,3)+1;

        $row['kode_pertanyaan'] = $kode_kategoripertanyaan.str_pad($get_kode, 3,0, STR_PAD_LEFT);
       

    }



  
  if($parent_key != ''){

    
  	
    $induk = mysql_fetch_array($db->exec_sql("select * from rm_pertanyaan where kode_pertanyaan = '$parent_key'"));
  }else{

    $parent_key = $row['parent_kodepertanyaan'];

    $induk = mysql_fetch_array($db->exec_sql("select * from rm_pertanyaan where kode_pertanyaan = '$parent_key'"));
  }
  


   $sql_jawaban = $db->exec_sql("select * from rm_tipejawaban where (1=1) ");
   $a_tipejawaban = array();
   while($row_tj = mysql_fetch_array($sql_jawaban)){
   		$a_tipejawaban[$row_tj['id_tj']] = $row_tj['nama_tj'];
   }

?>
<form id='frm_detail_pop' name='frm_detail_pop' action='javascript:void(null)'>

    

            <?php if($parent_key != '' or $row['level'] > 1){ ?>
            <div class="control-group">
              <label class="control-label">Induk Pertanyaan</label>
              <div class="controls">
               <?php echo $induk['kode_pertanyaan'].' - '.$induk['pertanyaan']; ?>
                <input type="hidden" name="parent_kodepertanyaan" id="parent_kodepertanyaan" value="<?php echo $parent_key; ?>"> 
              </div>
           </div>
            <? } ?>
           <div class="control-group">
              <label class="control-label">Kode Pertanyaan <font color="red"> * </font></label>
              <div class="controls">
                <?php echo ctrlUi::createTextBox('kode_pertanyaan',$row['kode_pertanyaan'],'span3',50,30,true,'readonly'); ?>
                <span class="help-inline">Generate Otomatis Oleh System</span>
              </div>
           </div>
            <div class="control-group">
              <label class="control-label">Pertanyaan <font color="red"> * </font> </label>
              <div class="controls">
               <?php echo ctrlUi::createTextArea('pertanyaan',$row['pertanyaan'],'span6',4,35,true); ?>
              </div>
           </div>
           <div class="control-group">
              <label class="control-label">Tipe Jawaban</label>
              <div class="controls">
              <?php echo ctrlUi::createSelect('kode_tj',$a_tipejawaban,$row['kode_tj'],'span6',true,'',true); ?>
              </div>
           </div>
           <div class="control-group">
              <label class="control-label">Add Text</label>
              <div class="controls">
                <?php echo ctrlUi::createTextBox('text_add',$row['text_add'],'span3',50,30,true,''); ?>
                
              </div>
           </div>



           
    <input type="hidden" name="key_det" id="key_det" value="<?php echo $key; ?>">
    <input type="hidden" name="act_det" id="act_det">
    <input type="hidden" name="kode_kategoripertanyaan" id="kode_kategoripertanyaan" value="<?php echo $kode_kategoripertanyaan; ?>">
</form>
<script type="text/javascript">
	
	var execpage_pop = "page_exec/detail_pertanyaan_exec.php";
 	

       

	function simpanPertanyaan(){
		$("#act_det").val("save");

		var detail_data = $("#frm_detail_pop").serializeArray();

		 $.ajax({
            type: "POST",
            url: execpage_pop,
            data: detail_data,
            timeout: 20000,
            
            success: function(data) {alert(data);
                if(data == 'success'){
                	$('#myModal').modal('hide');

                	getDetailPertanyaan();
                }else{
                	alert("Penyimpanan data gagal, silahkan coba lagi");
                }
            },
            
            error: function(obj,err) {
                if(err == "timeout") {
                    alert("Proses pemuatan data timeout, coba ulangi sekali lagi.");
                }
            }
        });
	}
	function keluar(){
		$('#myModal').modal('hide');
	}
</script>
 <? }else{ ?>
Restricted Area

 <? } ?>


