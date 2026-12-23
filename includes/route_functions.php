<?php
	class Route {
		function recentURL($includeParams=false)
		{
			if ($includeParams)
				$http = $_SERVER["REQUEST_URI"];
			else
				$http = $_SERVER["PHP_SELF"];
			return htmlentities(strip_tags($http));
		}
		function urlAddress($url) {
			if(strcasecmp(substr($url,-4),'.php') == 0)
				$url = substr($url,0,strlen($url)-4);
			return 'index.php?p='.$url;
		}
		function urlAddress2($url) {
			$http = $_SERVER["SERVER_NAME"].'/mr/';
			if(strcasecmp(substr($url,-4),'.php') == 0)
				$url = substr($url,0,strlen($url)-4);
			return $http.'index.php?p='.$url;
		}
		// redirect ke halaman lain
		function redirect($url) {
			header("Location: $url");
			exit;
		}
		function redirectJS($url) {
			echo '<script type="text/javascript">';
			echo 'location.href = "'.$url.'"';
			echo '</script>';
		}
		function redirectJsMsg($url,$msg){
			echo '<script type="text/javascript">';
			echo 'alert("'.$msg.'");';
			echo 'location.href = "'.$url.'";';
			echo '</script>';
		}
	}
?>