<?php
session_start();
	
	//ob_start();
	//ini_set('show_error',true);
	
	include('../includes/configs.php');
	include('../includes/db_class.php');
	include('../includes/functions.php');
	include('../includes/route_functions.php');

	date_default_timezone_set('Asia/Jakarta');

	$db = new mysqlDB(db_host, db_un, db_pwd, db_name);
	$act_p = strip_tags($_POST['act_addpenunjang']);
	//$key = $_POST['key']; 
	$sub_key = $_POST['id_rekapmedis']; 
	//echo $sub_key;
	$id_pp= $_POST['id_pp'];
	//echo $id_pp;
	$arr_tipepenunjang=$_POST['kode_field'];
	
	$ms_pp="ms_pp";
	$record['id_rekapmedis'] 	= $_POST['id_rekapmedis'];
	$record['tanggal'] =formatDate($_POST['tgl_pemeriksaan']);
	
	$table1= "pp_darah_lengkap";
	$table2= "pp_elektrolit";
	$table3="pp_faal_ginjal";
	$table4="pp_faal_hepar";
	$table5="pp_gas_darah";
	$table6="pp_gula_darah";
	$table7="pp_kultur";
	$table8="pp_penanda_tumor";
	$table9="pp_periksa_urine";
	$table10="pp_sitologi_urine";
	$table11="pp_umum";	
	
	
	
	
