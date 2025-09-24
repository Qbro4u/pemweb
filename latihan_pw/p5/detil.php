<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detil</title>
</head>
<body>
    <?php
        $koneksi =  new mysqli("localhost", "root", "", "nwind"); 
        $pid = $_GET['pid'];
        $sql = "select * from products as p, suppliers as s 
        where p.ProductID=$pid and p.SupplierID=s.SupplierID";
        $hasil = $koneksi->query($sql);
        $p = $hasil->fetch_object();
    ?>

    <table>
        <tr>
            <td>Product ID</td>
            <td>:</td>
            <td><?=$p->ProductID?></td>
            
        </tr>
        <tr>
            <td>Product Name</td>
            <td>:</td>
            <td><?=$p->ProductName?></td>
        </tr>
        <tr>
            <td>Unit Price</td>
            <td>:</td>
            <td><?=$p->UnitPrice?></td>
        </tr>
        <tr>
            <td>Quantity Per Unit</td>
            <td>:</td>
            <td><?=$p->QuantityPerUnit?></td>
        </tr>
        <tr>
            <td>Units In Stock</td>
            <td>:</td>
            <td><?=$p->UnitsInStock?></td>
        </tr>
        <tr>
            <td>Units On Order</td>
            <td>:</td>
            <td><?=$p->UnitsOnOrder?></td>
        </tr>
        <tr>
            <td>Reorder Level</td>
            <td>:</td>
            <td><?=$p->ReorderLevel?></td>
        </tr>
        <tr>
            <td>Discontinued</td>
            <td>:</td>
            <td><?=$p->Discontinued?></td>
        </tr>
        <tr>
            <td>Supplier</td>
            <td>:</td>
            <td><?=$p->CompanyName?></td>
        </tr>
        <tr>
            <td>Category ID</td>
            <td>:</td>
            <td><?=$p->CategoryID?></td>
        </tr>
        <tr>
            <td>Jumlah dibeli</td>
            <td>:</td>
            <form action="keranjang.php" method="GET">
                <input type="hidden" name="pid" value="<?=$p->ProductID?>">
            <td><input type="text" name="jumlah"></td>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td><button type="submit">Beli</button></td>
            </form>
        </tr>
    </table>

</body>
</html>