<?php
try{
    $PDO =new PDO("mysql:host=localhost;dbname=bibliotheque","root","");
       echo ("bonne connexion a la base de donnee");

}catch (PDOException $e) {
     
    echo ("connexion echouer");

}
?>