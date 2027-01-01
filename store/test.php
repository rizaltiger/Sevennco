<?php
header('Content-Type: text/html; charset=utf-8');
echo "<h1>PHP Berjalan Normal!</h1>";
echo "Versi PHP: " . phpversion() . "<br>";
echo "PDO Drivers: " . implode(', ', PDO::getAvailableDrivers()) . "<br>";
echo "SQLite Support: " . (in_array('sqlite', PDO::getAvailableDrivers()) ? '<b style="color:green">ADA</b>' : '<b style="color:red">TIDAK ADA</b>') . "<br>";
echo "Folder DB writable: " . (is_writable(__DIR__ . '/db') ? '<b style="color:green">BISA DI-WRITE</b>' : '<b style="color:red">TIDAK BISA DI-WRITE</b>') . "<br>";
