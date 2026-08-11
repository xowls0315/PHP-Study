<?php
  if($_POST['id'] == 'admin' && $_POST['password'] == '1234') {
    echo "id correct<br />";
    echo "password correct<br />";
  } else {
    echo "wrong<br />";
  }
?>