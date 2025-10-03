<?php
header("Content-Type: text/plain"); // Header CGI obligatoire
// test.php - un simple script CGI
echo "Hello from PHP CGI!\n";
echo "Request Method: " . $_SERVER['REQUEST_METHOD'] . "\n";
echo "Query String: " . $_SERVER['QUERY_STRING'] . "\n";
?>

