<?php
	$db = new mysqli(db_host, db_un, db_pwd, db_name);
	if ($db->connect_errno) {
	    echo "Failed to connect to MySQL: (" . $db->connect_errno . ") " . $db->connect_error;
	}



	function get_rows_count($sql)
		{
			$n=0;
			
		//		$sql2=trim(str_ireplace('select', 'select SQL_CALC_FOUND_ROWS ', $sql));
				$sql2=trim($sql);
				if(substr($sql2, strlen($sql2)-1, 1)==';')
				{
					$sql2 = substr($sql2, 0, strlen($sql2)-1);
				}
				if(strtoupper(substr($sql2, 0, 6))==strtoupper('select'))
				{
					$sql2 = 'SELECT SQL_CALC_FOUND_ROWS '.substr($sql2, 6);
					if(substr($sql2, strlen($sql2)-1, 1)==';')
					{
						$sql2=substr($sql2, 0, strlen($sql2)-2);
					}
					$sql2 .= ' limit 0;';
					$q=$db->query($sql2);
					if($q)
					{
						$q=$db->query('select FOUND_ROWS() as n');
						if($q)
						{
							if(mysqli_num_rows($q)>0)
							{
								$row=mysqli_fetch_assoc($q);
								$n=$row['n'];
							}
						}
					}
				}
				else if(substr($sql2, 0, 7)=='(select')
				{
					$sql2 = '(SELECT SQL_CALC_FOUND_ROWS '.substr($sql2, 7);
					if(substr($sql2, strlen($sql2)-1, 1)==';')
					{
						$sql2=substr($sql2, 0, strlen($sql2)-2);
					}
					$sql2 .= ' limit 0;';
					$q=$db->query($sql2);
					if($q)
					{
						$q=$db->query('select FOUND_ROWS() as n');
						if($q)
						{
							if(mysqli_num_rows($q)>0)
							{
								$row=mysqli_fetch_array($q);
								$n=$row['n'];
							}
						}
					}
				}
			
			
			return $n;
		}

?>


