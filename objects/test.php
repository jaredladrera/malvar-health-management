<?php

include'FuntionsMethod.php';
 // include_once'ajaxFetch.php';

session_start();

?>
<!DOCTYPE html>
<html>
<head>
	<title>Testing</title>
</head>
<body>
<div id="check">sample text <?php echo $_SESSION['uid']; ?></div>
</body>
</html>
<script>


	document.getElementById('check').display.style = 'none';
</script>