<?php
$opsi = ["options" => ["min_range" => 17, "max_range" => 60]];
var_dump(filter_var("20", FILTER_VALIDATE_INT, $opsi));
var_dump(filter_var("70", FILTER_VALIDATE_INT, $opsi));

var_dump(filter_var("yes", FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE));
var_dump(filter_var("abc", FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE));

echo filter_var("Rp 1.500abc", FILTER_SANITIZE_NUMBER_INT);
echo filter_var("bu di@kampus.ac.id", FILTER_SANITIZE_EMAIL);