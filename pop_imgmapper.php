<?php

	

	session_start();

	$id_pasien = $_GET['key'];
	$id_rm = $_GET['sub_key'];
    
    //ini_set('show_error',true);
    
    include('includes/configs.php');
    include('includes/db_class.php');
    include('includes/functions.php');
    
    date_default_timezone_set('Asia/Jakarta');

    $db = new mysqlDB(db_host, db_un, db_pwd, db_name);


    $act = $_POST['act'];


    if($act == 'save'){
    	//print_r($_POST);

    	$a_res = array();
    	
    	for($i=2;$i<10;$i++){
    		$a_res[$i]['x'] = $_POST['axis_X'.$i];
    		$a_res[$i]['y'] = $_POST['axis_Y'.$i];
    	}

    	//print_r($a_res);

    	$query = "insert into rm_mappicture (id_rekapmedis,axis_x,axis_y) values ";
    	$addsql = "";
    	foreach($a_res as $a){
    		if($a['x'] != '' && $a['y'] != '')
    			$addsql .= "('".$id_rm."','".$a['x']."','".$a['y']."'),";
    	}

    	$query .= $addsql;
    	$query = substr($query,0,strlen($query)-1);

    	$do_x =$db->exec_sql($query);
    }elseif($act == 'update'){


    	$del_data = $db->exec_sql("delete from rm_mappicture where id_rekapmedis = '$id_rm'");
    	//print_r($_POST);

	    	$a_res = array();
	    	
	    	for($i=2;$i<10;$i++){
	    		$a_res[$i]['x'] = $_POST['axis_X'.$i];
	    		$a_res[$i]['y'] = $_POST['axis_Y'.$i];
	    	}

	    	//print_r($a_res);

	    	$query = "insert into rm_mappicture (id_rekapmedis,axis_x,axis_y) values ";
	    	$addsql = "";
	    	foreach($a_res as $a){
	    		if($a['x'] != '' && $a['y'] != '')
	    			$addsql .= "('".$id_rm."','".$a['x']."','".$a['y']."'),";
	    	}

	    	$query .= $addsql;
	    	$query = substr($query,0,strlen($query)-1);

	    	$do_x =$db->exec_sql($query);
    }




    $sql_cek = "select * from rm_mappicture where id_rekapmedis = '$id_rm'";
    $do_cek = $db->exec_sql($sql_cek);
    $num_row = mysql_num_rows($do_cek);

    $s = 1;
    while($rw = mysql_fetch_array($do_cek)){$s++;
    	$a_img[$s]['x'] = $rw['axis_x'];
    	$a_img[$s]['y'] = $rw['axis_y'];

    }


    //print_r($a_img);


    


	
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<title>Urologi</title>

	
	<!-- Another -->
	
</head>

