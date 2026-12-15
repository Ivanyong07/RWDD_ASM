<?php

require_once __DIR__ . "/../config/Database.php";
session_start();

if (($_SESSION["role"] ?? "") !== "admin") {
    http_response_code(403);
    exit("Not Allowed");
}

function cell($value)
{
    $type = (is_numeric($value) && !preg_match('/^0\d/', $value)) ? "Number" : "String";
    return '<Cell><Data ss:Type="' . $type . '">' . htmlspecialchars((string)$value, ENT_XML1) . '</Data></Cell>';
}

header("Content-Type: application/vnd.ms-excel; charset=utf-8");
header('Content-Disposition: attachment; filename="fun_collectors_' . date("Y-m-d") . '.xls"');

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet" xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet">';

$tables = mysqli_query($conn, "SHOW TABLES");

while ($t = mysqli_fetch_row($tables)) {
    $name = $t[0];
    $result = mysqli_query($conn, "SELECT * FROM `$name`");
    $sheetName = substr(preg_replace('/[\[\]:*?\/\\\\]/', '', $name), 0, 31);

    echo '<Worksheet ss:Name="' . htmlspecialchars($sheetName, ENT_XML1) . '"><Table>';

    echo '<Row>';
    foreach (mysqli_fetch_fields($result) as $field) {
        echo cell($field->name);
    }
    echo '</Row>';

    while ($row = mysqli_fetch_row($result)) {
        echo '<Row>';
        foreach ($row as $value) {
            echo cell($value ?? "");
        }
        echo '</Row>';
    }

    echo '</Table></Worksheet>';
}

echo '</Workbook>';
