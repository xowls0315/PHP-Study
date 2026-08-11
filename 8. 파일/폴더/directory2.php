<?php
$dir = './';
$files = scandir($dir);
foreach ($files as $file) {
  echo $file."<br>";
}
?>