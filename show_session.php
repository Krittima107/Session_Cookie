<?php
session_start();

echo "ชื่อผู้ใช้" . $_SESSION['ussername'];
echo "สิทธิ์" . $_SESSION['role'];

?>