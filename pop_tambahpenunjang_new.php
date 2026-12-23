<?php
 session_start();

    $mode = htmlspecialchars($_POST['mode']);


    include('includes/configs.php');
    include('includes/db_class.php');
    include('includes/functions.php');
    include('includes/ui_functions.php');
    include('includes/route_functions.php');
	
	date_default_timezone_set('Asia/Jakarta');

    $db = new mysqlDB(db_host, db_un, db_pwd, db_name);
	$a_sitologi=array("Klas I"=>"Klas I", "Klas II"=>"Klas II", "Klas III"=>"Klas III", "Klas IV"=>"Klas IV", "Klas V"=>"Klas V");
	
	$rekapmedis=$_POST['key'];
	$id_penunjang=$_POST['id_pp'];
	//echo $id_penunjang;
	if($id_penunjang != ''){
        //$page_title = 'Edit '.$p_data;
		$exec="SELECT * FROM ms_pp
		LEFT JOIN pp_darah_lengkap ON pp_darah_lengkap.ID_PP ='$id_penunjang'
		LEFT JOIN pp_elektrolit ON pp_elektrolit.ID_PP ='$id_penunjang'
		LEFT JOIN pp_faal_ginjal ON pp_faal_ginjal.ID_PP ='$id_penunjang'
		LEFT JOIN pp_faal_hepar ON pp_faal_hepar.ID_PP ='$id_penunjang'
		LEFT JOIN pp_gas_darah ON pp_gas_darah.ID_PP ='$id_penunjang'
		LEFT JOIN pp_gula_darah ON pp_gula_darah.ID_PP ='$id_penunjang'
		LEFT JOIN pp_kultur ON pp_kultur.ID_PP ='$id_penunjang'
		LEFT JOIN pp_penanda_tumor ON pp_penanda_tumor.ID_PP ='$id_penunjang'
		LEFT JOIN pp_periksa_urine ON pp_periksa_urine.ID_PP ='$id_penunjang'
		LEFT JOIN pp_sitologi_urine ON pp_sitologi_urine.ID_PP ='$id_penunjang'
		LEFT JOIN pp_umum ON pp_umum.ID_PP ='$id_penunjang'
		WHERE ms_pp.id_pp ='$id_penunjang'";
        $sql = $db->exec_sql($exec);
        $row = mysql_fetch_array($sql);
		//echo $id_penunjang;
        //$kode_field = $row['tipe_radiologi'];
       

    }
	//echo $lihat;
	$sql_getpenunjang = "select * from ms_pp where id_rekapmedis='$rekapmedis'"; 
    $exe_getpenunjang = $db->exec_sql($sql_getpenunjang);
	
	?>
