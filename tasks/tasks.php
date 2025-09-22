<?php
require_once __DIR__ . '/../config/connect.php';
require_once __DIR__ . '/../auth/Auth.php';

$userId = Auth::check($pdo);
if (!$userId) {
    header("Location: ../auth/login.php");
    exit;
}
else {
  $sql= $pdo->query("SELECT * FROM tasks");
  $tasks = $sql->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../tasks/css/style.css">
    <title>Товары</title>
    
</head>
<body>
<div class="container">
  <table> 
   <tr>
     <th>id</th>
     <th>Название</th>
     <th>Описание</th>
     <th>Цена</th>
     <th>&#9830;</th>
     <th>&#9998;</th>
     <th>&#10006;</th>
   </tr>
     <?php
     
      foreach($tasks as $item) :
        ?>  
      
          <tr>
            <td><?= $item[0] ?></td>
            <td><?= $item[1] ?></td>
            <td><?= $item[2] ?></td>
            <td><?= $item[3] ?></td>
            <td><a href="../tasks/view_task.php?taskId=<?= $item[0] ?>">Просмотреть</a></td>
            <td><a href="../tasks/edit_task.php?taskId=<?= $item[0] ?>">Редактировать</a></td>
            <td class="actions">
            <form action="../tasks/delete_task.php" method="post" style="display:inline;"
                  onsubmit="return confirm('Вы уверены, что хотите удалить задачу?');">
                <input type="hidden" name="taskId" value="<?= $item[0] ?>">
                <button type="submit">Удалить</button>
            </form>
             
            </td>
          </tr> 
               
    <?php endforeach; 
    ?> 
  </table>
 <form action="../tasks/add_task.php" method="post">
    <button type="submit" >Добавить новый товар</button>
 </form>

 <footer>
      <a href="../auth/logout.php">Выйти с этого устройства</a> |
      <a href="../auth/logout_all.php">Выйти со всех устройств</a>
  </footer>
</div>
                
 
</body> 
</html> 

<?php } ?>