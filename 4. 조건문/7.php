<?php
  if($_POST['id'] == 'admin') {
    echo "id correct<br />";
    if($_POST['password'] == '1234') {
      echo "password correct<br />";
    } else {
      echo "password wrong<br />";
    }
  } else {
    echo "id wrong<br />";
  }
?>