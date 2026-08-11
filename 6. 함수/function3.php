<?php
$test = 10;
function get_argument($arg1=100) {
  return $arg1;
}
echo get_argument(5);
echo "<br />";
echo get_argument();
echo "<br />";
echo $test;
?>