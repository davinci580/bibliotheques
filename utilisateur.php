<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>utilisateur</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">
    <link rel="stylesheet" href="./index.css">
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
        
 <h1>utilisateur</h1>   
 


<div>
    <label for ="nom">idutil</label>
    <input type ="text"id="idutil"class="idutil"name="idutil" > 
</div>

<div>
    <label for ="nom">nom</label>
    <input type ="text"id="nom"class="nom"name="nom" > 
</div>

<div>
    <label for ="prenom">prenom</label>
    <input type="text" id="prenom"class="prenom"name="prenom" placeholder="prenom">
</div>    

  <div>
    <label for ="tel">tel</label>
    <input type="tel" id="tel"class="tel"name="tel" placeholder="tel">
</div>


<div>
<label for ="email">email</label>
<input type="email" id="email"class="email"name="email" placeholder="email">
</div>

<input type="submit" value="valider"name="createC">

</form>


</body>
</html>