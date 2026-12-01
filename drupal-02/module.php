<?php

include_once "includes/common.inc";

$mod = isset($_GET['mod']) ? $_GET['mod'] : '';

if ($mod) module_execute($mod, "page");

?>
