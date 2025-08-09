<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">

    <title>livre</title>
    <link rel="stylesheet"href="index.css">
</head>

<body>
<?php
    session_start();
          if (isset($_SESSION["create"])){        
                ?>
            <div class="alert alert-succes">
                <?php
                 echo $_SESSION["create"];
                ?>
                </div>
                <?php
                  unset($_SESSION["create"]);

            }
               ?>
               
        <?php

        if (isset($_SESSION["error"])){
        ?>
        <div class="alert alert_danger">
        <?php
          echo $_SESSION["error"];
        ?>
         </div>
       <?php
         unset($_SESSION["error"]);
        }
        ?>

 
    <form method="post" action="traitement.php">
        
 <h1>livre</h1>   
 


<div>
    <label for ="idlivre">idlivre</label>
    <input type ="number"id="idlivre"class="idlivre" name="idlivre" > 
    </div>

<div>
    <label for ="titre">titre</label>
    <input type ="text"id="titre"class="titre" name="titre" > 
    </div>

<div>
     <label for ="auteur">auteur</label>
    <input type="text" id="auteur"class="auteur"name="auteur" placeholder="nom de l'auteur">
</div>

<div>
    <label for ="genre">genre</label>
     <input type="text" id="genre"class="genre"name="genre" placeholder="genre du livre">
    </div>
    
<div>
    <label for ="disponibilite">disponibilite</label>
    <input type="text" id="disponibilite"class="disponibilite"name="disponibilite" placeholder="disponibilite">
    </div>
<div>
      <input type="submit" value="valider" name="createP">
</div>


</form>

</body>
</html>