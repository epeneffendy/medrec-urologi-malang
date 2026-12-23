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
			$sort_icon = " <img height='12' src='icon/sort_asc.png'>";
		}
		else if($sort_arr[1]=='DESC')
		{
			$sort_icon = " <img height='12' src='icon/sort_desc.png'>";
		}
		
		$cari_p          = $_POST['cari'];
		$cari_n          = escapeStr($_POST['cari_nama']);
		$cari_a          = escapeStr($_POST['cari_alamat']);
		
		$sql = "select * from pasien p where (1=1) ";

		if(trim($cari_p)!='')
		{
			$sql .= " and p.umur = '".$cari_p."' ";
		}
		
		if(trim($cari_n)!='')
		{
			$sql .= " and p.nama like '%".$cari_n."%' ";
		}
		
		if(trim($cari_a)!='')
		{
			$sql .= " and p.alamat like '%".$cari_a."%' ";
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
			}else{
				$sql_sort = ' order by kode_pasien DESC';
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
							<th id='p__kode_pasien' class='can_sort center'>Kode Pasien <?php echo ($sort_arr[0]=='p__kode_pasien'?$sort_icon:'') ?></th>
							<th id='p__kode_pasien' class='can_sort center'>No. Rekam Medis <?php echo ($sort_arr[0]=='p__no_register'?$sort_icon:'') ?></th>
							<th id='p__nama' class='can_sort'>Nama Pasien <?php echo ($sort_arr[0]=='p__nama'?$sort_icon:'') ?> </th>
							<th id='p__jk' class='can_sort'>Jenis Kelamin <?php echo ($sort_arr[0]=='p__jk'?$sort_icon:'') ?></th>
							<th id='p__umur'>Umur</th>
							<th id='p__alamat' class='can_sort center'>Alamat <?php echo ($sort_arr[0]=='p__alamat'?$sort_icon:'') ?></th>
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
							<td class='no_wrap'><?php echo $row['kode_pasien'] ?></td>
							<td class='no_wrap'><?php echo $row['no_register'] ?></td>
							<td class='no_wrap'><?php echo $row['nama'] ?></td>
							<td class='word_wrap'><?php echo ($row['jk'] == 'l' ? 'Laki-Laki' : 'Perempuan'); ?></td>
							<td class='word_wrap'><?php echo $row['umur'] ?></td>
							<td class='word_wrap'><?php echo $row['alamat'] ?></td>
							<td class='no_wrap center' width='80px'>

						    <div class="btn-group">
				                  <button class="btn btn-primary">Action</button>
				                  <button data-toggle="dropdown" class="btn btn-primary dropdown-toggle"><span class="caret"></span></button>
				                  <ul class="dropdown-menu pull-right">
				                    <!--<li><a href="javascript:void(0)" onCLick="goEdit('<?php //echo $row['id_pasien'] ?>')"><i class="icon-pencil"></i> Edit</a></li>-->
				                    <li><a href="javascript:void(0)" onCLick="goDetail('<?php echo $row['id_pasien']; ?>')"><i class="icon-search"></i> Detail</a></li>
				                   <li><a href="javascript:void(0)" onCLick="goDelete('<?php echo $row['id_pasien']; ?>')"><i class="icon-trash"></i> Delete</a></li>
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