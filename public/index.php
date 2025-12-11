<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
define('BASE_PATH', dirname(__DIR__) . '/');

require_once BASE_PATH . 'vendor/autoload.php';
require_once BASE_PATH . 'config/app.php';
require_once BASE_PATH . 'config/database.php';
require_once BASE_PATH . 'app/Lib/helpers.php';
require_once BASE_PATH . 'app/Lib/Language.php';
require_once BASE_PATH . 'app/Lib/jdf.php';

\App\Lib\Language::init();

global $link;
$link = \DB::connect();

use Bramus\Router\Router;
$router = new Router();
require_once BASE_PATH . 'routes/web.php';
$router->run();