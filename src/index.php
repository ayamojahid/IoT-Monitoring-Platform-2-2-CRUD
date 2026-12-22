<?php
    if($_SERVER['REQUEST_METHOD'] == 'POST') {
      
          $nom = trim($_POST["nom"]);
        if(empty($nom)) {
       
         $messageError =  "Le nom est invalide";
         header("Location: ./devices/create.php?error=" . $messageError);
        
        exit();
        }
        else{
         echo $nom;
            echo 'valid';
        }


        $nomSerie = trim($_POST["numserie"]);
        if(empty($nomSerie)) {
         echo 'error';
        }
        else{
            echo $nomSerie;
            echo 'valid';
        }

        $opt = $_POST["opt"];
        echo $opt;
        
    }






include "database.php";

$Query = "SELECT * FROM Devices";

$result = mysqli_query($con, $Query);
// var_dump($result); 


$Query1 = "SELECT count(*) as compActice  from Devices where etat ='active'";
$result1 = mysqli_query($con,$Query1);
$row = mysqli_fetch_assoc($result1);
// echo $row["compActice"];

$Query2 = "SELECT count(*) as compInactice from Devices where etat = 'inactive' ";
$result2 = mysqli_query($con , $Query2);
$row1 = mysqli_fetch_assoc($result2);
// echo $row1["compInactice"];


$Query3 = "SELECT COUNT(*) as compMaintenance from Devices where etat ='maintenance'";
$result3 = mysqli_query($con , $Query3);
$row2 = mysqli_fetch_assoc($result3);
// echo $row2["compMaintenance"];
?>





<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>IoT Monitoring Dashboard</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-gray-950 text-white min-h-screen">
       <div class="flex min-h-screen">
<?php include "includes/header.php"; ?>

    <div class="max-w-7xl mx-auto px-8 py-10">

        <!-- HEADER -->
        <header class="mb-10">
           

            <p class="text-gray-400 text-3xl mt-2">
                Dashboard - Gestion des équipements
            </p>
        </header>

        <!-- STATISTICS -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">

         <div class="bg-gray-900 border border-gray-800 rounded-xl p-6">
                <p class="text-gray-400">Platform</p>
                <h2 class="text-xl font-bold mt-3 text-green-400">
                    IoT System
                </h2>
            </div>

            <div class="bg-gray-900 border border-gray-800 rounded-xl p-6">
                <p class="text-gray-400">Total Devices</p>
                <h2 class="text-3xl font-bold mt-3 text-blue-400">
                  <?=  $result->num_rows ?>
                </h2>
            </div>

             <div class="bg-gray-900 border border-gray-800 rounded-xl p-6">
                <p class="text-gray-400"> Le nombre d'équipements par état 'Active' </p>
                <h2 class="text-3xl font-bold mt-3 text-blue-400">
                  <? echo $row["compActice"]; ?>
                </h2>
            </div>

             <div class="bg-gray-900 border border-gray-800 rounded-xl p-6">
                <p class="text-gray-400"> Le nombre d'équipements par état 'Inactive' </p>
                <h2 class="text-3xl font-bold mt-3 text-blue-400">
                  <? echo $row1["compInactice"]; ?>
                </h2>
            </div>

             <div class="bg-gray-900 border border-gray-800 rounded-xl p-6">
                <p class="text-gray-400"> Le nombre d'équipements par état 'maintenance' </p>
                <h2 class="text-3xl font-bold mt-3 text-blue-400">
                  <? echo $row2["compMaintenance"]; ?>
                </h2>
            </div>

          

           

        </div>
</div>
        
        </body>

    


    </html>