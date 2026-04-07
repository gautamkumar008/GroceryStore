<?php
session_start();
session_destroy();
header("Location: /Grocerystore/index.php");
exit;
?>
