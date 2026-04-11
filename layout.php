<?php
function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function page_start($title, $heading)
{
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo e($title); ?></title>
  <style>
    body { margin: 0; padding: 0; font-family: Arial, sans-serif; }
    h1, h2, p { margin: 10px; }
    ul { list-style-type: none; margin: 0; padding: 0; overflow: hidden; background-color: #333333; }
    ul li { float: left; }
    ul li a { display: block; color: white; text-align: center; padding: 14px 16px; text-decoration: none; }
    ul li a:hover { background-color: #111111; }
    table, th, td { border: 1px solid black; border-collapse: collapse; }
    th, td { text-align: left; padding: 10px; }
    .wrapper { padding: 10px; }
    .button {
      background-color: #04AA6D;
      border: none;
      color: white;
      padding: 10px 20px;
      text-decoration: none;
      display: inline-block;
      cursor: pointer;
      margin-right: 6px;
    }
    .button.delete { background-color: #d9534f; }
    .button.secondary { background-color: #5bc0de; }
    form { max-width: 800px; margin: 10px; }
    .row { margin-bottom: 10px; }
    label { display: inline-block; width: 220px; font-weight: bold; }
    input, select { padding: 8px; width: 300px; }
    .notice { margin: 10px; padding: 10px; background: #e8f5e9; border: 1px solid #2e7d32; color: #1b5e20; }
    #searchInput { padding: 8px; margin: 10px; width: 280px; }
  </style>
</head>
<body>
  <table>
    <tr>
      <td><img src="Chain pic.png" width="500" height="333" alt="Supply chain"></td>
      <td><h1>Supply Chain Management System for Agricultural Products</h1></td>
    </tr>
  </table>

  <ul>
    <li><a href="home.php">Home</a></li>
    <li><a href="PM.php">Product Record Management</a></li>
    <li><a href="Stock.php">Stock Level Monitoring</a></li>
    <li><a href="Transport.php">Transportation Activities</a></li>
    <li><a href="Shipment.php">Shipment Tracking</a></li>
    <li><a href="Temperature.php">Temperature & Condition Monitoring</a></li>
    <li><a href="Document.php">Shipping Document</a></li>
  </ul>

  <h2><?php echo e($heading); ?></h2>
  <div class="wrapper">
<?php
}

function page_end()
{
    ?>
  </div>
</body>
</html>
<?php
}

