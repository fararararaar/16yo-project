<?php include('inc_header.php');

$input_a = '';
$q = '';
if(isset($_POST['search'])){
  $input_a = $_POST['input_a'];
  if(!empty($input_a)){
    $q = "WHERE appointment.treatment LIKE '%$input_a%' ";
  }
} ?>
<h2 class='treatment'>All Appointments</h2>
<p>Arrangement is based on dates, from the earliest to the latest.</p>
<div align='center'> 
 <form method='POST' action=''>
 <input type='text' name='input_a' value='<?php echo $input_a; ?>' placeholder='Name'>
 <input type='submit' name='search' value='Search'> <input type='submit' name='reset' value='Reset'>
 </form>
</div>
<hr>
<div class='row'>
<?php
# Dapatkan semua janjitemu atau berdasarkan carian pesakit
 $sql = "SELECT
 * FROM appointment $q
ORDER BY appointmentid DESC";
 $result = mysqli_query($db, $sql) OR die("<pre>$sql</pre>" . mysqli_error($db));
 if(mysqli_num_rows($result)
> 0){
   echo "<table class='table-data' align='center' border='1' cellspacing='0'>
    <tr> <th width='20'>No.</th> <th>Appointment</th> <th width='200'>Poster</th> </tr>";

   $counter = 1;
   while($row = mysqli_fetch_array($result, MYSQLI_ASSOC)){
    $id = $row['appointmentid'];
    $treatment = $row['treatment'];

    $place = $row['place'];
    $point = $row['point'];
    $date = date("j M Y, g:i A", strtotime($row['date']));


    $image = $row['image']; 
if(!empty($image)){
      $img = "<img class='image' src='image/$image' width='100%'>";
    }else{
     $img = "No image.";
    }
    echo "<tr>
      <td>$counter</td>
      <td>
<b>$treatment</b> <br><br>Date : $date <br>
       Place : $place<br> Reward : $point $label_point<br><br>

       <a class='button'  href='papar_janjitemu.php?id=$id'>View</a>
</td> <td>$img
</td>
    </tr>";
    $counter += 1;
   }
   echo "</table>";
 }else{
   echo "-";
 } ?>
</div>
<?php include('inc_footer.php'); ?>
