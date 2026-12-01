<?php

// Emulate register_globals: request variables exist before any code runs.
extract($_GET, EXTR_OVERWRITE);
extract($_POST, EXTR_OVERWRITE);

include_once "includes/common.inc";

$mod = isset($_GET['mod']) ? $_GET['mod'] : '';

if ($mod) module_execute($mod, "page");

?>