<body onload="">
	<div id="col_full">
		<div class="box0">
			
		<style>
			.tbl_list {background-color:#92A2BE;}
			.tbl_list th {background-color:#D1DEED;}
			.tbl_list td {background-color:#eeeeee;}
			  
			.ui-button { margin-left: -1px; }
			.ui-button-icon-only .ui-button-text { padding: 0.150em; } 
			.ui-autocomplete-input { margin: 0; padding: 0.150em 0 0.150em 0.150em;}
	
			.div2 {position:absolute;top:0px;left:0px;visibility:hidden;z-index:1;color:black;}
			.div3 {position:absolute;visibility:visible;z-index:10;font-family:monospace;font-size:30px;font-weight:900;color:black;}
		</style>

		<form name="imgform" id="imgform" style="width:676px; margin:5px 0px 0px 5px; padding:5px; background-color:#EEE; ">
			<input type="hidden" value="21" name="p">
			<input type="hidden" value="picture" name="a">
			<input type="hidden" value="1001220" name="register">
			<input type="hidden" value="OK" name="simpan">
			<input type="hidden" value="free" name="v">
			<table cellspacing="1" cellpadding="1">
				<tbody><tr><td align="center" class="header2" style="width:676px !important;"> -- SKEMA PASIEN <?php echo $_SESSION['ssn_nama']; ?> -- </td></tr>
				<tr><td align="center" class="header2" style="width:676px !important;">
					<div class="div1" id="div1">
						
						<?php 
							if($num_row == 0){
						?>
							<img onclick="showP(event, 0)" alt="imagemap" src="assets/img/status_uro.jpg">
							<div style="left:px;top:px;" onclick="hideP(2)" class="div2" id="div_2">  X  </div>
							<div style="left:px;top:px;" onclick="hideP(3)" class="div2" id="div_3">  X  </div>
							<div style="left:px;top:px;" onclick="hideP(4)" class="div2" id="div_4">  X  </div>
							<div style="left:px;top:px;" onclick="hideP(5)" class="div2" id="div_5">  X  </div>
							<div style="left:px;top:px;" onclick="hideP(6)" class="div2" id="div_6">  X  </div>
							<div style="left:px;top:px;" onclick="hideP(7)" class="div2" id="div_7">  X  </div>
							<div style="left:px;top:px;" onclick="hideP(8)" class="div2" id="div_8">  X  </div>
							<div style="left:px;top:px;" onclick="hideP(9)" class="div2" id="div_9">  X  </div>
						<?php 
							}else{ 

						?>
							<img onclick="showP(event, 0)" alt="imagemap" src="assets/img/status_uro.jpg">
							<?php for($y=2;$y<10;$y++){?>

								<div style="left:<?php echo $a_img[$y]['x']; ?>px;top:<?php echo $a_img[$y]['y']; ?>px;" onclick="hideP(<?php echo $y; ?>)" class="<?php echo ($a_img[$y]['x'] != '' ? 'div3' : 'div2') ?>" id="div_<?php echo $y; ?>">  X  </div>
							<?php } ?>
							

						<?php } ?>

						<input type="hidden" value="" id="axis_X2" name="axis_X2"> 
						 <input type="hidden" value="" id="axis_Y2" name="axis_Y2">
						 <input type="hidden" value="" id="axis_X3" name="axis_X3"> 
						 <input type="hidden" value="" id="axis_Y3" name="axis_Y3">
						 <input type="hidden" value="" id="axis_X4" name="axis_X4"> 
						 <input type="hidden" value="" id="axis_Y4" name="axis_Y4">
						 <input type="hidden" value="" id="axis_X5" name="axis_X5"> 
						 <input type="hidden" value="" id="axis_Y5" name="axis_Y5">
						 <input type="hidden" value="" id="axis_X6" name="axis_X6"> 
						 <input type="hidden" value="" id="axis_Y6" name="axis_Y6">
						 <input type="hidden" value="" id="axis_X7" name="axis_X7"> 
						 <input type="hidden" value="" id="axis_Y7" name="axis_Y7">
						 <input type="hidden" value="" id="axis_X8" name="axis_X8"> 
						 <input type="hidden" value="" id="axis_Y8" name="axis_Y8">
						 <input type="hidden" value="" id="axis_X9" name="axis_X9"> 
						 <input type="hidden" value="" id="axis_Y9" name="axis_Y9">
						 <input type="hidden" value="0" id="divnum" name="divnum">
					</div>
				</td></tr>
			</tbody></table>

			<?php if($num_row == 0){ ?>
				<input type="button" value="Simpan" onClick="simpanTanda()">
			<?php }else{ ?>
				<input type="button" value="Update" onClick="updateTanda()">
			<?php } ?>
			<input type="hidden" name="act" id="act">
			<input type="hidden" name="res" id="res">
		</form>
		
		<script type="text/javascript">
			var divnum = 1; var flagku = 0;
			
			function showP(e, numku){
				var posx; var posy; posx = 0; posy = 0; 
				
				divnum++; 
				if (divnum == 9){
					divnum = 2;
				}
				
				if (flagku == 0) {
					if (numku > divnum) {
						divnum = numku; 
						flagku = 1;
					}
				}
				if (!e){var e = window.event;} 
				
				posx = e.offsetX?(e.offsetX):e.pageX-document.getElementById("div1").offsetLeft;
				posy = e.offsetY?(e.offsetY):e.pageY-document.getElementById("div1").offsetTop;
				
				document.getElementById("div_" + divnum).className = ("div3"); 
				var X = ""; Y = ""; 
					X = (posx - 9); Y = (posy - 13);
				document.getElementById("div_" + divnum).style.left= X + "px";
				document.getElementById("div_" + divnum).style.top = Y + "px";
				
				document.getElementById("axis_X" + divnum).value = X;
				document.getElementById("axis_Y" + divnum).value = Y;
				document.getElementById("divnum").value = divnum;

				
			} 
			
			function hideP(num){
				document.getElementById("div_"+num).className = ("div2");
				
				document.getElementById("axis_X" + num).value = "";
				document.getElementById("axis_Y" + num).value = "";
			} 

			function simpanTanda(){
				document.getElementById("act").value = "save";
				document.getElementById("imgform").method = "POST";
				document.getElementById("imgform").submit();
				//window.close();
			}
			function updateTanda(){
				document.getElementById("act").value = "update";
				document.getElementById("imgform").method = "POST";
				document.getElementById("imgform").submit();
				//window.close();
			}
		</script>
		<div style="width:676px; margin:5px 0px 0px 5px; padding:5px; background-color:#EEE;">Demi Kevalidan Data Saat Mengupdate Perhatikan Perubahan Tanda X!!!.</div>		</div>
	</div>


</body></html>