<?php
$destinatario = "sg.giordani@gmail.com";
$asunto = "Comentario";
$cuerpo = '
<html>
<head><title>Para enviar un email</title></head>
<body>
<h2><b>Titulo</b></h2>
<p>Este es el mensaje del correspondiente mail</p>
</body></html>';
mail($destinatario, $asunto, $cuerpo);
print $cuerpo;
?>
