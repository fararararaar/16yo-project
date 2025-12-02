<?php include('inc_header.php');
semaklevel('user-admin');

# Dapatkan id user daripada session
if($level == 'user'){
  $patientid = $_SESSION['patientid'];

}elseif(isset($_GET['patientid'])){
  $patientid = $_GET['patientid'];

}else{
  echo "<script>alert('Incomplete parameters for $level.');
  window.location.replace('urus_senarai_pesakit.php'); </script>";
}

$sql = "SELECT * FROM patient
   LEFT JOIN doctor on doctor.doctorid = patient.doctorid
   WHERE patientid = '$patientid' LIMIT 1";
   
$result = mysqli_query($db, $sql) OR die("<pre>$sql</pre>" . mysqli_error($db));
# Jika janjitemu ditemui, paparkan maklumat janjitemu
if(mysqli_num_rows($result) > 0){
  $row = mysqli_fetch_array($result, MYSQLI_ASSOC);

   $patientid = $row['patientid'];
   $patientsname = $row['patientsname'];
   $group = $row['doctorsname'];

   echo "<div style='float:right; width:170px; height:170px;'>
    <b>Check In QR Code</b>
    <img src='https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=$patientid'
    class='image' alt='QR Code' width='150'> </div>
   <h1 style='font-size:25px'>Patient's Profile</h1>
   <p>Name : $patientsname <br> Doctor : $group</p> ";

}else{
 echo "Patient information not found."; die();
}

echo "<h2>Booked Appointments :</h2>";

# Dapatkan senarai pendaftaran pesakit
$sql = "SELECT * FROM attend h LEFT JOIN appointment a on a.appointmentid = h.appointmentid
 WHERE h.patientid = '$patientid' ";

$result = mysqli_query($db, $sql) OR die("<pre>$sql</pre>" . mysqli_error($db));

# Jika janjitemu ditemui, paparkan maklumat janjitemu
$total = mysqli_num_rows($result);
if($total > 0){
echo "Total Bookings : $total<br>";
echo "* $label_point only counted for verified attendance.<br><br>";
echo "<table class='table-data' border='1' cellspacing='0'>
<tr>
<th width='20'>No.</th>
<th>Appointment</th>
<th width='200'>Date</th>
<th width='60'>$label_point</th>
</tr>";

$counter = 1;
$totalpoints = 0;
while($row = mysqli_fetch_array($result, MYSQLI_ASSOC)){
$appointmentid = $row['appointmentid'];
$appointmentsname = $row['treatment'];
$status = $row['status'];
$date = date("j M Y, g:i A", strtotime($row['date']));

if($status == 'attend'){
$point = $row['point'];
$totalpoints = $totalpoints + $point;
}else{
$point = '-';
}
echo "<tr>
<td>$counter</td>
<td><a href='papar_janjitemu.php?
id=$appointmentid'>$appointmentsname</a></td>
<td>$date</td>
<td align='center'>$point</td>
</tr>";
$counter = $counter + 1;
}
echo "<tr>
<td colspan='3' align='right'>
<b>Total $label_point</b>: </td>
<td align='center'>$totalpoints</td>
</tr>
</table>";
}else{
echo "-";
}
?>
<script>
// kod skrip fungsi tanya pengesahan
function deletethis(val) {
if (confirm("Are you sure?") == true) {
window.location.replace('urus_senarai_janjitemu.php?delete='+val);
}
}
</script>
<?php include('inc_footer.php'); ?>