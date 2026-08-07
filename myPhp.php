<?php 

class Pet {
   public $name;
   public $hunger = 50;
   public $happiness = 50;
   public $energy = 50;
   public $isAlive = true;

   public function __construct($name){
      $this->name = $name;
   }

   public function limit_stat(){
      if($this->hunger < 0) $this->hunger = 0;
      if($this->hunger > 100) $this->hunger = 100;

      if($this->happiness < 0) $this->happiness = 0;
      if($this->happiness > 0) $this->happiness = 100;

      if($this->energy < 0) $this->energy = 0;
      if($this->energy >100) $this->energy = 100;
   }

   public function check_life(){
      if($this->hunger >=100 || $this->energy <=0){
         $this->isAlive = false;
      }
   }

   public function feed(){
       if(!$this->isAlive){
	  echo $this->name . " sudah mati. Tidak bisa diberi makan!";
	  return;
       }

       if($this->hunger <= 0){
	  echo $this->name . " sudah kenyang dan tidak lapar.";
       }
       else{
	  $this->hunger = $this->hunger - 10;
	  $this-> energy = $this->energy + 10;

	  $this->limit_stat();
	  $this->check_life();
	  echo "Kamu memberi makan " . $this->name;
       }
   }

   public function play(){
       if(!$this->isAlive){
	  echo $this->name . " sudah mati. Tidak bisa diajak main";
          return;
       }

       if($this->energy <= 0){
	   echo $this->name . " terlalu lelah untuk bermain.";
       }
       else{
	 $this->happiness = $this->happiness + 10;
	 $this->hunger = $this->hunger + 10;
	 $this->energy = $this->energy - 10;

	 $this->limit_stat();
	 $this->check_life();
	 echo "Kamu mengajak main " . $this->name;
       }
   }

   public function sleep(){
      if(!$this->isAlive){
         echo $this->name . " sudah mati";
         return;
      }

       $this->energy = $this->energy + 20;
       $this->hunger = $this->hunger + 10;

       $this->limit_stat();
       $this->check_life();
       echo $this->name . " sedang tidur nyenyak...";
   }

   public function get_status(){
	echo "<br>=== STATUS " . $this->name . " ===";
	echo "<br>Kondisi      : " . ($this->isAlive ? "Hidup" : "Mati");
	echo "<br>Kelaparan    : " . $this->hunger;
	echo "<br>Kesenangan   : " . $this->happiness;
	echo "<br>Energi       : " . $this->energy;
	echo "<br>====================";
   }
}
?>

