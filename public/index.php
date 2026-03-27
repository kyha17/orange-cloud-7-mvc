<?php
session_start();

// Load config và core
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/env.php';
require_once __DIR__ . '/../core/Helper.php';
require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../core/Session.php';
require_once __DIR__ . '/../core/App.php';
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Model.php';

$app = new App();