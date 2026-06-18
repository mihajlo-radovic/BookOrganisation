<?php
require_once __DIR__ . '/../lib/Authenticator.php';
require_once __DIR__ . '/../lib/helpers.php';
Authenticator::logout();
redirect(url('index.php'));