<?php 
session_start();
// Historische Datenbank-Zugangsdaten für die Archivfassung entfernt.
mysql_select_db("browsergame") or die ("Datenbank nicht gefunden");

function ausgabe($var)
{
$abfrage = ("SELECT * FROM spieler WHERE name = '$_SESSION[name]'");
$ergebnis = mysql_query($abfrage);
while($row = mysql_fetch_object($ergebnis)) {
	return $row->$var;
}}
?>