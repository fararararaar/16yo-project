<?php include('inc_header.php');

# Semak jika ada parameter 'id' di URL.
if(isset($_GET['id'])){
  $id = $_GET['id'];
}else{
  echo "<script> alert('Appointment ID required.');
   window.location.replace('senarai_janjitemu.php');
  </script>";
  die();
}

$sql = "SELECT * FROM appointment WHERE appointmentid = $id LIMIT 1";
$result = mysqli_query($db, $sql) OR die("<pre>$sql</pre>" . mysqli_error($db));

# Jika janjitemu ditemui, paparkan maklumat janjitemu 
if(mysqli_num_rows($result) > 0){
    $row = mysqli_fetch_array($result, MYSQLI_ASSOC);

     $id = $row['appointmentid'];
     $treatment = $row['treatment'];
     $detail = $row['detail'];
     $place = $row['place'];
     $date = date("j M Y, g:i A", strtotime($row['date']));

     if(semakmasa($row['date'])){
       $button_book = "<a class='button' href='sertai_janjitemu.php?id=$id&action=add'>Book</a>";
     }else{
       $button_book = "Appointment has ended.";
     }
     
     $image = $row['image'];
     if(!empty($image)){
      $img = "<img class='image' src='image/$image' width='30%'>";
     }else{
      $img = "No image.";
     }
     echo "<div style='text-align:center'>
     <h1 style='font-size:30px; color: #000000'>$treatment</h1>
     $img <br><br>
     <p>$detail</p>
     <p>Date<br> <b>$date</b></p>
     <p>Place<br> <b>$place</b></p>
     $button_book
</div>";
}else{
 echo "Appointment not found.";
}
include('inc_footer.php'); ?>
