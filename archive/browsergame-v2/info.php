<?php include("top.php"); ?>
<?php if(isset($_SESSION["name"])) { ?>
<div id="id">Id:<?php echo ausgabe("id"); ?> </div>
<div id="name">User:<?php echo ausgabe("name"); ?> </div>
<div id="ressourcen">Eisen:<?php echo ausgabe("eisen"); ?> </div>
<div id="haus"><?php if(ausgabe("haus")==1){echo "Haus";} else {echo "H&auml;user";} ?>:<?php echo ausgabe("haus"); ?> </div>
<div id="time"><?php // echo $zeit ; slash weg tun um zeit in sek von 1970 oder so anzeigen ?></div> 
<?php }  else {
?>
Bitte erst einloggen, <a href="log/index.php">hier</a>.
<?php
}
?>
<?php include("unten.php"); ?>