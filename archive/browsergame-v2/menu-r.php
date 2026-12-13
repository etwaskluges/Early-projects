<a href="/pr2/info.php">Info</a><br>
<?php
if(isset($_SESSION["name"])) {
?>
<a href="/pr2/log/logout.php">Ausloggen</a><?php } else {  ?>
<a href="/pr2/log/index.php">Login</a>
<?php } ?>