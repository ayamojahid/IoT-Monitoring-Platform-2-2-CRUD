<?php
include '../database.php';
$Query = "SELECT * FROM Devices";
$result = mysqli_query($con, $Query);
// var_dump($result); 
$Query3 = "SELECT * FROM Groupes";
$result3 = mysqli_query($con, $Query3);


// for($i=0 ; $i < $result->num_rows ; $i++) {
   
//      $row = mysqli_fetch_assoc($result);
    
//     echo $row["Nom"];
// }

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

       
        <?php include "../includes/header.php"; ?>

   <main class="flex-1 w-full min-w-0">
    <div class="max-w-7xl mx-auto px-8 py-10">

     
   

        <!-- GROUPS -->
        <section class="mb-10">

            <h2 class="text-xl font-bold mb-5">
                Device Groups
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">

                <div class="bg-gray-900 border border-gray-800 rounded-lg p-4 hover:border-purple-500 transition">
                    Climate Monitoring
                </div>

                <div class="bg-gray-900 border border-gray-800 rounded-lg p-4 hover:border-purple-500 transition">
                    Critical Equipment
                </div>

                <div class="bg-gray-900 border border-gray-800 rounded-lg p-4 hover:border-purple-500 transition">
                    Production
                </div>

            </div>

        </section>

        <!-- DEVICES TABLE -->
        <section>

            <div class="flex justify-between items-center mb-5">

                <h2 class="text-xl font-bold">
                    Devices List
                </h2>

                <button class="bg-blue-600 hover:bg-blue-700 px-5 py-2 rounded-lg text-sm font-medium transition">
                    + Add Device
                </button>

            </div>

            <div class="overflow-x-auto rounded-xl border border-gray-800">

                <table class="w-full text-sm text-left">

                    <thead class="bg-gray-900 text-gray-400 uppercase">

                        <tr>
                            <th class="px-6 py-4">Device Name</th>
                            <th class="px-6 py-4">Serial Number</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4">Location ID</th>
                            <th class="px-6 py-4">Actions</th>
                        </tr>

                    </thead>

                    <tbody class="divide-y divide-gray-800">

                    <?  for($i=0 ; $i < $result->num_rows ; $i++) {   
   
     $row = mysqli_fetch_assoc($result);
     
 
    
 ?>

                        <tr class="bg-gray-900 hover:bg-gray-800 transition">


                            <td class="px-6 py-4 font-medium text-white">
                            <?echo $row["Nom"];   ?>
                                 

                            </td>

                            <td class="px-6 py-4 text-gray-300">
                                <?echo $row["NumeroSerie"];   ?>
                                
                                  
                            </td>

                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-xs bg-green-500/10 text-green-400">
                          <?echo $row["etat"];   ?>
                            
                                </span>
                            </td>

                              <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-xs bg-green-500/10 text-green-400">
                          <?echo $row["idLocations"];   ?>
                         
                            
                                </span>
                            </td>


                            
                           

                            <td class="px-6 py-4">
                               


                                <form action="edit.php" method="POST">
                                    <input type="text" name="edit" hidden value="<?= $row["idD"] ?>">
                                <button type="submit" class="text-blue-400 hover:text-blue-300 mr-3">
                                    Edit
                                </button>
                                </button>
                                </form>


                                <form action="delete.php" method="POST">
                                    <input name="delete" type="text" hidden value="<?= $row["idD"] ?>">
                                <button type="submit" value="" class="text-red-400 hover:text-red-300">
                                    Delete
                                </button>
                                </form>

                               
                            </td>

                        </tr>
  <?  } ?>
                    </tbody>

                </table>

            </div>

        </section>

              </div>
        </main>

    </div>

</body>
</html>
