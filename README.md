# Early software projects (2013–2014)

**Personal projects from my teens · HTML, CSS, JavaScript, PHP, MySQL, and Lua**

I started writing software at 14. What interested me most was using a computer to turn my own ideas into something I could try out.

I taught myself web development, server-side programming, databases, and mobile development along the way.

This repository documents a few projects that survived from that period: a game portal for the PS Vita, my first server-side game mechanics, and early Android prototypes. I prepared the surviving files for publication and kept the original technical approach.

## What I built

### VitaGame · A game portal for the PS Vita (2013)

VitaGame was a PHP-based portal for the PS Vita browser. I built the home page, navigation, and game directory, embedded games from other providers, and experimented with an offline mode. This snapshot comes from the original portal directory. The home page dates the site to February 12, 2013.

[Source and experiments](archive/vitagame/)

| Home page | Game directory |
| --- | --- |
| <img src="docs/vitagame/startseite.jpg" width="400" alt="VitaGame home page with a blue background and round navigation buttons"> | <img src="docs/vitagame/spieleuebersicht.jpg" width="400" alt="VitaGame game directory with four round game tiles"> |

*Screenshots from a local preview using the original layout. Legacy embeds and tracking were disabled in the preview.*

### Browsergame Projekt V2 · Building and resources (2013)

I used PHP and MySQL to explore how a browser strategy game could save a player's progress. Players could build a house or mine iron. The page showed how long the action had left. When the page loaded, PHP checked whether the action had finished and updated the saved progress if it had.

[The Browsergame V2 source](archive/browsergame-v2/) includes construction and mining actions, the resource display, and navigation. These lines from [bau.php](archive/browsergame-v2/bau.php) show how I used Unix timestamps. When an action started, I set its completion time ten minutes ahead.

```php
$zeit=time() + 600;
```

When checking the action, I calculated the remaining seconds. The `ausgabe()` function read the saved timestamp from the database.

```php
$rest = ausgabe("haus_zeit") - time();
```

### Corona SDK · Android experiments (May 2014)

I built several Android prototypes with Corona SDK over a few days. The surviving APKs show what I was trying out in each one.

| Date in the APK | Prototype | What it shows |
| --- | --- | --- |
| May 24 | Input test | An early input experiment with packaged Lua code. The running app shows a first-name field. |
| May 24 | ScanFiller | Lua modules named `login` and `userboard`. A separate [web prototype](archive/scanfiller-web/) from June also survived. |
| May 26 | Music module | Play, stop, and track-switch controls, plus two audio files. |
| May 27 | Web app module | Back and Go buttons in an early web app experiment. |
| May 28 | Father's Day | I made my dad a slideshow with Father's Day images and photos of us together, set to a song I picked for the occasion. He was really happy with it. |

## Archive notes

The dates for the web projects come from the surviving file timestamps and, for VitaGame, the page metadata. The Android dates come from timestamps inside the APKs.

[The archive](archive/) contains selected source snapshots with their original file extensions. Browsergame V2 is missing the database credentials needed to run it. Historical credentials, external embeds, private photographs, database dumps, and the old game packages were omitted. The VitaGame screenshots show the original portal design. The compiled Corona APKs with their packaged Lua code remain in the local archive.
