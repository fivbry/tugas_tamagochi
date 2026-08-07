<?php
// 1. Panggil class-nya dulu
require("myPhp.php");

// 2. Baru mulai session
session_start();

if(!isset($_SESSION['cupang'])){
        $cupang = new Pet("El Hendry");
        $_SESSION['cupang'] = $cupang;
}
?>
<!DOCTYPE html>
<html>
   <head>
      <title>Tamagochi</title>
      <style>
         #monitor {
            width: 300px;
            /* Pakai min-height agar kotaknya bisa memanjang ke bawah kalau teksnya banyak */
            min-height: 300px; 
            background-color: lightgrey;
            border-radius: 15px;
            padding: 15px;
            font-size: 20px;
            margin-bottom: 15px;
         }
         .btn {
            padding: 8px 12px;
            font-size: 16px;
            cursor: pointer;
         }
      </style>
   </head>
   <body>
     
     <!-- KOTAK MONITOR -->
     <div id="monitor">
        <?php
        // Cek tombol yang ditekan
        if(isset($_POST['feed'])){
                $_SESSION['cupang']->feed();
        }
        if(isset($_POST['play'])){
                $_SESSION['cupang']->play();
        }
        if(isset($_POST['sleep'])){
                $_SESSION['cupang']->sleep();
        }
        
        // Cek jika tombol reset ditekan
        if(isset($_POST['reset'])){
                unset($_SESSION['cupang']); // Hapus cupang lama
                $_SESSION['cupang'] = new Pet("El Hendry"); // Buat cupang baru
                echo "Kehidupan baru telah dimulai! ✨<br>";
        }

        // Tampilkan status cupang saat ini
        $_SESSION['cupang']->get_status();
        ?>
     </div>

     <!-- TOMBOL-TOMBOL AKSI -->
     <form method="POST">
        <button type="submit" name="feed" class="btn">Beri Makan</button>
        <button type="submit" name="play" class="btn">Ajak Main</button>
        <button type="submit" name="sleep" class="btn">Suruh Tidur</button>
        
        <br><br>
        
        <!-- INI TOMBOL RESETNYA, PASTIKAN ADA DI SINI -->
        <button type="submit" name="reset" class="btn" style="background-color: #ff4c4c; color: white; border: none; border-radius: 5px;">Mulai Ulang (Reset)</button>
     </form>

   </body>
</html>
