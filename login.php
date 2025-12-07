<?php
session_start();
$u="admin"; $p="1234";
if($_POST){
 if($_POST["username"]==$u && $_POST["password"]==$p){
   $_SESSION["user"]=$u; header("Location: dashboard.php"); exit;
 } else echo "Invalid login";
}
?>
<form method='POST'>
<input name='username'><br>
<input name='password' type='password'><br>
<button>Login</button></form>
