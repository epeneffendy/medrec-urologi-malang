<?php

class ctrlUI {
	// membuat textarea
	public static function createTextArea($nameid,$value='',$class='',$rows='',$cols='',$edit=true,$add='') {
		if(!empty($edit)) {
			$ta = '<textarea wrap="soft" name="'.$nameid.'" id="'.$nameid.'"';
			if($class != '') $ta .= ' class="'.$class.'"';
			if($rows != '') $ta .= ' rows="'.$rows.'"';
			if($cols != '') $ta .= ' cols="'.$cols.'"';
			if($add != '') $ta .= ' '.$add;
			$ta .= '>';
			if($value != '') $ta .= $value;
			$ta .= '</textarea>';
		}
		else if($value == '')
			$ta = '&nbsp;';
		else
			$ta = nl2br($value);
		
		return $ta;
	}
	
	// membuat textarea + span
	public static function createTextAreaSpan($nameid,$value='',$class='',$rows='',$cols='',$edit=true,$add='') {
		$var = '<span name="sval[]">'.$value.'</span>';
		$var .= '<span name="slabel[]" style="display:none">'.ctrlui::createTextArea($nameid,$value,$class,$rows,$cols,$edit,$add).'</span>';
		
		return $var;
	}
	
	// membuat textbox
	public static function createTextBox($nameid,$value,$class='',$maxlength='',$size='',$edit=true,$add='',$txt='') {
		if(!empty($edit)) {
			$tb = '<input type="text" name="'.$nameid.'" id="'.$nameid.'"';
			if($value != '') $tb .= ' value="'.$value.'"';
			if($class != '') $tb .= ' class="'.$class.'"';
			if($maxlength != '') $tb .= ' maxlength="'.$maxlength.'"';
			if($size != '') $tb .= ' size="'.$size.'"';
			if($add != '') $tb .= ' '.$add;
			$tb .= '> '.$txt;
		}
		else if($value == '')
			$tb = '&nbsp;';
		else
			$tb = $value;
		
		return $tb;
	}
	
	// membuat textbox + span
	public static function createTextBoxSpan($nameid,$value='',$class='',$maxlength='',$size='',$edit=true,$add='') {
		$var = '<span name="sval[]">'.$value.'</span>';
		$var .= '<span name="slabel[]" style="display:none">'.ctrlui::createTextBox($nameid,$value,$class,$maxlength,$size,$edit,$add).'</span>';
		
		return $var;
	}
	
	//untuk PPDS dan Supervisor
	
	// membuat textbox
	public static function createTextBox1($nameid,$value='',$class='',$maxlength='',$size='',$edit=true,$add='',$txt='') {
		if(!empty($edit)) {
			$tb = '<input type="text" name="'.$nameid.'" id="'.$nameid.'"';
			if($value != '') $tb .= ' value="'.$value.'"';
			if($class != '') $tb .= ' class="'.$class.'"';
			if($maxlength != '') $tb .= ' maxlength="'.$maxlength.'"';
			if($size != '') $tb .= ' size="'.$size.'"';
			if($add != '') $tb .= ' '.$add;
			$tb .= '> '.$txt;
		}
		else if($value == '')
			$tb = '&nbsp;';
		else
			$tb = $value;
		
		return $tb;
	}
	
