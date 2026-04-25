
<?php

$conn = mysqli_connect('localhost', 'root', '', 'DB_movies');
// On créé la requête
$req = "SELECT * FROM movies";
 
 
// on envoie la requête
$res = $conn->query($req);
 
// on va scanner tous les tuples un par un
echo "<table>";
while ($data = mysqli_fetch_array($res)) {
    // on affiche les résultats
    echo "<tr><td>".$data[0]."</td><td>".$data[1]."</td><td>".$data[3]."   ".$data[2]."</td></tr>";
}
echo "</table>";
$sql=" SELECT * FROM movies ORDER BY annee";
$result=mysqli_query($conn,$sql);
while($film=mysqli_fetch_assoc($result))
{
 echo $film["id"] . " - ";       
 echo $film["titre"] . " - ";
echo $film["realisateur"] . " - ";       
echo $film["annee"] . "<br>"; 
}
$sql = "INSERT INTO movies VALUES(null,'film', 2026, 'Akrout')";
$conn->query($sql);

// Préparation
$stmt = mysqli_prepare($conn, 
    "DELETE FROM movies WHERE id = ?"
);

// Liaison
$id=8;
mysqli_stmt_bind_param($stmt, "i", $id);

// Exécution
mysqli_stmt_execute($stmt);
echo "Film supprimé !";

mysqli_stmt_close($stmt);
mysqli_close($conn);

?>