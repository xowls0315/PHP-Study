<?php
function get_argument($arg) {
  return $arg;
}
function get_arguments($arg1, $arg2) {
  return $arg1 + $arg2;
}
echo get_argument(10);
echo "<br />";
echo get_arguments(10, 20);
?>