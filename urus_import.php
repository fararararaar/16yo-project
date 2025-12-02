<?php include('inc_header.php');
semaklevel('admin');

if(isset($_FILES["import"])){
  if(!file_exists($_FILES['import']['tmp_name'])) {
    echo "<script> alert('Please choose the file you want to import.');
    window.location.replace('urus_import.php'); </script>";
  }
  $counter = 0;
  $file = fopen($_FILES["import"]["tmp_name"], 'rb');

  if($_POST['type']=='patient'){

    while (($line = fgetcsv($file, 50, ",")) !== FALSE) {
     if(count($line) == 4){
       $patientid = trim($line[0]);
       $password = trim($line[1]);
       $name = trim($line[2]);
       $doctorid = trim($line[3]);
       $sql = "INSERT IGNORE INTO patient (patientid, password, name, doctorid)
           VALUES ('$patientid', '$password', '$name', $doctorid)";
       $result = mysqli_query($db, $sql) OR die("<pre>$sql</pre>" . mysqli_error($db));
       $counter += 1; # Tambah 1 ke nilai counter
      }
     }
    }else{
     while (($line = fgetcsv($file, 50, ",")) !== FALSE) {
      $doctorsname = trim($line[0]);
      if(!empty($doctorsname) && count($line)==1){
# Masukkan teks tersebut ke pangkalan data
        $sql = "INSERT IGNORE INTO doctor (doctorsname) VALUES ('$doctorsname')";
        $result = mysqli_query($db, $sql) OR die("<pre>$sql</pre>" . mysqli_error($db));
        $counter += 1; # Tambah 1 ke nilai counter
      }
     }
    }

    fclose($file);
    echo "<script>alert('$counter data records have been processed. If the value already exists in the database, it has been ignored.');
            window.location.replace('urus_import.php'); </script>";
   } ?>

   <h1 style="font-size:30px">Import Data</h1>
   <form method="POST" action="" enctype="multipart/form-data">
   <p>
    <input type="radio" id="patient" name="type" value="patient" required>
    <label for="patient">Patient</label><br>
    <input type="radio" id="doctor" name="type" value="doctor" required>
    <label for="doctor"><?php echo $label_doctor; ?></label><br>
   </p>
   <p>
    <label for='import'>Select a file to import (CSV format only)</label><br>
    <input type="file" name='import' accept='.csv' required>
   </p>
   <p><input type="submit" value="Import"></p>
   </form>
   <?php include('inc_footer.php'); ?>
 