<?php
    session_start();
?>
<html>
    <body>
        <a href="Ej4-P4-EG-SG.php"></a>
        <?php
            echo "Has visitado " . ($_SESSION["contador"]) . " páginas";
        ?>
        <br>
        <br>
        <a href="Ej4-P4-EG-SG.php">Otra página</a>
    </body>
</html>