<?
include '../database.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $edit =  $_POST['edit'];
    //   echo 'zfnezmkf' . $edit;

    $Query = "SELECT Devices.* , Locations.Nom nomLocation FROM Devices inner join Locations ON Devices.idLocations = Locations.idL WHERE Devices.idD = $edit";

    $result = mysqli_query($con, $Query);
    $device = mysqli_fetch_assoc($result);

    // $Query2 = "SELECT * FROM Locations";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

</head>

<body>
    <form action="update.php" method="POST"
        class="max-w-lg mx-auto bg-slate-900 border border-slate-700 rounded-2xl p-6 space-y-5 text-white mt-20">

        <h2 class="text-2xl font-bold">Edit Device</h2>

        <input type="hidden" name="idD" value="<?= $device['idD'] ?>">

        <div>
            <label class="block text-sm text-slate-300 mb-2">Device Name</label>
            <input type="text" name="nom" required value="<?= htmlspecialchars($device['Nom']) ?>"
                class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500">
        </div>

        <div>
            <label class="block text-sm text-slate-300 mb-2">Serial Number</label>
            <input type="text" name="numserie" required value="<?= htmlspecialchars($device['NumeroSerie']) ?>"
                class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500">
        </div>

        <div>
            <label class="block text-sm text-slate-300 mb-2">Status</label>
            <select name="optetat" 
                class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-2">

                <?if ($device['etat'] == 'active') { ?>
                    <option value="inactive" selected>active</option>
               
                 <?}else{?>
                    <option value="inactive" >active</option>
                  <?}?>

                <? if ($device['etat'] == 'inactive') { ?>

                    <option value="inactive" selected>Inactive</option>

                <? } else { ?>

                    <option value="inactive">Inactive</option>

                <? } ?>

                <? if ($device['etat'] == 'maintenance') { ?>

                    <option value="maintenance" selected>Maintenance</option>

                <? } else { ?>

                    <option value="maintenance">Maintenance</option>

                <? } ?>

            </select>
        </div>

        <div>
            <label class="block text-sm text-slate-300 mb-2">Location</label>
            <select name="optdevice"
                class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-2">
             
         <? $Query2='SELECT * FROM Locations';
       $result2 = mysqli_query($con , $Query2); ?>
       
                <?for($i=0 ; $i<$result2->num_rows ; $i++) {

                   $location= mysqli_fetch_assoc($result2);  ?>
                   
 <option value="<?= $location['idL'] ?>"
        <? if ($device['idLocations'] == $location['idL']) { ?>
            selected
        <? } ?>
    >

             <?= $location['Nom'] ?>
    </option>

<? } ?>


</select>
            </select>

            
        </div>

        <button type="submit"
            class="w-full bg-blue-600 hover:bg-blue-500 rounded-lg py-2.5 font-semibold transition">
            Update Device
        </button>
    </form>
</body>

</html>