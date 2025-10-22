<html>
<head><title>Recomendacion</title></head>
<body>
<?php
if (!isset($_POST['submit'])) {
?>
 <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
 Mail: <input name="mail" size="30">
 <input type="submit" name="submit" value="Mandar">
 </form>
<?php
 }
else {
 $mail = $_POST['mail'];
 $asunto = "Recomendacion";
 $cuerpo = 'Un amigo te recomendo la siguiente pagina <a href="Ej3-P4-EG-SG.html"></a>';
 mail($mail, $asunto, $cuerpo);
 echo 'El mail ha sido mandado';
}
?>
</body></html>
