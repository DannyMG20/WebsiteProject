<?php
session_start();
session_unset();
session_destroy();

require_once 'includes/flash.inc';
back_with('success', 'You have successfully logged out', 'index.php');