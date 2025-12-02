<?php include('inc_header.php');
semaklevel('admin');
# Fungsi Delete janjitemu
if(isset($_GET['delete'])){
$appointmentid = $_GET['delete'];
$sql = "SELECT * FROM appointment WHERE appointmentid = $appointmentid LIMIT 1";
$result = mysqli_query($db, $sql) OR die("<pre>$sql</pre>" . mysqli_error($db));
if(mysqli_num_rows($result) > 0){
while($row = mysqli_fetch_array($result, MYSQLI_ASSOC)){
# Semak jika imej aktiviti ada, delete gambar dulu
$image = $row['image'];
$file = __DIR__ . '/image/'.$image;
if(!empty($image) && file_exists($file)){
unlink($file);
}
}
# Delete janjitemu dari pangkalan data
$sql = "DELETE FROM appointment WHERE appointmentid = $appointmentid";
$result = mysqli_query($db, $sql) OR die("<pre>$sql</pre>" . mysqli_error($db));
echo "<script> alert('Appointment removed.');
window.location.replace('urus_senarai_janjitemu.php'); </script>"; die();
}
}
$input_a = '';
$q = '';
if(isset($_POST['search'])){
  $input_a = $_POST['input_a'];
  if(!empty($input_a)){
    $q .= "WHERE a.treatment LIKE '%$input_a%' ";
  }
} ?>
<h1 style="font-size:30px">Manage Appointments</h1>
<a class='button' href="urus_borang_janjitemu.php">Add New Appointment</a>
<br><br> 
 <form method='POST' action=''>
 <input type='text' name='input_a' value='<?php echo $input_a; ?>' placeholder='Appointment's Name'>
 <input type='submit' name='search' value='Search'> <input type='submit' name='reset' value='Reset'>
 </form>

<hr>

<?php
 $sql = "SELECT a.appointmentid, a.*, p.managersname,
COUNT(h.appointmentid) as totalpatients FROM appointment a
LEFT JOIN attend h on h.appointmentid = a.appointmentid
LEFT JOIN manager p on p.managerid = a.managerid $q
GROUP BY a.appointmentid ORDER BY a.appointmentid DESC";
 $result = mysqli_query($db, $sql) OR die("<pre>$sql</pre>" . mysqli_error($db));
# Dapatkan jumlah bilangan janjitemu
$total = mysqli_num_rows($result);
# Counter untuk nombor bilangan di table
$counter = 1;
 if($total > 0){
   echo "Total : $total<br><table class='table-data' align='center' border='1' cellspacing='0'>
    <tr> <th width='20'>No.</th><th>Appointment</th><th width='200'>Image</th><th align='center' width='100'>Action</th> </tr>";

   
   while($row = mysqli_fetch_array($result, MYSQLI_ASSOC)){
    $appointmentid = $row['appointmentid'];

    $treatment = $row['treatment'];
$image = $row['image'];
    $place = $row['place'];
    $managersname = $row['managersname'];
$totalpatients = $row['totalpatients'];
    $date = date("j M Y, g:i A", strtotime($row['date']));
if(!semakmasa($date)){
    $date = $date." (End)";
}
    if(!empty($image)){
      $img = "<img src='image/$image' width='100%'>";
    }else{
     $img = "No image.";
    }
    echo "<tr>
      <td>$counter</td>
      <td
><b>$treatment</b> <br><br>
Date : $date <br>

       Place : $place <br> Manager : $managersname <br><br>
       Booked : $totalpatients patient
      </td>
      <td>$img</td>
    <td
    align='center'> 
<a href='urus_kehadiran.php?appointmentid=$appointmentid'>Attendance 
Record</a> <br><br>
     <a href='urus_borang_janjitemu.php?
appointmentid=$appointmentid'>Edit</a>
     <br>
     <a href='
javascript:void(0);'
  onclick='deletethis($appointmentid)' >Delete</a>
     </td>
     </
tr>";
   $counter = $counter + 1;
  }
echo "</table>";
}else{
echo "-";
}
?>
<script>
function deletethis(val) {
if (confirm("Are you sure?") == true) {
window.location.replace('urus_senarai_janjitemu.php?delete='+val);
}
}
</script>
<?php include('inc_footer.php'); ?>
  