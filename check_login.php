<?php

session_start();
                        
// เชื่อมฐานข้อมูล _ เชื่อมต่อ
$con = mysqli_connect("localhost", "root", "", "bit24_w4_db");

// รับค่า username,password จาก login.php
$username = $_POST["username"];
$password = $_POST["password"];

$q = "SELECT * FROM users 
    WHERE username = '$username' 
    AND password = '$password' 
    ";

// ถ้าข้อมูลดึงมาสำเร็จจะมาเก็บไว้ใน result
$result = mysqli_query($con, $q);

// ทำให้เป็น array
$user = mysqli_fetch_assoc($result);

if(mysqli_num_rows($result) > 0){

    // ตัวแปร session ทำงานและเรียกใช้ได้ทุกไฟล์ ต่างจากตัวแปรปกติ
    $_SESSION["username"] = $user["username"];
    // login ถูก
    header("location: index.php");
    exit;

}else{

    // login ผิด
    header("location: login.php");
    exit;
}