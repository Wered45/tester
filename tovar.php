<?php
include 'temp/headr.php';
if (isset($_POST['tovar'])) {
   $name_tovar = $_POST['name_tovar'];
   $opic = $_POST['opic'];
   $price = $_POST['price'];
   $img = $_POST['img'];

   $sql = 'insert into tovar (name_tovar, opic, price, img) values ("'.$name_tovar.'", "'.$opic.'", "'.$price.'", "'.$img.'")';
   $conect->query($sql);
   header('Location: tovar.php');
   exit;
}

$sql_tovar = 'select * from tovar';
$tovar = $conect->query($sql_tovar);

if (isset($_POST['delet'])) {
  $id_tovar = $_POST['id_tovar'];
  $sql = 'delete from tovar where id_tovar = "'.$id_tovar.'"';
  $conect->query($sql);
  header('Location: tovar.php');
  exit;
}

if (isset($_POST['update'])) {
  $name_tovar = $_POST['name_tovar'];
  $price = $_POST['price'];
  $opic = $_POST['opic'];
  $id_tovar = $_POST['id_tovar'];

  $sql_update = 'update tovar set name_tovar = "'.$name_tovar.'", price = "'.$price.'", opic = "'.$opic.'" where id_tovar = "'.$id_tovar.'"';
  $conect->query($sql_update);
  header('Location: tovar.php');
  exit;
}
?>
<form method="post">
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Введите название товара</label>
    <input required type="text" name="name_tovar" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
  </div>
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Введите описание</label>
    <input required type="text" name="opic" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
  </div>
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Введите цену</label>
    <input required type="numbar" name="price" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
  </div>
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Введите картинку</label>
    <input required type="text" name="img" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
  </div>
  <button type="submit" name="tovar" class="btn btn-danger">Добавить</button>
</form>

<h3 class="text-danger text-center">Товары</h3>

<table class="table">
  <thead>
    <tr>
      <th scope="col">Название товара</th>
      <th scope="col">Цена</th>
      <th scope="col">Описание</th>
      <th scope="col"></th>
    </tr>
  </thead>
  <tbody>
    <?php while($row = $tovar->fetch_assoc()){?>
    <tr><form method="post"><input type="hidden" name="id_tovar" value="<?=$row['id_tovar']?>">
      <th><input name="name_tovar" type='text' value="<?=$row['name_tovar']?>"/></th>
      <td><input name="price" type='number' value="<?=$row['price']?>"/></td>
      <td><input name="opic" type='text' value="<?=$row['opic']?>"/></td>
       <td>
        <input type="hidden" name="id_tovar" value="<?=$row['id_tovar']?>">
        <button type="submit" name="update" class="btn btn-dark">Изменит</button>
      </td>
    </form>
       <td>
<form method="post">
        <input type="hidden" name="id_tovar" value="<?=$row['id_tovar']?>">
        <button type="submit" name="delet" class="btn btn-danger">Удалить</button>
      </form>
       </td>
    </tr>
    <?php }?>
  </tbody>
</table>
<?php
include 'temp/footer.php';
?>