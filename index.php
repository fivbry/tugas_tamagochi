<?php

require("myPhp.php");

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
	    height: 300px;
            background-color: lightgrey;
            border-radius: 15px;
            padding: 15px;
            font-size: 20px
            }
      </style>
   </head>
   <body>
     <div id="monitor">
        <?php

        if(isset($_POST['feed'])){
		$_SESSION['cupang']->feed();
	}
	if(isset($_POST['play'])){
		$_SESSION['cupang']->play();
	}
	if(isset($_POST['sleep'])){
		$_SESSION['cupang']->sleep();
	}

	if(isset($_POST['reset'])){
		unset($_SESSION['cupang']);
		$_SESSION['cupang'] = new Pet("El Hendry");
		echo "Kehidupan baru telah dimulai <br>";
	}

	$_SESSION['cupang']->get_status();
	?>
     </div>
     <form method="POST">
	<button type="submit" name="feed">Beri Makan</button>
	<button type="submit" name="play">Ajak Main</button>
	<button type="submit" name="sleep">Suruh Tidur</button>

	<br><br>
	<button type="submit" name="reset" style="backgroud-color: #ff4c4c; color white">Mulai Ulangg (Reset)</button>
    </form>
   </body>
</html>
