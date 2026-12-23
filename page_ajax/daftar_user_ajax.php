<?php
	session_start();


	
	//ini_set('show_error',true);
	
	include('../includes/configs.php');
	include('../includes/db_class.php');
	include('../includes/functions.php');
	
	date_default_timezone_set('Asia/Jakarta');

	$db = new mysqlDB(db_host, db_un, db_pwd, db_name);

	$p = strip_tags($_POST['p']);

	$id_hakakses = $_POST['id_hakakses'];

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
		
		$sql = "select * from mr_user u, mr_hakakses h where u.id_hakakses = h.id_hakakses  ";

		if($id_hakakses != '')
			$sql .= " and u.id_hakakses = '$id_hakakses'";

		if(trim($cari)!='')
		{
			$sql .= " and (u.nama like '%".$cari."%' or h.nama_hakakses like '%".$cari."%') ";
		}

		$n_data = $db->get_rows_count($sql);
		if($n_data > 0)
		{
			$n_pages = floor($n_data / data_show);
			if($n_data % data_show > 0)
			{
				$n_pages = $n_pages+1;
			}
			if($curr_page>$n_pages) $curr_page=$n_pages;
			
			$limit = ' limit '.((($curr_page-1)*data_show)).', '.data_show.' ';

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
					<table class="table table-striped table-bordered">
					<thead>
						<tr>
							<th>No.</th>
							<th id='u__nama' class='can_sort center'>Nama <?php echo ($sort_arr[0]=='u__nama'?$sort_icon:'') ?></th>
							<th id='h__nama_hakakses' class='can_sort center'>Nama <?php echo ($sort_arr[0]=='h__nama_hakakses'?$sort_icon:'') ?></th>
							<th id='u__alamat' class='can_sort'>Alamat <?php echo ($sort_arr[0]=='u__alamat'?$sort_icon:'') ?> </th>
							<th id='u__tgllahir' class='can_sort'>Tgl. Lahir <?php echo ($sort_arr[0]=='u__tgllahir'?$sort_icon:'') ?> </th>
							<th id='u__nohp' class='can_sort'>No. HP <?php echo ($sort_arr[0]=='u__nohp'?$sort_icon:'') ?> </th>
							<th id='u__status' class='can_sort'>Status <?php echo ($sort_arr[0]=='u__status'?$sort_icon:'') ?> </th>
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
							<td class='no_wrap'><?php echo $row['nama_hakakses'] ?></td>
							<td class='no_wrap'><?php echo $row['alamat'] ?></td>
							<td class='no_wrap'><?php formatDate($row['tgllahir']) ?></td>
							<td class='no_wrap'><?php echo $row['nohp'] ?></td>
							<td class='no_wrap'><?php if($row['status']==1) {echo "Aktif";} else{echo "Tidak Aktif";} ?></td>
							<td class='no_wrap center' width='80px'>
								<div class="btn-group">
				                  <button class="btn btn-primary">Action</button>
				                  <button data-toggle="dropdown" class="btn btn-primary dropdown-toggle"><span class="caret"></span></button>
				                  <ul class="dropdown-menu pull-right">
				                    <li><a href="javascript:void(0)" onCLick="goEdit('<?php echo $row['id_user'] ?>')"><i class="icon-pencil"></i> Edit</a></li>
				                    <li><a href="javascript:void(0)" onCLick="goDelete('<?php echo $row['id_user'] ?>')"><i class="icon-trash"></i> Delete</a></li>
				                    
				                  </ul>
				                </div>	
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