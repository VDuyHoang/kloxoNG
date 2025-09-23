<?php

$dirs=["/var/run/acme/acme-challenge","/var/log/kloxo-web"];
foreach ($dirs as $dir) {
	if (!file_exists($dir)){
		exec("mkdir -p \"$dir\"");
		if ($dir==="/var/log/kloxo-web"){
			chown("/var/log/kloxo-web", 'lxlabs');
			chgrp("/var/log/kloxo-web", 'lxlabs');
		}
	}
}

$kpath = "/usr/local/lxlabs/kloxo";
$hpath = "/home/kloxo/httpd";

chdir("{$kpath}/httpdocs");

include_once "{$kpath}/httpdocs/lib/html/include.php";

initProgram('admin');

$sslport = $sgbl->__var_prog_ssl_port;
$nonsslport = $sgbl->__var_prog_port;

$gen = $login->getObject('general')->portconfig_b;

if (isset($gen)) {
	if (isset($gen->sslport) && ($gen->sslport !== '')) {
		$sslport = $gen->sslport;
	}

	if (isset($gen->nonsslport) && ($gen->nonsslport !== '')) {
		$nonsslport = $gen->nonsslport;
	}
}

$sfile = getLinkCustomfile("{$kpath}/init", "hiawatha.conf.base");

$content = file_get_contents($sfile);

$content = str_replace("__nonssl_port__", $nonsslport, $content);
$content = str_replace("__ssl_port__", $sslport, $content);
#used symlink kphp-cgi in kloxo-php package
#$acontent = file_get_contents(getLinkCustomfile("{$kpath}/init", "kloxo_php_active"));
#$content = str_replace("__php__", str_replace("\n", "", $acontent), $content);
#$content = str_replace("__php__", str_replace(" ", "", $acontent), $content);
if (file_exists("{$kpath}/init/kloxo_use_php-cgi")) {
	$content = str_replace("__fpmdisabled__", "#", $content);
} else {
	$content = str_replace("__fpmdisabled__", "", $content);
}

file_put_contents("{$kpath}/init/hiawatha.conf", $content);

file_put_contents("{$kpath}/init/port-nonssl", $nonsslport);
file_put_contents("{$kpath}/init/port-ssl", $sslport);

file_put_contents("{$hpath}/cp/.nonssl.port", $nonsslport);
file_put_contents("{$hpath}/cp/.ssl.port", $sslport);