<?php
	// Konfigurasi database — diambil dari environment (Docker) dengan fallback nilai lama.
	// Port 3001 digabung ke host sebagai "host:port" agar mysqli menggunakannya.
	$_db_host_env = getenv('DB_HOST') ?: '10.10.123.148';
	$_db_port_env = getenv('DB_PORT') ?: '3001';
	define('db_host', $_db_host_env . ':' . $_db_port_env);
	define('db_un', getenv('DB_USERNAME') ?: 'root');
	define('db_pwd', getenv('DB_PASSWORD') ?: 'rootpassword');
	define('db_name', getenv('DB_DATABASE') ?: 'urologi_malang_db');

	define('data_show', '15'); // data show per page
	define('data_show_pop', '10'); // data show per page
	define('const_range_pager', '3'); // pager range
	define('session_timeout', '60'); // session timeout in minute

	define('const_normal_login_attempt', 5);
?>