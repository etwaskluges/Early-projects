# Frühe Softwareprojekte (2013–2014)

**Persönliche Projekte aus meiner Jugend · HTML, CSS, JavaScript, PHP, MySQL und Lua**

Meine ersten Erfahrungen in der Softwareentwicklung sammelte ich mit 14 Jahren. Mich interessierte vor allem, wie ich eigene Ideen mit den Möglichkeiten eines Computers umsetzen konnte.

Dafür arbeitete ich mich selbstständig in Webentwicklung, serverseitige Programmierung, Datenbanken und mobile Anwendungsentwicklung ein.

Dieses Repository dokumentiert ausgewählte erhaltene Projekte aus dieser Zeit: ein Spieleportal für die PS Vita, erste serverseitige Spielmechaniken und meine frühen Android-Prototypen. Die historischen Arbeitsstände wurden für die Veröffentlichung aufbereitet, aber bewusst nicht technisch modernisiert.

## Was ich gebaut habe

### VitaGame · Spieleportal für die PS Vita (2013)

VitaGame war mein eigenes PHP-basiertes Spieleportal für den Browser der PS Vita. Ich gestaltete die Startseite, die Navigation und die Spieleübersicht, band Spiele anderer Anbieter ein und probierte einen Offline-Modus aus. Dieser Stand stammt aus dem inneren Projektordner. Die Startseite nennt den 12. Februar 2013.

[Quellstand und Experimente](archive/vitagame/)

| Startseite | Spieleübersicht |
| --- | --- |
| <img src="docs/vitagame/startseite.jpg" width="400" alt="VitaGame-Startseite mit blauem Hintergrund und runden Navigationsknöpfen"> | <img src="docs/vitagame/spieleuebersicht.jpg" width="400" alt="VitaGame-Spieleübersicht mit vier runden Spielekacheln"> |

*Browseraufnahmen der lokalen Archivvorschau mit dem historischen Layout. Alte Einbettungen und Tracking sind darin deaktiviert.*

### Browsergame Projekt V2 · Aufbau und Rohstoffe (2013)

In PHP und MySQL habe ich ausprobiert, wie ein Browser-Strategiespiel den Fortschritt eines Spielers speichert. Man konnte ein Haus bauen oder Eisen abbauen. Die Seite zeigte die verbleibende Zeit an. Beim Aufruf prüfte PHP, ob die Aktion abgeschlossen war und der Spielstand aktualisiert werden konnte.

[Der PHP-Stand von Browsergame V2](archive/browsergame-v2/) enthält die Bau- und Abbauaktionen, die Rohstoffanzeige und die Seitennavigation. Zwei Zeilen aus [bau.php](archive/browsergame-v2/bau.php) zeigen, wie ich mit Unix-Zeitstempeln gerechnet habe. Die erste setzt beim Start den Zielzeitpunkt zehn Minuten in die Zukunft.

```php
$zeit=time() + 600;
```

Beim Prüfen der Aktion berechnete ich daraus die verbleibenden Sekunden. `ausgabe()` las den gespeicherten Wert aus der Datenbank.

```php
$rest = ausgabe("haus_zeit") - time();
```

### Corona SDK · Android-Experimente (Mai 2014)

Innerhalb weniger Tage habe ich mehrere Android-Prototypen mit Corona SDK gebaut. Anhand der erhaltenen APKs lassen sich unterschiedliche Schwerpunkte erkennen.

| Datum im APK | Prototyp | Was sich aus den Dateien ablesen lässt |
| --- | --- | --- |
| 24. Mai | Input-Test | Ein frühes Eingabe-Experiment mit paketiertem Lua-Code. Die gestartete App zeigt ein Textfeld für einen Vornamen. |
| 24. Mai | ScanFiller | Lua-Module namens `login` und `userboard`. Aus Juni ist außerdem ein [separater Web-Prototyp](archive/scanfiller-web/) unter demselben Namen erhalten. |
| 26. Mai | Musikmodul | Schaltflächen für Wiedergabe, Stopp und Titelwechsel sowie zwei Audiodateien |
| 27. Mai | Web-App-Modul | Schaltflächen für Zurück und Los in einem Web-App-Experiment |

#### Vatertag · Eine Diashow als Geschenk (Mai 2014)

Zum Vatertag habe ich für meinen Papa eine kleine Android-App gebaut. Zu einem passenden Lied zeigte sie Bilder zum Vatertag und gemeinsame Fotos von uns. Mein Papa hat sich damals sehr über das Geschenk gefreut.

## Archivstand

Die Jahresangaben der Webprojekte beruhen auf erhaltenen Änderungsdaten und bei VitaGame zusätzlich auf Metadaten der Seite. Für Android habe ich die Zeitstempel im Inneren der APKs verwendet.

Die Dateien unter [archive/](archive/) sind ausgewählte historische Arbeitsstände. Die Dateien haben ihre ursprünglichen Endungen. Beim Browsergame V2 fehlen die Datenbank-Zugangsdaten für den Betrieb. Die historischen Zugangsdaten, externe Einbettungen, private Fotos, Datenbank-Dumps und die alten Spielepakete sind ausgelassen. Die VitaGame-Screenshots dokumentieren die Gestaltung des Portals. Zu den Corona-Apps sind im vorliegenden Bestand die gebauten APKs mit paketiertem Lua-Code erhalten. Die APKs liegen im lokalen Originalarchiv.
