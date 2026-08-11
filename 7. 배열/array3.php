<?php
function get_members() {
  $member = ['egoing', 'k8805', 'sorialgi'];
  return $member;
}

$members = get_members();

for($i = 0; $i < count($members); $i++) {
  echo ucfirst($members[$i]);
  echo "<br />";
}

?>