<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        // step 1
        $koneksi =  new mysqli("localhost", "root", "", "nwind"); 
        $sql = "select * from categories";
        $hasil = $koneksi->query($sql);
        echo "<ul>";
        while ($c = $hasil->fetch_object()) {
            // var_dump($c);
            echo "<li><a href='product.php?kategori=$c->CategoryID'>$c->CategoryName</a></li>";
        }



        // step 2
        $kategori = $_GET['kategori'];
        $sql = "select * from products where CategoryID=$kategori";
        $product = $koneksi->query($sql);

        ?>
        <!-- wilayah html -->
        <table>
            <?php
            while ($p =  $product->fetch_object()) {
                ?>
                <tr>
                    <td><?=$p->ProductID?></td>
                    <td><a href="detil.php?pid=<?=$p->ProductID?>"><?=$p->ProductName?></a></td>
                    <td><?=$p->UnitPrice?></td>
                </tr>
                <?php

                
            }      
        
            ?>
        </table>
</body>
</html>