	// membuat textbox + span
	public static function createTextBoxSpan1($nameid,$value='',$class='',$maxlength='',$size='',$edit=true,$add='') {
		$var = '<span name="sval[]">'.$value.'</span>';
		$var .= '<span name="slabel[]" style="display:none">'.ctrlui::createTextBox1($nameid,$value,$class,$maxlength,$size,$edit,$add).'</span>';
		
		return $var;
	}
	
	
	// membuat combo box
	public static function createSelect($nameid,$arrval='',$value='',$class='',$edit=true,$add='',$emptyrow=false,$emptylabel='') {
		if(!empty($edit)) {
			$slc = '<select name="'.$nameid.'" id="'.$nameid.'"';
			if($class != '') $slc .= ' class="'.$class.'"';
			if($add != '') $slc .= ' '.$add;
			$slc .= ">\n";
			if($emptyrow)
				$slc .= '<option value="">'.$emptylabel.'</option>'."\n";
			if(is_array($arrval)) {
				foreach($arrval as $key => $val) {
					$slc .= '<option value="'.$key.'"'.(!strcasecmp($value,$key) ? ' selected' : '').'>';
					$slc .= $val.'</option>'."\n";
				}
			}
			$slc .= '</select>';
		}
		else {
			if(is_array($arrval)) {
				foreach($arrval as $key => $val) {
					if(!strcasecmp($value,$key)) {
						$slc = $val;
						break;
					}
				}
				$slc = str_replace('&nbsp;','',$slc); // nbsp untuk tree dimusnahkan
			}
		}
		
		return $slc;
	}
	public static function createSelectRm($nameid,$arrval='',$value='',$class='',$edit=true,$add='',$emptyrow=false,$emptylabel='') {
		if(!empty($edit)) {
			$slc = '<select name="'.$nameid.'" id="'.$nameid.'"';
			if($class != '') $slc .= ' class="'.$class.'"';
			if($add != '') $slc .= ' '.$add;
			$slc .= ">\n";
			if($emptyrow)
				$slc .= '<option value="">'.$emptylabel.'</option>'."\n";
			if(is_array($arrval)) {
				foreach($arrval as $key => $val) {
					list($val,$sub) = explode("_",$val);
					$slc .= '<option value="'.$key.'"'.(!strcasecmp($value,$key) ? ' selected' : '').'>';
					$slc .= $val.'</option>'."\n";
				}
			}
			$slc .= '</select>';
			/* Untuk SUb Jawaban
			foreach($arrval as $key => $val) {
				list($val,$sub) = explode("_",$val);
				if($sub == 'TB'){
					$subname = substr($nameid, 5);
					$slc .= ctrlUi::createTextBox('valtext'.$subname,'','form-input',20,20,true,'');
				}
			}
			*/
		}
		else {
			if(is_array($arrval)) {
				foreach($arrval as $key => $val) {
					if(!strcasecmp($value,$key)) {
						$slc = $val;
						break;
					}
				}
				$slc = str_replace('&nbsp;','',$slc); // nbsp untuk tree dimusnahkan
			}
		}
		
		return $slc;
	}
	// membuat combo box + span
	public static function createSelectSpan($nameid,$arrval='',$value='',$class='',$edit=true,$add='',$emptyrow=false) {
		if($value == '')
			$label = '';
		else
			$label = str_replace('&nbsp;','',$arrval[$value]); // nbsp untuk tree dimusnahkan
		
		$var = '<span name="sval[]">'.$label.'</span>';
		$var .= '<span name="slabel[]" style="display:none">'.ctrlui::createSelect($nameid,$arrval,$value,$class,$edit,$add,$emptyrow).'</span>';
		
		return $var;
	}
	
	// membuat radio button
	public static function createRadio($nameid,$arrval='',$value='',$edit=true,$br=false,$add='') {
		$radio = '';

		if(!empty($edit)) {
			if(is_array($arrval)) {
				foreach($arrval as $key => $val) {
					$radio .= '<label class="radio">';
					$radio .= '<input type="radio" name="'.$nameid.'" id="'.$nameid.'_'.$key.'" value="'.$key.'"'.(!strcasecmp($value,$key) ? ' checked' : '').' '.$add.'>';
					$radio .= $val.'</label>';
					//$radio .= ($br ? '<br>' : ' ');
				}
			}
		}
		else {
			if(is_array($arrval)) {
				foreach($arrval as $key => $val) {
					if(!strcasecmp($value,$key)) {
						$radio = $val;
						break;
					}
				}
			}
		}
		
		return $radio;
	}


	// membuat radio button Rekam Medis
	public static function createRadioRm($nameid,$arrval='',$value='',$edit=true,$br=false,$add='') {
		$radio = '';

		
		$br = true;
		list($value,$sub_val,$add_text) = explode("__",$value);

		if(!empty($edit)) {
			if(is_array($arrval)) {
				foreach($arrval as $key => $val) {
					list($val,$sub,$text) = explode("__",$val);

					
					
					$radio .= '<input type="radio" name="'.$nameid.'[]" id="'.$nameid.'_'.$key.'" value="'.$key.'"'.(($key== $value) ? ' checked' : '').' '.$add.'> ';
					$radio .= '<label class="radio" for="'.$nameid.'_'.$key.'" style="display:inline;padding:5px;">';
					$radio .= $val;
					$radio .= '</label>';
					if($sub == 'TB'){
						$subname = substr($nameid, 6);
						$radio .= ctrlUi::createTextBox('txt_answer'.$subname.$key,$sub_val,'form-input',20,20,true,'');
					}
					if($radio != ''){
						$radio .= $text;
					}
					//$radio .="</div>";
					$radio .= ($br ? '<br>' : ' ');
				}
			}
		}
		else {
			if(is_array($arrval)) {
				foreach($arrval as $key => $val) {
					if(in_array($key,$value)) {
						$radio = $val;
						break;
					}
				}
			}
		}
		

		return $radio;
	}


