<?php 
include("top.php"); 
if(isset($_SESSION["name"])) { ?>
<?php
$id=1;
// Historische Datenbank-Zugangsdaten für die Archivfassung entfernt.
mysql_select_db("browsergame") or die ("Datenbank nicht gefunden");


$zeit = time();
?>
<?php

function gebbau()
{
	if(ausgabe("haus_zeit")==0){
	global $id;
	$zeit=time() + 600;
	mysql_query("UPDATE spieler SET haus_zeit = $zeit WHERE name = '$_SESSION[name]'");
	return "Dein Haus wird Gebaut";
}
}
if(isset($_POST["geb"]))

{
	echo gebbau();
}

function geb_fertig_haus()
{
   $rest = ausgabe("haus_zeit") - time();

   if($rest<0)
   {
   	if(ausgabe("haus_zeit")>0)
   	{ 
   	global $id;
   	mysql_query("UPDATE spieler SET haus = haus + 1 , haus_zeit = 0 WHERE name = '$_SESSION[name]'");
   	echo "Haus wurde gebaut.";
   }
}
}
geb_fertig_haus();
?>
<h3>1 Haus in 10 Minuten bauen</h3>

<?php if(ausgabe("haus")==1){echo "Haus";} else {echo "H&auml;user";} ?>: <?php echo ausgabe("haus"); ?>
<br><?php if(ausgabe("haus_zeit")>0){ ?>Restbauzeit:<?php $rest = ausgabe("haus_zeit") - time(); echo $rest ," Sekunden" ?><?php } 
else { ?><form action="#" method="post">
<input type="submit" value="Bauen" name="geb">

</form>	 <?php } ?>
<?php }  else {
?>
Bitte erst einloggen, <a href="log/index.php">hier</a>.
<?php
}
?>
<?php include("unten.php"); ?>