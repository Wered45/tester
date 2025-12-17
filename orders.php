<?php
include 'temp/headr.php';
$sql = 'select * from orders join tovar on orders.id_tovar = tovar.id_tovar
where id_user = "'.$_SESSION['id_user'].'"';
$order = $conect->query($sql);

if (isset($_POST['delet'])) {
  $id_order = $_POST['id_order'];
  $sql = 'delete from orders where id_order = "'.$id_order.'"';
  $conect->query($sql);
  header('Location: orders.php');
  exit;
}
?>
<h3 class="text-danger text-center">Мои заказы</h3>

<table class="table">
  <thead>
    <tr>
      <th scope="col">Название товара</th>
      <th scope="col">Цена</th>
      <th scope="col">Количество</th>
      <th scope="col">Дата</th>
      <th scope="col">Дата</th>
      <th scope="col"></th>
    </tr>
  </thead>
  <tbody>
    <?php while($row = $order->fetch_assoc()){?>
    <tr>
      <th><?=$row['name_tovar']?></th>
      <td><?=$row['price']?></td>
      <td><?=$row['col']?></td>
      <td><?=$row['date']?></td>
      <td><?=$row['status']?></td>
      <td><form method="post">
        <input type="hidden" name="id_order" value="<?=$row['id_order']?>">
        <button type="submit" name="delet" class="btn btn-danger">Удалить</button>
      </form></td>
    </tr>
    </tr>
    <?php }?>
  </tbody>
</table>
<?php
include 'temp/footer.php';
?>