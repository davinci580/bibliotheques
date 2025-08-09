<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>enprunt</title>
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
        
 <h1>enprunter</h1>   

 <?php
      include_once("connexion.php");
      $stmt=$PDO->query("SELECT*FROM livre");
      $stmt2=$PDO->query("SELECT*FROM utilisateur");
      $livre=$stmt->fetchAll();
      $utilisateur=$stmt2->fetchAll();
?>


<div>
    <label for ="date_enprunt">date_enprunt</label>
    <input type ="date"id="date_enprunt"class="date_enprunt"name="date_enprunt" placeholder="date d'enprunt" > 
</div>

<div>
    <label for ="date_retour">date_retour</label>
    <input type ="date"id="date_retour"class="date_retour"name="date_retour" placeholder="date retour" > 
</div>

<div>
    <label for ="idlivre">idutil</label>
   <select class ="form-control b-black"name="idutil">
    <?php
    if($utilisateur){
        
        foreach($utilisateur as $data){
            ?>
            <option value="<?php echo $data  ['idutil'];?>">
                <?php echo $data['nom'];?>
                
        </option>
        
        <?php
        }
    }else{
        echo'<option value="">aucun utilisateur trouver</option>';
    }
    ?>
    </select>
 
</div>

<div>
    <label for ="idlivre">idlivre</label>
    <select class ="form-control b-black"name="idlivre">
    <?php
    if($livre){
        
        foreach($livre as $data){
            ?>
            <option value="<?php echo $data  ['idlivre'];?>">
                <?php echo $data['titre'];?>
                
        </option>
        
        <?php
        }
    }else{
        echo'<option value="">aucun livre trouver</option>';
    }
    ?>
    </select>
 
</div>

</div>

<input type="submit" value="valider"name="createE">

</form>
 


</body>
</html>