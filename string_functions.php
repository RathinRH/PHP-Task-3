<?php

$string = "Hello World! Welcome to PHP string functions. ";

// Get length of the string
echo "String Length: " . strlen($string) . "<br>";

// Find position of first occurrence of 'Hello'
echo "Position of 'Hello': " . strpos($string, "Hello") . "<br>";

// Replace 'World' with 'Universe'
echo "Replaced String: " . str_replace("World", "Universe", $string) . "<br>";

// Convert to lowercase
echo "Lowercase: " . strtolower($string) . "<br>";

// Convert to uppercase
echo "Uppercase: " . strtoupper($string) . "<br>";

// Capitalize first letter of each word
echo "Ucwords: " . ucwords($string) . "<br>";

// Capitalize first letter of the string
echo "Ucfirst: " . ucfirst($string) . "<br>";

// Remove whitespace from beginning and end
echo "Trimmed String: '" . trim($string) . "'<br>";

?>