	// membuat radio button
	public static function createRadioOLD($nameid,$arrval='',$value='',$edit=true,$br=false,$add='') {
		$radio = '';
		
		if(!empty($edit)) {
			if(is_array($arrval)) {
				foreach($arrval as $key => $val) {
					$radio .= '<input type="radio" name="'.$nameid.'" id="'.$nameid.'_'.$key.'" value="'.$key.'"'.(!strcasecmp($value,$key) ? ' checked' : '').' '.$add.'>';
					$radio .= '<label for="'.$name.'_'.$key.'" '.$add.'>'.$val.'</label>';
					$radio .= ($br ? '<br>' : ' ');
				}
			}
		}
		else {
			if(is_array($arrval)) {
				foreach($arrval as $key => $val) {
					if(!strcasecmp($value,$key)) {
						$radio = $val;
						break;
					}
				}
			}
		}
		
		return $radio;
	}
//Membuat Date Picker

	public static function createDatePicker($nameid,$value='',$class='',$maxlength='',$size='',$edit=true,$add=''){
		$datepicker = '';
		

		$datepicker .= '<script language="javascript">
			$(function() {
				$( "#'.$nameid.'" ).datepicker({
					changeMonth: true,
					changeYear: true,
					yearRange: "-100:+10"
				});
				$( "#'.$nameid.'" ).datepicker( "option", "dateFormat", "dd-mm-yy" );
				$( "#'.$nameid.'" ).val( "'.$value.'" );
			});
		</script>';
		$datepicker .= ctrlui::createTextBox($nameid,$value,$class,$maxlength,$size,$edit,$add);
		return $datepicker;

	}
		// membuat radio button inside DIV
	public static function createRadioDiv($nameid,$arrval='',$value='',$width='',$edit=true,$br=false,$add='') {
		$radio = '';
		$radio = "<div class='form-input' id='".$nameid."-div'";
			if($width != '') $radio .= "style='width:".$width."px;'";
		$radio .= ">";
		if(!empty($edit)) {
			if(is_array($arrval)) {
				foreach($arrval as $key => $val) {
					$radio .= '<input type="radio" name="'.$nameid.'" id="'.$nameid.'_'.$key.'" value="'.$key.'"'.(!strcasecmp($value,$key) ? ' checked' : '').' '.$add.'>';
					$radio .= '<label for="'.$name.'_'.$key.'" '.$add.'>'.$val.'</label>';
					$radio .= ($br ? '<br>' : ' ');
				}
			}
		}
		else {
			if(is_array($arrval)) {
				foreach($arrval as $key => $val) {
					if(!strcasecmp($value,$key)) {
						$radio = $val;
						break;
					}
				}
			}
		}
		$radio .="</div>";
		return $radio;
	}
	
	// membuat radio button + span
	public static function createRadioSpan($nameid,$arrval='',$value='',$edit=true,$br=false,$add='') {
		$var = '<span name="sval[]">'.$arrval[$value].'</span>';
		$var .= '<span name="slabel[]" style="display:none">'.ctrlui::createRadio($nameid,$arrval,$value,$edit,$br,$add).'</span>';
		
		return $var;
	}
	
	// membuat check box
	public static function createCheckBox($nameid,$arrval='',$value='',$edit=true,$br=false,$add='') {
		$check = '';
		
		if(!empty($edit)) {
			if(is_array($arrval)) {
				foreach($arrval as $key => $val) {

					$check .= '<input type="checkbox" name="'.$nameid.'" id="'.$nameid.'_'.$key.'" value="'.$key.'"'.(!strcasecmp($value,$key) ? ' checked' : '').' '.$add.'> ';
					$check .= '<label for="'.$nameid.'_'.$key.'" '.$add.'>'.$val.'</label>';
					$check .= ($br ? '<br>' : ' ');
				}
			}
		}
		else {
			if(is_array($arrval)) {
				foreach($arrval as $key => $val) {
					if(!strcasecmp($value,$key)) {
						$check = $val;
						break;
					}
				}
			}
		}
		
		return $check;
	}

