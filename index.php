<?php

require __DIR__ . '/connect.php';
if($_SERVER['REQUEST_METHOD']=='POST'){
    $player_name=$_POST['player_name'];
    $age=$_POST['age'];
    $city_id=$_POST['city_id'];

    $stmt=$pdo->prepare('INSERT INTO exam_players(player_name,age,city_id)
        VALUES(:player_name,:age,:city_id)');
    $stmt->execute([
        'player_name'=>$player_name,
        'age'=>$age,
        'city_id'=>$city_id]);
    header("Location:index.php");
    exit;
}

?>
<link rel="stylesheet" href="style.css">
<h1>Players</h1>
<form method="post">
  <label for="player_name">player_name:</label><br>
  <input type="text" name="player_name"><br>
  <label for="age">age:</label><br>
  <input type="number"name="age">
  <br>
  <label for="city_id">city_id:</label><br>
  <input type="number"name="city_id">
  <br>
<button type="submit">submit</button>

</form>
<?php

$stmt=$pdo->prepare("SELECT exam_players.player_name, exam_players.age,exam_cities.city_name
FROM exam_cities 
INNER JOIN exam_players  ON exam_players.city_id=
exam_cities.city_id");
$stmt->execute();
$info=$stmt->fetchALL(PDO::FETCH_ASSOC);


?>
<?php foreach($info as $info):?>
<table>
  <tr>
    <th>player_name</th>
    <th>age</th>
    <th>city_name<th>
  </tr> 
  <tr>
    <td><?= htmlspecialchars($info['player_name'])?></td>
    <td><?= htmlspecialchars($info['age'])?></td>
    <td><?= htmlspecialchars($info['city_name'])?></td>
  </tr>
</table>



<?php endforeach; ?>




