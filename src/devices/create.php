<?session_start();
$con = mysqli_connect('database', 'iot_user', 'iot_password', 'iot_platform');
$Query = 'SELECT * FROM Locations';

$result = mysqli_query($con, $Query);


?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un Device</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="min-h-screen bg-gray-100">
    <div class="flex min-h-screen">

        <?php include "../includes/header.php"; ?>
        <main class="flex-1 flex items-center justify-center p-6">

            <div class="w-full max-w-lg bg-white rounded-2xl shadow-lg p-8">
                <!-- Header -->
                <div class="mb-8">
                    <h4 class="text-2xl font-bold text-gray-800">
                        Ajouter un Device
                    </h4>

                    <p class="text-sm text-gray-500 mt-2">
                        Entrer les informations du device
                    </p>
                </div>


                <form action="save.php" method="post" class="space-y-5">

                    <!-- num serie -->
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700">
                            Numéro de série
                        </label>
 
                        <?       if (isset($_SESSION['errorNumS'])) {      ?>
                            <p class="text-red-600">
                                   <?=  $_SESSION['errorNumS']   ?>
                            </p>
                   
                            <?  unset($_SESSION['errorNumS']); }   ?>
                            

                    
                        <input
                            type="text"
                            name="numserie"
                            
                            placeholder="Ex : DEV-001"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg text-sm text-gray-700 outline-none transition focus:border-green-600 focus:ring-2 focus:ring-green-100">
                    </div>

                    <!-- nom -->
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700">
                            Nom du Device
                        </label>
                      
                           <?       if (isset($_SESSION['errorNom'])) {      ?>
                            <p class="text-red-600">
                                   <?=  $_SESSION['errorNom']   ?>
                            </p>
                   
                            <?  unset($_SESSION['errorNom']); }   ?>
                        <input
                            type="text"
                            name="nom"
                            placeholder="Ex : Station météo"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg text-sm text-gray-700 outline-none transition focus:border-green-600 focus:ring-2 focus:ring-green-100">
                    </div>

                    <!-- etat -->

    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700">
                          Etat de Device
                        </label>

                        <select required
                            name="optetat"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg text-sm text-gray-700 bg-white outline-none transition focus:border-green-600 focus:ring-2 focus:ring-green-100">
        <option value="">Choisir L'etat</option>
                            <option value="active">active</option>
                            <option value="inactive">Inactive</option>
                            <option value="maintenance">maintenance</option>

                        </select>
                    </div>

                    <!-- location -->
              <div>
    <label class="block mb-2 text-sm font-medium text-gray-700">
        Location du Device
    </label>

<select
        name="optdevice"
        required
        class="w-full px-4 py-3 border border-gray-300 rounded-lg text-sm text-gray-700 bg-white outline-none transition focus:border-green-600 focus:ring-2 focus:ring-green-100">

        <option value="">Choisir une location</option>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <option value="<?= $row['idL'] ?>">
                <?= $row['Nom'] ?>
            </option>
        <?php } ?>

    </select>
</div>
                 
                    <!-- bouton -->
                    <button
                        type="submit"
                        class="w-full bg-green-700 hover:bg-green-800 text-white font-medium py-3 rounded-lg transition duration-300 shadow-sm">
                        Ajouter un Device
                    </button>

                    <a
                        href="../index.php"
                        class="block text-center text-sm text-gray-500 hover:text-green-700 transition">
                        Annuler et retourner
                    </a>

                </form>
            </div>

        </main>

    </div>
</body>

</html>