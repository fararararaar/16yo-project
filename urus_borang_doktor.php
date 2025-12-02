<?php include('inc_header.php');
semaklevel('admin');

# Mode borang, 0 Tambah, 1 Edit.
$edit_data = 0;
# Nilai awal pembolehubah untuk 'value' borang.
$name = "";
# Semak jika ada parameter 'id' di URL.
if(isset($_GET['id'])){

  $id = (int)$_GET['id'];
  $sql = "SELECT * FROM doctor WHERE doctorid = $id LIMIT 1";
  $result = mysqli_query($db, $sql) OR die("<pre>$sql</pre>" . mysqli_error($db));

# Jika doktor ada dalam pangkalan data, set nilai
 if(mysqli_num_rows($result) > 0){
# Nilai $edit_data bukan lagi 0, bermakna mode borang akan digunakan untuk edit
    $edit_data = mysqli_fetch_array($result, MYSQLI_ASSOC);
    $name = $edit_data['doctorsname'];
  }else{
   echo "<script>alert('ID not found.');</script>";
  }
}
# Semak nilai POST daripada borang
if(isset($_POST['name']) && !empty($_POST['name'])){

  $name = mysqli_real_escape_string($db, $_POST['name']);
  if($edit_data){
# Jika mode edit, laksana UPDATE rekod sedia ada
    $sql = "UPDATE IGNORE doctor SET doctorsname='$name' WHERE doctorid=$id";
  }else{
# Jika bukan mode edit, laksana INSERT rekod baru
    $sql = "INSERT IGNORE INTO doctor (doctorsname) VALUES ('$name')";
  }

  $result = mysqli_query($db, $sql) OR die("<pre>$sql</pre>" . mysqli_error($db));
  echo "<script> alert('Saved.');
   window.location.replace('urus_senarai_doktor.php'); </script>";
}
?>
<form method="POST" action="">
<p>
 <label for='name'> Dr.'s Name </label><br>
 <input type='text' name='name' id='name' value='<?php echo $name; ?>'><br>
</p>
<p> <input type="submit" value="Save"></p>
</form>
<hr>
<?php include('inc_footer.php'); ?>