	public static function createCheckBoxDiv($nameid,$arrval='',$value='',$edit=true,$br=false,$add='') {

		$check = '';
		$value = array();
		$br = true;
		
		if(!empty($edit)) {
			if(is_array($arrval)) {
				foreach($arrval as $key => $val) {
					$check .= '<input type="checkbox" name="'.$nameid.'[]" id="'.$nameid.'_'.$key.'" value="'.$key.'"'.(in_array($key,$value) ? ' checked' : '').' '.$add.'> ';
					$check .= '<label class="checkbox" for="'.$nameid.'_'.$key.'" style="display:inline;padding:5px;">';
					$check .= $val;
					$check .= '</label>';
					$check .= ($br ? '<br>' : ' ');
				}
			}
		}
		else {
			if(is_array($arrval)) {
				foreach($arrval as $key => $val) {
					if(!strcasecmp($value,$key)) {
						$check = $val;
						break;
					}
				}
			}
		}
		

		return $check;
	}
	public static function createCheckBoxDivRm($nameid,$arrval='',$value='',$edit=true,$br=false,$add='') {
		$check = '';
		$br = true;
		if(!is_array($value)){
			$value = array();
		}else{
			
			foreach ($value as $x => $y) {
				list($vv,$txt) = explode("__",$y);

				list($vval[$vv],$sub_val[$vv]) = explode("__",$y);
				
			}
		}

		
		

		if(!empty($edit)) {
			if(is_array($arrval)) {
				foreach($arrval as $key => $val) {
					list($val,$sub,$text) = explode("__",$val);

					
					
					$check .= '<input type="checkbox" name="'.$nameid.'[]" id="'.$nameid.'_'.$key.'" value="'.$key.'"'.(in_array($key,$value) ? ' checked' : '').' '.$add.'> ';
					$check .= '<label class="checkbox" for="'.$nameid.'_'.$key.'" style="display:inline;padding:5px;">';
					$check .= $val;
					$check .= '</label>';
					if($sub == 'TB'){
						$subname = substr($nameid, 6);
						$check .= ctrlUi::createTextBox('txt_answer'.$subname.$key,$sub_val[$key],'form-input',20,20,true,'');
					}
					if($sub != ''){
						$check .= $text;
					}
					//$check .="</div>";
					$check .= ($br ? '<br>' : ' ');
				}
			}
		}
		else {
			if(is_array($arrval)) {
				foreach($arrval as $key => $val) {
					if(in_array($key,$value)) {
						$check = $val;
						break;
					}
				}
			}
		}
		

		return $check;
	}
	public static function createCheckBoxTable($nameid,$arrval='',$value='',$edit=true,$br=false,$add='') {
		$check = '';
		
		if(!empty($edit)) {
			if(is_array($arrval)) {
				$rowcount = count($arrval);
				$check .= "<div id='div1' style='border:2px solid;float:left;width:300px;height100%;'>";
				$i = 0;
				foreach($arrval as $key => $val) {

				
						$check .= '<input type="checkbox" name="'.$nameid.'" id="'.$nameid.'_'.$key.'" value="'.$key.'"'.(!strcasecmp($value,$key) ? ' checked' : '').' '.$add.'> ';
						$check .= '<label for="'.$nameid.'_'.$key.'" '.$add.'>'.$val.'</label>';
						$check .= ($br ? '<br>' : ' ');

						$i++;

						  if ($i == floor($rowcount / 2)) {
						      //we have reached the mid-point, let's close the first DIV
						      $check .= "</div><div id='div2' style='border:2px solid;float:right;width:300px;height:100%;'>";
						  }
					
				}
				$check .= '</div>';
			}
		}
		else {
			if(is_array($arrval)) {
				foreach($arrval as $key => $val) {
					if(!strcasecmp($value,$key)) {
						$check = $val;
						break;
					}
				}
			}
		}
		

		return $check;
	}
	
	
	// membuat check box
	public static function createCheckBoxRm($nameid,$arrval='',$arrcheck='',$edit=true,$br=false,$add='') {
		$check = '';
		
		if($arrcheck == ''){
			$arrcheck = array();
		}
		
		if(!empty($edit)) {
			if(is_array($arrval)) {
				foreach($arrval as $key => $val) {

					$check .= '<input type="checkbox" name="'.$nameid.'" id="'.$name.'_'.$key.'" value="'.$key.'"'.(in_array($key,$arrcheck) != '' ? 'checked' : '').' '.$add.'> ';
					$check .= '<label for="'.$name.'_'.$key.'" '.$add.'>'.$val.'</label>';
					$check .= ($br ? '<br>' : ' ');
				}
			}
		}
		else {
			if(is_array($arrval)) {
				foreach($arrval as $key => $val) {
					if(!strcasecmp($value,$key)) {
						$check = $val;
						break;
					}
				}
			}
		}
		
		return $check;
	}

	// membuat check box + span
	public static function createCheckBoxSpan($nameid,$arrval='',$value='',$edit=true,$br=false,$add='') {
		$var = '<span name="sval[]">'.$arrval[$value].'</span>';
		$var .= '<span name="slabel[]" style="display:none">'.ctrlui::createCheckBox($nameid,$arrval,$value,$edit,$br,$add).'</span>';
		
		return $var;
	}
	
