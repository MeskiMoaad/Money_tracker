<?php
echo $_SERVER['REQUEST_METHOD'] ?? 'UNKNOWN'
?>
<!DOCTYPE html>
<html>
<head>
<title>MONEY TRACKER</title>
</head>
<body>
<h1>Smart Wallet</h1>
<p>Hello i'm an AI engineer</p>
<form method="post" action ="test.php">
<input type = "text" name="username"  required>
<input type="submit" value="submit">
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST')
{
  if(isset($_POST['username']))
{
  echo  'Welcome '. htmlspecialchars($_POST['username']);
}
}
if ($_SERVER['REQUEST_METHOD'] === 'GET')
{
  echo $_SERVER['REQUEST_METHOD'];
}
?>
</form>
</body>
</html>
