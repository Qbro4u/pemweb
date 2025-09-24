<?php
session_name("keranjang");
session_start();
$koneksi =  new mysqli("localhost", "root", "", "nwind");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang</title>
</head>
<body>
    <?php
        $pid = $_GET['pid'];
        $jumlah = $_GET['jumlah'];
        $_SESSION['keranjang'][$pid] = $jumlah;
        // var_dump($_SESSION['keranjang']);
        // echo "Produk $pid sejumlah $jumlah telah masuk keranjang";
        print("<table>");
        $total = 0;
        foreach($_SESSION['keranjang'] as $p => $j){
            $sql = "select * from products where ProductID=$p";
            $hasil = $koneksi->query($sql);
            $prod = $hasil->fetch_object();
            $pn = $prod->ProductName;
            $harga = $prod->UnitPrice;
            $subtotal = $harga * $j;
            $total = $total + $subtotal;
            // echo "Produk ($p) $pn dengan harga satuan $harga sejumlah $j subtotal $subtotal <br>";

            print("<tr>");
            print("<td>$p</td>");
            print("<td>$pn</td>");
            print("<td>$harga</td>");
            print("<td>$j</td>");
            print("<td>$subtotal</td>");
            print("</tr>");
        }
        print("</table>");
        print("Total Belanja : $total");
    ?>
</body>
</html>