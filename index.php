<?php

require __DIR__ . '/FavoriteIPs.php';
require __DIR__ . '/Controller.php';

use Hubleto\App\Custom\IpInfoTest\Controller;

$controller = new Controller();
$controller->showFormAndResult();
