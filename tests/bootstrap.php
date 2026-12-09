<?php

$root = dirname(__DIR__) . DIRECTORY_SEPARATOR;
defined('HOMEPATH')   || define('HOMEPATH', $root);
defined('CONFIGPATH') || define('CONFIGPATH', $root . 'app' . DIRECTORY_SEPARATOR . 'Config' . DIRECTORY_SEPARATOR);
defined('PUBLICPATH') || define('PUBLICPATH', $root . 'public' . DIRECTORY_SEPARATOR);
defined('FCPATH')     || define('FCPATH', PUBLICPATH);
defined('ROOTPATH')   || define('ROOTPATH', $root);
defined('APPPATH')    || define('APPPATH', $root . 'app' . DIRECTORY_SEPARATOR);
defined('SYSTEMPATH') || define('SYSTEMPATH', $root . 'vendor' . DIRECTORY_SEPARATOR . 'codeigniter4' . DIRECTORY_SEPARATOR . 'framework' . DIRECTORY_SEPARATOR . 'system' . DIRECTORY_SEPARATOR);
defined('WRITEPATH')  || define('WRITEPATH', $root . 'writable' . DIRECTORY_SEPARATOR);
defined('TESTPATH')   || define('TESTPATH', $root . 'tests' . DIRECTORY_SEPARATOR);
defined('ENVIRONMENT') || define('ENVIRONMENT', 'development');

require $root . 'vendor' . DIRECTORY_SEPARATOR . 'autoload.php';
require CONFIGPATH . 'Paths.php';
$paths = new Config\Paths();
require $paths->systemDirectory . DIRECTORY_SEPARATOR . 'Boot.php';
CodeIgniter\Boot::bootTest($paths);
