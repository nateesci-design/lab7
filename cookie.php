<?php
  $expire = time() + 60*60*24*30;              // หมดอายุใน 30 วัน
  setcookie("user", "Alex Porter", $expire);   // ต้องอยู่ก่อน output
?>
<html>
<body>
<?php
  if (isset($_COOKIE["user"]))
    echo "User = " . $_COOKIE["user"];
  else
    echo "ยังไม่มี cookie (ลองรีเฟรชอีกครั้ง)";
?>
</body>
</html>