<form id='frm_addpenunjang' name='frm_addpenunjang' method="POST" enctype="multipart/form-data">
		
	
	 <table width="100%" class="form-table">
     	<tr>
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:19px;font-weight:bold">Tanggal</td>
		<td style="padding-left:19px;">
		<?php echo ctrlUi::createDatePicker('tgl_pemeriksaan',formatDate($row['tanggal']),'span2',100,70,true,$add); ?>
		</td>
		</tr>
	 	<tr>
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:19px;font-weight:bold">pH Urine</td>
		<td style="padding-left:19px;">
		<?php echo ctrlUi::createTextBox('PP_phurine',$row['PH'],'span6',100,70,true,$add); ?>
		</td>
		</tr>
		<tr>
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:19px;font-weight:bold">BJ Urine</td>	
		<td style="padding-left:19px;">
		<?php echo ctrlUi::createTextBox('PP_bjurine',$row['BJ'],'span6',100,70,true,$add); ?>
		</td>
		</tr>
		<tr>	
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:19px;font-weight:bold">Sedimen Urine</td>
		</tr>
		<tr>
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:34px">Eritosit</td>
		<td style="padding-left:34px;">
		<?php echo ctrlUi::createTextBox('PP_eritrosit',$row['ERITROSIT'],'span6',100,70,true,$add); ?> /LPB
		</td>
		</tr>
		<tr>	
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:34px">Lekosit</td>
		<td style="padding-left:34px;">
		<?php echo ctrlUi::createTextBox('PP_lekosit',$row['LEKOSIT'],'span6',100,70,true,$add); ?> /LPB
		</td>
		</tr>
		<tr>
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:34px">Epitel</td>
		<td style="padding-left:34px;">
		<?php echo ctrlUi::createTextBox('PP_epitel',$row['EPITEL'],'span6',100,70,true,$add); ?> /LPB
		</td>
		</tr>
		<tr>	
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:19px;font-weight:bold">Analisa Gas Darah</td>
		</tr>
		<tr>	
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:34px">pH</td>
		<td style="padding-left:34px;">
		<?php echo ctrlUi::createTextBox('PP_ph',$row['PH_GAS_DARAH'],'span6',100,70,true,$add); ?>
		<td>
		</tr>
		<tr>	
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:34px">Pa CO2</td>
		<td style="padding-left:34px;">
		<?php echo ctrlUi::createTextBox('PP_paco2',$row['PA_CO2'],'span6',100,70,true,$add); ?> mmHg
		</td>
		</tr>
        <tr>
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:34px">Pa O2</td>
		<td style="padding-left:34px;">
		<?php echo ctrlUi::createTextBox('PP_pao2',$row['PA_O2'],'span6',100,70,true,$add); ?> mmHg
		</td>
		</tr>
		<tr>
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:34px">Bikarbonat</td>
		<td style="padding-left:34px;">
		<?php echo ctrlUi::createTextBox('PP_bikarbonat',$row['BIKARBONAT'],'span6',100,70,true,$add); ?> m mol/l
		</td>
		</tr>
		<tr>
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:34px">O2 Saturasi Arterial</td>
		<td style="padding-left:34px;">
		<?php echo ctrlUi::createTextBox('PP_o2sa',$row['O2_SATURASI'],'span6',100,70,true,$add); ?> %
		</td>
		</tr>
		<tr>
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:34px">Base Excess</td>
		<td style="padding-left:34px;">
		<?php echo ctrlUi::createTextBox('PP_baseexcess',$row['BASE_EXCESS'],'span6',100,70,true,$add); ?> m mol/l
		</td>
		</tr>
		<tr>
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:19px;font-weight:bold">Kadar Gula Darah</b></td>
		</tr>
		<tr>
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:34px">Puasa</td>
		<td style="padding-left:34px;">
		<?php echo ctrlUi::createTextBox('PP_puasa',$row['PUASA'],'span6',100,70,true,$add); ?> mg/dl
		</td>
		</tr>
		<tr>
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:34px">2 Jam PP</td>
		<td style="padding-left:34px;">
		<?php echo ctrlUi::createTextBox('PP_2jampp',$row['2JAM_PP'],'span6',100,70,true,$add); ?> mg/dl
		</td>
		</tr>
		<tr>
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:34px">Acak</td>
		<td style="padding-left:34px;">
		<?php echo ctrlUi::createTextBox('PP_acak',$row['ACAK'],'span6',100,70,true,$add); ?> mg/dl
		</td>
		</tr>
		<tr>
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:19px;font-weight:bold">Darah Lengkap</td>
		</tr>
		<tr>
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:34px">Hb</td>
		<td style="padding-left:34px;">
		<?php echo ctrlUi::createTextBox('PP_hb',$row['HB'],'span6',100,70,true,$add); ?> gr/dl
		</td>
		</tr>
		<tr>
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:34px">Leukosit</td>
		<td style="padding-left:34px;">
		<?php echo ctrlUi::createTextBox('PP_leukosit',$row['LEUKOSIT'],'span6',100,70,true,$add); ?> /&micro;l
		</td>
		</tr>
		<tr>
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:34px">Trombosit</td>
		<td style="padding-left:34px;">
		<?php echo ctrlUi::createTextBox('PP_trombosit',$row['TROMBOSIT'],'span6',100,70,true,$add); ?> /&micro;l
		</td>
		</tr>
		<tr>
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:34px">Hitung Jenis</td>
		<td style="padding-left:34px;">
		<?php echo ctrlUi::createTextBox('PP_hitungjenis',$row['HITUNG_JENIS'],'span6',100,70,true,$add); ?> %
		</td>
		</tr>
		<tr>
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:19px;font-weight:bold">Faal Hepar</td>
		</tr>
		<tr>
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:34px">SGOT</td>
		<td style="padding-left:34px;">
		<?php echo ctrlUi::createTextBox('PP_sgot',$row['SGOT'],'span6',100,70,true,$add); ?> U/L
		</td>
		</tr>
		<tr>
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:34px">SGPT</td>
		<td style="padding-left:34px;">
		<?php echo ctrlUi::createTextBox('PP_sgpt',$row['SGPT'],'span6',100,70,true,$add); ?> U/L
		</td>
		</tr>
		<tr>
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:34px">Alkali Fosfatase</td>
		<td style="padding-left:34px;">
		<?php echo ctrlUi::createTextBox('PP_alkali_f',$row['ALKALI_FOSFATASE'],'span6',100,70,true,$add); ?>
		</td>
		</tr>
		<tr>
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:34px">Albumin</td>
		<td style="padding-left:34px;">
		<?php echo ctrlUi::createTextBox('PP_albumin',$row['ALBUMIN'],'span6',100,70,true,$add); ?> g/dl
		</td>
		</tr>
		<tr>
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:19px;font-weight:bold">Penanda Tumor</td>
		</tr>
		<tr>
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:34px">PSA</td>
		<td style="padding-left:34px;"><?php echo ctrlUi::createTextBox('PP_psa',$row['PSA'],'span6',100,70,true,$add); ?> ng/mL
		</td>
		</tr>
		<tr>
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:34px">AFP</td>
		<td style="padding-left:34px;">
		<?php echo ctrlUi::createTextBox('PP_afp',$row['AFP'],'span6',100,70,true,$add); ?> ng/mL
		</td>
		</tr>
		<tr>
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:34px">B-HCG</td>
		<td style="padding-left:34px;">
		<?php echo ctrlUi::createTextBox('PP_bhcg',$row['BHCG'],'span6',100,70,true,$add); ?> ng/mL
		</td>
		</tr>
        <tr>
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:34px">LDH</td>
		<td style="padding-left:34px;">
		<?php echo ctrlUi::createTextBox('PP_ldh',$row['LDH'],'span6',100,70,true,$add); ?> 
		</td>
		</tr>
        <tr>
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:34px">CEA</td>
		<td style="padding-left:34px;">
		<?php echo ctrlUi::createTextBox('PP_cea',$row['CEA'],'span6',100,70,true,$add); ?>
		</td>
		</tr>
        <tr>
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:34px">Lain - Lain</td>
		<td style="padding-left:34px;">
		<?php echo ctrlUi::createTextArea('tumor_lain',$row['TUMOR_LAIN'],'span6',5,50,true,$add); ?>
		</td>
		</tr>
		<tr>
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:19px;font-weight:bold">Faal Ginjal</td>
		</tr>
		<tr>
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:34px">Kreatinin</td>
		<td style="padding-left:34px;">
		<?php echo ctrlUi::createTextBox('PP_kreatinin',$row['KREATININ'],'span6',100,70,true,$add); ?> mg/dL
		</td>
		</tr>
		<tr>
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:34px">Ureum/BUN</td>
		<td style="padding-left:34px;">
		<?php echo ctrlUi::createTextBox('PP_ureum',$row['UREUM'],'span6',100,70,true,$add); ?> mg/dL
		</td>
		</tr>
		<tr>
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:34px">Asam Urat</td>
		<td style="padding-left:34px;">
		<?php echo ctrlUi::createTextBox('PP_asamurat',$row['ASAM_URAT'],'span6',100,70,true,$add); ?> mg/dL
		</td>
		</tr>
		<tr>
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:34px">Klirens</td>
		<td style="padding-left:34px;">
		<?php echo ctrlUi::createTextBox('PP_klirens',$row['KLIRENS'],'span6',100,70,true,$add); ?> ml/detik
		</td>
		</tr>
		<tr>
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:19px;font-weight:bold">Elektrolit</td>
		</tr>
		<tr>
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:34px">Natrium</td>
		<td style="padding-left:34px;">
		<?php echo ctrlUi::createTextBox('PP_natrium',$row['NATRIUM'],'span6',100,70,true,$add); ?> m mol/L
		</td>
		</tr>
		<tr>
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:34px">Kalium</td>
		<td style="padding-left:34px;">
		<?php echo ctrlUi::createTextBox('PP_kalium',$row['KALIUM'],'span6',100,70,true,$add); ?> m mol/L
		</td>
		</tr>
		<tr>
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:34px">Klorida</td>
		<td style="padding-left:34px;">
		<?php echo ctrlUi::createTextBox('PP_klorida',$row['KLORIDA'],'span6',100,70,true,$add); ?> m mol/L
		</td>
		</tr>
		<tr>
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:19px;font-weight:bold">Sitologi Urine I</td>
		<td style="padding-left:19px;">
		<?php echo ctrlUi::createDatePicker('sitologi_urine1',formatDate($row['SITOLOGI_URINE1']),'span2',100,70,true,$add); ?>
		<?php echo ctrlUi::createRadio('sitologi1',$a_sitologi,$row['SITOLOGI1'],430,true,false,$add); ?></td>
        </td>
		</tr>
        <tr>
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:19px;font-weight:bold">Sitologi Urine II</td>
		<td style="padding-left:19px;">
		<?php echo ctrlUi::createDatePicker('sitologi_urine2',formatDate($row['SITOLOGI_URINE2']),'span2',100,70,true,$add); ?>
		<?php echo ctrlUi::createRadio('sitologi2',$a_sitologi,$row['SITOLOGI2'],430,true,false,$add); ?></td>
        </td>
		</tr>
        <tr>
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:19px;font-weight:bold">Sitologi Urine III</td>
		<td style="padding-left:19px;">
		<?php echo ctrlUi::createDatePicker('sitologi_urine3',formatDate($row['SITOLOGI_URINE3']),'span2',100,70,true,$add); ?>
		<?php echo ctrlUi::createRadio('sitologi3',$a_sitologi,$row['SITOLOGI3'],430,true,false,$add); ?></td>
        </td>
		</tr>
        
        
		<tr>
		<tr>
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:19px;font-weight:bold">Analisa Semen</b></td>
		<td style="padding-left:19px;">
		<?php echo ctrlUi::createTextBox('PP_analisasemen',$row['ANALISA_SEMEN'],'span6',100,70,true,$add); ?>
		</td>
		</tr>
        <tr>
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:19px;font-weight:bold">FGSI Score</td>
		<td style="padding-left:19px;">
		<?php echo ctrlUi::createTextBox('PP_fgsi',$row['FGSI_SCORE'],'span6',100,70,true,$add); ?>
		</td>
		</tr>
		<tr>
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:19px;font-weight:bold">EKG</td>
		<td style="padding-left:19px;">
		<?php echo ctrlUi::createTextBox('PP_ekg',$row['EKG'],'span6',100,70,true,$add); ?>
		</td>
		</tr>
		<tr>
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:19px;font-weight:bold">Faal Paru</td>
		<td style="padding-left:19px;">
		<?php echo ctrlUi::createTextBox('PP_faalparu',$row['FAAL_PARU'],'span6',100,70,true,$add); ?>
		</td>
		</tr>
		<tr>
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:19px;font-weight:bold">Kultur</td>
		</tr>
		<tr>
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:34px">Urine</td>
		</tr>
		<tr>
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:49px">Bakteri</td>
		<td style="padding-left:49px;">
		<?php echo ctrlUi::createTextBox('PP_urine_bakteri',$row['U_BAKTERI'],'span6',100,70,true,$add); ?>
		</td>
		</tr>
		<tr>
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:49px">Sensitif Terhadap</td>
		<td style="padding-left:49px;">
		<?php echo ctrlUi::createTextBox('PP_urine_sensitif',$row['U_SENSITIF'],'span6',100,70,true,$add); ?>
		</td>
		</tr>
		<tr>
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:34px">Darah</td>
		</tr>
		<tr>
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:49px">Bakteri</td>
		<td style="padding-left:49px;">
		<?php echo ctrlUi::createTextBox('PP_darah_bakteri',$row['D_BAKTERI'],'span6',100,70,true,$add); ?>
		</td>
		</tr>
		<tr>
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:49px">Sensitif Terhadap</td>
		<td style="padding-left:49px;">
		<?php echo ctrlUi::createTextBox('PP_darah_sensitif',$row['D_SENSITIF'],'span6',100,70,true,$add); ?>
		</td>
		</tr>
		<tr>
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:34px">Pus</td>
		</tr>
		<tr>
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:49px">Bakteri</td>
		<td style="padding-left:49px;">
		<?php echo ctrlUi::createTextBox('PP_pus_bakteri',$row['P_BAKTERI'],'span6',100,70,true,$add); ?>
		</td>
		</tr>
		<tr>
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:49px">Sensitif Terhadap</td>
		<td style="padding-left:49px;">
		<?php echo ctrlUi::createTextBox('PP_pus_sensitif',$row['P_SENSITIF'],'span6',100,70,true,$add); ?>
		</td>
		</tr>
		<tr>
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:19px;font-weight:bold">Analisa Batu</td>
		<td style="padding-left:19px;">
		<?php echo ctrlUi::createTextBox('PP_analisa_batu',$row['ANALISA_BATU'],'span6',100,70,true,$add); ?>
		</td>
		</tr>
