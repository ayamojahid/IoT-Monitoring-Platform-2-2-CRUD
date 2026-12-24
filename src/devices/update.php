<?
if($_SERVER['REQUEST_METHOD'] == 'POST') {

$idaModifier = $_POST['idD'];
// echo $idaModifier;

    $nom = $_POST['nom'];
    // echo $nom;
     $numSerie = $_POST['numserie'];
    // echo $numSerie;
     $optEtat = $_POST['optetat'];
    // echo $optEtat;
     $opDevice = $_POST['optdevice'];
    // echo $opDevice;



    include '../database.php';

$Query ="UPDATE Devices Set NumeroSerie= '$numSerie' , Nom ='$nom' , etat='$optEtat' , idLocations='$opDevice'
WHERE idD = $idaModifier ";

$result=mysqli_query($con , $Query);

// var_dump($result);
 
   header("Location: index.php");

}

?>