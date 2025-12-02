<?php include('inc_header.php');

if(isset($_POST['accountid']) && isset($_POST['password'])){

  $accountid = trim(strtolower($_POST['accountid']));
  $password = trim($_POST['password']);
  $level = $_POST['level'];

  if($level == 'user'){
    $dbname = 'patient';
    $medan_id = 'patientid';
    $medan_name = 'patientsname';
  }else{
   $dbname = 'manager';
   $medan_name = 'managersname';
   $medan_id = 'managerid';
   $level = 'admin';
  }

  $sql = "SELECT * FROM $dbname WHERE $medan_id='$accountid' AND password='$password' LIMIT 1";
  $result = mysqli_query($db, $sql) OR die("<pre>$sql</pre>" . mysqli_error($db));

  if(mysqli_num_rows($result) > 0){
    while($row = mysqli_fetch_array($result, MYSQLI_ASSOC)){

     $_SESSION['patientid'] = $row[$medan_id];
     $_SESSION['name'] = $row[$medan_name];
     $_SESSION['level'] = $level;

     echo "<script> alert('Login successful.');
     window.location.replace('index.php'); </script>";
     die();
    }
   }else{
    echo "<script>alert('Login unsuccessful. Account ID/password error.'); </script>";
   }
}
?>
<table width='400' height='100%' align='center'>
<tr><td align='center'>
  <h2>Log In</h2>
  <p>No patient account? click <a href='signup.php'>Sign Up</a>.</p>
  <form method="POST" action=''>

   <label>Account ID</label><br>
   <input type="text" name="accountid" required><br><br>
   <label>Password</label><br>
   <input type="password" name="password" required><br><br>

   <label>Access Level</label><br>
   <select name="level">
    <option value="user" selected>Patient</option>
    <option value="admin">Manager</option>
   </select>
   <br><br>
   <input type="submit" name="" value="Log In">
  </form>
 </td></tr>
</table>
<?php
include('inc_footer.php');
?>