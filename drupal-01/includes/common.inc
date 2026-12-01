<?php

// Emulate register_globals (on by default in PHP 4): request variables exist
// before the application sets its own globals, so $theme, $user and config win.
extract($_GET, EXTR_OVERWRITE);
extract($_POST, EXTR_OVERWRITE);

include_once "includes/". getenv("HTTP_HOST") .".conf";
include_once "includes/database.inc";
include_once "includes/watchdog.inc";
include_once "includes/function.inc";
include_once "includes/module.inc";
include_once "includes/theme.inc";
include_once "includes/user.inc";

user_init();

$theme = load_theme();

?>
