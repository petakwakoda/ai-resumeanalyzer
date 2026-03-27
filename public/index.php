<?php
require_once '../vendor/autoload.php';
require_once '../config/config.php';

use App\Core\View;
View::init();

require_once '../routes/web.php';
require_once '../src/core/router.php';