	// membuat check box multi value true false
	public static function createCheckBoxMulti($arrval='',$arrcheck='',$edit=true,$br=false,$add='') {
		$check = '';
		
		if(!empty($edit)) {
			if(is_array($arrval)) {
				foreach($arrval as $key => $val) {
					$check .= '<input type="checkbox" name="'.$key.'" id="'.$key.'" value="1"'.(empty($arrcheck[$key]) ? '' : ' checked').' '.$add.'> ';
					$check .= '<label for="'.$key.'" '.$add.'>'.$val.'</label>';
					$check .= ($br ? '<br>' : ' ');
				}
			}
		}
		else {
			if(is_array($arrval)) {
				$check = array();
				foreach($arrval as $key => $val) {
					if(!empty($arrcheck[$key]))
						$check[] = $val;
				}
				$check = implode(', ',$check);
			}
		}
		
		return $check;
	}
	
	
	// membuat foto
	public static function createFoto($src,$dest,$xw=0,$xh=0) {
		if(($rsize = getimagesize($src)) === false)
			return -1; // bukan image
		$rw = $rsize[0]; $rh = $rsize[1];
		
		if($rw > $rh or ($rw == $rh and $xw < $xh)) { // lebih kecil max width atau sama
			$nw = $xw;
			$nh = round(($nw*$rh)/$rw);
		}
		else if($rw < $rh or ($rw == $rh and $xw > $xh)) { // lebih kecil max height atau sama
			$nh = $xh;
			$nw = round(($nh*$rw)/$rh);
		}
		else { // semua parameter max ukuran 0, disamakan
			$nw = $xw;
			$nh = $xh;
		}
		
		switch($rsize[2]) {
			case IMAGETYPE_GIF: $rimg= imagecreatefromgif($src); break;
			case IMAGETYPE_JPEG: $rimg= imagecreatefromjpeg($src); break;
			case IMAGETYPE_PNG: $rimg= imagecreatefrompng($src); break;
			default: return -2; // format image tidak dikenali
		}
		$nimg= imagecreatetruecolor($nw,$nh);
		
		imagecopyresized($nimg, $rimg, 0, 0, 0, 0, $nw, $nh, $rw, $rh);
		$return= imagejpeg($nimg,$dest);
		imagedestroy($rimg);
		imagedestroy($nimg);
		
		if($return === true)
			return 1;
		else
			return -3; // tidak bisa menulis image tujuan
	}
	
	// untuk paging
	public static function setPage($post,$in,&$sql,&$head,&$out) {
		if(empty($post['page']) and empty($post['sort']) and empty($post['filter'])) {
			$page = $_SESSION[Config::sessName][$in['pid'].'.page'];
			$sort = $_SESSION[Config::sessName][$in['pid'].'.sort'];
			$filter = $_SESSION[Config::sessName][$in['pid'].'.filter'];
		}
		else {
			$page = floor($post['page']);
			$sort = Strings::removeSpecial($post['sort']);
			$filter = Strings::removeSpecial($post['filter']);
			
			$_SESSION[Config::sessName][$in['pid'].'.page'] = $page;
			$_SESSION[Config::sessName][$in['pid'].'.sort'] = $sort;
			$_SESSION[Config::sessName][$in['pid'].'.filter'] = $filter;
		}
		
		if (empty($page))
			$page = 1; // halaman default adalah 1
		
		$out['page'] = $page;
		$out['sort'] = $sort;
		$out['filter'] = $filter;
		
		// pengaturan filter
		if (!empty($filter)) 
		{
			$out['status'] = '(filtered)';
			$filterarray = explode(':',$filter);
			$filterlabel = '';
			for ($i=0;$i<count($filterarray);$i = $i + 3) 
			{
				$filterstr = '';
				$filtercol = $filterarray[$i];
				$filterdata = Strings::removeSpecial($filterarray[$i+1]);
				if($filterdata == '')
					$filterdata = '*';
				$filtertype = $filterarray[$i+2];
				if($filtertype == '')
					$filtertype = 'C';
				
				// membuat label filter
				if($out['label'] != '') $out['label'] .= '<br>';
				$out['label'] .= $head[$filtercol]['label'].': '.$filterdata;
					
				// pemeriksaan operator perbandingan
				$arrop = array('<>','<=','>=','<','>','=');
				for ($n=0;$n<count($arrop);$n++) {
					$oppos = strpos($filterdata,$arrop[$n]);
					if ($oppos !== false) { // operator perbandingan ditemukan
						$filterop = $arrop[$n];
						$filterdata = str_replace($filterop,'',$filterdata); // hilangkan operator dari string filter
						break;
					}
				}
				if (!$filterop)
					$filterop = '='; // default operator
			
				switch ($filtertype) {
					case 'C' : 	// char atau varchar
								$filterstr .= 'lower('.$filtercol.") like '".strtr(strtolower(trim($filterdata)),'*','%')."'";
								break;
					case 'I' : 	// integer
					case 'N' : 	// numeric atau float
								$filterstr .= $filtercol.' '.$filterop.' '.$filterdata;
								break;
					default	 :	// yang lain
								$filterstr .= $filtercol.' '.$filterop." '".$filterdata."'";
								break;
				}
				$sql .= ' and ('.$filterstr.')';
			}
		}
		
		// pengaturan sort ex
		if (!empty($sort))
			$sql .= " order by $sort";
		else
			$sql .= ' order by '.$in['defsort'];
		
		// menggambarkan indikasi sort
		if(empty($sort)) {
			// bila lebih dari 1 kolom, ambil pertama
			list($in['defsort']) = explode(',',$in['defsort']);
			
			list($coldef,$dirdef) = explode(' ',$in['defsort']);
			if($head[$coldef])
				$head[$coldef]['sort'] = ' '.($dirdef == 'desc' ? $in['down'] : $in['up']);
		}
		else {
			list($col,$dir) = explode(' ',$sort);
			if($head[$col])
				$head[$col]['sort'] = ' '.($dir == 'desc' ? $in['down'] : $in['up']);
		}
	}
	
