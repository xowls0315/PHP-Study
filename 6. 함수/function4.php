<?php
$test = 10;
function get_argument() {
  global $test;
  $test = 20;
}
echo get_argument();
echo "<br />";
echo $test;
?>