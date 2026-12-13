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
	if(ausgabe("eisen_zeit")==0){
	global $id;
	$zeit=time() + 120;
	mysql_query("UPDATE spieler SET eisen_zeit = $zeit WHERE name = '$_SESSION[name]'");
	return "Dein Eisen wird abgebaut";
}
}
if(isset($_POST["geb"]))

{
	echo gebbau();
}

function geb_fertig_eisen()
{
   $rest = ausgabe("eisen_zeit") - time();

   if($rest<0)
   {
   	if(ausgabe("eisen_zeit")>0)
   	{ 
   	global $id;
   	mysql_query("UPDATE spieler SET eisen = eisen + 5 , eisen_zeit = 0 WHERE name = '$_SESSION[name]'");
   	echo "Eisen wurde abgebaut.";
   }
}
}
geb_fertig_eisen();
?>
<h3>Eisenfabrik</h3>
<h4>5 Eisen in 2 Minuten abbauen</h4>

Eisen: <?php echo ausgabe("eisen"); ?>
<br><?php if(ausgabe("eisen_zeit")>0){ ?>Restbauzeit:<?php $rest = ausgabe("eisen_zeit") - time(); echo $rest ," Sekunden"; ?><?php } 
else { ?><form action="#" method="post">
<input type="submit" value="5 abbauen" name="geb">

</form>	 <?php } ?>
<?php }  else {
?>
Bitte erst einloggen, <a href="log/index.php">hier</a>.
<?php
}
?>
<?php include("unten.php"); ?>