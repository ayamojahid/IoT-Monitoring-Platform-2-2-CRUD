<?

include 'searchFiltre.php';
// var_dump($result); 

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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>

<body class="bg-gray-950 text-white min-h-screen">

    <div class="flex min-h-screen">

       
        <?php include "../includes/header.php"; ?>

 <main class="flex-1 w-full min-w-0 bg-[#0b1120]">
    <div class="max-w-7xl mx-auto px-4 sm:px-8 py-10">

        <!-- PAGE HEADER -->
        <div class="mb-10">
            <div class="flex items-center gap-2 text-cyan-400 text-xs font-semibold uppercase tracking-widest mb-3">
                <i class="fa-solid fa-circle text-[8px]"></i>
                IoT Monitoring
            </div>

            <h1 class="text-3xl sm:text-4xl font-bold text-white tracking-tight">
                Devices Dashboard
            </h1>

            <p class="text-slate-400 mt-2 text-sm">
                Monitor and manage your connected devices and groups.
            </p>
        </div>

        <!-- GROUPS -->
        <section class="mb-10">


            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">

                <!-- GROUP 1 -->
                <div class="group bg-[#111b2e] border border-slate-800 rounded-2xl p-5 hover:border-cyan-500/60 hover:-translate-y-1 transition-all duration-300">

                    <div class="flex items-center justify-between mb-5">
                        <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-cyan-500/10 text-cyan-400 text-xl">
                            <i class="fa-solid fa-cloud-sun"></i>
                        </div>

                        <i class="fa-solid fa-arrow-up-right-from-square text-slate-600 group-hover:text-cyan-400 transition"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-white">
                        Climate Monitoring
                    </h3>

                    <p class="text-sm text-slate-400 mt-1">
                        Environmental monitoring devices
                    </p>

                    <div class="h-1 w-12 bg-cyan-400 rounded-full mt-5"></div>
                </div>

                <!-- GROUP 2 -->
                <div class="group bg-[#111b2e] border border-slate-800 rounded-2xl p-5 hover:border-amber-500/60 hover:-translate-y-1 transition-all duration-300">

                    <div class="flex items-center justify-between mb-5">
                        <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-amber-500/10 text-amber-400 text-xl">
                            <i class="fa-solid fa-microchip"></i>
                        </div>

                        <i class="fa-solid fa-arrow-up-right-from-square text-slate-600 group-hover:text-amber-400 transition"></i>
                    </div>

                    <h3 class="text-lg font-semibold text-white">
                        Critical Equipment
                    </h3>

                    <p class="text-sm text-slate-400 mt-1">
                        High-priority equipment
                    </p>

                    <div class="h-1 w-12 bg-amber-400 rounded-full mt-5"></div>
                </div>

                <!-- GROUP 3 -->
                <div class="group bg-[#111b2e] border border-slate-800 rounded-2xl p-5 hover:border-violet-500/60 hover:-translate-y-1 transition-all duration-300">

                    <div class="flex items-center justify-between mb-5">
                        <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-violet-500/10 text-violet-400 text-xl">
                            <i class="fa-solid fa-industry"></i>
                        </div>

                        <i class="fa-solid fa-arrow-up-right-from-square text-slate-600 group-hover:text-violet-400 transition"></i>
                    </div>

                    <h3 class="text-lg font-semibold text-white">
                        Production
                    </h3>

                    <p class="text-sm text-slate-400 mt-1">
                        Industrial production devices
                    </p>

                    <div class="h-1 w-12 bg-violet-400 rounded-full mt-5"></div>
                </div>

            </div>
            
        </section>
        <section class="mb-10">
            <!-- forme de filtrage -->
    <form action="index.php" method="GET"
          class="flex flex-col sm:flex-row gap-4 mb-6">

        <!-- Recherche par nom -->
        <div class="flex-1">
            <input type="search"
                   name="search"
                   placeholder="Rechercher un device..."
                   class="w-full bg-[#111b2e] text-white border border-slate-700
                          rounded-lg px-4 py-2 focus:outline-none focus:border-violet-400">
        </div>

        <!-- Filtrer par état -->
        <select name="etat"
                class="bg-[#111b2e] text-white border border-slate-700 rounded-lg px-4 py-2">

            <option value="">Tous les états</option>
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
            <option value="maintenance">Maintenance</option>
        </select>

       

        <!-- Bouton -->
        <button type="submit"
                class="bg-violet-600 hover:bg-violet-700 text-white
                       px-5 py-2 rounded-lg transition">
            <i class="fa-solid fa-magnifying-glass"></i>
            Rechercher
        </button>

    </form>

    <!-- Ici tu gardes tes cards -->
