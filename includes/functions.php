<?php
	function removeDir($dir)
	{
		$d = opendir($dir); 
		while($file = readdir($d))
		{ 
			chmod($dir.'/'.$file, 0777);
			unlink($dir.'/'.$file);
		} 
		closedir($d);
		chmod($dir, 0777);
		rmdir($dir);

		return true;
	}

	function bln($bln)
	{
		if ($bln=="1" || $bln=="01"){ $bulan="Januari"; }
		else if ($bln=="2" || $bln=="02"){ $bulan="Februari"; }
		else if ($bln=="3" || $bln=="03"){ $bulan="Maret"; }
		else if ($bln=="4" || $bln=="04"){ $bulan="April"; }
		else if ($bln=="5" || $bln=="05"){ $bulan="Mei"; }
		else if ($bln=="6" || $bln=="06"){ $bulan="Juni"; }
		else if ($bln=="7" || $bln=="07"){ $bulan="Juli"; }
		else if ($bln=="8" || $bln=="08"){ $bulan="Agustus"; }
		else if ($bln=="9" || $bln=="09"){ $bulan="September"; }
		else if ($bln=="10"){ $bulan="Oktober"; }
		else if ($bln=="11"){ $bulan="November"; }
		else if ($bln=="12"){ $bulan="Desember"; }

		return $bulan;
	}

	function hari($hari)
	{
		$hasil='';
		if($hari=='0')
		{
			$hasil='Minggu';
		}
		else if($hari=='1')
		{
			$hasil='Senin';
		}
		else if($hari=='2')
		{
			$hasil='Selasa';
		}
		else if($hari=='3')
		{
			$hasil='Rabu';
		}
		else if($hari=='4')
		{
			$hasil='Kamis';
		}
		else if($hari=='5')
		{
			$hasil='Jumat';
		}
		else if($hari=='6')
		{
			$hasil='Sabtu';
		}
		return $hasil;
	}

	// format tgl
	// format=1 -> Minggu, 6 April 2008
	// format=2 -> 6 April 2008
	// format=3 -> 6 Apr 08
	function formatTgl($tgl, $bln, $thn, $format=1)
	{
		if(((int)$tgl==0) || ((int)$bln==0) || ((int)$thn==0))
		{
			$rslt = '';
		}
		else
		{
			$temp_date=mktime(0, 0, 0, $bln, $tgl, $thn);
			$temp_hari=hari(date('w', $temp_date));
			if(substr($tgl, 0, 1)=='0')
			{
				$temp_tgl=substr($tgl, 1, 1);
			}
			else
			{
				$temp_tgl=$tgl;
			}
			$temp_bln=bln($bln);
			$temp_bln2=substr(bln($bln), 0, 3);
			$temp_thn=date('Y');
			$temp_thn2=date('y');

			$hasil='';
			if($format==1)
			{
				$hasil=$temp_hari.', '.$temp_tgl.' '.$temp_bln.' '.$temp_thn;
			}
			else if($format==2)
			{
				$hasil=$temp_tgl.' '.$temp_bln.' '.$temp_thn;
			}
			else if($format==3)
			{
				$hasil=$temp_tgl.' '.$temp_bln2.' '.$temp_thn;
			}
		}

		return $hasil;
	}

	function escapeStr($txt)
	{
		$rslt = trim(htmlentities($txt, ENT_QUOTES));

		return $rslt;
	}

	function unEscapeStr($txt)
	{
		$rslt = html_entity_decode($txt, ENT_QUOTES);

		return $rslt;
	}

	function formatNumber($number, $decimal=0, $decimal_separator='.', $zero_value='-', $forceDecimal=2)
	{
		if(is_numeric($number)===false) { $rslt = $zero_value; }
		else
		{
			if($decimal_separator=='.')
			{
				$thousand_separator = ',';
				$decimal_separator2 = $decimal_separator;
			}
			else if($decimal_separator==',')
			{
				$thousand_separator = '.';
				$decimal_separator2 = $decimal_separator;
			}
			else if($decimal_separator==' ')
			{
				$thousand_separator = '';
				$decimal_separator2 = '.';
			}
			if($zero_value==' ')
			{
				$zero_value2 = '';
			}
			else
			{
				$zero_value2 = $zero_value;
			}
			
			if((fmod($number, 1) > 0) && ($decimal==0) && ($forceDecimal>0))
			{
				$rslt = number_format($number, $forceDecimal, $decimal_separator2, $thousand_separator);
				$loop = true;
				while($loop)
				{
					$len = strlen($rslt)-1;
					if(substr($rslt, $len, 1)=='0')
					{
						$rslt = substr($rslt, 0, $len);
					}
					else
					{
						$loop=false;
					}
				}
			}
			else
			{
				$rslt = number_format($number, $decimal, $decimal_separator2, $thousand_separator);
			}

			if(trim($rslt)=='' || trim($rslt)=='0')
			{
				$rslt = $zero_value2;
			}
		}

		return $rslt;
	}

	function validAngka($txt)
	{
		$valid_telp=array('0', '1', '2', '3', '4', '5', '6', '7', '8', '9');
		
		$l=strlen($txt);

		$i=0;
		$allow=true;
		while(($i<=$l-1) && ($allow==true))
		{
			$temp=substr($txt, $i, 1);
			$allow=in_array($temp, $valid_telp);
			$i++;
		}

		return $allow;
	}

	function cekUnPass($unpass) // cek username atau password (hanya boleh 'A-Z', 'a-z', '0-9', '_', '-')
	{
		$karakter=array('A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z', 'a', 'b', 'c', 'd', 'e', 'f', 'g', 'h', 'i', 'j', 'k', 'l', 'm', 'n', 'o', 'p', 'q', 'r', 's', 't', 'u', 'v', 'w', 'x', 'y', 'z', '0', '1', '2', '3', '4', '5', '6', '7', '8', '9', '_', '-');

		$l=strlen($unpass);
		$i=1;
		$allow=true;
		while(($i<=$l) && ($allow==true))
		{
			$temp=substr($unpass, $i, 1);
			$allow=in_array($temp, $karakter);
			$i++;
		}
		return $allow;
	}

	function nospace($txt)
	{
		$allow=false;
		$allow=stripos($txt, ' ');
		return $allow;
	}

	function makeSpace($txt="&nbsp;", $space=3, $align='left')
	{
		return "<table border='0' cellpadding='0' cellspacing='".$space."' width='100%'><tr><td align='".$align."'>".$txt."</td></tr></table>";
	}

	function cekTgl($tgl=0, $bln=0, $thn=0)
	{
/*
	return value:
	1 = kosong
	2 = tidak lengkap
	3 = thn hrs 4 digit
	4 = tgl tidak valid
	true = valid
*/
		if($tgl==0 && $bln==0 && $thn==0) { $rslt = '1'; }
		else if($tgl==0 || $bln==0 || $thn==0) { $rslt = '2'; }
		else if(strlen($thn)!=4) { $rslt = '3'; }
		else if(checkdate($bln, $tgl, $thn)==false) { $rslt = '4'; }
		else { $rslt = true; }

		return $rslt;
	}

	function bulatkan($number, $prec=0, $ke_atas=true)
	{
		$temp = $number*1;
		$temp2 = round($temp, $prec);
		if(($temp2 < $temp) && ($ke_atas)) { $temp2 = $temp2+($prec*-10); }
		
		return $temp2;
	}

	function getRealIpAddr()
	{
		if (!empty($_SERVER['HTTP_CLIENT_IP']))   //check ip from share internet
		{
		  $ip=$_SERVER['HTTP_CLIENT_IP'];
		}
		else
		if (!empty($_SERVER['HTTP_X_FORWARDED_FOR']))   //to check ip is pass from proxy
		{
		  $ip=$_SERVER['HTTP_X_FORWARDED_FOR'];
		}
		else
		{
		  $ip=$_SERVER['REMOTE_ADDR'];
		}
		return $ip;
	}

	function getFileName($filename)
	{
		return basename($filename);
	}

	function getFileExt($filename)
	{
		$fn = getFileName($filename);
		$posisi = strripos($fn, '.');
		if($posisi === false)
		{
			return '';
		}
		else
		{
			return substr($fn, $posisi);
		}
	}

	function validEmail($email)
	{
		$regex = '/^[_a-z0-9-]+(\.[_a-z0-9-]+)*@[a-z0-9-]+(\.[a-z0-9-]+)*(\.[a-z]{2,3})$/'; 
		// Run the preg_match() function on regex against the email address
		if (preg_match($regex, $email)) { return true; } 
		else { return false; }
	}

	function validDomain($domain)
	{
		$allowKar = array('a', 'b', 'c', 'd', 'e', 'f', 'g', 'h', 'i', 'j', 'k', 'l', 'm', 'n', 'o', 'p', 'q', 'r', 's', 't', 'u', 'v', 'w', 'x', 'y', 'z', '0', '1', '2', '3', '4', '5', '6', '7', '8', '9', '.', '_', '-');
		$i=0;
		$n=strlen($doamin);
		$valid = true;
		while($i<$n && $valid)
		{
			if(array_search(strtolower(substr($domain, $i, 1)), $allowKar)===false)
			{
				$valid = false;
			}
			$i++;
		}

		return $valid;
	}

	function writeLog($ket)
	{
		// write log 
	}

	function send_mail($from, $vto, $subject, $pesan, $html=false)
	{
		if($html)
		{
			$headers  = 'MIME-Version: 1.0' . "\r\n";
			$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
		}
		$to = explode(',', $vto);
		for($i=0; $i<count($to); $i++)
		{
			if($html)
			{
				$headers .= "To: ".trim($to[$i]). "\r\n";
			}
			if(trim($to2)!='') $to2 .= ", ";
			$to2 .= trim($to[$i]);
		}
//		$headers .= "To: ".$to. "\r\n";
		$headers .= "From: ".$from."\r\n";
//		ini_set('SMTP', "smtp.biz.net.id");
//		ini_set('smtp_port', 25);
		ini_set('sendmail_from', $from);
		return mail($to2, $subject, $pesan, $headers);
	}
	
	function numberToRoman($num) 
	{
		// Make sure that we only use the integer portion of the value
		$n = intval($num);
		$result = '';

		// Declare a lookup array that we will use to traverse the number:
		$lookup = array('M' => 1000, 'CM' => 900, 'D' => 500, 'CD' => 400,
		'C' => 100, 'XC' => 90, 'L' => 50, 'XL' => 40,
		'X' => 10, 'IX' => 9, 'V' => 5, 'IV' => 4, 'I' => 1);

		foreach ($lookup as $roman => $value) 
		{
		 // Determine the number of matches
		 $matches = intval($n / $value);

		 // Store that many characters
		 $result .= str_repeat($roman, $matches);

		 // Substract that from the number
		 $n = $n % $value;
		}

		// The Roman numeral should be built, return it
		return $result;
	}

	function encodePwd($pwd)
	{
		return base64_encode(base64_encode($pwd));
	}

	function decodePwd($pwd)
	{
		return base64_decode(base64_decode($pwd));
	}
	
	// nama bulan di bahasa indonesia
	function arrayMonth($full=true) {
		$bulan = array();
		
		if($full) {
			$bulan[1]	= 'Januari';
			$bulan[2]	= 'Pebruari';
			$bulan[3]	= 'Maret';
			$bulan[4]	= 'April';
			$bulan[5]	= 'Mei';
			$bulan[6]	= 'Juni';
			$bulan[7]	= 'Juli';
			$bulan[8]	= 'Agustus';
			$bulan[9]	= 'September';
			$bulan[10]	= 'Oktober';
			$bulan[11]	= 'November';
			$bulan[12]	= 'Desember';
		}
		else {
			$bulan[1]	= 'Jan';
			$bulan[2]	= 'Peb';
			$bulan[3]	= 'Mar';
			$bulan[4]	= 'Apr';
			$bulan[5]	= 'Mei';
			$bulan[6]	= 'Jun';
			$bulan[7]	= 'Jul';
			$bulan[8]	= 'Agu';
			$bulan[9]	= 'Sep';
			$bulan[10]	= 'Okt';
			$bulan[11]	= 'Nov';
			$bulan[12]	= 'Des';
		}
		
		return $bulan;
	}
	
	function indoMonth($nbulan,$full=true) {
		$bulan = arrayMonth($full);
		
		return $bulan[(int)$nbulan];
	}
	function formatDateInd($ymd,$full=true,$dmy=false,$delim='-') {
		if($ymd == '')
			return '';
		if($ymd == 'null')
			return 'null';
		if($ymd == '0000-00-00')
			return '';
		
		if($dmy)
			list($d,$m,$y) = explode($delim,substr($ymd,0,10));
		else
			list($y,$m,$d) = explode($delim,substr($ymd,0,10));
		
		return (int)$d.' '.indoMonth($m,$full).' '.$y;
	}
	function formatDate($dmy,$delim='-') {
		if($dmy == '')
			return '';
		if($dmy == 'null')
			return 'null';
		list($y,$m,$d) = explode($delim,substr($dmy,0,10));
		return $d.$delim.$m.$delim.$y;
	}
	// bila $item kosong, set null, bila tidak, strip
	function setNull($item) {
		if($item == '')
			return null;
		else
			return removeSpecialChar($item);
	}
	
	// melakukan string stripping (untuk masalah sekuritas)
	function removeSpecialChar($mystr,$stripapp=true) {

		// $pattern = '/[%&;()\"';
		$pattern = '/[%&;\"';
		if($stripapp === false) // tidak stripping ', tapi direplace jadi '', biasanya dipakai di nama
			$mystr = str_replace("'","''",$mystr);
		else
			$pattern .= "\'";
	
		$pattern .= ']|--/';
		
		return preg_replace($pattern, '$1', $mystr);
	}
	
	function complete($in,$max)
    {
        $len = $max;
        $len_in = strlen($in);
        $zero_len = $len - $len_in;
        $zero = "";
        for($i=1;$i<=$zero_len;$i++)
        {
            $zero .= '0';
        }
        return $zero.$in;
    }
	
	function jam($name,$edit='')
    {
        $select = '<select name="'.$name.'" id="'.$name.'" class="form-input">';
        for($i=0;$i<=23;$i++)
        {
            for($j=0;$j<=30;$j+=30)
            {
                $selected = '';
                $c_hour = complete($i,2);
                $c_min = complete($j,2);
                if($edit!='')
                {
                    if($edit==($c_hour.':'.$c_min))
                    {
                        $selected = 'selected';
                    }
                }
                $select .= '<option '.$selected.' value="'.$c_hour.':'.$c_min.'">'.$c_hour.':'.$c_min.'</option>';
            }
        }
        $select .= '</select>';
        return $select;
    }

	function xl2timestamp($xl_date)
	{
		$timestamp = ($xl_date - 25569) * 86400;
		return $timestamp;
	}
	function dateRange($strDateFrom,$strDateTo) {
	  
	  $aryRange=array();

	  $iDateFrom=mktime(1,0,0,substr($strDateFrom,5,2),     substr($strDateFrom,8,2),substr($strDateFrom,0,4));
	  $iDateTo=mktime(1,0,0,substr($strDateTo,5,2),     substr($strDateTo,8,2),substr($strDateTo,0,4));

	  if ($iDateTo>=$iDateFrom) {
		array_push($aryRange,date('Y-m-d',$iDateFrom)); // first entry

		while ($iDateFrom<$iDateTo) {
		  $iDateFrom+=86400; // add 24 hours
		  array_push($aryRange,date('Y-m-d',$iDateFrom));
		}
	  }
	  return $aryRange;
  
	}
	function get_months($startstring, $endstring)
	{
		$time1  = strtotime($startstring);//absolute date comparison needs to be done here, because PHP doesn't do date comparisons
		$time2  = strtotime($endstring);
		$my1     = date('mY', $time1); //need these to compare dates at 'month' granularity
		$my2    = date('mY', $time2);
		$year1 = date('Y', $time1);
		$year2 = date('Y', $time2);
		$years = range($year1, $year2);
		 
		foreach($years as $year)
		{
		$months[$year] = array();
		while($time1 < $time2)
		{
		if(date('Y',$time1) == $year)
		{
		$months[$year][] = date('m', $time1);
		$time1 = strtotime(date('Y-m-d', $time1).' +1 month');
		}
		else
		{
		break;
		}
		}
		continue;
		}
		 
		return $months;
	}
	function limitWord($str, $limit = 100, $end_char = ' &#8230;')
	{
		if (trim($str) == '')
		{
			return $str;
		}
	
		preg_match('/^\s*+(?:\S++\s*+){1,'.(int) $limit.'}/', $str, $matches);
			
		if (strlen($str) == strlen($matches[0]))
		{
			$end_char = '';
		}
		
		return rtrim($matches[0]).$end_char;
	}	
	
	function createLog($id_login,$param, $log, $table = NULL, $id_tb = NULL)
	{
		$db = new mysqlDB(db_host, db_un, db_pwd, db_name);
		
		if($param == 'tambah'){
			$msg = "Tambah  ".$log;
		}elseif($param == 'edit'){
			$msg = "Edit  ".$log;
		}elseif($param == 'delete'){
			$msg = "Hapus ".$log;
		}elseif($param == 'set'){
			$msg = "Set Aktif Data".$log;
		}else{
			$msg = $log;
		}
		
		$rec['id_login'] 	= $id_login;
		$rec['tgl'] 		= date("Y-m-d H:i:s");
		$rec['IP']			= $_SERVER['REMOTE_ADDR'];
		$rec['ket1']		= $msg;
		$rec['id_tb']		= $id_tb;
		$rec['nama_table']	= $table;
		
//		$query = $db->mysql_insert_array('log', $rec);
		$do = $db->exec_sql("insert into log (tgl, id_login, IP, ket1, id_tb, nama_table) values (now(), '".$rec['id_login']."', '".$rec['IP']."', '".$rec['ket1']."', '".$rec['id_tb']."', '".$rec['nama_table']."')");
	}
	
	function getChild($id_pegawai){
	
		$db = new mysqlDB(db_host, db_un, db_pwd, db_name);
	
		$query_child = $db->exec_sql("select gp.* from grup_pegawai gp, grup g where g.id_grup = gp.id_grup and g.id_pegawai = '".$id_pegawai."' and gp.status = '1'");
		
		
		$a_child = array();
		if($query_child){
			if(mysql_num_rows($query_child) > 0){
				while($row_child = mysql_fetch_array($query_child)){
					$a_child[] = $row_child['id_pegawai'];
					if($tmp = getChild($row_child['id_pegawai'])) {
						$a_child = array_merge($a_child, $tmp);
					}
				}
			}
		}
		
		return $a_child;
	}

	function getChild2($id_cabang_pegawai){
	
		$db = new mysqlDB(db_host, db_un, db_pwd, db_name);
	
		$query_child = $db->exec_sql("select gp.* from grup_pegawai gp, grup g where g.id_grup = gp.id_grup and g.id_cabang_pegawai = '".$id_cabang_pegawai."' and gp.status = '1'");
		
		
		$a_child = array();
		if($query_child){
			if(mysql_num_rows($query_child) > 0){
				while($row_child = mysql_fetch_array($query_child)){
					$a_child[] = $row_child['id_cabang_pegawai'];
					if($tmp = getChild($row_child['id_cabang_pegawai'])) {
						$a_child = array_merge($a_child, $tmp);
					}
				}
			}
		}
		
		

		return $a_child;
	}

	function getChildTree($id){
	
		$db = new mysqlDB(db_host, db_un, db_pwd, db_name);
	
		$query_child = $db->exec_sql("select gp.* from grup_pegawai gp, grup g where g.id_grup = gp.id_grup and g.id_pegawai = '$id' and gp.status = '1'");
		
		
		$a_child = array();
		if($query_child){
			if(mysql_num_rows($query_child) > 0){
				$i = 0;
				while($row_child = mysql_fetch_array($query_child)){
					$a_child[$id][$i] = $row_child['id_pegawai'];
					if($tmp = getChild($row_child['id_pegawai'])) {
						$a_child[$a_child[$id][$i]] = $tmp;
					}
					$i++;
				}
			}
		}
		
		return $a_child;
	}
	
	function struktur_jab($parent, $pusat)
	{
		$pr		= ($parent != NULL && $parent != 0 && $parent != '') ? " && id_parent = '".$parent."'" : '' ;
		$db		= new mysqlDB(db_host, db_un, db_pwd, db_name);
		$qry	= $db->exec_sql("select * from jabatan where pusat = '".$pusat."' && status = '1' && tampil = '1' ".$pr." order by level");
		while($row = mysql_fetch_array($qry)){
			$data[] = array(
				'id'		=>	$row['id_jabatan'],
				'jabatan'	=>	$row['jabatan'],
				'child'		=>	struktur_jab($row['id_jabatan'], $pusat)
			);
		}
		return $data;
	}
	
	function recur_jab($data)
	{
		$str = "";
		if(is_array($data))
		{
			foreach($data as $list)
			{
				$str .= "<li>".$list['jabatan']."</a>";
				$subchild = recur_jab($list['child']);
				if($subchild != '')
					$str .= "<ul>".$subchild."</ul>";
				$str .= "</li>";
			}
		}
		return $str;
	}


	function get_cabang_in_scope($id_login, $scope_cabang)
	{
		$result = array();
		if($id_login>0)
		{
			$db		= new mysqlDB(db_host, db_un, db_pwd, db_name);
			if(trim($scope_cabang)==='0')
			{
				$sql = "select id_cabang, cabang, if(id_cabang='1', 1, 2) as idx from cabang order by idx, cabang";
				if($q=$db->exec_sql($sql))
				{
					if(mysql_num_rows($q)>0)
					{
						while($row = mysql_fetch_array($q))
						{
							$result[] = array($row['id_cabang'], $row['cabang']);
						}
					}
				}
			}
			else if(trim($scope_cabang)==='')
			{
				$sql = "select c.id_cabang, c.cabang from cabang c, pegawai p, cabang_pegawai cp, login l where c.id_cabang=cp.id_cabang and cp.id_pegawai=p.id_pegawai and p.id_pegawai=l.id_pegawai and cp.status='1' and l.id_login='".$id_login."'";
				if($q=$db->exec_sql($sql))
				{
					if(mysql_num_rows($q)>0)
					{
						while($row = mysql_fetch_array($q))
						{
							$result[] = array($row['id_cabang'], $row['cabang']);
						}
					}
				}
			}
			else
			{
				$sql = "select id_cabang, cabang, if(id_cabang='1', 1, 2) as idx from cabang where id_cabang in (".$scope_cabang.") order by idx, cabang";
				if($q=$db->exec_sql($sql))
				{
					if(mysql_num_rows($q)>0)
					{
						while($row = mysql_fetch_array($q))
						{
							$result[] = array($row['id_cabang'], $row['cabang']);
						}
					}
				}
			}
		}

		return $result;
	}

	function get_user_information($id_login)
	{
		$result = array();
		if($id_login>0)
		{
			$db		= new mysqlDB(db_host, db_un, db_pwd, db_name);
			$q_login = $db->exec_sql("select * from login where id_login='".$id_login."'");
			if($q_login)
			{
				if(mysql_num_rows($q_login)>0)
				{
					$row_login = mysql_fetch_array($q_login);
					$id_pegawai = $row_login['id_pegawai'];
					$superadmin = $row_login['superadmin'];
					if($superadmin=='1')
					{
						$result['nama'] = $row_login['un'];
						$result['jabatan'] = 'SUPERADMIN';
						$result['cabang'] = '-';
					}
				}
			}
			if($id_pegawai!='' && $superadmin!='1')
			{
				$q_info = $db->exec_sql("select * from pegawai p, cabang_pegawai cp, jabatan_cabang_pegawai jcp, jabatan j, cabang c where p.id_pegawai=cp.id_pegawai and cp.id_cabang_pegawai=jcp.id_cabang_pegawai and c.id_cabang=cp.id_cabang and j.id_jabatan=jcp.id_jabatan and jcp.status='1' and cp.status='1' and p.id_pegawai='".$id_pegawai."'");
				if($q_info)
				{
					if(mysql_num_rows($q_info)>0)
					{
						$row_info = mysql_fetch_array($q_info);
						$result['nama'] = $row_info['nama'];
						$result['jabatan'] = $row_info['jabatan'];
						$result['cabang'] = $row_info['cabang'];
					}
				}
			}
			$q_log = $db->exec_sql("select *, date_format(tgl, '%d-%m-%Y %H:%i:%s') as tgl2 from log where id_login='".$id_login."' and ket1 like 'Login%' order by id DESC limit 1, 1");
			if($q_log)
			{
				if(mysql_num_rows($q_log)>0)
				{
					$row_log = mysql_fetch_array($q_log);
					$result['ip'] = $row_log['IP'];
					$result['tgl'] = $row_log['tgl2'];
				}
			}
		}

		return $result;
	}

	function inlineRTF($txt)
	{
		$result = '';
		if(trim($txt)!='')
		{
			$result = str_ireplace('<p>', '', $txt);
			$result = str_ireplace('</p>', ' ', $result);
			$result = str_ireplace('<br>', ' ', $result);
			$result = str_ireplace('<br />', ' ', $result);

			$result = strip_tags($txt);
		}

		return $result;
	}


	function getDataPPD($param){
		session_start();

		$db	= new mysqlDB(db_host, db_un, db_pwd, db_name);

		$sql = $db->exec_sql("select p.*, u.nama FROM uro_ppd p, mr_user u WHERE p.id_user =  u.id_user and p.id_ppd = '".$_SESSION['ssn_id_ppd']."' ");

		$dt = mysql_fetch_array($sql);

		return $dt[$param];

	}

	function getExtension($str)
	{
		 $i = strrpos($str,".");
		 if (!$i) { return ""; }
		 
		 $l = strlen($str) - $i;
		 $ext = substr($str,$i+1,$l);
		 return $ext;
	}

	function arrJenisKelamin(){
		return array("l"=>"Laki-Laki","p"=>"Perempuan");
	}
	function arrStatusAktif(){
		return array("1"=>"Aktif","0"=>"Tidak Aktif");
	}
	function arrKelas(){
		return array("1"=>"1","2"=>"2","3"=>"3","Paviliun"=>"Paviliun");
	}
	function arrStatusDiagnosa(){
		return array("1"=>"Urologi","2"=>"External");
	}
	function arrTipeMorbid(){
		return array("1"=>"ATTITUDE","2"=>"KOGNITIF","3"=>"PSIKOMOTOR","4"=>"Lain-Lain");
	}
	function arrLevelMorbid(){
		return array("1"=>"Ringan","2"=>"Sedang","3"=>"Berat");
	}
	function arrNilaiMorbid(){
		return array("1"=>"1","2"=>"2","3"=>"3","4"=>"4","5"=>"5","6"=>"6","7"=>"7","8"=>"8","9"=>"9","10"=>"10");
	}
	function arrTipeKegiatanIlmiah(){
		return array("pb"=>"Pembacaan Bimbingan Operasi","pj"=>"Pembacaan Jurnal","si"=>"Seminar Ilmiah","kir"=>"Karya Ilmiah Retrospektif","pp"=>"Proposal Prospektif","kita"=>"Karya Ilmiah Tugas Akhir","p3"=>"Penilaian 360derajat");
	}
	function arrLingkupKegiatan(){
		return array("I"=>"Internasional","L"=>"Lokal","N"=>"Nasional");
	}
	function arrTipeSeminar(){
		return array("PD"=>"Podium","PI"=>"Presentasi Ilmiah","P"=>"Poster");
	}
	function arrEo(){
		return array("e"=>"Endo","o"=>"Open");
	}
	function arrTindakan(){
		return array("A"=>"Asistensi","M"=>"Mandiri","D"=>"Dengan Pendamping");
	}
	function arrKeadaanPlg(){
		return array("S"=>"Sembuh","P"=>"Pulang Paksa","M"=>"Membaik","N"=>"Meninggal","T"=>"Tetap");
	}
	function arrTipeTerapi(){
		return array("O"=>"Operatif","K"=>"Konservatif");
	}
	function arrLulus(){
		return array("L"=>"Lulus","TL"=>"Tidak Lulus");
	}
	
?>
