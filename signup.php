<?php include('inc_header.php');
# Pembolehubah untuk menyimpan input pesakit
$patientid = $name = $password = $doctorid = '';
# String untuk simpan mesej ralat
$error = '';

if(isset($_POST['patientid'])){
    
  $patientid = trim($_POST['patientid']);
  $password = trim($_POST['password']);
  $name = trim($_POST['name']);
  $doctorid = $_POST['doctorid'];

# Semak supaya username tiada simbol khas
  if(preg_match('/[^a-zA-Z0-9]+/', $patientid)){
    $error .= "Patient ID cannot use symbols. ";
  }
# Semak supaya semua maklumat sudah diisi (tidak empty)
  if(empty($name) || empty($patientid) || empty($password)){
    $error .= "Please fill in all the spaces. ";
  }
# Dapatkan bilangan aksara pesakit
  $id_lenght = strlen($patientid);
# Had atas untuk panjang idpesakit
  if($id_lenght > 5){
    $error .= "ID is too long. Max 5 characters. ";
  }
# Had bawah untuk panjang idpengguna
  if($id_lenght < 5){
    $error .= "ID is too short. Min 5 characters. ";
  }
# Had bawah untuk password
  $password_lenght = strlen($password);
  if($password_lenght < 6){
    $error .= "Password is too short. Min 6 characters. ";
  }
# Semak jika ID sudah wujud dalam database
  $sql = "SELECT * FROM patient WHERE patientid='$patientid' LIMIT 1";
  $result = mysqli_query($db, $sql) OR die("<pre>$sql</pre>" . mysqli_error($db));

  if(mysqli_num_rows($result) > 0){
    $error .= "ID ($patientid) already taken, please select a different ID.";
  }
# Jika tiada error, teruskan pendaftaran
  if(empty($error)){
    $sql = "INSERT INTO patient (patientid, password, patientsname, doctorid)
    VALUES ('$patientid', '$password', '$patientsname', $doctorid)";
    $result = mysqli_query($db, $sql) OR die("<pre>$sql</pre>" . mysqli_error($db));
    echo "<script>
          alert('Created. Please Log In using your ID ($patientid).');
          window.location.replace('login.php'); </script>";
     die();
  }else{
   echo "<script>alert('$error');</script>";
  }
 }
 ?>
 <table width='400' height='100%' align='center'>
 <tr>
 <td align='center'>
  <h2>Create Account</h2>
  <p>Already have an account? click <a href='login.php'>Log In</a></p>
  <form method='POST' action=''>
   <label>Patient ID</label><br>
   <input type="text" name="patientid" value='<?php echo $patientid; ?>' required><br><br>
   <label>Password</label><br>
   <input type="password" name="password" value='<?php echo $password; ?>' required><br><br>
   <label>Name</label><br>
   <input type="text" name="name" value='<?php echo $name; ?>' required><br>
   <p>
   <label><?php echo $label_doctor; ?></label><br>
   <select name='doctorid' required>
   <option value='' disabled selected>Select</option>
   <?php
# Dapatkan senarai doktor untuk dijadikan dropdown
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
   }
   ?>
   </select>
   </p>
   <input type="submit" name='signup' value="Create">
  </form>
</td>
</tr>
</table>

<?php include('inc_footer.php'); ?>