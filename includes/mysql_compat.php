<?php
/**
 * mysql_compat.php
 * -----------------------------------------------------------------------------
 * Shim lapisan kompatibilitas: memetakan fungsi mysql_* (legacy, dihapus sejak
 * PHP 7.0) ke mysqli. Aplikasi medrec-urologi memakai mysql_* di seluruh
 * lapisan data (db_class.php, page_exec/*, page_ajax/*, dsb).
 *
 * Alasan: server database adalah MySQL 9.5 dengan auth caching_sha2_password
 * dan collation utf8mb4_0900_ai_ci. PHP 5.6 (mysqlnd 2019) tidak mampu
 * melakukan handshake ke server tersebut. Lapisan ini memungkinkan aplikasi
 * berjalan di atas PHP 8.x + mysqli tanpa mengubah puluhan file pemanggil.
 *
 * Dimuat via auto_prepend_file di php.ini sehingga tersedia di semua request.
 * -----------------------------------------------------------------------------
 */

if (PHP_VERSION_ID < 70000 || function_exists('mysql_connect')) {
    // Pada PHP 5.6 fungsi mysql_* asli tersedia; pada versi yang sudah memuat
    // shim ini jangan didefinisikan ulang (avoid redeclare fatal).
    return;
}

// Konstanta result type legacy (nilai identik dengan MYSQLI_*).
if (!defined('MYSQL_ASSOC')) { define('MYSQL_ASSOC', MYSQLI_ASSOC); }
if (!defined('MYSQL_NUM'))   { define('MYSQL_NUM',   MYSQLI_NUM);   }
if (!defined('MYSQL_BOTH'))  { define('MYSQL_BOTH',  MYSQLI_BOTH);  }

// PENTING: Matikan mode exception mysqli. Di PHP 5.6, mysql_query() yang gagal
// hanya mengembalikan false (halaman tetap render). Di PHP 8, mysqli melempar
// mysqli_sql_exception yang TIDAK tertangkap -> fatal error -> seluruh halaman
// mati. Set REPORT_OFF agar perilaku shim identik dengan mysql_* asli:
// query gagal -> false, error dibaca via mysql_error()/mysql_errno().
mysqli_report(MYSQLI_REPORT_OFF);

if (!function_exists('mysql_connect')) {
    /**
     * @param string|null $host      Bisa berisi "host:port".
     * @param string|null $user
     * @param string|null $password
     * @param bool        $new_link  (diabaikan, kompatibilitas)
     * @param int         $flags     (diabaikan, kompatibilitas)
     * @return mysqli|false
     */
    function mysql_connect($host = null, $user = null, $password = null, $new_link = false, $flags = 0) {
        $host = $host ?: (ini_get('mysqli.default_host') ?: 'localhost');
        $port = null;

        // Pisahkan "host:port" (format yang dipakai configs.php).
        if (is_string($host) && preg_match('/^(.*):(\d+)$/', $host, $m)) {
            $host = $m[1];
            $port = (int)$m[2];
        }

        $link = @mysqli_connect($host, $user, $password, '', $port);
        if ($link) {
            $GLOBALS['__mysql_compat_links'][] = $link;
            $GLOBALS['__mysql_compat_last'] = $link;
        }
        return $link;
    }
}

if (!function_exists('mysql_pconnect')) {
    function mysql_pconnect($host = null, $user = null, $password = null, $flags = 0) {
        return mysql_connect($host, $user, $password, false, $flags);
    }
}

if (!function_exists('mysql_compat_link')) {
    function mysql_compat_link($link = null) {
        if ($link instanceof mysqli) {
            return $link;
        }
        return isset($GLOBALS['__mysql_compat_last']) ? $GLOBALS['__mysql_compat_last'] : null;
    }
}

if (!function_exists('mysql_select_db')) {
    function mysql_select_db($database, $link = null) {
        $link = mysql_compat_link($link);
        return $link ? mysqli_select_db($link, $database) : false;
    }
}

if (!function_exists('mysql_query')) {
    function mysql_query($query, $link = null) {
        $link = mysql_compat_link($link);
        return $link ? mysqli_query($link, $query) : false;
    }
}

if (!function_exists('mysql_unbuffered_query')) {
    function mysql_unbuffered_query($query, $link = null) {
        $link = mysql_compat_link($link);
        return $link ? mysqli_query($link, $query, MYSQLI_USE_RESULT) : false;
    }
}

if (!function_exists('mysql_fetch_array')) {
    function mysql_fetch_array($result, $result_type = MYSQL_BOTH) {
        return ($result instanceof mysqli_result) ? mysqli_fetch_array($result, $result_type) : false;
    }
}

if (!function_exists('mysql_fetch_assoc')) {
    function mysql_fetch_assoc($result) {
        return ($result instanceof mysqli_result) ? mysqli_fetch_assoc($result) : false;
    }
}

