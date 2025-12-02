<?php
# Maklumat pangkalan data
$dbname = 'e-attendancebahgiadental';
$dbuser = 'root';
$dbpass = '';
$dbhost = 'localhost';
# Buka sambungan ke pengkalan data
$db = mysqli_connect($dbhost, $dbuser, $dbpass, $dbname)
 OR die(mysqli_connect_error());

# Label doktor, contoh : Doktor, Kelas, Department
$label_doctor = 'Doctors';

# Label untuk Reward kehadiran, contoh : Point, Mata, Star, Coin
$label_point = 'Point';

# Session dimulakan
session_start();
# Session untuk simpan dan baca saiz teks
if(isset($_SESSION['fontsize'])){
  $fontsize = $_SESSION['fontsize'];
}else{
  $fontsize = 100;
}
if(isset($_GET['font'])){
  if($_GET['font'] == 'plus'){
    $fontsize += 1;
  }elseif($_GET['font'] == 'minus'){
    $fontsize -= 1;
  }else{
    $fontsize = 100;
  }
  $_SESSION['fontsize'] = $fontsize;
}
# Session tahap pesakit, untuk tentukan akses halaman
if(!isset($_SESSION['patientid'])){
  $_SESSION['level'] = 'visitor';
}
$level = $_SESSION['level'];

# FUNCTION : Semak jika masa sudah lepas
function semakmasa($date){
 if(strtotime('now') < strtotime($date)){
  return true;
 }else{
  return false;
 }
}
# FUNCTION : Semak tahap pesakit dan tahap kebenaran akses
function semaklevel($akses){
 $level = $_SESSION['level'];
 $error = '';

 if($level == 'visitor'){
    $error = 'You need to log in to access this page.';
 }elseif($level == 'user' && $akses == 'admin'){
  $error = 'Only Manager can access this page.';
 }elseif($level == 'admin' && $akses == 'user'){
  $error = 'Only Patient can access this page.';
 }

 if(!empty($error)){
   echo "<script> alert('$error');
    window.location.replace('index.php'); </script>";
   die();
 }
}
?> 