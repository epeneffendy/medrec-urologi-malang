<?php
	session_start();


	
	ini_set('show_error',true);
	
	include('includes/configs.php');
	include('includes/db_class.php');
	include('includes/functions.php');
	include('includes/ui_functions.php');
	
	date_default_timezone_set('Asia/Jakarta');
	$id_pasien=$_GET['key'];
	$id_rm=$_GET['sub_key'];
	$id_penunjang=$_GET['id_pp'];
	

	$db = new mysqlDB(db_host, db_un, db_pwd, db_name);
	
	//SQL Data Pasien
	$sql_pasien = $db->exec_sql("select * from pasien where id_pasien = '$id_pasien'");
  	$row_pasien = mysql_fetch_array($sql_pasien);
  	
	//SQL Rekapmedis
	$sql_rm = $db->exec_sql("select * FROM rm_rekapmedis WHERE id_pasien = '$id_pasien'");
	
	//SQL Pemeriksaan Penunjang
	$exec_pp="SELECT * FROM ms_pp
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
	$sql_pp= $db->exec_sql($exec_pp);
	$row_pp= mysql_fetch_array($sql_pp);

				$author = $_SESSION['ssn_nama'];
				$title	= 'Data Pemeriksaan Penunjang Pasien';
				$title2	= 'Tanggal '.formatDateInd($row_pp['tanggal']);
				$subject = '';
				$keyword = '';

				$nama_file = 'Pemeriksaan Penunjang'." ".$row_pasien['nama'].' '.formatDateInd($row_pp['tanggal']).'.pdf';

				require_once('./assets/tcpdf/config/lang/eng.php');
				require_once('./assets/tcpdf/tcpdf.php');

				// create new PDF document
				$pdf = new TCPDF('', PDF_UNIT, 'A4', true, 'UTF-8', false);;

				// set document information
				$pdf->SetCreator(PDF_CREATOR);
				$pdf->SetAuthor($author);
				$pdf->SetTitle($title);
				$pdf->SetSubject($subject);
				$pdf->SetKeywords($keyword);

				// set default header data
				// $pdf->SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, PDF_HEADER_TITLE, PDF_HEADER_STRING);

				// set header and footer fonts
				$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
				$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

				// set default monospaced font
				$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

				//set margins
				$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
				$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
				$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

				//set auto page breaks
				$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

				//set image scale factor
				$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

				//set some language-dependent strings
				$pdf->setLanguageArray($l);

				// ---------------------------------------------------------

								
				$pdf->Open();
				$pdf->AddPage();
				$pdf->SetFont('Helvetica','B','12');
				$pdf->SetFillColor(0, 128, 255);
				$pdf->Write(0, $title, '', 0, 'C', true, 0, false, false, 0);
				$pdf->Write(0, $title2, '', 0, 'C', true, 0, false, false, 0);
				$pdf->Ln(2);
				$pdf->Ln(2);
				$pdf->Ln(2);


				//Detail Pasien
				$pdf->SetFont('Helvetica','B','10');
				$pdf->MultiCell(0, 0,'Detail Informasi Pasien', 1, 'C', 1, 1, '', '', true, 0, false, true, 0);
	
				$pdf->SetFillColor(190, 208, 247);
				$pdf->SetFont('Helvetica','','10');
				$pdf->MultiCell(50, 0, 'Kode Pasien', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(0, 0,$row_pasien['kode_pasien'], 1, 'L', 0, 1, '', '', true, 0, false, true, 0);
	
				$pdf->SetFont('Helvetica','','10');
				$pdf->MultiCell(50, 0, 'No. Rekam Medis', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(0, 0,$row_pasien['no_register'], 1, 'L', 0, 1, '', '', true, 0, false, true, 0);
	
				$pdf->SetFont('Helvetica','','10');
				$pdf->MultiCell(50, 0, 'Nama', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(0, 0,$row_pasien['nama'], 1, 'L', 0, 1, '', '', true, 0, false, true, 0);
	
				$pdf->SetFont('Helvetica','','10');
				$pdf->MultiCell(50, 0, 'Alamat', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(0, 0,$row_pasien['alamat'], 1, 'L', 0, 1, '', '', true, 0, false, true, 0);
	
				$pdf->SetFont('Helvetica','','10');
				$pdf->MultiCell(50, 0, 'No. Telp', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(0, 0,$row_pasien['notelp'], 1, 'L', 0, 1, '', '', true, 0, false, true, 0);
	
				$pdf->SetFont('Helvetica','','10');
				$pdf->MultiCell(50, 0, 'No. Hp', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(0, 0,$row_pasien['nohp'], 1, 'L', 0, 1, '', '', true, 0, false, true, 0);
	
				$pdf->SetFont('Helvetica','','10');
				$pdf->MultiCell(50, 0, 'Tempat Lahir', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(0, 0,$row_pasien['tmplahir'], 1, 'L', 0, 1, '', '', true, 0, false, true, 0);
	
				$pdf->SetFont('Helvetica','','10');
				$pdf->MultiCell(50, 0, 'Tanggal Lahir', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(0, 0,$row_pasien['tgllahir'], 1, 'L', 0, 1, '', '', true, 0, false, true, 0);
	
				$pdf->SetFont('Helvetica','','10');
				$pdf->MultiCell(50, 0, 'Umur', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(0, 0,$row_pasien['umur'], 1, 'L', 0, 1, '', '', true, 0, false, true, 0);
	
				$pdf->SetFont('Helvetica','','10');
				$pdf->MultiCell(50, 0, 'Jenis Kelamin', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				if($row_pasien['jk'] == 'l'){
					$pdf->MultiCell(0, 0,'Laki-Laki', 1, 'L', 0, 1, '', '', true, 0, false, true, 0);
				}
				elseif($row['jk'] == 'p'){
					$pdf->MultiCell(0, 0,'Perempuan', 1, 'L', 0, 1, '', '', true, 0, false, true, 0);
				}
				$pdf->SetFont('Helvetica','','10');
				$pdf->MultiCell(50, 0, 'Pendidikan', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(0, 0,$row_pasien['pendidikan'], 1, 'L', 0, 1, '', '', true, 0, false, true, 0);
	
				$pdf->SetFont('Helvetica','','10');
				$pdf->MultiCell(50, 0, 'Pekerjaan', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(0, 0,$row_pasien['pekerjaan'], 1, 'L', 0, 1, '', '', true, 0, false, true, 0);
	
				$pdf->SetFont('Helvetica','','10');
				$pdf->MultiCell(50, 0, 'Tgl. Masuk RS', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(0, 0,$row_pasien['tgl_masukrs'], 1, 'L', 0, 1, '', '', true, 0, false, true, 0);
	
				$pdf->SetFont('Helvetica','','10');
				$pdf->MultiCell(50, 0, 'Ruangan/Kelas', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(0, 0,$row_pasien['ruangan'], 1, 'L', 0, 1, '', '', true, 0, false, true, 0);
				// -----------------------------------------------------------------------------
				
				//Pemeriksaan Penunjang
				$pdf->SetFont('Helvetica','B','10');
				$pdf->SetFillColor(0, 128, 255);
				$pdf->Ln(5);
				$pdf->MultiCell(0, 0,'Detail Pemeriksaan Penunjang', 1, 'C', 1, 1, '', '', true, 0, false, true, 0);
				
				
				
				if($row_pp['PH'] != ''){
				$pdf->SetFillColor(190, 208, 247);
				$pdf->SetFont('Helvetica','B','10');
				$pdf->MultiCell(50, 0, 'pH Urine', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->SetFont('Helvetica','','10');
				$pdf->MultiCell(0, 0,$row_pp['PH'], 1, 'L', 0, 1, '', '', true, 0, false, true, 0);
				}
				
				if($row_pp['BJ'] != ''){
				$pdf->SetFillColor(190, 208, 247);
				$pdf->SetFont('Helvetica','B','10');
				$pdf->MultiCell(50, 0, 'BJ Urine', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->SetFont('Helvetica','','10');
				$pdf->MultiCell(0, 0,$row_pp['BJ'], 1, 'L', 0, 1, '', '', true, 0, false, true, 0);
				}
				
				if($row_pp['ERITROSIT'] != '' || $row_pp['LEKOSIT'] != '' || $row_pp['EPITEL'] != ''){
				$pdf->SetFillColor(190, 208, 247);
				$pdf->SetFont('Helvetica','B','10');
				$pdf->MultiCell(50, 0, 'Sedimen Urine', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(0, 0,'', 1, 'L', 0, 1, '', '', true, 0, false, true, 0);
				$pdf->SetFont('Helvetica','','10');
				if($row_pp['ERITROSIT'] != ''){
				$pdf->MultiCell(50, 0, 'Eritrosit', 1, 'L', 1, 0, '', '', true, 0, false, true, 0, 'T');
				$pdf->MultiCell(100, 0, $row_pp['ERITROSIT'], 1, 'L', 0, 0, '', '', true, 0, false, true, 0, 'M');
				$pdf->MultiCell(30, 0, ' /LPB', 1, 'L', 1, 1, '', '', true, 0, false, true, 0, 'B');}
				if($row_pp['LEKOSIT'] != ''){
				$pdf->MultiCell(50, 0, 'Lekosit', 1, 'L', 1, 0, '', '', true, 0, false, true, 0, 'T');
				$pdf->MultiCell(100, 0, $row_pp['Lekosit'], 1, 'L', 0, 0, '', '', true, 0, false, true, 0, 'M');
				$pdf->MultiCell(30, 0, ' /LPB', 1, 'L', 1, 1, '', '', true, 0, false, true, 0, 'B');}
				if($row_pp['EPITEL'] != ''){
				$pdf->MultiCell(50, 0, 'Epitel', 1, 'L', 1, 0, '', '', true, 0, false, true, 0, 'T');
				$pdf->MultiCell(100, 0, $row_pp['EPITEL'], 1, 'L', 0, 0, '', '', true, 0, false, true, 0, 'M');
				$pdf->MultiCell(30, 0, ' /LPB', 1, 'L', 1, 1, '', '', true, 0, false, true, 0, 'B');}
				}
				


				if($row_pp['PH_GAS_DARAH'] != '' || $row_pp['PA_CO2'] != '' || $row_pp['PA_O2'] != '' || $row_pp['BIKARBONAT'] != '' || $row_pp['O2_SATURASI'] != '' || $row_pp['BASE_EXCESS'] != ''){
				$pdf->SetFillColor(190, 208, 247);
				$pdf->SetFont('Helvetica','B','10');
				$pdf->MultiCell(50, 0, 'Analisa Gas Darah', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(0, 0,'', 1, 'L', 0, 1, '', '', true, 0, false, true, 0);
				$pdf->SetFont('Helvetica','','10');
				if($row_pp['PH_GAS_DARAH'] != ''){
				$pdf->MultiCell(50, 0, 'pH', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(0, 0,$row_pp['PH_GAS_DARAH'], 1, 'L', 0, 1, '', '', true, 0, false, true, 0);}
				if($row_pp['PA_CO2'] != ''){
				$pdf->MultiCell(50, 0, 'Pa CO2', 1, 'L', 1, 0, '', '', true, 0, false, true, 0, 'T');
				$pdf->MultiCell(100, 0, $row_pp['PA_CO2'], 1, 'L', 0, 0, '', '', true, 0, false, true, 0, 'M');
				$pdf->MultiCell(30, 0, ' mmHg', 1, 'L', 1, 1, '', '', true, 0, false, true, 0, 'B');}
				if($row_pp['PA_O2'] != ''){
				$pdf->MultiCell(50, 0, 'Pa O2', 1, 'L', 1, 0, '', '', true, 0, false, true, 0, 'T');
				$pdf->MultiCell(100, 0, $row_pp['PA_O2'], 1, 'L', 0, 0, '', '', true, 0, false, true, 0, 'M');
				$pdf->MultiCell(30, 0, ' mmHg', 1, 'L', 1, 1, '', '', true, 0, false, true, 0, 'B');}
				if($row_pp['BIKARBONAT'] != ''){
				$pdf->MultiCell(50, 0, 'Bikarbonat', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(100, 0,$row_pp['BIKARBONAT'], 1, 'L', 0, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(30, 0, ' m mol/L', 1, 'L', 1, 1, '', '', true, 0, false, true, 0, 'B');
				$pdf->MultiCell(50, 0, 'O2 Saturasi Arterial', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);}
				if($row_pp['O2_SATURASI'] != ''){
				$pdf->MultiCell(100, 0,$row_pp['O2_SATURASI'], 1, 'L', 0, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(30, 0, ' %', 1, 'L', 1, 1, '', '', true, 0, false, true, 0, 'B');}
				if($row_pp['BASE_EXCESS'] != ''){
				$pdf->MultiCell(50, 0, 'Base Excess', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(100, 0,$row_pp['BASE_EXCESS'], 1, 'L', 0, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(30, 0, ' m mol/L', 1, 'L', 1, 1, '', '', true, 0, false, true, 0, 'B');}
				}
				
				if($row_pp['PUASA'] != '' || $row_pp['2JAM_PP'] != '' || $row_pp['ACAK'] != ''){
				$pdf->SetFillColor(190, 208, 247);
				$pdf->SetFont('Helvetica','B','10');
				$pdf->MultiCell(50, 0, 'Kadar Gula Darah', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(0, 0, '', 1, 'L', 0, 1, '', '', true, 0, false, true, 0);
				$pdf->SetFont('Helvetica','','10');
				if($row_pp['PUASA'] != ''){
				$pdf->MultiCell(50, 0, 'Puasa', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(100, 0,$row_pp['PUASA'], 1, 'L', 0, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(30, 0, ' mg/dl', 1, 'L', 1, 1, '', '', true, 0, false, true, 0, 'B');
				}
				if($row_pp['2JAM_PP'] != ''){
				$pdf->MultiCell(50, 0, '2 Jam PP', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(100, 0,$row_pp['2JAM_PP'], 1, 'L', 0, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(30, 0, ' mg/dl', 1, 'L', 1, 1, '', '', true, 0, false, true, 0, 'B');
				}
				if($row_pp['ACAK'] != ''){
				$pdf->MultiCell(50, 0, 'Acak', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(100, 0,$row_pp['ACAK'], 1, 'L', 0, 0, '', '', true, 0, false, true, 0);}
				$pdf->MultiCell(30, 0, ' mg/dl', 1, 'L', 1, 1, '', '', true, 0, false, true, 0, 'B');
				}
				
				
				if($row_pp['HB'] != '' || $row_pp['LEUKOSIT'] != ''|| $row_pp['TROMBOSIT'] != '' || $row_pp['HITUNG_JENIS'] != ''){
				$pdf->SetFillColor(190, 208, 247);
				$pdf->SetFont('Helvetica','B','10');
				$pdf->MultiCell(50, 0, 'Darah Lengkap', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(0, 0,'', 1, 'L', 0, 1, '', '', true, 0, false, true, 0);
				$pdf->SetFont('Helvetica','','10');
				if($row_pp['HB'] != ''){
				$pdf->MultiCell(50, 0, 'Hb', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(100, 0,$row_pp['HB'], 1, 'L', 0, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(30, 0, ' gr/dl', 1, 'L', 1, 1, '', '', true, 0, false, true, 0, 'B');
				}
				
				if($row_pp['LEUKOSIT'] != ''){
				$pdf->MultiCell(50, 0, 'Leukosit', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(100, 0,$row_pp['LEUKOSIT'], 1, 'L', 0, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(30, 0, ' /µl', 1, 'L', 1, 1, '', '', true, 0, false, true, 0, 'B');}
				if($row_pp['TROMBOSIT'] != ''){
				$pdf->MultiCell(50, 0, 'Trombosit', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(100, 0,$row_pp['TROMBOSIT'], 1, 'L', 0, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(30, 0, ' /µl', 1, 'L', 1, 1, '', '', true, 0, false, true, 0, 'B');}
				if($row_pp['HITUNG_JENIS'] != ''){
				$pdf->MultiCell(50, 0, 'Hitung Jenis', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(100, 0,$row_pp['HITUNG_JENIS'], 1, 'L', 0, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(30, 0, ' %', 1, 'L', 1, 1, '', '', true, 0, false, true, 0, 'B');}			
				}
				
				if($row_pp['SGOT'] != '' || $row_pp['SGPT'] != '' || $row_pp['ALKALI_FOSFATASE'] != '' || $row_pp['ALBUMIN'] != ''){
				$pdf->SetFillColor(190, 208, 247);
				$pdf->SetFont('Helvetica','B','10');
				$pdf->MultiCell(50, 0, 'Faal Hepar', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(0, 0,'', 1, 'L', 0, 1, '', '', true, 0, false, true, 0);
				$pdf->SetFont('Helvetica','','10');
				if($row_pp['SGOT']!= ''){
				$pdf->MultiCell(50, 0, 'SGOT', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(100, 0,$row_pp['SGOT'], 1, 'L', 0, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(30, 0, ' U/L', 1, 'L', 1, 1, '', '', true, 0, false, true, 0, 'B');
				}
				if($row_pp['SGPT']!= ''){
				$pdf->MultiCell(50, 0, 'SGPT', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(100, 0,$row_pp['SGPT'], 1, 'L', 0, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(30, 0, ' U/L', 1, 'L', 1, 1, '', '', true, 0, false, true, 0, 'B'); }
				if($row_pp['ALKALI_FOSFATASE']!= ''){
				$pdf->MultiCell(50, 0, 'Alkali Fosfatase', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(0, 0,$row_pp['ALKALI_FOSFATASE'], 1, 'L', 0, 1, '', '', true, 0, false, true, 0);}
				if($row_pp['ALBUMIN']!= ''){
				$pdf->MultiCell(50, 0, 'Albumin', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(100, 0,$row_pp['ALBUMIN'], 1, 'L', 0, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(30, 0, ' g/dl', 1, 'L', 1, 1, '', '', true, 0, false, true, 0, 'B');}								
				}
				
				if($row_pp['PSA'] != '' || $row_pp['AFP'] != '' || $row_pp['BHCG'] != '' || $row_pp['LDH'] != '' || $row_pp['CEA']!= '' || $row_pp['TUMOR_LAIN'] != ''){
				$pdf->SetFillColor(190, 208, 247);
				$pdf->SetFont('Helvetica','B','10');
				$pdf->MultiCell(50, 0, 'Penanda Tumor', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(0, 0,'', 1, 'L', 0, 1, '', '', true, 0, false, true, 0);
				$pdf->SetFont('Helvetica','','10');
				if($row_pp['PSA'] != ''){
				$pdf->MultiCell(50, 0, 'PSA', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(100, 0,$row_pp['PSA'], 1, 'L', 0, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(30, 0, ' ng/ml', 1, 'L', 1, 1, '', '', true, 0, false, true, 0, 'B');}
				if($row_pp['AFP'] != ''){
				$pdf->MultiCell(50, 0, 'AFP', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(100, 0,$row_pp['AFP'], 1, 'L', 0, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(30, 0, ' ng/ml', 1, 'L', 1, 1, '', '', true, 0, false, true, 0, 'B');}
				if($row_pp['BHCG'] != ''){
				$pdf->MultiCell(50, 0, 'B-HCG', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(100, 0,$row_pp['BHCG'], 1, 'L', 0, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(30, 0, ' ng/ml', 1, 'L', 1, 1, '', '', true, 0, false, true, 0, 'B');}
				if($row_pp['BHCG'] != ''){
				$pdf->MultiCell(50, 0, 'LDH', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(0, 0,$row_pp['LDH'], 1, 'L', 0, 1, '', '', true, 0, false, true, 0);}
				if($row_pp['CEA'] != ''){
				$pdf->MultiCell(50, 0, 'CEA', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(0, 0,$row_pp['CEA'], 1, 'L', 0, 1, '', '', true, 0, false, true, 0);}
				if($row_pp['TUMOR_LAIN'] != ''){
				$pdf->MultiCell(50, 0, 'Lain - lain', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(0, 0,$row_pp['TUMOR_LAIN'], 1, 'L', 0, 1, '', '', true, 0, false, true, 0);}
				}
				
				if($row_pp['KREATININ'] != '' || $row_pp['UREUM'] != '' || $row_pp['ASAM_URAT'] != '' || $row_pp['KLIRENS'] != ''){
				$pdf->SetFillColor(190, 208, 247);
				$pdf->SetFont('Helvetica','B','10');
				$pdf->MultiCell(50, 0, 'Faal Ginjal', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(0, 0,'', 1, 'L', 0, 1, '', '', true, 0, false, true, 0);
				$pdf->SetFont('Helvetica','','10');
				if($row_pp['KREATININ'] != ''){
				$pdf->MultiCell(50, 0, 'Kreatinin', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(100, 0,$row_pp['KREATININ'], 1, 'L', 0, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(30, 0, ' mg/dL', 1, 'L', 1, 1, '', '', true, 0, false, true, 0, 'B');}
				if($row_pp['UREUM'] != ''){
				$pdf->MultiCell(50, 0, 'Ureum', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(100, 0,$row_pp['UREUM'], 1, 'L', 0, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(30, 0, ' mg/dL', 1, 'L', 1, 1, '', '', true, 0, false, true, 0, 'B');}
				if($row_pp['ASAM_URAT'] != ''){
				$pdf->MultiCell(50, 0, 'Asam Urat', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(100, 0,$row_pp['ASAM_URAT'], 1, 'L', 0, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(30, 0, ' mg/dL', 1, 'L', 1, 1, '', '', true, 0, false, true, 0, 'B');}
				if($row_pp['KLIRENS'] != ''){
				$pdf->MultiCell(50, 0, 'Klirens', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(100, 0,$row_pp['KLIRENS'], 1, 'L', 0, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(30, 0, ' mL/detik', 1, 'L', 1, 1, '', '', true, 0, false, true, 0, 'B');}
				}
				
				if($row_pp['NATRIUM'] != '' || $row_pp['KALIUM'] != '' || $row_pp['KLORIDA'] != ''){
				$pdf->SetFillColor(190, 208, 247);
				$pdf->SetFont('Helvetica','B','10');
				$pdf->MultiCell(50, 0, 'Elektrolit', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(0, 0,'', 1, 'L', 0, 1, '', '', true, 0, false, true, 0);
				$pdf->SetFont('Helvetica','','10');
				if($row_pp['NATRIUM'] != ''){
				$pdf->MultiCell(50, 0, 'Natrium', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(100, 0,$row_pp['NATRIUM'], 1, 'L', 0, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(30, 0, ' m mol/L', 1, 'L', 1, 1, '', '', true, 0, false, true, 0, 'B');}
				if($row_pp['KALIUM'] != ''){
				$pdf->MultiCell(50, 0, 'Kalium', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(100, 0,$row_pp['KALIUM'], 1, 'L', 0, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(30, 0, ' m mol/L', 1, 'L', 1, 1, '', '', true, 0, false, true, 0, 'B');}
				if($row_pp['KLORIDA'] != ''){
				$pdf->MultiCell(50, 0, 'Klorida', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(100, 0,$row_pp['KLORIDA'], 1, 'L', 0, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(30, 0, ' m mol/L', 1, 'L', 1, 1, '', '', true, 0, false, true, 0, 'B');}
				}
				
				if($row_pp['SITOLOGI_URINE1'] != '' || $row_pp['SITOLOGI_URINE2'] != '' || $row_pp['SITOLOGI_URINE3'] != ''){
					if($row_pp['SITOLOGI_URINE1'] != ''){
				$pdf->SetFont('Helvetica','B','10');
				$pdf->MultiCell(50, 0, 'Sitologi Urine I', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->SetFont('Helvetica','','10');
				$pdf->MultiCell(65, 0,$row_pp['SITOLOGI_URINE1'], 1, 'L', 0, 0, '', '', true, 0, false, true, 0);
					$pdf->MultiCell(65, 0, $row_pp['SITOLOGI1'], 1, 'L', 0, 1, '', '', true, 0, false, true, 0, 'B');}
					
					if($row_pp['SITOLOGI_URINE2'] != ''){
				$pdf->SetFont('Helvetica','B','10');
				$pdf->MultiCell(50, 0, 'Sitologi Urine II', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->SetFont('Helvetica','','10');
				$pdf->MultiCell(65, 0,$row_pp['SITOLOGI_URINE2'], 1, 'L', 0, 0, '', '', true, 0, false, true, 0);
					$pdf->MultiCell(65, 0, $row_pp['SITOLOGI2'], 1, 'L', 0, 1, '', '', true, 0, false, true, 0, 'B');}
					if($row_pp['SITOLOGI_URINE3'] != ''){
				$pdf->SetFont('Helvetica','B','10');
				$pdf->MultiCell(50, 0, 'Sitologi Urine III', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->SetFont('Helvetica','','10');
				$pdf->MultiCell(65, 0,$row_pp['SITOLOGI_URINE3'], 1, 'L', 0, 0, '', '', true, 0, false, true, 0);
					$pdf->MultiCell(65, 0, $row_pp['SITOLOGI3'], 1, 'L', 0, 1, '', '', true, 0, false, true, 0, 'B');}
					}
				
				if($row_pp['ANALISA_SEMEN'] != ''){
				$pdf->SetFillColor(190, 208, 247);
				$pdf->SetFont('Helvetica','B','10');
				$pdf->MultiCell(50, 0, 'Analisa Semen', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->SetFont('Helvetica','','10');
				$pdf->MultiCell(0, 0,$row_pp['ANALISA_SEMEN'], 1, 'L', 0, 1, '', '', true, 0, false, true, 0);
				}	
				
				if($row_pp['FGSI_SCORE'] != ''){
				$pdf->SetFillColor(190, 208, 247);
				$pdf->SetFont('Helvetica','B','10');
				$pdf->MultiCell(50, 0, 'FGSI Score', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->SetFont('Helvetica','','10');
				$pdf->MultiCell(0, 0,$row_pp['FGSI_SCORE'], 1, 'L', 0, 1, '', '', true, 0, false, true, 0);
				}
				
				if($row_pp['EKG'] != ''){
				$pdf->SetFillColor(190, 208, 247);
				$pdf->SetFont('Helvetica','B','10');
				$pdf->MultiCell(50, 0, 'EKG', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->SetFont('Helvetica','','10');
				$pdf->MultiCell(0, 0,$row_pp['EKG'], 1, 'L', 0, 1, '', '', true, 0, false, true, 0);
				}	
				
				if($row_pp['FAAL_PARU'] != ''){
				$pdf->SetFillColor(190, 208, 247);
				$pdf->SetFont('Helvetica','B','10');
				$pdf->MultiCell(50, 0, 'Faal Paru', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->SetFont('Helvetica','','10');
				$pdf->MultiCell(0, 0,$row_pp['FAAL_PARU'], 1, 'L', 0, 1, '', '', true, 0, false, true, 0);
				}
				
				if($row_pp['U_BAKTERI'] != '' || $row_pp['U_SENSITIF'] != '' || $row_pp['D_BAKTERI'] != '' || $row_pp['D_SENSITIF'] != '' ||$row_pp['P_BAKTERI'] != '' || $row_pp['P_SENSITIF'] != ''){
				$pdf->SetFillColor(190, 208, 247);
				$pdf->SetFont('Helvetica','B','10');
				$pdf->MultiCell(50, 0, 'Kultur', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(0, 0,'', 1, 'L', 0, 1, '', '', true, 0, false, true, 0);
				$pdf->SetFont('Helvetica','','10');	
				if($row_pp['U_BAKTERI'] != '' || $row_pp['U_SENSITIF'] != '' ){
				$pdf->MultiCell(50, 0, 'Urine', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(0, 0,'', 1, 'L', 0, 1, '', '', true, 0, false, true, 0);
				if($row_pp['U_BAKTERI'] != ''){
					$pdf->MultiCell(50, 0, 'Bakteri', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(0, 0,$row_pp['U_BAKTERI'], 1, 'L', 0, 1, '', '', true, 0, false, true, 0);
					}
					if($row_pp['U_SENSITIF'] != ''){
					$pdf->MultiCell(50, 0, 'Sensitif Terhadap', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(0, 0,$row_pp['U_SENSITIF'], 1, 'L', 0, 1, '', '', true, 0, false, true, 0);}					
					}
					
					if($row_pp['D_BAKTERI'] != '' || $row_pp['D_SENSITIF'] != '' ){
				$pdf->MultiCell(50, 0, 'Darah', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(0, 0,'', 1, 'L', 0, 1, '', '', true, 0, false, true, 0);
				if($row_pp['D_BAKTERI'] != ''){
					$pdf->MultiCell(50, 0, 'Bakteri', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(0, 0,$row_pp['D_BAKTERI'], 1, 'L', 0, 1, '', '', true, 0, false, true, 0);
					}
					if($row_pp['D_SENSITIF'] != ''){
					$pdf->MultiCell(50, 0, 'Sensitif Terhadap', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(0, 0,$row_pp['D_SENSITIF'], 1, 'L', 0, 1, '', '', true, 0, false, true, 0);}					
					}
					
					if($row_pp['P_BAKTERI'] != '' || $row_pp['P_SENSITIF'] != '' ){
				$pdf->MultiCell(50, 0, 'Pus', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(0, 0,'', 1, 'L', 0, 1, '', '', true, 0, false, true, 0);
				if($row_pp['P_BAKTERI'] != ''){
					$pdf->MultiCell(50, 0, 'Bakteri', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(0, 0,$row_pp['P_BAKTERI'], 1, 'L', 0, 1, '', '', true, 0, false, true, 0);
					}
					if($row_pp['P_SENSITIF'] != ''){
					$pdf->MultiCell(50, 0, 'Sensitif Terhadap', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(0, 0,$row_pp['P_SENSITIF'], 1, 'L', 0, 1, '', '', true, 0, false, true, 0);}					
					}
					}
				if($row_pp['ANALISA_BATU'] != ''){
				$pdf->SetFillColor(190, 208, 247);
				$pdf->SetFont('Helvetica','B','10');
				$pdf->MultiCell(50, 0, 'Analisa Batu', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->SetFont('Helvetica','','10');
				$pdf->MultiCell(0, 0,$row_pp['ANALISA_BATU'], 1, 'L', 0, 1, '', '', true, 0, false, true, 0);
				}	
				if($row_pp['EHS_SCORE'] != ''){
				$pdf->SetFillColor(190, 208, 247);
				$pdf->SetFont('Helvetica','B','10');
				$pdf->MultiCell(50, 0, 'EHS Score', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->SetFont('Helvetica','','10');
				$pdf->MultiCell(0, 0,$row_pp['EHS_SCORE'], 1, 'L', 0, 1, '', '', true, 0, false, true, 0);
				}
				if($row_pp['KARNOFSKY'] != ''){
				$pdf->SetFillColor(190, 208, 247);
				$pdf->SetFont('Helvetica','B','10');
				$pdf->MultiCell(50, 0, 'Karnofsky Score', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->SetFont('Helvetica','','10');
				$pdf->MultiCell(0, 0,$row_pp['KARNOFSKY'], 1, 'L', 0, 1, '', '', true, 0, false, true, 0);
				}
				
				if($row_pp['LAIN'] != ''){
				$pdf->SetFillColor(190, 208, 247);
				$pdf->SetFont('Helvetica','B','10');
				$pdf->MultiCell(50, 0, 'Lain - Lain', 1, 'L', 1, 0, '', '', true, 0, false, true, 0);
				$pdf->MultiCell(0, 0,$row_pp['LAIN'], 1, 'L', 0, 1, '', '', true, 0, false, true, 0);
				}		
				//Close and output PDF document
				$pdf->Output($nama_file, 'I');
			
?>