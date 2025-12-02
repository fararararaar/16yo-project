<?php include('inc_settings.php'); ?>
<html>
<head>
 <title>E-Attendance Bahgia Dental</title>
 <link rel='stylesheet' href='style.css'>
 <!-- style khas untuk kawal saiz teks pilihan pesakit-->
 <style> * { font-size: <?php echo $fontsize; ?>%; } </style>
</head>
<body background="image/star.gif">
<table width='900' align='center' style='height: 100%; border: 1px dotted black; box-shadow: 0 0 55px 15px #EFF1F1;'
cellpadding='10' cellspacing='0' border='0' bgcolor="#FDFEFE">
<tr background='image/lol.jfif'>
 <td align='middle' valign='middle' colspan='2' style='height: 150px;'>
  <h1 style='font-size:40px; color: #000000'>E-Attendance Bahgia Dental<br>
  <h1 style='font-size:25px; color: #3C3C3C'>We Were Created To Create Beautiful Smiles :DD<h1> 
</td>
</tr
><tr>
<td align='center' valign='top' colspan='2' style="height:40px">
<div class="hmenu"> <ul>
<li><a class='mainmenu' href='index.php'>HOMEPAGE</a></li>
  <li><a class='mainmenu' href='senarai_janjitemu.php' style='background:white ;'>APPOINTMENTS</a></li>
 <?php
 if($level == 'user'){
  echo "<li><a class='mainmenu' href='profil_pesakit.php'>MY PROFILE</a></li>";
 }
 if($level == 'admin'){
  echo "<li><a class='mainmenu' href='#'>MENU</a><ul>
  <li><a class='mainmenu' href='urus_senarai_janjitemu.php'>MANAGE APPOINTMENTS</a></li>
  <li><a class='mainmenu' href='urus_senarai_doktor.php'>MANAGE DOCTORS</a></li>
  <li><a class='mainmenu' href='urus_senarai_pesakit.php'>MANAGE PATIENTS</a></li>
  <li><a class='mainmenu' href='urus_import.php'>IMPORT DATA</a></li>
</ul></li>";
 }
 if($level == 'visitor'){
  echo "
  <li><a class='mainmenu' href='login.php' style='background: ;'>LOG IN</a></li>
  <li><a class='mainmenu' href='signup.php' style='background:white ;'>SIGN UP</a></li>";
 }else{
echo "
<li><a class='mainmenu' href='logout.php' style='background:
white;'>LOG OUT</a></li>";
}
?>
</ul></div></td></tr><tr>
<td valign='top' align='center' colspan='2' style="height:40px">
<?php
if($level != 'visitor'){
  
   $name = $_SESSION['name'];
   echo "<p style='font-size:16px;'>Hi, $name ($level)<p>";
 }
?>
</td></tr><tr>
<td colspan='2' valign='top' id='printcontent'>