if (!function_exists('mysql_fetch_row')) {
    function mysql_fetch_row($result) {
        return ($result instanceof mysqli_result) ? mysqli_fetch_row($result) : false;
    }
}

if (!function_exists('mysql_fetch_object')) {
    function mysql_fetch_object($result, $class_name = 'stdClass', array $params = array()) {
        if (!($result instanceof mysqli_result)) { return false; }
        return ($class_name === 'stdClass')
            ? mysqli_fetch_object($result)
            : mysqli_fetch_object($result, $class_name, $params);
    }
}

if (!function_exists('mysql_num_rows')) {
    function mysql_num_rows($result) {
        return ($result instanceof mysqli_result) ? mysqli_num_rows($result) : false;
    }
}

if (!function_exists('mysql_num_fields')) {
    function mysql_num_fields($result) {
        return ($result instanceof mysqli_result) ? mysqli_num_fields($result) : false;
    }
}

if (!function_exists('mysql_data_seek')) {
    function mysql_data_seek($result, $offset) {
        return ($result instanceof mysqli_result) ? mysqli_data_seek($result, $offset) : false;
    }
}

if (!function_exists('mysql_fetch_field')) {
    function mysql_fetch_field($result, $offset = 0) {
        if (!($result instanceof mysqli_result)) { return false; }
        mysqli_field_seek($result, $offset);
        return mysqli_fetch_field($result);
    }
}

if (!function_exists('mysql_field_name')) {
    function mysql_field_name($result, $offset) {
        $field = mysql_fetch_field($result, $offset);
        return $field ? $field->name : false;
    }
}

if (!function_exists('mysql_field_table')) {
    function mysql_field_table($result, $offset) {
        $field = mysql_fetch_field($result, $offset);
        return $field ? $field->table : false;
    }
}

if (!function_exists('mysql_field_len')) {
    function mysql_field_len($result, $offset) {
        $field = mysql_fetch_field($result, $offset);
        return $field ? $field->length : false;
    }
}

if (!function_exists('mysql_field_type')) {
    function mysql_field_type($result, $offset) {
        $field = mysql_fetch_field($result, $offset);
        return $field ? $field->type : false;
    }
}

if (!function_exists('mysql_field_flags')) {
    function mysql_field_flags($result, $offset) {
        $field = mysql_fetch_field($result, $offset);
        return $field ? $field->flags : false;
    }
}

if (!function_exists('mysql_insert_id')) {
    function mysql_insert_id($link = null) {
        $link = mysql_compat_link($link);
        return $link ? mysqli_insert_id($link) : 0;
    }
}

if (!function_exists('mysql_affected_rows')) {
    function mysql_affected_rows($link = null) {
        $link = mysql_compat_link($link);
        return $link ? mysqli_affected_rows($link) : -1;
    }
}

if (!function_exists('mysql_real_escape_string')) {
    function mysql_real_escape_string($string, $link = null) {
        $link = mysql_compat_link($link);
        return $link ? mysqli_real_escape_string($link, $string) : addslashes((string)$string);
    }
}

if (!function_exists('mysql_escape_string')) {
    function mysql_escape_string($string) {
        return mysql_real_escape_string($string);
    }
}

if (!function_exists('mysql_error')) {
    function mysql_error($link = null) {
        $link = mysql_compat_link($link);
        return $link ? mysqli_error($link) : '';
    }
}

if (!function_exists('mysql_errno')) {
    function mysql_errno($link = null) {
        $link = mysql_compat_link($link);
        return $link ? mysqli_errno($link) : 0;
    }
}

if (!function_exists('mysql_free_result')) {
    function mysql_free_result($result) {
        if ($result instanceof mysqli_result) {
            mysqli_free_result($result);
            return true;
        }
        return false;
    }
}

if (!function_exists('mysql_close')) {
    function mysql_close($link = null) {
        $link = mysql_compat_link($link);
        return $link ? mysqli_close($link) : false;
    }
}

if (!function_exists('mysql_get_server_info')) {
    function mysql_get_server_info($link = null) {
        $link = mysql_compat_link($link);
        return $link ? mysqli_get_server_info($link) : false;
    }
}

if (!function_exists('mysql_get_client_info')) {
    function mysql_get_client_info() {
        return 'mysql_compat(' . mysqli_get_client_info() . ')';
    }
}

if (!function_exists('mysql_get_host_info')) {
    function mysql_get_host_info($link = null) {
        $link = mysql_compat_link($link);
        return $link ? mysqli_get_host_info($link) : false;
    }
}

if (!function_exists('mysql_get_proto_info')) {
    function mysql_get_proto_info($link = null) {
        $link = mysql_compat_link($link);
        return $link ? mysqli_get_proto_info($link) : false;
    }
}
