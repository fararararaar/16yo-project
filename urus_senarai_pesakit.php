<?php include('inc_header.php');
semaklevel('admin');

if(isset($_GET['delete'])){
  $patientid = $_GET['delete'];

  $sql = "DELETE FROM patient WHERE patientid = '$patientid' ";
  $result = mysqli_query($db, $sql) OR die("<pre>$sql</pre>" . mysqli_error($db));
  echo "<script> alert('Patient account successfully removed.');
   window.location.replace('urus_senarai_pesakit.php'); </script>"; die();
}

if(isset($_POST['appointmentid']) && isset($_POST['book'])){
  $appointmentid = $_POST['appointmentid'];
  foreach ($_POST['book'] as $patientid) {
   $sql = "INSERT IGNORE INTO attend (patientid, appointmentid)
    VALUES ('$patientid', '$appointmentid')";
   $result = mysqli_query($db, $sql) OR die("<pre>$sql</pre>" . mysqli_error($db));
  }
  echo "<script> alert('This patient has been registered.');
  window.location.replace('urus_senarai_pesakit.php');</script>";
}

$input_a = '';
$q = '';
if(isset($_POST['search'])){
  $input_a = $_POST['input_a'];
  if(!empty($input_a)){
    $q .= "WHERE p.patientid LIKE '%$input_a%' ";
  }
}
?>
<h1 style="font-size:30px">Manage Patients</h1>
<a class='button' href="urus_borang_pesakit.php">Add New Patient</a> <br><br>
<form method='POST' action=''>
<input type='text' name='input_a' value='<?php echo $input_a; ?>' placeholder='Patient ID'>
<input type='submit' name='search' value='Search'>
<input type='submit' name='reset' value='Reset'>
</form>
<hr>

<?php
$sql = "SELECT p.*, COUNT(h.patientid) as totalappointments FROM patient p
 LEFT JOIN attend h ON p.patientid = h.patientid
 $q
 GROUP BY patientid ORDER BY p.patientsname ASC";
 
$result = mysqli_query($db, $sql) OR die("<pre>$sql</pre>" . mysqli_error($db));
$total = mysqli_num_rows($result);
if($total > 0){
  echo "Total : $total<br>";
?>
<form action='' method='POST'>
<table class='table-data' border='1' cellpadding='4' cellspacing='0'>
  <tr>
   <th align='left' width='50'>Book</th> <th align='left'>Patient ID</th>
   <th align='left'>Patient's Name</th> <th align='left'>Registration</th>
   <th align='center' width='150'>Action</th>
  </tr>
<?php
 while($row = mysqli_fetch_array($result, MYSQLI_ASSOC)){
  $patientid = $row['patientid'];
  $patientsname = $row['patientsname'];
  $totalappointments = $row['totalappointments'];
  echo "<tr><td align='center'><input type='checkbox' name='book[]' value='$patientid'></td>
   <td>$patientid</td> <td>$patientsname</td> <td align='center'>$totalappointments</td>
   <td align='right'>
    <a href='profil_pesakit.php?patientid=$patientid'>Profile</a> -
    <a href='javascript:void(0);' onclick='deletethis(\"$patientid\")' >Delete</a>
   </td> </tr>";
 } ?>
</table>
<p>
<label>Register Patient for Appointment :</label><br>
<select name='appointmentid' required>
<option value='' disabled selected>Select</option>
<?php
$sql = "SELECT * FROM appointment ORDER BY treatment";
$result = mysqli_query($db,$sql);
while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)){
 $appointmentid = $row['appointmentid'];
 $treatment = $row['treatment'];
 echo "<option value='$appointmentid'>$treatment</option>";
}
?>
</select>
</p>
<p> <input type="submit" value="Register"></p>
</form>
<?php
}else{
 echo "No data yet.";
} ?>
<script>
function deletethis(val){
 if (confirm("Delete?") == true) {
  window.location.replace('urus_senarai_pesakit.php?delete='+val);
 }
}
</script>
<?php include('inc_footer.php'); ?>