<?php include('inc_header.php'); ?>
<h2>E-Attendance Bahgia Dental</h2>
<hr>
<h2>Latest Appointments</h2>
<div class='row' style='text-align:center;'>
<?php
 # Dapatkan janji temu terkini untuk dipaparkan
 $sql = "SELECT * FROM appointment
 ORDER BY appointmentid DESC LIMIT 4";

 $result = mysqli_query($db, $sql) OR die("<pre>$sql</pre>" . mysqli_error($db));

 if(mysqli_num_rows($result) > 0){
  while($row = mysqli_fetch_array($result)){
   $appointmentid = $row['appointmentid'];
   $treatment = $row['treatment'];
   $image = $row['image'];
    
   if(!empty($image)){
     $img = "<img class='image' src='image/$image' height='200%' width='100%'>";
    }else{
     $img = "No image.";
    }

    echo "<table class='column' width='32%' border='0' cellspacing='0' cellpadding='4'>
     <tr><td align='center' height='50'><strong>$treatment</strong></td></tr>
     <tr><td align='center' height='115'>$img</td></tr>
     <tr><td align='center'><a class='button' href='papar_janjitemu.php?id=$appointmentid'>View</a></td></tr>
     </table>";
   }
  }else{
   echo "No appointments have been scheduled yet.";
  }
 ?>
 </div>
 <hr>
 View all appointments <a href='senarai_janjitemu.php'>here.</a>

 <?php include('inc_footer.php'); ?>