<tr>
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:19px;font-weight:bold">EHS Score</td>
		<td style="padding-left:19px;">
		<?php echo ctrlUi::createTextBox('PP_ehs',$row['EHS_SCORE'],'span6',100,70,true,$add); ?>
		</td>
		</tr>
<tr>
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:19px;font-weight:bold">Karnofsky Score</td>
		<td style="padding-left:19px;">
		<?php echo ctrlUi::createTextBox('PP_karnofsky',$row['KARNOFSKY'],'span6',100,70,true,$add); ?>
		</td>
		</tr>
		<tr>
		<td class="leftTd" width="20%" style="vertical-align:text-top;padding-left:19px;font-weight:bold">Lain-lain</td>
		<td style="padding-left:19px;">
		<?php echo ctrlUi::createTextBox('PP_lain',$row['LAIN'],'span6',100,70,true,$add); ?>
		</td>
		</tr>
    </table>
	
<input type="hidden" name="id_rekapmedis" id="id_rekapmedis" value="<?php echo $rekapmedis; ?>">
<input type="hidden" name="id_pp" id="id_pp" value="<?php echo $id_penunjang; ?>">
<input type="hidden" name="act_addpenunjang" id="act_addpenunjang">
</form>
	
<script type="text/javascript">
	var exec_addpenunjang = "page_exec/detail_pop_addpenunjang_exec.php";
	function SimpanPenunjang(){
	if(confirm("Apakah anda yakin untuk menyimpan data ini?"))  {	
	
	$("#act_addpenunjang").val("save");
    var formpp = new FormData();
	var other_data = $('#frm_addpenunjang').serializeArray();
	$.each(other_data,function(key,input){
		formpp.append(input.name,input.value);
		});
	 $.ajax({
                type: "POST",
                url: exec_addpenunjang,
                data: formpp,
                async: false,
                timeout: 20000,
                
                success: function(data) {alert(data);
                    if(data == 'success'){
                        $('#modalPenunjang').modal('hide');
						getPenunjang();
                    }
                },
                                
                contentType: false,
                processData: false,
            });
	}
	}
	//}
	function exit_penunjang(){
        $('#modalPenunjang').modal('hide');
    }
		
</script>		
<? ?>