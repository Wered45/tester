<?php
include 'temp/headr.php';
$sql = 'select * from tovar';
$tovar = $conect->query($sql);

if (isset($_POST['sub'])) {
    $col = $_POST['col'];
    $id_tovar = $_POST['id_tovar'];

    $sql = 'insert into orders (col, id_tovar, id_user) values ("'.$col.'", "'.$id_tovar.'", "'.$_SESSION['id_user'].'")';
    $conect->query($sql); 
    header('Location: orders.php');
    exit;
}
?>
<h3 class="text-danger text-center">Главная</h3>
<div class="row">
<?php
while($row = $tovar->fetch_assoc()){
?>
    <div class="card m-3" style="width: 18rem;">
    <img src="<?=$row['img']?>" class="card-img-top" alt="...">
        <div class="card-body">
            <h5 class="card-title"><?=$row['name_tovar']?></h5>
            <p class="card-text"><?=$row['opic']?></p>
            <p class="card-text"><?=$row['price']?>руб.</p>
            <form method="post">
                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label">Введите количество</label>
                    <input type="number" name="col" class="form-control" id="exampleInputPassword1">
                </div>
                 <div class="mb-3 form-check">
                    <input type="hidden" name="id_tovar" value="<?=$row['id_tovar']?>">
                    <button type="submit" name="sub" class="btn btn-danger">Заказть</button>
                 </div>
            </form> 
        </div>
    </div>      
<?php }?>
</div>
<?php
include 'temp/footer.php';
?>