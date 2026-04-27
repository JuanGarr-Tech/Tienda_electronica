
<head>
    <meta charset="UTF-8">
    <title>Tienda en Línea</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<?php
session_start();
session_unset();    
session_destroy();  

header("Location: login.php");
exit();
?>