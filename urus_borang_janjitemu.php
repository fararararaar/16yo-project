<?php include('inc_header.php');
semaklevel('admin');

$treatment = $detail = $date = $place = $point = $image = $managerid = "";
$edit_data = 0;

if(isset($_GET['appointmentid'])){

  $id = $_GET['appointmentid'];
  $sql = "SELECT * FROM appointment WHERE appointmentid = $id LIMIT 1";
  $result = mysqli_query($db, $sql) OR die("<pre>$sql</pre>" . mysqli_error($db));

  if(mysqli_num_rows($result) > 0){

    $edit_data = mysqli_fetch_array($result, MYSQLI_ASSOC);
    $treatment = $edit_data['treatment'];
    $detail = $edit_data['detail'];
    $place = $edit_data['place'];
    $point = $edit_data['point'];
    $image = $edit_data['image'];
    $date = date("Y-m-d H:i:s",strtotime($edit_data['date']));

  }else{
   echo "<script>alert('Appointment ID not found.');
     window.location.replace('urus_senarai_janjitemu.php');</script>";
  }
}

# Semak nilai POST daripada borang
if(isset($_POST['treatment']) && !empty($_POST['treatment'])){

  $treatment = mysqli_real_escape_string($db, $_POST['treatment']);
  $detail = mysqli_real_escape_string($db, $_POST['detail']);
  $place = $_POST['place'];
  $point = $_POST['point'];
  $date = date("Y-m-d H:i:s", strtotime($_POST['date']));
  $managerid = $_SESSION['patientid'];

   if(isset($_FILES['image']) && file_exists($_FILES['image']['tmp_name'])){

   $i = $_FILES['image'];
   $file_size = $i['size'];
   $file_tmp = $i['tmp_name'];
   $file_name = explode('.', $i['name']);
   $file_ext = strtolower(end($file_name));
# Sistem terima format yang dinyatakan ini sahaja

   $ext = array('jpeg','jpg','png','bmp','gif');
   if(in_array($file_ext, $ext)){
    $location = __DIR__ . '/image/';
    if(!empty($image) && file_exists($location.$image)){
      unlink($location.$image);
    }
    $newname = strtotime('now').'.'.$file_ext;
    if(move_uploaded_file($file_tmp, $location.$newname)){
      $image = $newname;
    }
   }
  }

  if($edit_data){
   $sql = "UPDATE appointment SET treatment='$treatment', detail='$detail', date='$date',
   place='$place', image='$image', point='$point'
   WHERE appointmentid=$id";
  }else{
   $sql = "INSERT INTO appointment (treatment, detail, date, place, image, point, managerid)
    VALUES ('$treatment', '$detail', '$date', '$place', '$image', '$point', '$managerid')";
  }

  $result = mysqli_query($db, $sql) OR die("<pre>$sql</pre>" . mysqli_error($db));
  echo "<script>alert('Appointment saved.');
  window.location.replace('urus_senarai_janjitemu.php'); </script>";
  
} ?>

<a class='button' href="urus_senarai_janjitemu.php">To the Appointment List</a> <br><br>
<form method='POST' action='' enctype='multipart/form-data'>
<table align='center' width='100%' border='0' cellspacing='0' cellpadding='5'>
 <tr>
  <td valign='top' width="50%">
   <p> <label>Appointment's Name</label><br>
    <input type='text' name='treatment' value='<?php echo $name; ?>' required>
   </p>
   <p><label>Details</label><br>
    <textarea type='text' name='detail' rows="4" cols="30"><?php echo $detail; ?></textarea>
   </p>
   <p><label>Date & Time</label><br>
    <input type='datetime-local' name='date' value='<?php echo $date; ?>'>
   </p>
   <p><label>Place</label><br>
    <input type='text' name='place' value='<?php echo $place; ?>'>
</p>
<p><label><?php echo $label_point; ?></label><br>
<input type='number' name='point' value='<?php echo $point; ?>'><br>
    <span class="nota">*Reward patients when attendance is confirmed.</span>
   </p>
  </td>  
  <td valign='top'> <h3>Appointment Picture / Poster</h3>
  <?php if(!empty($image)){
    echo "<img src='image/$image' alt='Appointment poster' width='100%'>";
   }else{
    echo "No images yet.";
   } ?>
   <p><label for='image'>Upload Image</label><br>
    <input type="file" name='image' id='image'>
   </p>
  </td>
 </tr>
 <tr>
  <td colspan="2" align="center">
   <p><input type='submit' value='Save'></p>
  </td>
 </tr>
</table>
</form>
<?php include('inc_footer.php'); ?>


