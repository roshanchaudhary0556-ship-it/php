<?php

$str="Hello world";


//string lengths

echo"Length:".strlen($str)."<br>";

//world Count

echo"words:".str_word_count($str)."<br>";

// Reverse string

echo"Reversed:".strrev($str)."<br>";

//Replace word

echo"Replaced:".str_replace("world","php",$str)."<br>";

 ?>