	// sama, untuk paging
	public static function setPageHeader(&$header) {
		foreach($header as $k_kode => $v_info) {
			$header[$k_kode]['label'] = $v_info[0];
			$header[$k_kode]['tipe'] = $v_info[1];
			
			if(!empty($v_info[2]))
				$header[$k_kode]['lebar'] = $v_info[2];
			if($v_info[3] == 1)
				$header[$k_kode]['noex'] = 1;
			if(!empty($v_info[4]))
				$header[$k_kode]['colspan'] = $v_info[4];
		}
		
		return $header;
	}
	
	// membuat combo filter di paging
	public static function setPageCombo($arrdata,$width,$ncol=2) {
		if(empty($arrdata))
			return false;
		
		$nrow = ceil(count($arrdata)/$ncol);
		$idx = 0;
		
		$content = '<table width="'.$width.'">'."\n";
		while(current($arrdata) !== false) {
			$content .= '<tr>'."\n";
			for($c=0;$c<$ncol;$c++) {
				$data = current($arrdata);
				$label = $data[0];
				if($label !== false) {
					$combo = $data[1];
					$labelw = $data[2];
					$combow = $data[3];
					$combos = $data[4];
					
					if(!empty($combos)) {
						$combocs = ($combos*3)-2;
						$c += $combos-1;
					}
					else
						unset($combocs);
					
					if(!empty($label)) {
						$content .= '<td nowrap'.(empty($labelw) ? '' : ' width="'.$labelw.'"').'><strong>'.$label.'</strong></td>'."\n";
						$content .= '<td width="20" align="center"><strong>:</strong></td>'."\n";
					}
					else
						$combocs = 3;
					
					$content .= '<td'.(empty($combow) ? '' : ' width="'.$combow.'"').(empty($combocs) ? '' : ' colspan="'.$combocs.'"').'>'.$combo.'</td>'."\n";
					
					next($arrdata);
				}
				else
					$content .= '<td colspan="3">&nbsp;</td>'."\n";
			}
			$content .= '</tr>'."\n";
		}
		$content .= '</table>';
		
		return $content;
	}
	
	// membuat mandatory dan focus untuk javascript in place
	public static function jsMandFocus($a_col) {
		$a_result = array();
		
		foreach($a_col as $t_col) {
			if($t_col[5] == 1) { // mandatory
				$a_result['imd'][] = 'i_'.$t_col[1];
				$a_result['umd'][] = 'u_'.$t_col[1];
			}
			if($t_col[6] == 1) { // focus
				$a_result['ifocus'] = 'i_'.$t_col[1];
				$a_result['ufocus'] = 'u_'.$t_col[1];
			}
		}
		
		$a_result['imd'] = implode(',',$a_result['imd']);
		$a_result['umd'] = implode(',',$a_result['umd']);
		
		return $a_result;
	}
	
	// format pesan error
	public static function errorMsg($msg,$error=true,$size='') {
		if(empty($size))
			$size = 2;
		
		if($error)
			return '<font color="red" size="'.$size.'">'.$msg.'</font>';
		else
			return '<font color="green" size="'.$size.'">'.$msg.'</font>';
	}
	
	// reload menu
	public static function getMenu($conng) {
		unset($_SESSION[Config::sessName]['MENU']);
	
		$query = "select * from ft_menu('".Config::modulName."','".$_SESSION[Config::sessName]['ROLE']."')";
		$a_menu = $conng->GetArray($query);
		
		$a_menufix = array();
		$n = count($a_menu);
		
		for($i=0;$i<$n;$i++) {
			$inserted = true;
			
			if($a_menu[$i]['namafile'] == '') {
				$inserted = false;
				for($j=($i+1);$j<$n;$j++) {
					if($a_menu[$j]['level'] > $a_menu[$i]['level'] and $a_menu[$j]['namafile'] != '') {
						$inserted = true;
						break;
					}
					else if($a_menu[$j]['level'] <= $a_menu[$i]['level'])
						break;
				}
			}
			
			if($inserted)
				$a_menufix[] = $a_menu[$i];
		}
			
		$_SESSION[Config::sessName]['MENU'] = $a_menufix;
	}
	
