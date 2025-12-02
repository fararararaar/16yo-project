<?php
# Sambung akses session pesakit semasa
session_start();
# Hapuskan semua pembolehubah dalam session
session_unset();
# Hapuskan keseluruhan session pesakit
session_destroy();

# Paparkan mesej berjaya dan bawa pesakit ke halaman utama
echo "<script>
   alert('Logout successful.');
   window.location.replace('index.php');
 </script>";
?>
