<?php
  session_start();                 // ต้องอยู่บรรทัดแรกสุด ก่อน output ใด ๆ
  if (isset($_SESSION['views']))
    $_SESSION['views'] = $_SESSION['views'] + 1;
  else
    $_SESSION['views'] = 1;

  echo "Views = " . $_SESSION['views'];
?>
