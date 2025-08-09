
<?php
require "connexion.php";
if(isset($_POST['createC'])){
$nom= htmlspecialchars($_POST['nom']);
$prenom=htmlspecialchars($_POST['prenom']);
$tel=htmlspecialchars($_POST['tel']);
$email=htmlspecialchars($_POST['email']);


//CRYPTAGE DU MOT DE PASSE
 
 //CONDITION D'EXISTANCE
if(!empty($nom)&&!empty($tel)&&!empty($email) ){

 //REQUETE D'INSERTION A LA BASE DE DONNEE
 
 



  $sql="INSERT INTO utilisateur (idutil,nom,prenom,tel,email)
 VALUES (NULL,'$nom','$prenom','$tel','$email')";
  
  $res=$PDO->prepare($sql);
  $res->execute([]);
  $id=$PDO->lastInsertId();
if($id!=''){
   session_start(); //DEMARE LA SESSION UTILISATEURS
   $_SESSION['create']='utilisateur enregistrer avec success';
   header("location:utilisateur.php");

}else{
   session_start(); //DEMARE LA SESSION UTILISATEURS
   $_SESSION['error']='utilisateur n \a pas ete enregistre';
   header("location:utilisateur.php");
   
   
  }
}else{
  session_start(); //DEMARE LA SESSION UTILISATEURS
   $_SESSION['error']='veuillez renseigne tout les champs';
   header("location:utilisateur.php");
   
  }
}
if(isset($_POST['createE'])){

    $date_enprunt= htmlspecialchars($_POST['date_enprunt']);
    $date_retour=htmlspecialchars($_POST['date_retour']);
    $idutil=htmlspecialchars($_POST['idutil']);
    $idlivre=htmlspecialchars($_POST['idlivre']);
    
    
    //CRYPTAGE DU MOT DE PASSE
     
     //CONDITION D'EXISTANCE
    if(!empty($date_enprunt)&&!empty($date_retour)){
    
     //REQUETE D'INSERTION A LA BASE DE DONNEE
     $sql="INSERT INTO enprunt(date_enprunt,date_retour,idutil,idlivre)
     VALUES ('$date_enprunt','$date_retour','$idutil','$idlivre')";
      
      $res=$PDO->prepare($sql);
      $res->execute([]);
      $id=$PDO->lastInsertId();
    if($id!=''){
       session_start(); //DEMARE LA SESSION UTILISATEURS
       $_SESSION['create']='enprunt enregistrer avec success';
       header("location:vue.php");
    
    }else{
       session_start(); //DEMARE LA SESSION UTILISATEURS
       $_SESSION['error']='enprunt n \a pas ete enregistre';
       header("location:enprunt.php");
       
       
      }
    }else{
      session_start(); //DEMARE LA SESSION UTILISATEURS
       $_SESSION['error']='veuillez renseigne tout les champs';
       header("location:enprunt.php");
       
      }
    }
    if(isset($_POST['createP'])){
        //recuperation et formatage des caracteres
        $titre= htmlspecialchars($_POST['titre']);
        $auteur=htmlspecialchars($_POST['auteur']);
        $genre=htmlspecialchars($_POST['genre']);
        $disponibilite=htmlspecialchars($_POST['disponibilite']);

        //var_dump($_POST);
        //exit();
       
        
        //$p=$PDO->query("SELECT date_enprunt FROM livre WHERE idlivre=$livre");
        //$p->execute([]);
        //$d=$p->fetch();
        //$livre=(int)$d['date_enprunt'];
        
        
         
         //CONDITION D'EXISTANCE
        if(!empty($titre)&&!empty($auteur)&&!empty($genre)&&!empty($disponibilite) ){
        
         //REQUETE D'INSERTION A LA BASE DE DONNEE
          //$num_fac=hash("md5",$produit*$quantite+rand(0,20000));
          //$num_fac=substr($num_fac,20);
          //$prix_total=$prix*$quantite;
          $sql="INSERT INTO 
          livre(idlivre,titre,auteur,genre,disponibilite)
          values (Null,'$titre','$auteur','$genre','$disponibilite')";
          $res=$PDO->prepare($sql);
          $res->execute([]);
          //$res2->execute([]);
          $id=$PDO->lastInsertId();
        if($id!=''){
           session_start(); //DEMARE LA SESSION UTILISATEURS
           $_SESSION['create']='livre enregistrer  avec success';
           header("location:livre.php");
        
        }else{
           session_start(); //DEMARE LA SESSION UTILISATEURS
           $_SESSION['error']=' erreur d/enregistrement';
           header("location:livre.php");
           
           
          }
        }else{
          session_start(); //DEMARE LA SESSION UTILISATEURS
           $_SESSION['error']='veuillez renseigne tout les champs';
           header("location:livre.php");
           
          }
        }
if(isset($_POST['update'])){
  //RECUPERATION ET FORMATAGE DES CARACTERES
$nom= htmlspecialchars($_POST['nom']);
$prenom=htmlspecialchars($_POST['prenom']);
$adresse=htmlspecialchars($_POST['adresse']);
//$sexe=htmlspecialchars($_POST['sexe']);
$tel=htmlspecialchars($_POST['tel']);
//$taille=htmlspecialchars($_POST['taille']);
$email=htmlspecialchars($_POST['email']);
//$passeword=htmlspecialchars($_POST['passeword']);
$id=htmlspecialchars($_POST['id']);
if(!empty($nom)&&!empty($prenom)&&!empty($adresse)&&!empty($sexe)&&!empty($tel)&&!empty($email)){

  if(!empty($passeword)){
    $passeword=passeword_hash($passeword,PASSEWORD_DEFAULT);
  }else{
    $sql="SELECT passeword FROM eleve WHERE numero=:id";
    $rs=$PDO->prepare($sql);
    $d=['id'=>(int)$id];
    $rs->execute($d);
    $dt=$rs->fetch();
    $passeword=$dt['passeword'];
  }
  $sql="UPDATE utilisateur SET nom=:nom,pernom=:prenom,adresse=:adresse,tel=:tel,email=:email,passeword=:pass WHERE numero=:id";
  $stmt=$PDO->prepare($sql);
  $data=['nom'=>$nom,'prenom'=>$prenom,'adresse'=>$adresse,'sexe'=>$sexe,'tel'=>$tel,'email'=>$email,'pass'=>$passeword , 'id'=>$id];
  $stmt->execute($data);
  $nb=$stmt->rowCount();
  
  if($nb>=0){
    session_start();
    $_SESSION['update']='utilisateur modifier avec success';
    header("location:vue.php");

  }else{
 session_start();
    $_SESSION['Error']='une erreur est suvernue lors de la modification';
    header("location:update.php ?id=".$id);
    
  }
}else{
  session_start();
    $_SESSION['Error']='veuillez renseigne tout les champs';
    header("location:update.php ?id=".$id);
    
}
}
  
?>