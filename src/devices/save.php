<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nom = trim($_POST["nom"]);

    if (empty($nom)) {
        $_SESSION['errorNom'] = "Le nom est invalide";
        header("Location: create.php");
        exit();
    }

    $numserie = trim($_POST["numserie"]);


    $etat = $_POST["optetat"];
    $idLocations = $_POST["optdevice"];

    if (empty($idLocations)) {
        $_SESSION['errorLocation'] = "Veuillez choisir une location";
        header("Location: create.php");
        exit();
    }

    include '../database.php';

    $QueryInsert = "INSERT INTO Devices (NumeroSerie, Nom, etat, idLocations) VALUES (?, ?, ?, ?)";

    $resultInsert = mysqli_prepare($con, $QueryInsert);

    mysqli_stmt_bind_param(  $resultInsert,  "sssi", $numserie, $nom,   $etat, $idLocations);

    mysqli_stmt_execute($resultInsert);

   
    include 'Location:index.php';
    exit;
}
?>

