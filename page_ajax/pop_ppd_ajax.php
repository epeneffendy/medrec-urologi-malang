<?php
	session_start();


	
	//ini_set('show_error',true);
	
	include('../includes/configs.php');
	include('../includes/db_class.php');
	include('../includes/functions.php');
	
	date_default_timezone_set('Asia/Jakarta');

	$db = new mysqlDB(db_host, db_un, db_pwd, db_name);

	$p = strip_tags($_POST['p']);

	if($p=='list')
	{
		$curr_page     = escapeStr($_POST['page']);
		if($curr_page<1) $curr_page=1;
		$sort          = escapeStr($_POST['sort_column']);
		$sort_col_name = str_ireplace('__', '.', $sort);
		$sort_arr      = explode(' ', $sort);
		if($sort_arr[1]=='ASC')
		{
			$sort_icon = " <img height='12' src='images/ASC.png'>";
		}
		else if($sort_arr[1]=='DESC')
		{
			$sort_icon = " <img height='12' src='images/DESC.png'>";
		}
		
		$cari          = escapeStr($_POST['cari']);
		
		$sql = "select p.*, u.nama FROM uro_ppd p, mr_user u
		WHERE p.id_user =  u.id_user ";

		if(trim($cari)!='')
		{
			$sql .= " and (p.tahunmasuk like '%".$cari."%' or p.semester like '%".$cari."%' or u.nama like '%".$cari."%') ";
		}

		$n_data = $db->get_rows_count($sql);
		if($n_data > 0)
		{
			$n_pages = floor($n_data / data_show_pop);
			if($n_data % data_show_pop > 0)
			{
				$n_pages = $n_pages+1;
			}
			if($curr_page>$n_pages) $curr_page=$n_pages;
			
			$limit = ' limit '.((($curr_page-1)*data_show_pop)).', '.data_show_pop.' ';

			/* pager */
			$rangePager = const_range_pager;
			$pager_html = '';
			if ($curr_page > 1) $pager_html .= "<td class='pager_box'><a href='javascript:void(null)' onclick='$(&quot;#page&quot;).val(".($curr_page-1)."); show_data()' class='pager_item'>&lt;&lt; Prev</a></td>";
			for($page = 1; $page <= $n_pages; $page++)
			{
				 if ((($page >= $curr_page - $rangePager) && ($page <= $curr_page + $rangePager)) || ($page == 1) || ($page == $n_pages)) 
				 {   
					if (($showPage == 1) && ($page != 2))   $pager_html .= "<td class='pager_box_no_border'>...</td>"; 
					if (($showPage != ($n_pages - 1)) && ($page == $n_pages))  $pager_html .= "<td class='pager_box_no_border'>...</td>";
					if ($page == $curr_page) $pager_html .= "<td class='pager_box'><a href='javascript:void(null)' onclick='$(&quot;#page&quot;).val(".$page."); show_data()' class='pager_item_active'>".$page."</a></td>";
					else $pager_html .= "<td class='pager_box'><a href='javascript:void(null)' onclick='$(&quot;#page&quot;).val(".$page."); show_data()' class='pager_item'>".$page."</a></td>";
					$showPage = $page;          
				 }
			}
			if ($curr_page < $n_pages) $pager_html .= "<td class='pager_box'><a href='javascript:void(null)' onclick='$(&quot;#page&quot;).val(".($curr_page+1)."); show_data()' class='pager_item'>Next &gt;&gt;</a></td>";
			if(trim($pager_html)!='')
			{
				$pager_html = "<table border='0' cellpadding='0' cellspacing='5' align='center'><tr>".$pager_html."</tr></table>";
			}
			/* end pager */
			
			if(trim($sort_col_name)!='')
			{
				$sql_sort = ' order by '.$sort_col_name.' ';
			}
			
			$q = $db->exec_sql($sql.$order.$sql_sort.$limit); 

			if($q)
			{
?>
					<script>
						$(function() {
							$('.can_sort').click(function() { do_sort(this); });
							$('.can_sort').attr('title', 'Click to sort column');
						});
					</script>
					<table class='tbl_data' width='100%' cellspacing='1' cellpadding='3'>
					<thead>
						<tr>
							<th>No.</th>
							<th id='u__nama' class='can_sort center'>Nama <?php echo ($sort_arr[0]=='u__nama'?$sort_icon:'') ?></th>
							<th id='p__semester' class='can_sort'>Semester <?php echo ($sort_arr[0]=='p__semester'?$sort_icon:'') ?> </th>
							<th id='p__tahunmasuk' class='can_sort'>Tahun Masuk <?php echo ($sort_arr[0]=='p__tahunmasuk'?$sort_icon:'') ?></th>
							<th>Aksi</th>
						</tr>
					</thead>
					<tbody>
<?php 
				$i = ((($curr_page-1)*data_show)+1);
				while($row = mysql_fetch_array($q))
				{
?>

					
						<tr onclick='$(".selected_row").removeClass("selected_row"); $(this).addClass("selected_row"); '>
							<td><?php echo $i; ?></td>
							<td class='no_wrap'><?php echo $row['nama'] ?></td>
							<td class='no_wrap'><?php echo $row['semester'] ?></td>
							<td class='no_wrap'><?php echo $row['tahunmasuk'] ?></td>
							<td class='no_wrap center' width='80px'>
								<img src="styles/icons/16/accept.png" style="cursor:pointer" onCLick="goPilih('<?php echo $row['id_ppd'] ?>','<?php echo $row['semester'] ?>','<?php echo $row['nama'] ?>')">
							</td>
						</tr>
<?php 
					$i++;
				}

					echo "</tbody>
					</table>";
			}
		}
		else
		{
			$html = "<br /><br /><center><b>Data kosong atau data dengan kriteria yang dipilih tidak ada.</b></center>";
		}
		$html .= '<script> $("#div_pager").html("'.$pager_html.'"); </script>';
		echo $html;

	}
?>