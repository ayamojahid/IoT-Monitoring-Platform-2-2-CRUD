<?
if($_SERVER['REQUEST_METHOD'] =='GET') {

$NomSearch = trim($_GET['search'] ?? '');
$FiltrageEtat = $_GET['etat'] ?? '';

    // echo $NomSearch . $FiltrageEtat;

    include '../database.php';
$QueryGlobale="SELECT d.* , l.Nom as nomLocation from Devices d inner join Locations l  ON d.idLocations = l.idL";

if($NomSearch!='' && $FiltrageEtat!='') {
    $Query="$QueryGlobale where d.Nom  like '%$NomSearch%' and d.etat='$FiltrageEtat' " ;
}
else if($NomSearch!='' && $FiltrageEtat=='') {
 $Query="$QueryGlobale where d.Nom like '%$NomSearch%'  " ;


}
else if($NomSearch=='' && $FiltrageEtat!='') {
    $Query= "$QueryGlobale  where etat='$FiltrageEtat'" ;
}
else if($NomSearch=='' && $FiltrageEtat==''){
$Query="$QueryGlobale";
}


    
    $result=mysqli_query($con , $Query);
   
//    $row=mysqli_fetch_assoc($result);
//    var_dump($result->num_rows);
    // $row=mysqli_fetch_assoc($result);
    // var_dump($row);
     

} 


?>

