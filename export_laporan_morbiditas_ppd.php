<?php
	session_start();


	
	ini_set('show_error',true);
	
	include('includes/configs.php');
	include('includes/db_class.php');
	include('includes/functions.php');
	include('includes/ui_functions.php');
	
	date_default_timezone_set('Asia/Jakarta');

	$db = new mysqlDB(db_host, db_un, db_pwd, db_name);



	$a_tipemorbid = arrTipeMorbid();


	$id = $_POST['id_ppd'];


	$sql = $db->exec_sql("select COUNT(pm.id_morbid) AS jml_kasus, SUM(nilai) AS nilai, id_ppd_morbid, m.tipe, m.level, pm.id_ppd, u.nama AS nama_ppd, pm.tanggal, pm.uraian, pm.id_morbid, m.nama AS nama_morbid 
	FROM uro_ppd_morbid pm, uro_morbid m, uro_ppd p, mr_user u 
	WHERE pm.id_morbid = m.id_morbid AND pm.id_ppd = p.id_ppd AND p.id_user = u.id_user  
	AND pm.id_ppd = '$id' group by pm.id_morbid");

	


	$a_morbid = array();
	while($rw = mysql_fetch_array($sql)){
		$a_morbid[$rw['tipe']][$rw['id_ppd_morbid']]['jml_kasus'] = $rw['jml_kasus'];
		$a_morbid[$rw['tipe']][$rw['id_ppd_morbid']]['nama_morbid'] = $rw['nama_morbid'];
		$a_morbid[$rw['tipe']][$rw['id_ppd_morbid']]['uraian'] = $rw['uraian'];
		$a_morbid[$rw['tipe']][$rw['id_ppd_morbid']]['nilai'] = $rw['nilai'];
	}

	//print_r($a_morbid);

	$sql_total = $db->exec_sql("select SUM(nilai) AS total_nilai, u.nama AS nama_ppd 
	FROM uro_ppd_morbid pm, uro_morbid m, uro_ppd p, mr_user u 
	WHERE pm.id_morbid = m.id_morbid AND pm.id_ppd = p.id_ppd AND p.id_user = u.id_user AND pm.id_ppd = '$id'");
	$rw_tot = mysql_fetch_array($sql_total);


				$author = 'MSS';
				$title	= 'Laporan Morbiditas PPDS';
				$title2	= $rw_tot['nama_ppd'];
				$subject = 'Laporan Morbiditas PPDS '." - ".$rw_tot['nama_ppd'];
				$keyword = '';

				$nama_file = 'Laporan Morbiditas PPDS'." ".$rw_tot['nama_ppd'].'.pdf';

				require_once('./assets/tcpdf/config/lang/eng.php');
				require_once('./assets/tcpdf/tcpdf.php');

				// create new PDF document
				$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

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

				// set font
				$pdf->SetFont('helvetica', 'B', 12);

				// add a page
				$pdf->AddPage('L', 'LETTER');
				
				$pdf->Write(0, $title, '', 0, 'C', true, 0, false, false, 0);
				$pdf->Write(0, $title2, '', 0, 'C', true, 0, false, false, 0);
$tbl = <<<EOD
<br /><br />
EOD;
				$pdf->writeHTML($tbl, true, false, false, false, '');

				$pdf->SetFont('helvetica', '', 8);

								// -----------------------------------------------------------------------------
				$html = "";
				$html .='<table cellspacing="0" cellpadding="3" border="1" width="1000px">
						<tr>
							<th bgcolor="#CCCCCC" align="center" style="font-weight:bold" width="150"><B>Nilai</B></th>
							<th bgcolor="#CCCCCC" align="center" style="font-weight:bold" width="150"><B>Jml Kasus</B></th>
							<th bgcolor="#CCCCCC" align="center" style="font-weight:bold" width="300"><B>Jenis Morbiditas</B></th>
							<th bgcolor="#CCCCCC" align="center" style="font-weight:bold" width="300"><B>Uraian</B></th>
						</tr>';

					 foreach($a_tipemorbid as $key => $val){ 
						$html .= '<tr>
							<th colspan="4" bgcolor="#CCCCCC" align="center" style="font-weight:bold"><b>'. $val . '</b></th>
						</tr>';
							
								if($a_morbid[$key] != ''){ 
								foreach($a_morbid[$key] as $a => $b){ 
							
								$html .= '<tr>
									<td align="center">'. $b['nilai'] . '</td>
									<td align="center">'.  $b['jml_kasus'] .'</td>
									<td>'. $b['nama_morbid']. ' </td>
									<td>'. $b['uraian'] .'</td>
								</tr>';

							 } }

						} 
						$html .= '<tr>
							<td bgcolor="#CCCCCC" align="center"><strong>'. $rw_tot['total_nilai'] .'</strong></td>
							<td bgcolor="#CCCCCC" colspan="3"><strong>Total Nilai</strong></td>

						</tr>	
					</table> ';


$tbl = <<<EOD
$html
EOD;


				$pdf->writeHTML($tbl, true, false, false, false, '');

				// -----------------------------------------------------------------------------

				//Close and output PDF document
				$pdf->Output($nama_file, 'D');
			
?>