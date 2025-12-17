<?php
include 'temp/headr.php';
if (isset($_POST['auto'])) {
    $login = $_POST['login'];
    $password = $_POST['password'];

    $sql = 'select * from users join role on users.id_role = role.id_role
    where login = "'.$login.'" and password = "'.$password.'"';
    $user = $conect->query($sql)->fetch_assoc();

    if ($user) {
        $_SESSION['id_role'] = $user['id_role'];
        $_SESSION['id_user'] = $user['id_user'];

        if ($user['id_role'] == 1) {
            header('Location: client.php');
            exit;
        }else{
            header('Location: admin.php');
            exit;
        }
    }else{
        echo '<h3 class"text-danger text-center">Неверный логин или пароль!</h3>';
    }
}
?>
<form method="post">
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Введите логин</label>
    <input required type="text" name="login" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
  </div>
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Введите пароль</label>
    <input required type="password" name="password" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
  </div>
  <button type="submit" name="auto" class="btn btn-danger">Войти</button>
</form>
<?php
include 'temp/footer.php';
?>