	public static function arrayTanggal() {
		$start = 1;
		$end = 31;
		
		$a_tanggal = array();
		for($i=$start;$i<=$end;$i++)
			$a_tanggal[$i] = $i;
		
		return $a_tanggal;
	}
	
	public static function arrayTahun() {
		$start = date('Y')+1;
		$end = $start-10;
		
		$a_tahun = array();
		for($i=$start;$i>=$end;$i--)
			$a_tahun[$i] = $i;
		
		return $a_tahun;
	}
	
	public static function comboFormat() {
		$a_format = array('html' => 'Plain HTML', 'doc' => 'Microsoft Word Document', 'xls' => 'Microsoft Excel Spreadsheet');
		
		return ctrlui::createSelect('format',$a_format,'','ControlStyle');
	}
	
	
	// membuat hidden field
	public static function createHiddenField($nameid,$value){
		$valuevar = '<input type="hidden" name="'.$nameid.'" id="'.$nameid.'" value="'.$value.'">';
		$var = '<span name="sval[]"></span>';
		$var .= '<span name="slabel[]" style="display:none">'.$valuevar.'</span>';
		
		return $var;
	}
	
	public static function createHiddenFieldValueNull($nameid,$value){
		$valuevar = '<input type="hidden" name="'.$nameid.'" id="'.$nameid.'" value='.$value.'>';
		$var = '<span name="sval[]"></span>';
		$var .= '<span name="slabel[]" style="display:none">'.$valuevar.'</span>';
		
		return $var;
	}
// untuk template data
	public static function elemInput($fld_id,$kodeanschoice,$kodeat,$orientation,$add) {
		global $conn;
		$conn->debug=false;
		
		$d = $conn->GetRow("select * from emr_answertype at where at.kodeat = '$kodeat'");
		
		if($kodeanschoice == '4' or $kodeanschoice == '5' or $kodeanschoice == '6' ){
			$rs_data = $conn->Execute("select * from emr_answertype at 
join emr_answeritem ai on at.kodeat = ai.kodeat where at.kodeat = '$kodeat' order by kodeai");
			$a_data = array();
			while($dt = $rs_data->FetchRow()){
				$a_data[$dt['kodeai']] = $dt['valstring'];
			}
		}
		if($orientation == 'H')
			$or = false;
		else
			$or = true;
			
		switch($kodeanschoice) {
			case '2': // text Box
				return ctrlui::createTextBox($fld_id,$value,'ControlStyle',$d['textboxwidth'],$d['textboxwidth'],true,$add);
			case '3': // textArea
				return ctrlui::createTextArea($fld_id,$value,'ControlStyle','','',true,$add);
			case '5': // Select (combo box)
				return ctrlui::createSelect($fld_id,$a_data,$value,'ControlStyle',true,'style="width:'.$d['selectwidth'].'px" size="'.$d['selectsize'].'"');
			case '6': // Checkbox
				return ctrlui::createCheckBoxEmr($fld_id,$a_data,$value,true,$or,$add);
			case '4': // Radio button
				return ctrlui::createRadio($fld_id,$a_data,$value,true,$or,$add);
		}
	}
	// untuk template data
	public static function elemInput2($col,$input,$tipe='',$val='',$edit=true) {
		$name = cStr::cEmChg($input['name'],$col);
		
		if($tipe == 'A') // array

			$name = $name.'[]';
		else if($tipe == 'I') // input
			$name = 'i_'.$name;
		
		if($tipe == 'I')
			$ctr = '*';
		else
			global $ctr;
		
		switch($input['tipe']) {
			case 'A': // textArea
				return ctrlui::createTextArea($name,$val[$col],'ControlStyle','','',$edit,$input['add']);
			case 'D': // Date
				echo ctrlui::createTextBox($name,$val[$col],'ControlStyle',10,10,$edit);
				if($edit) {
?>
			<img src="images/cal.png" id="<?= $name ?>_trg" style="cursor:pointer;" title="Pilih <?= $input['label'] ?>">
			<script type="text/javascript">
			Calendar.setup({
				inputField     :    "<?= $name ?>",
				ifFormat       :    "%d-%m-%Y",
				button         :    "<?= $name ?>_trg",
				align          :    "Br",
				singleClick    :    true
			});
			</script>
			&nbsp; <em>Format: dd-mm-yyyy</em>
<?
				}
				break;
			case 'G': // Grouped
				$i = 0;
				$n = count($input['elem']);
				$items = '';
				
				foreach($input[elem] as $icol => $elem) {
					if($tipe == 'I')
						$iedit = $edit;
					else if($elem['isedit'] === false)
						$iedit = false;
					else
						$iedit = true;
					
					$items .= '<span id="span_elem">'.ctrlui::elemInput($icol,$elem,$tipe,$val,$iedit).'</span>';
					$i++;
					
					if($i < $n)
						$items .= '<div style="height:5px"></div>';
				}
				
				return $items;
			case 'H': // Hidden
				if($edit)
					return '<input type="hidden" name="'.$name.'" name="'.$id.'" value="'.$val[$col].'" '.$input['add'].'>';
			case 'I': // Counter
				return $ctr;
			case 'N': // Numeric
				return ctrlui::createTextBox($name,CStr::formatNumber($val[$col]),'ControlStyle','','',$edit,$input['add'].' style="text-align:right;'.$input['style'].'" onkeydown="return onlyNumber(event,this,true,true);"');
			case 'S': // Select (combo box)
				return ctrlui::createSelect($name,$input['option'],$val[$col],'ControlStyle',$edit,$input['add']);
			case 'T': // Template
				if(empty($input['input']))
					$input['input'] = $col;
				
				return SIM::customInputSpan($input['input'],$name,$val[$col],$val[$input['labelval']],$edit);
			default: // textbox
				return ctrlui::createTextBox($name,$val[$col],'ControlStyle','','',$edit,$input['add']);
		}
	}
	
	// membuat checkbox
	public static function createCheckBox2($nameid,$arrval='',$value='',$value2='',$edit=true,$br=false,$add='',$brLast=false,$nameidtext,$valuetext='',$lastText=false) {
		
		$check = '';
		$i=0;
		if(!empty($edit)) {
			if(is_array($arrval)) {
				$jml = count($arrval);
				foreach($arrval as $key => $val) {
				
					$i++;
					$a_combo = array();
					for ($n=1;$n<=$jml;$n++) {
						$a_combo[$n] = 'Urutan '.$n;
					}
					if ($br and $brLast) {
						if ($i == $jml) {
							$br = false;
						}
						else {
							$br = true;
						}
					}
					$check .= '<input type="checkbox" name="'.$nameid.'[]" id="'.$nameid.'_'.$key.'" value="'.$key.'"';
					
					if(is_array($value) and !empty($value)) {
						foreach($value as $k => $j) {
							//if(!strcasecmp($j,$key))
							if($j == $key) {
								$check .= ' checked ';//.$value[$k].' '.$value2[$k];
								//$val3[$key] = $value2[$k];
							}
							//$check .=(!strcasecmp($j,$key) ? ' checked' : '');
						}
					}
					
					$check .= ' '.$add.'>';
					
					$check .= '<label style="position:relative;top:3px;" for="'.$nameid.'_'.$key.'">'.$val.'</label>';
					if ($i==$jml && $lastText) {
						$check .= '&nbsp;&nbsp;<input type="text" name="'.$nameidtext.'" id="'.$nameidtext.'" class="ControlStyle" value="'.$valuetext.'" size="50">';
					}
					//$check .= '&nbsp;&nbsp;<input type="text" class="ControlStyle" name="txt_'.$nameid.'['.$key.']" id="txt_'.$nameid.'_'.$key.'" style="margin-bottom:5px;" maxlength="1" size="2" value="'.$value2[$key].'">';
					$check .= '&nbsp;&nbsp;&nbsp;'.ctrlui::createSelect('txt_'.$nameid.'['.$key.']',$a_combo,$value2[$key],'ControlStyle',$edit,'style="margin-bottom:5px;"',true);
					$check .= ($br ? '<br>' : '')."\n";
					
				}
			}
		}
		else {
			if(is_array($arrval)) {
				foreach($arrval as $key => $val) {
					if(!strcasecmp($value,$key)) {
						$check = $val;
						break;
					}
				}
			}
		}
		
		return $check;
	}
	
	public static function createCheckBoxEmr($nameid,$arrval='',$value='',$edit=true,$br=false,$add='') {
		$check = '';
		
		if(!empty($edit)) {
			if(is_array($arrval)) {
				foreach($arrval as $key => $val) {
					$check .= '<input type="checkbox" name="'.$nameid.'[]" id="'.$nameid.'_'.$key.'" value="'.$key.'"'.(!strcasecmp($value,$key) ? ' checked' : '').' '.$add.'> ';
					$check .= '<label for="'.$name.'_'.$key.'" '.$add.'>'.$val.'</label>';
					$check .= ($br ? '<br>' : ' ');
				}
			}
		}
		else {
			if(is_array($arrval)) {
				foreach($arrval as $key => $val) {
					if(!strcasecmp($value,$key)) {
						$check = $val;
						break;
					}
				}
			}
		}
		
		return $check;
	}
	
}


?>