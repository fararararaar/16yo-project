<?php include('inc_settings.php');
semaklevel('admin');

$refresh = "";
if(isset($_GET['appointmentid'])){
  $appointmentid = $_GET['appointmentid'];
}else{
 echo "<script> alert('Appointment ID required.');
   window.location.replace('urus_senarai_janjitemu.php'); </script>"; die();
}
if(isset($_POST['patientid'])){
  $patientid = $_POST['patientid'];
  $mesej = "";
  $sql = "SELECT * FROM attend WHERE appointmentid = $appointmentid AND patientid = '$patientid' LIMIT 1";
  $result = mysqli_query($db, $sql) OR die("<pre>$sql</pre>" . mysqli_error($db));

  if(mysqli_num_rows($result) > 0){
    $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
    $attendanceid = $row['attendanceid'];

    if($row['status'] == 'attend'){
      $mesej ="Your attendance has been confirmed.";
    }else{
     $sql = "UPDATE attend SET status = 'attend' WHERE attendanceid = $attendanceid";
     $result = mysqli_query($db, $sql) OR die("<pre>$sql</pre>" . mysqli_error($db));
     $mesej ="Welcome. Your attendance has been successfully confirmed.";
    }
   }else{
    $mesej ="Your registration record was not found.";
   }
   $refresh = '<meta http-equiv="refresh" content="3">';
}
$sql = "SELECT * FROM appointment WHERE appointmentid = $appointmentid LIMIT 1";
$result = mysqli_query($db, $sql) OR die("<pre>$sql</pre>" . mysqli_error($db));

if(mysqli_num_rows($result) > 0){
  $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
   $treatment = $row['treatment'];
   $date = date("j M Y, g:i A", strtotime($row['date']));
   $image = $row['image'];
   if(!empty($image)){
     $img = "<img class='image' src='image/$image' height='200'>";
   }else{
     $img = "";
   }
}else{
 echo "<script> alert('Appointment not found.');
   window.location.replace('urus_senarai_janjitemu.php'); </script>"; die();
} ?>
<html>
<head>
<title>Self Check-In Kiosk</title>
 <link rel='stylesheet' href='style.css'> <?php echo $refresh; ?>
</head>
<body background="image/bg_kiosk.jpg" style="background-repeat: no-repeat; background-size: 100% 100%;">
<div align='center'>
  <h1 style='font-size:50px; color: #000'>Self Check-In Kiosk</h1>
<hr>
<?php echo $img; ?>
<p>
<b class='fancy' style='font-size:50px; color: #000'><?php echo $treatment; ?></b><br>
Start Time : <?php echo $date; ?>
</p>
<hr>
<p>Enter your ID for Check-In</p>
 <form method='POST' action=''>
 <input type='text' name='patientid' value='' placeholder='Patient ID' autofocus autocomplete="off"> <br><br>
 <input type='submit' name='submit' value='Check In'>
 </form>

<?php if(!empty($mesej)){
 echo "<h1 style='font-size:20px; color: black'>$mesej</h1>";
} ?>
</div>
</body>
</html>
