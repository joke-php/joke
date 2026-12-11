<?php

use Vasoft\Joke\Application\Application;

/** @var Application $app */
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->handle($app->createRequestFromGlobals());
