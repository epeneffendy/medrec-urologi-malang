<?php
	session_start();

	if((!session_is_registered('ssn_id_user')) || ($_SESSION['ssn_id'] != session_id()))
	{
		echo "<script> location.href='logout.php'; windows.close(); </script>";
	}

	include('./libs/db_functions.php');
	include('./libs/functions.php');

	$op = strip_tags(trim($_GET['op']));

	if($op==md5('usage'))
	{
		$domain = strip_tags(trim($_GET['domain']));
		$nama_domain = $db->get_field_value('id_data', $domain, 'name', 'domains');
		$bln = strip_tags(trim($_GET['bln']));
		switch ($bln) {
			case '1' : $nama_bln = 'January'; break;
			case '2' : $nama_bln = 'February'; break;
			case '3' : $nama_bln = 'March'; break;
			case '4' : $nama_bln = 'April'; break;
			case '5' : $nama_bln = 'May'; break;
			case '6' : $nama_bln = 'June'; break;
			case '7' : $nama_bln = 'July'; break;
			case '8' : $nama_bln = 'August'; break;
			case '9' : $nama_bln = 'September'; break;
			case '10' : $nama_bln = 'October'; break;
			case '11' : $nama_bln = 'November'; break;
			case '12' : $nama_bln = 'December'; break;
			default : '';
		}
		$thn = strip_tags(trim($_GET['thn']));

		if($domain!='' && $bln!='' && $thn!='')
		{
			$q_system_mailboxes = $db->exec_sql("select * from system_mailboxes order by name");
			if($q_system_mailboxes)
			{
				if(mysql_num_rows($q_system_mailboxes)>0)
				{
					while($row_system_mailboxes = mysql_fetch_array($q_system_mailboxes))
					{
						if(stripos($row_system_mailboxes['name'], '@')>0)
						{
							$arr_system_mailboxes[] = $row_system_mailboxes['name'];
						}
						else
						{
							$arr_system_mailboxes[] = $row_system_mailboxes['name'].'@'.$nama_domain;
						}
						if(trim($system_mailboxes)!='') { $system_mailboxes .= ', '; }
						$system_mailboxes .= "'".$arr_system_mailboxes[count($arr_system_mailboxes)-1]."'";
					}
				}
			}

			$sql_daily_mailboxes = "select dm.waktu_catat, day(tgl) as hari, tgl, count(dm.id_mailbox) as n_mailbox from daily_mailboxes dm, mailboxes m where m.id_data=dm.id_mailbox and year(dm.tgl)='".$thn."' and month(tgl)='".$bln."' and m.id_domain='".$domain."' and m.name not in (".$system_mailboxes.") group by dm.tgl order by dm.tgl";
			$q_daily_mailboxes = $db->exec_sql($sql_daily_mailboxes);
			if($q_daily_mailboxes)
			{
				if(mysql_num_rows($q_daily_mailboxes)>0)
				{
					$author = 'MSS';
					$title = 'Zimbra Hosted Monthly Usage - '.$nama_domain.' - '.$nama_bln.' '.$thn;
					$subject = 'Zimbra Hosted Monthly Usage';
					$keyword = 'MSS, Zimbra Hosted, Monthly Usage, '.$nama_domain.', '.$nama_bln.', '.$thn;

					$nama_file = 'Zimbra Hosted '.$nama_domain." ".$nama_bln.' '.$thn.'.pdf';

					require_once('./libs/tcpdf/config/lang/eng.php');
					require_once('./libs/tcpdf/tcpdf.php');

					// create new PDF document
					$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

					// set document information
					$pdf->SetCreator(PDF_CREATOR);
					$pdf->SetAuthor($author);
					$pdf->SetTitle($title);
					$pdf->SetSubject($subject);
					$pdf->SetKeywords($keyword);

					// set default header data
					$pdf->SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, PDF_HEADER_TITLE, PDF_HEADER_STRING);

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
					$pdf->AddPage();

					$pdf->Write(0, $title, '', 0, 'L', true, 0, false, false, 0);
$tbl = <<<EOD
	<br /><br />
EOD;
					$pdf->writeHTML($tbl, true, false, false, false, '');

					$pdf->SetFont('helvetica', '', 8);

					// -----------------------------------------------------------------------------

						$i=1;
						$max = 0;
						$tgl_max = '-';
						$min = 0;
						$tgl_min = '-';
						$html = "";
						while($row_daily_mailboxes = mysql_fetch_array($q_daily_mailboxes))
						{
							$tgl = $i.'-'.$i.'-'.$i;
							$n_mailbox = $i*10;
							$html .= '
								<tr>
									<td align="center" width="30">'.$i.'.</td>
									<td align="center">'.$row_daily_mailboxes['hari']. " ".$nama_bln." ".$thn.'</td>
									<td align="center">'.number_format($row_daily_mailboxes['n_mailbox'], 0, '.', ',').'</td>
								</tr>';
							if($row_daily_mailboxes['n_mailbox']>$max || $max==0)
							{
								$max = $row_daily_mailboxes['n_mailbox'];
								$tgl_max = $row_daily_mailboxes['tgl'];
							}
							if($row_daily_mailboxes['n_mailbox']<$min || $min==0)
							{
								$min = $row_daily_mailboxes['n_mailbox'];
								$tgl_min = $row_daily_mailboxes['tgl'];
							}
							$i++;
						}
						$arr_tgl_max = explode('-', $tgl_max);
						if(count($arr_tgl_max)==3)
						{
							$tgl_max2 = date('d M Y', mktime(0, 0, 0, $arr_tgl_max[1], $arr_tgl_max[2], $arr_tgl_max[0]));
						}
						else
						{
							$tgl_max = '-';
						}
						$arr_tgl_min = explode('-', $tgl_min);
						if(count($arr_tgl_min)==3)
						{
							$tgl_min2 = date('d M Y', mktime(0, 0, 0, $arr_tgl_min[1], $arr_tgl_min[2], $arr_tgl_min[0]));
						}
						else
						{
							$tgl_min = '-';
						}
						$txt_max = number_format($max, 0, '.', ',').'&nbsp;('.$tgl_max2.')';
						$txt_min = number_format($min, 0, '.', ',').'&nbsp;('.$tgl_min2.')';

$tbl = <<<EOD
<table cellspacing="0" cellpadding="3" border="1">
	<tr>
		<th width="30" align="center"><B>No.</B></th>
		<th align="center"><B>Date</B></th>
		<th align="center"><B>Number of Mailbox(s)</B></th>
	</tr>
$html
</table>
<table cellspacing="0" cellpadding="3" border="0">
	<tr>
		<td width="50" colspan="2"><B><U>Summary</U></B></td>
	</tr>
	<tr>
		<td width="50" colspan="2">Max.</td>
		<td width="*" colspan="2"> : $txt_max</td>
	</tr>
	<tr>
		<td width="50" colspan="2">Min.</td>
		<td width="*" colspan="2"> : $txt_min</td>
	</tr>
</table>
EOD;

					$pdf->writeHTML($tbl, true, false, false, false, '');

					// -----------------------------------------------------------------------------

					//Close and output PDF document
					$pdf->Output($nama_file, 'D');
				}
			}
		}
	}
