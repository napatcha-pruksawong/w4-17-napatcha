<?php

session_start();

session_unset(); // ล้าง

session_destroy(); // ทำลาย

header("location: login.php");
exit;
