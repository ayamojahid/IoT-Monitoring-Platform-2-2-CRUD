<?php
    if($_SERVER['REQUEST_METHOD'] == 'POST') {
        
          $nom = trim($_POST["nom"]);
        if(empty($nom)) {
        echo 'error';

         header("Locations : ./devices/create.php");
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
     <aside class="w-64 bg-gray-900 border-r border-gray-800 p-6">

            <h1 class="text-xl font-bold text-blue-400 mb-10">
                IoT Monitoring
            </h1>

            <nav>
                <ul class="space-y-3">

                    <li>
                        <a href="../index.php"
                           class="flex items-center gap-3 bg-blue-600 text-white px-4 py-3 rounded-lg">
                            <span>🏠</span>
                            Dashboard
                        </a>
                    </li>

                    <li>
                        <a href="devices/index.php"
                           class="flex items-center gap-3 text-gray-400 hover:bg-gray-800 hover:text-white px-4 py-3 rounded-lg">
                            <span>💻</span>
                            Devices
                        </a>
                    </li>

                    <li>
                        <a href="devices/create.php"
                           class="flex items-center gap-3 text-gray-400 hover:bg-gray-800 hover:text-white px-4 py-3 rounded-lg">
                            <span>➕</span>
                            Ajouter Device
                        </a>
                    </li>

                    <li>
                        <a href="../groups/index.php"
                           class="flex items-center gap-3 text-gray-400 hover:bg-gray-800 hover:text-white px-4 py-3 rounded-lg">
                            <span>👥</span>
                            Groups
                        </a>
                    </li>

                </ul>
            </nav>

        </aside>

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

            <div class="bg-gray-900 border border-gray-800 rounded-xl p-6">
                <p class="text-gray-400">Total Groups</p>
                <h2 class="text-3xl font-bold mt-3 text-purple-400">
                 
                </h2>
            </div>

           

        </div>
</div>
        
        </body>

    


    </html>