if($act_p=='save'){ // TAMBAH DATA

	if($id_pp == ''){
	$query = $db->mysql_insert_array($ms_pp, $record); //Insert Data
	$do = $db->exec_sql($query);
	$id_pp = $db->last_inserted_id();
	//echo $id_pp;
	
	//Darah Lengkap
	$dl['ID_PP']=$id_pp;
	$dl['HB']=$_POST['PP_hb'];
	$dl['LEUKOSIT']=$_POST['PP_leukosit'];
	$dl['TROMBOSIT']=$_POST['PP_trombosit'];
	$dl['HITUNG_JENIS']=$_POST['PP_hitungjenis'];
	$query_dl=$db->mysql_insert_array($table1,$dl);
	$do_dl=$db->exec_sql($query_dl);
	
	
	//Elektrolit
	$el['ID_PP']=$id_pp;
	$el['NATRIUM']=$_POST['PP_natrium'];
	$el['KALIUM']=$_POST['PP_kalium'];
	$el['KLORIDA']=$_POST['PP_klorida'];
	$query_el=$db->mysql_insert_array($table2,$el);
	$do_el=$db->exec_sql($query_el);
	
	//faal Ginjal
	$fg['ID_PP']=$id_pp;
	$fg['KREATININ']=$_POST['PP_kreatinin'];
	$fg['UREUM']=$_POST['PP_ureum'];
	$fg['ASAM_URAT']=$_POST['PP_asamurat'];
	$fg['KLIRENS']=$_POST['PP_klirens'];
	$query_fg=$db->mysql_insert_array($table3,$fg);
	$do_fg=$db->exec_sql($query_fg);
	
	//faal hepar
	$fh['ID_PP']=$id_pp;
	$fh['SGOT']=$_POST['PP_sgot'];
	$fh['SGPT']=$_POST['PP_sgpt'];
	$fh['ALKALI_FOSFATASE']=$_POST['PP_alkali_f'];
	$fh['ALBUMIN']=$_POST['PP_albumin'];
	$query_fh=$db->mysql_insert_array($table4,$fh);
	$do_fh=$db->exec_sql($query_fh);
	
	//gas darah
	$gas['ID_PP']=$id_pp;
	$gas['PH_GAS_DARAH']=$_POST['PP_ph'];
	$gas['PA_CO2']=$_POST['PP_paco2'];
	$gas['PA_O2']=$_POST['PP_pao2'];
	$gas['BIKARBONAT']=$_POST['PP_bikarbonat'];
	$gas['O2_SATURASI']=$_POST['PP_o2sa'];
	$gas['BASE_EXCESS']=$_POST['PP_baseexcess'];
	$query_gas=$db->mysql_insert_array($table5,$gas);
	$do_gas=$db->exec_sql($query_gas);
	
	//gula darah
	$gula['ID_PP']=$id_pp;
	$gula['PUASA']=$_POST['PP_puasa'];
	$gula['2JAM_PP']=$_POST['PP_2jampp'];
	$gula['ACAK']=$_POST['PP_acak'];
	$query_gula=$db->mysql_insert_array($table6,$gula);
	$do_gula=$db->exec_sql($query_gula);
	
	//kultur
	$kl['ID_PP']=$id_pp;
	$kl['U_BAKTERI']=$_POST['PP_urine_bakteri'];
	$kl['U_SENSITIF']=$_POST['PP_urine_sensitif'];
	$kl['D_BAKTERI']=$_POST['PP_darah_bakteri'];
	$kl['D_SENSITIF']=$_POST['PP_darah_sensitif'];
	$kl['P_BAKTERI']=$_POST['PP_pus_bakteri'];
	$kl['P_SENSITIF']=$_POST['PP_pus_sensitif'];
	$query_kl=$db->mysql_insert_array($table7,$kl);
	$do_kl=$db->exec_sql($query_kl);
	
	//penanda tumor
	$pt['ID_PP']=$id_pp;
	$pt['PSA']=$_POST['PP_psa'];
	$pt['AFP']=$_POST['PP_afp'];
	$pt['BHCG']=$_POST['PP_bhcg'];
	$pt['LDH']=$_POST['PP_ldh'];
	$pt['CEA']=$_POST['PP_cea'];
	$pt['TUMOR_LAIN']=$_POST['tumor_lain'];
	$query_pt=$db->mysql_insert_array($table8,$pt);
	$do_pt=$db->exec_sql($query_pt);
	
	//periksa urine
	$pu['ID_PP']=$id_pp;
	$pu['PH']=$_POST['PP_phurine'];
	$pu['BJ']=$_POST['PP_bjurine'];
	$pu['ERITROSIT']=$_POST['PP_eritrosit'];
	$pu['LEKOSIT']=$_POST['PP_lekosit'];
	$pu['EPITEL']=$_POST['PP_epitel'];
	$query_pu=$db->mysql_insert_array($table9,$pu);
	$do_pu=$db->exec_sql($query_pu);
	
	
	//sitologi urine
	$su['ID_PP']=$id_pp;
	$su['SITOLOGI_URINE1']=$_POST['sitologi_urine1'];
	$su['SITOLOGI1']=$_POST['sitologi1'];
	$su['SITOLOGI_URINE2']=$_POST['sitologi_urine2'];
	$su['SITOLOGI2']=$_POST['sitologi2'];
	$su['SITOLOGI_URINE3']=$_POST['sitologi_urine3'];
	$su['SITOLOGI3']=$_POST['sitologi3'];
	$query_su=$db->mysql_insert_array($table10,$su);
	$do_su=$db->exec_sql($query_su);
	
	//umum
	$umum['ID_PP']=$id_pp;
	$umum['ANALISA_SEMEN']=$_POST['PP_analisasemen'];
	$umum['FGSI_SCORE']=$_POST['PP_fgsi'];
	$umum['EKG']=$_POST['PP_ekg'];
	$umum['FAAL_PARU']=$_POST['PP_faalparu'];
	$umum['ANALISA_BATU']=$_POST['PP_analisa_batu'];
	$umum['EHS_SCORE']=$_POST['PP_ehs'];
	$umum['KARNOFSKY']=$_POST['PP_karnofsky'];
	$umum['LAIN']=$_POST['PP_lain'];
	$query_umum=$db->mysql_insert_array($table11,$umum);
	$do_umum=$db->exec_sql($query_umum);
	
	}
	else{
		//echo $id_pp;
		$query ="UPDATE ms_pp SET tanggal='".$_POST['tgl_pemeriksaan']."' WHERE id_pp='$id_pp'"; //Insert Data
		$do = $db->exec_sql($query);
		//echo $id_pp;
	
		//Darah Lengkap
		
		$query_dl="UPDATE pp_darah_lengkap SET HB='".$_POST['PP_hb']."',LEUKOSIT='".$_POST['PP_leukosit']."',TROMBOSIT='".$_POST['PP_trombosit']."',HITUNG_JENIS='".$_POST['PP_hitungjenis']."' WHERE ID_PP='$id_pp' ";
		$do_dl=$db->exec_sql($query_dl);
	
	//Elektrolit
		
		$query_el="UPDATE pp_elektrolit SET NATRIUM='".$_POST['PP_natrium']."',KALIUM='".$_POST['PP_kalium']."',KLORIDA='".$_POST['PP_klorida']."' WHERE ID_PP='$id_pp'";
		$do_el=$db->exec_sql($query_el);
	
	//faal Ginjal
		
		$query_fg="UPDATE pp_faal_ginjal SET KREATININ='".$_POST['PP_kreatinin']."',UREUM='".$_POST['PP_ureum']."',ASAM_URAT='".$_POST['PP_asamurat']."',KLIRENS='".$_POST['PP_klirens']."' WHERE ID_PP='$id_pp'";
		$do_fg=$db->exec_sql($query_fg);
	
	//faal hepar
		
		$query_fh="UPDATE pp_faal_hepar SET SGOT='".$_POST['PP_sgot']."',SGPT='".$_POST['PP_sgpt']."',ALKALI_FOSFATASE='".$_POST['PP_alkali_f']."',ALBUMIN='".$_POST['PP_albumin']."' WHERE ID_PP='$id_pp'";
		$do_fh=$db->exec_sql($query_fh);
	
	//gas darah
		
		$query_gas="UPDATE pp_gas_darah SET PH_GAS_DARAH='".$_POST['PP_ph']."',PA_CO2='".$_POST['PP_paco2']."',PA_O2='".$_POST['PP_pao2']."',BIKARBONAT='".$_POST['PP_bikarbonat']."',O2_SATURASI='".$_POST['PP_o2sa']."',BASE_EXCESS='".$_POST['PP_baseexcess']."' WHERE ID_PP='$id_pp'";
		$do_gas=$db->exec_sql($query_gas);
	
	//gula darah
		
		$query_gula="UPDATE pp_gula_darah SET PUASA='".$_POST['PP_puasa']."',2JAM_PP='".$_POST['PP_2jampp']."',ACAK='".$_POST['PP_acak']."' WHERE ID_PP='$id_pp'";
		$do_gula=$db->exec_sql($query_gula);
	
	//kultur
		
		$query_kl="UPDATE pp_kultur SET U_BAKTERI='".$_POST['PP_urine_bakteri']."',U_SENSITIF='".$_POST['PP_urine_sensitif']."',D_BAKTERI='".$_POST['PP_darah_bakteri']."',D_SENSITIF='".$_POST['PP_darah_sensitif']."',P_BAKTERI='".$_POST['PP_pus_bakteri']."',P_SENSITIF='".$_POST['PP_pus_sensitif']."' WHERE ID_PP='$id_pp'";
		$do_kl=$db->exec_sql($query_kl);
	
	//penanda tumor
		
		$pt['TUMOR_LAIN']=$_POST['tumor_lain'];
		$query_pt="UPDATE pp_penanda_tumor SET PSA='".$_POST['PP_psa']."',AFP='".$_POST['PP_afp']."',BHCG='".$_POST['PP_bhcg']."',LDH='".$_POST['PP_ldh']."',CEA='".$_POST['PP_cea']."',TUMOR_LAIN='".$_POST['tumor_lain']."' WHERE ID_PP='$id_pp'";
		$do_pt=$db->exec_sql($query_pt);
	
	//periksa urine
		
		$query_pu="UPDATE pp_periksa_urine SET PH='".$_POST['PP_phurine']."',BJ='".$_POST['PP_bjurine']."',ERITROSIT='".$_POST['PP_eritrosit']."',LEKOSIT='".$_POST['PP_lekosit']."',EPITEL='".$_POST['PP_epitel']."' WHERE ID_PP='$id_pp'";
		$do_pu=$db->exec_sql($query_pu);
	
	//sitologi urine
		
		$query_su="UPDATE pp_sitologi_urine SET SITOLOGI_URINE1='".$_POST['sitologi_urine1']."',SITOLOGI1='".$_POST['sitologi1']."',SITOLOGI_URINE2='".$_POST['sitologi_urine2']."',SITOLOGI2='".$_POST['sitologi2']."',SITOLOGI_URINE3='".$_POST['sitologi_urine3']."',SITOLOGI3='".$_POST['sitologi3']."' WHERE ID_PP='$id_pp'";
		$do_su=$db->exec_sql($query_su);
	
	//umum
		
		$query_umum="UPDATE pp_umum SET ANALISA_SEMEN='".$_POST['PP_analisasemen']."',FGSI_SCORE='".$_POST['PP_fgsi']."',EKG='".$_POST['PP_ekg']."',FAAL_PARU='".$_POST['PP_faalparu']."',ANALISA_BATU='".$_POST['PP_analisa_batu']."',EHS_SCORE='".$_POST['PP_ehs']."',KARNOFSKY='".$_POST['PP_karnofsky']."',LAIN='".$_POST['PP_lain']."' WHERE ID_PP='$id_pp'";
		$do_umum=$db->exec_sql($query_umum);
		}
	
	if(mysql_errno() == 0){
			echo 'success';
		}else{
			echo 'fail';
		}
	
}

