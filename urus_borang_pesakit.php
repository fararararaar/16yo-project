<?php include('inc_header.php');
semaklevel('admin');
# Nilai awal pembolehubah untuk 'value' dalam borang.
$patientid = $password = $name = $doctorid = "";
# Semak nilai POST daripada borang
if(isset($_POST['patientid'])){
  $patientid = trim($_POST['patientid']);
  $password = trim($_POST['password']);
  $name = trim($_POST['name']);
  $doctorid = $_POST['doctorid'];

  $sql = "INSERT IGNORE INTO patient (patientid, password, patientsname, doctorid)
      VALUES ('$patientid', '$password', '$name', $doctorid)";
  $result = mysqli_query($db, $sql) OR die("<pre>$sql</pre>" . mysqli_error($db));
  echo "<script> alert('Saved.');
    window.location.replace('urus_senarai_pesakit.php'); </script>";
} ?>
<h1 style="font-size:30px">Patient Data Form</h1>
<form method="POST" action="">
<p><label>Patient ID</label><br>
 <input type='text' name='patientid' value='<?php echo $patientid; ?>' required><br>
</p>
<p><label>Password</label><br>
 <input type='password' name='password' value='<?php echo $patientid; ?>' required><br>
</p>
<p><label>Name</label><br>
 <input type='text' name='name' value='<?php echo $name; ?>' required><br>
</p>
<p><label><?php echo $label_doctor; ?></label><br>
<select name='doctorid' required>
<option value='' disabled selected>Select</option>
<?php
$sql = "SELECT * FROM doctor ORDER BY doctorsname";
$result = mysqli_query($db,$sql);
while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)){
 $rowdoctor = $row['doctorid'];
 $doctorsname = $row['doctorsname'];
 if($doctorid == $rowdoctor){
   $selected = "selected";
 }else{
   $selected = "";
 }
 echo "<option $selected value='$rowdoctor'>$doctorsname</option>";
} ?>
</select>
</p>
<p> <input type="submit" value="Save"></p>
</form>
<?php include('inc_footer.php'); ?>