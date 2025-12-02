<?php include('inc_header.php');
semaklevel('user');

if(isset($_GET['id']) && isset($_GET['action'])){

   $appointmentid = $_GET['id'];
   $action = $_GET['action'];
   $patientid = $_SESSION['patientid'];

   if($action == 'add'){

     $sql = "INSERT IGNORE INTO attend (patientid, appointmentid) VALUES ('$patientid', '$appointmentid')";

     $result = mysqli_query($db, $sql) OR die("<pre>$sql</pre>" . mysqli_error($db));
     echo "<script> alert('Appointment booked.'); </script>";

   }elseif($action == 'remove'){

     $sql = "DELETE FROM attend WHERE patientid = $patientid AND appointmentid = $appointmentid";
     $result = mysqli_query($db, $sql) OR die("<pre>$sql</pre>" . mysqli_error($db));
     echo "<script> alert('Appointment has been removed from the records.'); </script>";
   }
}else{
 echo "<script> alert('Incomplete GET parameters.'); </script>";
}
echo "<script>window.location.replace('profil_pesakit.php');</script>";

include('inc_footer.php'); ?>