elseif($act_p=='delete'){
	
		$query = "delete from ms_pp where id_pp = '$id_pp'"; // Edit Data
		$do = $db->exec_sql($query);
		$query1 = "delete from $table1 where ID_PP = '$id_pp'"; // Edit Data
		$do1 = $db->exec_sql($query1);
		$query2 = "delete from $table2 where ID_PP = '$id_pp'"; // Edit Data
		$do2 = $db->exec_sql($query2);
		$query3 = "delete from $table3 where ID_PP = '$id_pp'"; // Edit Data
		$do3 = $db->exec_sql($query3);
		$query4 = "delete from $table4 where ID_PP = '$id_pp'"; // Edit Data
		$do4 = $db->exec_sql($query4);
		$query5 = "delete from $table5 where ID_PP = '$id_pp'"; // Edit Data
		$do5 = $db->exec_sql($query5);
		$query6 = "delete from $table6 where ID_PP = '$id_pp'"; // Edit Data
		$do6 = $db->exec_sql($query6);
		$query7 = "delete from $table7 where ID_PP = '$id_pp'"; // Edit Data
		$do7 = $db->exec_sql($query7);
		$query8 = "delete from $table8 where ID_PP = '$id_pp'"; // Edit Data
		$do8 = $db->exec_sql($query8);
		$query9 = "delete from $table9 where ID_PP = '$id_pp'"; // Edit Data
		$do9 = $db->exec_sql($query9);
		$query10 = "delete from $table10 where ID_PP = '$id_pp'"; // Edit Data
		$do10 = $db->exec_sql($query10);
		$query11 = "delete from $table11 where ID_PP = '$id_pp'"; // Edit Data
		$do11 = $db->exec_sql($query11);


		if(mysql_errno() == 0){
			echo 'success';
		}else{
			echo 'fail';
		}
	
	}
ob_end_flush()

?>