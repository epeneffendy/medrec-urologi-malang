<?php
// mysql
	class mysqlDB
	{
		var $db_host, $db_username, $db_password, $db_name, $conn;

		function __construct($host, $un, $pwd, $db)
		{
			$this->db_host = $host;
			$this->db_username = $un;
			$this->db_password = $pwd;
			$this->db_name = $db;

			return $this->connect();
		}

		function connect()
		{
			$this->conn = @mysql_connect ($this->db_host, $this->db_username, $this->db_password);
			if($this->conn)
			{
				if(mysql_select_db ($this->db_name, $this->conn))
				{
					return true;
				}
				else
				{
					$this->conn = false;
					return false;
				}
			}
			else
			{
				$this->conn = false;
				return false;
			}
		}

		function clear()
		{
			unset($this->sql);
			unset($this->query);
			unset($this->n_rows);
			unset($this->fetch_array);
		}

		function exec_sql($sql)
		{
			if(($this->conn) && trim($sql)!="")
			{
				$result = mysql_query($sql, $this->conn);
				return $result;
			}
			else
			{
				return false;
			}
		}

		function get_field_value($key_field_name, $key_field_value, $field, $table)
		{
			$result='';
			if($this->conn)
			{
				if($key_field_name<>'' && $key_field_value<>'' && $field<>'' && $table<>'')
				{
					$q=$this->exec_sql("select ".$field." from ".$table." where ".$key_field_name."='".$key_field_value."' ");
					if($q)
					{
						$row=mysql_fetch_array($q);
						return $row[$field];
					}
				}
			}
		}

		function get_rows_count($sql)
		{
			$n=0;
			if(isset($this->conn))
			{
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
					$q=$this->exec_sql($sql2);
					if($q)
					{
						$q=$this->exec_sql('select FOUND_ROWS() as n');
						if($q)
						{
							if(mysql_num_rows($q)>0)
							{
								$row=mysql_fetch_array($q);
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
					$q=$this->exec_sql($sql2);
					if($q)
					{
						$q=$this->exec_sql('select FOUND_ROWS() as n');
						if($q)
						{
							if(mysql_num_rows($q)>0)
							{
								$row=mysql_fetch_array($q);
								$n=$row['n'];
							}
						}
					}
				}
			}
			
			return $n;
		}

		function last_inserted_id()
		{
			if(isset($this->conn))
			{
				return mysql_insert_id($this->conn);
			}
			else
			{
				return 0;
			}
		}
		
		//Tambahan Sedikit(Percobaan)
		function mysql_insert_array($table, $data) {
 
			$fields = $values = array();

		 
			foreach( array_keys($data) as $key ) {
					$fields[] = "`$key`";
					$values[] = "'" . mysql_real_escape_string($data[$key]) . "'";	
			}
		 
			$fields = implode(",", $fields);
			$values = implode(",", $values);
			
			$query = "INSERT INTO `$table` ($fields) VALUES ($values)";
			
			return $query;
		}
		function mysql_update_array($table, $data, $condition) {
			foreach ($data as $field=>$value) {
				$fields[] = sprintf("`%s` = '%s'", $field, mysql_real_escape_string($value));
			}
			$field_list = join(',', $fields);
			
			$query = sprintf("UPDATE `%s` SET %s %s", $table, $field_list,$condition);
			
			return $query;
		}
		
		function count_events($date, $id_user)
		{
			$sql = 'select * from kegiatan2 a inner join detail_kegiatan b on (a.id_kegiatan = b.id_kegiatan) inner join cabang_pegawai e on (a.id_cabang_pegawai = e.id_cabang_pegawai) where a.tgl = "'.$date.'" && e.id_pegawai = "'.$id_user.'"';
			
			$sql2 = 'select * from kegiatan2 a inner join detail_kegiatan b on (a.id_kegiatan = b.id_kegiatan) inner join grup_pegawai c on (a.id_cabang_pegawai = c.id_cabang_pegawai) inner join grup d on (c.id_grup = d.id_grup) inner join cabang_pegawai e on (a.id_cabang_pegawai = e.id_cabang_pegawai) where a.tgl = "'.$date.'" && d.id_pegawai = "'.$id_user.'"';

			$query = $this->exec_sql($sql);
			$query2 = $this->exec_sql($sql2);
			
			if ($query) {
				$num_rows = mysql_num_rows($query);
				$num_rows2 = mysql_num_rows($query2);
				
				if($num_rows > 0 || $num_rows2 > 0) { 
				
				$event = ($num_rows > 1 || $num_rows2 > 1) ? "Kegiatan" : "Kegiatan" ;
				$counted = ($num_rows + $num_rows2) . " " . $event;
				
				}
				return $counted;
			}
		}

	}

?>