<?php
	session_start();


	
	ini_set('show_error',true);
	
	include('includes/configs.php');
	include('includes/db_class.php');
	include('includes/functions.php');
	include('includes/ui_functions.php');
	
	date_default_timezone_set('Asia/Jakarta');

	$tglawal = formatDate($_POST['tgl_awal']);
	$tglakhir = formatDate($_POST['tgl_akhir']);


	$db = new mysqlDB(db_host, db_un, db_pwd, db_name);



		//print_r($_POST);
	/*if($_POST['tgl_awal'] != '' && $_POST['tgl_akhir'] != ''){
		$sql_add = " and tgl_masukrs between '".formatDate($_POST['tgl_awal'])."' and '".formatDate($_POST['tgl_akhir'])."' ";
	}
	
	$sql = "select  p.id_pasien, no_register, rm.id_rekapmedis, kode_rm, alamat, rm.id_pasien, p.nama AS nama_pasien, notelp, nohp, tgl_masukrs FROM rm_rekapmedis rm 
	LEFT JOIN pasien p ON p.id_pasien = rm.id_pasien where (1=1)".$sql_add;
	$sql .= " order by p.nama";
	*/

    $awal = formatDate($_POST['tgl_awal']);
    $akhir= formatDate($_POST['tgl_akhir']);
    $usia1= $_POST['usia1'];
    $usia2= $_POST['usia2'];
    $jk   = $_POST['kelamin'];

    if($_POST['tgl_awal'] != '' && $_POST['tgl_akhir'] != '' && $usia1 != '' && $usia2 != '' && $jk != ''){
        if($usia1 == 'All' && $usia2 == 'All' && $jk == 'All'){
            $sql_add = " and rm.tgl_masukrs between '$awal' and '$akhir' and p.umur < '$usia2'";
        }else
            if($usia1 == 'All' && $usia2 == 'All' && $jk != 'All'){
                $sql_add = " and rm.tgl_masukrs between '$awal' and '$akhir' and p.umur < '$usia2' and p.jk = '$jk'";
            }elseif($usia1 != 'All' && $usia2 != 'All' && $jk == 'All'){
                $sql_add = " and rm.tgl_masukrs between '$awal' and '$akhir' and p.umur between '$usia1' and '$usia2'";
            }elseif($usia1 != 'All' && $usia2 != 'All' && $jk != 'All'){
                $sql_add = " and rm.tgl_masukrs between '$awal' and '$akhir' and p.umur between '$usia1' and '$usia2' and p.jk = '$jk'";
            }else{
                $sql_add = " and rm.tgl_masukrs between '$awal' and '$akhir' and p.umur between '$usia1' and '$usia2' and p.jk = '$jk'";
            }
    }

    $sql = "select  p.id_pasien, p.umur, p.jk, no_register,rm.id_rekapmedis, kode_rm, alamat, rm.id_pasien, p.nama AS nama_pasien, notelp, nohp, tgl_masukrs, uro.nama FROM rm_rekapmedis rm 
        LEFT JOIN pasien p ON p.id_pasien = rm.id_pasien left join rm_diagnosis d on d.id_rekapmedis = rm.id_rekapmedis left join uro_diagnosa uro on uro.id_diagnosa = d.diag_utama where (1=1)".$sql_add;
    $sql .= " order by p.nama";

	$sql_dt = $db->exec_sql($sql);


				$author = 'MSS';
				$title	= 'Laporan Rekam Medis Pasien';
				$title2	= 'Tanggal '.formatDateInd($tglawal).' s/d '.formatDateInd($tglakhir);
				$subject = 'Laporan Rekam Medis '." - ".formatDateInd($tglawal).'-'.formatDateInd($tglakhir);
				$keyword = '';

				$nama_file = 'Laporan Rekam Medis Pasien '." ".formatDateInd($tglawal).' '.formatDateInd($tglakhir).'.pdf';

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
				
					$i = 1;
					$html = "";
					while($j = mysql_fetch_array($sql_dt))
					{


                        $html .= '
								<tr>
									<td align="center" width="30">'.$i.'.</td>
									<td align="left">'. $j['no_register'].'</td>
									<td align="left">'. $j['nama_pasien'].'</td>
									<td align="left">'. $j['alamat'].'</td>
									<td align="center">'. $j['notelp'] .' - '.$j['nohp'] .'</td>
									<td align="left">'. formatDateInd($j['tgl_masukrs']).'</td>
									<td align="left">'. $j['nama'].'</td>';

                        $html .= '</tr>';
								
						$i++;
					}
					//exit();

$tbl = <<<EOD
<table cellspacing="0" cellpadding="3" border="1" width="1000px">
<tr>
	<th bgcolor="#CCCCCC" align="center" style="font-weight:bold" width="30"><B>No.</B></th>
	<th bgcolor="#CCCCCC" align="center" style="font-weight:bold" width="100"><B>Kode Reg.</B></th>
	<th bgcolor="#CCCCCC" align="center" style="font-weight:bold" width="230"><B>Nama Pasien</B></th>
	<th bgcolor="#CCCCCC" align="center" style="font-weight:bold" width="200"><B>Alamat</B></th>
	<th bgcolor="#CCCCCC" align="center" style="font-weight:bold" width="120"><B>No. Telp</B></th>
	<th bgcolor="#CCCCCC" align="center" style="font-weight:bold" width="120"><B>Tgl. Masuk RS</B></th>
	<th bgcolor="#CCCCCC" align="center" style="font-weight:bold" width="120"><B>Diganosa Utama</B></th>
</tr>
$html
</table>
EOD;


				$pdf->writeHTML($tbl, true, false, false, false, '');

				// -----------------------------------------------------------------------------

				//Close and output PDF document
				$pdf->Output($nama_file, 'D');
			
?>