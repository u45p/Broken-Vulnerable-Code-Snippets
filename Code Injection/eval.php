<?php

require_once('../_helpers/strip.php');

// first, get a variable name based on the user input
$variable = strlen($_GET['variable']) > 0 ? $_GET['variable'] : 'empty';
$empty = 'No variable given';

// use a whitelist of allowed variable names to prevent code injection
$allowed_variables = ['empty'];

if (in_array($variable, $allowed_variables, true)) {
    echo $$variable;
} else {
    echo 'Invalid variable name';
}
