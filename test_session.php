<?php
session_start();
echo "<h1>Session Test</h1>";
echo "Session ID: " . session_id() . "<br>";
echo "Session Status: " . session_status() . "<br>";
echo "<pre>Session Data: ";
print_r($_SESSION);
echo "</pre>";

// Test set session
$_SESSION['test'] = 'Hello World';
echo "Session set successfully!";
?>