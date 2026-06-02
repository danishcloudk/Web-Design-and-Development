<?php
$conn = mysqli_connect("localhost","root","","ecommerce_db");

$query = "SELECT * FROM products";
$result = mysqli_query($conn,$query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>All Products</title>
    <style>
        table{
            width:100%;
            border-collapse:collapse;
        }
        th,td{
            border:1px solid black;
            padding:10px;
            text-align:center;
        }
        th{
            background:lightblue;
        }
    </style>
</head>
<body>

<h2>All Products</h2>

<table>
<tr>
    <th>ID</th>
    <th>SKU</th>
    <th>Name</th>
    <th>Price</th>
    <th>Stock</th>
</tr>

<?php
while($row=mysqli_fetch_assoc($result))
{
?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['sku']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['price']; ?></td>
    <td><?php echo $row['stock']; ?></td>
</tr>

<?php } ?>

</table>

</body>
</html>