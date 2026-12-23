<?php
$memcache = new Memcache;
$memcache->connect("localhost",11211) or die('cannot connect memcache');

echo "Server Version: ". $memcache->getVersion() ."<br />";

$memcache->set('var_key', array('a'=>'a','b' =>'b'), MEMCACHE_COMPRESSED, 50);

print_r($memcache->get('var_key'));
?>