// detail
	if($op==md5('detail'))
	{
		$domain = strip_tags(trim($_GET['domain']));
		$nama_domain = $db->get_field_value('id_data', $domain, 'name', 'domains');
		$bln = strip_tags(trim($_GET['bln']));
		switch ($bln) {
			case '1' : $nama_bln = 'January'; break;
			case '2' : $nama_bln = 'February'; break;
			case '3' : $nama_bln = 'March'; break;
			case '4' : $nama_bln = 'April'; break;
			case '5' : $nama_bln = 'May'; break;
			case '6' : $nama_bln = 'June'; break;
			case '7' : $nama_bln = 'July'; break;
			case '8' : $nama_bln = 'August'; break;
			case '9' : $nama_bln = 'September'; break;
			case '10' : $nama_bln = 'October'; break;
			case '11' : $nama_bln = 'November'; break;
			case '12' : $nama_bln = 'December'; break;
			default : '';
		}
		$thn = strip_tags(trim($_GET['thn']));
		$hari = strip_tags($_POST['hari']);

		if($domain!='' && $bln!='' && $thn!='')
		{
			$q_system_mailboxes = $db->exec_sql("select * from system_mailboxes order by name");
			if($q_system_mailboxes)
			{
				if(mysql_num_rows($q_system_mailboxes)>0)
				{
					while($row_system_mailboxes = mysql_fetch_array($q_system_mailboxes))
					{
						$arr_system_mailboxes[] = $row_system_mailboxes['name'].'@'.$nama_domain;
						if(trim($system_mailboxes)!='') { $system_mailboxes .= ', '; }
						$system_mailboxes .= "'".$row_system_mailboxes['name'].'@'.$nama_domain."'";
					}
				}
			}
		}
	}
?>