</section>

        <!-- DEVICES TABLE -->
        <section class="bg-[#111b2e] border border-slate-800 rounded-2xl overflow-hidden">

            <div class="flex flex-wrap justify-between items-center gap-4 p-6 border-b border-slate-800">

                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-blue-500/10 text-blue-400 flex items-center justify-center">
                        <i class="fa-solid fa-server"></i>
                    </div>

                    <div>
                        <h2 class="text-xl font-semibold text-white">
                            Devices List
                        </h2>

                        <p class="text-sm text-slate-400">
                            Manage your registered devices
                        </p>
                    </div>
                </div>


            </div>

            <div class="overflow-x-auto">

                <table class="w-full text-sm text-left">

                    <thead class="bg-slate-900/70 text-slate-400 uppercase text-xs tracking-wider">
                        <tr>
                            <th class="px-6 py-4">Device Name</th>
                            <th class="px-6 py-4">Serial Number</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4">Nom de location </th>
                            <th class="px-6 py-4">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-800">

                        <?php for($i = 0; $i < $result->num_rows; $i++) {
                            $row = mysqli_fetch_assoc($result);
                        ?>



                        <tr class="hover:bg-slate-800/50 transition-colors duration-200">

                            <!-- DEVICE NAME -->
                            <td class="px-6 py-5">
                                <div class="flex items-center gap-3">

                                    <div class="w-9 h-9 shrink-0 rounded-lg bg-blue-500/10 text-blue-400 flex items-center justify-center">
                                        <i class="fa-solid fa-microchip"></i>
                                    </div>

                                    <span class="font-semibold text-slate-100">
                                        <?= $row["Nom"] ?>
                                    </span>

                                </div>
                            </td>

                            <!-- SERIAL NUMBER -->
                            <td class="px-6 py-5">
                                <span class="font-mono text-xs text-slate-300 bg-slate-800 border border-slate-700 px-3 py-1.5 rounded-lg">
                                    <?= $row["NumeroSerie"] ?>
                                </span>
                            </td>

                            <!-- STATUS -->
                            <td class="px-6 py-5">
                                <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-medium bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">

                                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>

                                    <?= $row["etat"] ?>

                                </span>
                            </td>

                            <!-- LOCATION -->
                            
                            <td class="px-6 py-5">
                                <span class="inline-flex items-center gap-2 text-slate-300">
                                    <i class="fa-solid fa-location-dot text-slate-500"></i>
                                    <?= $row["nomLocation"] ?>
                                </span>
                            </td>

                            <!-- ACTIONS -->
                            <td class="px-6 py-5">

                                <div class="flex items-center gap-2">

                                    <form action="edit.php" method="POST">

                                        <input type="text" name="edit" hidden value="<?= $row["idD"] ?>">

                                        <button type="submit"
                                            class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-blue-500/10 text-blue-400 border border-blue-500/20 hover:bg-blue-500 hover:text-white transition"
                                            title="Edit">

                                            <i class="fa-solid fa-pen-to-square"></i>

                                        </button>

                                    </form>

                                    <form action="delete.php" method="POST">

                                        <input name="delete" type="text" hidden value="<?= $row["idD"] ?>">

                                        <button type="submit"
                                            class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-red-500/10 text-red-400 border border-red-500/20 hover:bg-red-500 hover:text-white transition"
                                            title="Delete">

                                            <i class="fa-solid fa-trash-can"></i>

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                      
                                    <?}?>

                    </tbody>
                </table>
                 <?if ($result->num_rows == 0) { ?>

<div class="flex flex-col items-center justify-center py-10 text-center">
    <i class="fa-solid fa-magnifying-glass text-5xl text-gray-400 animate-bounce"></i>
    <p class="text-xl font-semibold text-gray-400">
        Aucun device trouvé
    </p>
    <p class="text-sm text-gray-500 mt-2">
        Aucun appareil ne correspond à votre recherche.
    </p>
</div>

<?}?>

            </div>
        </section>

    </div>
</main>

    </div>

</body>
</html>


