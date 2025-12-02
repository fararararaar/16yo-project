<?php include('inc_header.php');
semaklevel('admin');
if(isset($_GET['appointmentid'])){
  $appointmentid = $_GET['appointmentid'];
}else{
 echo "<script> alert('Appointment ID required.');
   window.location.replace('urus_senarai_janjitemu.php'); </script>"; die();
}
if(isset($_GET['action']) && isset($_GET['attendanceid'])){
  $attendanceid = $_GET['attendanceid'];
  $action = $_GET['action'];
  if($action == 'attend' || $action == 'absent'){
    $sql = "UPDATE attend SET status = '$action' WHERE attendanceid = $attendanceid";
    $result = mysqli_query($db, $sql) OR die("<pre>$sql</pre>" . mysqli_error($db));
    echo "<script> alert('Attendance status successfully updated.'); </script>";
   }elseif($action == 'delete'){
    $sql = "DELETE FROM attend WHERE attendanceid = $attendanceid";
    $result = mysqli_query($db, $sql) OR die("<pre>$sql</pre>" . mysqli_error($db));
    echo "<script> alert('Patient successfully unregistered from the appointment.'); </script>";
   }
   echo "<script>window.location.replace('urus_kehadiran.php?appointmentid=$appointmentid');</script>";
}  ?>
<h1 style="font-size:30px">Appointment Attendance Record</h1>
<?php $sql = "SELECT a.*, p.* FROM appointment a
  LEFT JOIN manager p on a.managerid = p.managerid WHERE appointmentid = $appointmentid LIMIT 1";
$result = mysqli_query($db, $sql) OR die("<pre>$sql</pre>" . mysqli_error($db));
if(mysqli_num_rows($result) > 0){
  $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
   $treatment = $row['treatment'];
   $detail = $row['detail'];
   $place = $row['place'];
   $point = $row['point'];
   $managersname = $row['managersname'];
   $date = date("j M Y, g:i A", strtotime($row['date']));
   $image = $row['image'];
   if(!empty($image)){
     $img = "<img class='image' src='image/$image' width='80%'>";
   }else{
     $img = "No image.";
   }
   echo "<table width='100%' align='center' border='0' cellspacing='0'><tr>
     <td width='200'>$img</td>
     <td valign='top'><h2 class='treatment'>$treatment</h2>Date : $date <br>Place : $place <br>Manager : $managersname
     <br><br>
     <a class='button' href='urus_kiosk.php?appointmentid=$appointmentid' target='_blank'>Self Check-In Kiosk</a>
     <a class='button' href='javascript:void(0);' onclick='printcontent(&quot;printcontent&quot;)'>Print</a>
     </td>
     </tr></table>";
   echo "<h2>List of Patients</h2>";
$sql = "SELECT h.*, p.*, a.* FROM attend h
  LEFT JOIN patient p on p.patientid = h.patientid
  LEFT JOIN appointment a on a.appointmentid = h.appointmentid
  WHERE h.appointmentid = $appointmentid ORDER BY attendanceid DESC";
$result = mysqli_query($db, $sql) OR die("<pre>$sql</pre>" . mysqli_error($db));
$total = mysqli_num_rows($result);
 if($total > 0){
   echo "Total : $total<br><table class='table-data' border='1' cellspacing='0'>
     <tr>
      <th width='20'>No.</th> <th>Name</th>
      <th width='200'>Booking Time</th> <th width='100'>Attendance</td>
      <th width='200'>Action</td>
     </tr>";
   $counter = 1;
   while($row = mysqli_fetch_array($result, MYSQLI_ASSOC)){
    $attendanceid = $row['attendanceid'];
    $patientid = $row['patientid'];
    $patientsname = $row['patientsname'];
    $date = date("j M Y, g:i A", strtotime($row['date']));
    $status = $row['status'];
    if ($status == 'attend') {
      $status_text = 'Attended';
    } elseif ($status == 'absent') {
      $status_text = 'Absent';
    } else {
      $status_text = 'Not Confirmed';
    }
    echo "<tr>
      <td>$counter</td> <td>$patientsname ($patientsname)</td>
      <td>$date</td> <td>$status_text</td>
      <td align='center'>
       <a href='?appointmentid=$appointmentid&attendanceid=$attendanceid&action=present'>Attended</a> |
       <a href='?appointmentid=$appointmentid&attendanceid=$attendanceid&action=absent'>Absent</a> |
       <a href='javascript:void(0);' onclick='deletethis($attendanceid)' >Delete Booking</a>
      </td> </tr>";
    $counter = $counter + 1;
   }
   echo "</table>";
 }else{
   echo "No patients have booked.";
 }
}else{
 echo "Appointment not found.";
} ?>
<script>
function deletethis(val) {
 if (confirm("Are you sure?") == true) {
  window.location.replace(window.location.href + '&action=delete&attendanceid=' + val);
 }
}
</script>
<?php include('inc_footer.php'); ?>