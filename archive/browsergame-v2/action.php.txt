<?php include("top.php"); 
if(isset($_SESSION["name"])) {  ?>
<h3>Aktionen</h3>
<center>
<a href="bau.php">Ein Haus bauen</a><br>
<a href="eisen.php">Eisen abbauen</a><br>

</center>
<?php }  else {
?>
Bitte erst einloggen, <a href="log/index.php">hier</a>.
<?php } ?>
<?php include("unten.php"); ?>