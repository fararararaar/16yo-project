<?php include('inc_header.php');
semaklevel('admin');
# Semak jika ada parameter 'delete' di URL.
if(isset($_GET['delete'])){
  $doctorid = $_GET['delete'];
  $sql = "DELETE FROM doctor WHERE doctorid = $doctorid ";
  $result = mysqli_query($db, $sql) OR die("<pre>$sql</pre>" . mysqli_error($db));
  echo "<script> alert('Deleted.');
   window.location.replace('urus_senarai_doktor.php'); </script>"; die();
} ?>
<h1 style="font-size:30px">Manage <?php echo $label_doctor; ?></h1>
<a class='button' href="urus_borang_doktor.php">Add <?php ?> New Doctor</a> <br><br>
<?php
$sql = "SELECT k.*, COUNT(p.patientid) as totalpatients FROM doctor k
 LEFT JOIN patient p ON p.doctorid = k.doctorid
 GROUP BY k.doctorid ORDER BY doctorsname";
$result = mysqli_query($db, $sql) OR die("<pre>$sql</pre>" . mysqli_error($db));
$total = mysqli_num_rows($result);

if($total > 0){
  echo "Total : $total<br>";
  echo "<table class='table-data' border='1' cellpadding='4' cellspacing='0'>
   <tr><th align='left'>Doctor's Name</td>
    <th align='center' width='150'>Action</td></tr>";

  while($row = mysqli_fetch_array($result, MYSQLI_ASSOC)){
   $id = $row['doctorid'];
   $name = $row['doctorsname'];
   $totalpatients = $row['totalpatients'];
   echo "<tr>
    <td>$name ($totalpatients patient)</td>
    <td align='right'>
     <a href='urus_borang_doktor.php?id=$id'>Edit</a> -
     <a href='javascript:void(0);' onclick='deletethis($id)' >Delete</a>
    </td>
  </tr>";
  }
  echo "</table>";
}else{
  echo "No data yet.";
} ?>
<script>
function deletethis(val){
 if (confirm("Delete?") == true) {
  window.location.replace('urus_senarai_doktor.php?delete='+val);
 }
}
</script>
<?php include('inc_footer.php'); ?>