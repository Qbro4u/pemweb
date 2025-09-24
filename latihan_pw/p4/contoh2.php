<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1>Operasi Aritmatika</h1>
            </div>
            <div class="col-md-3">
                <div class="btn-group-vertical" role="group" aria-label="Vertical button group">
                
                    <a href="page.php" class="btn btn-outline-primary"><i class="bi bi-house"></i> Home</a>
                    <a href="page.php" class="btn btn-outline-primary"><i class="bi bi-basket"></i> Product</a>
                    
                    <a href="page.php" class="btn btn-outline-primary"><i class="bi bi-tools"></i> Services</a>
                    
                    <a href="page.php" class="btn btn-outline-primary"><i class="bi bi-whatsapp"></i> Contact</a>
                    
                    <a href="page.php" class="btn btn-outline-primary"><i class="bi bi-info-circle"></i> About</a>
                        
                </div>
            </div>
            <div class="col-md-9">
                <?php
                $bilangan1 = $_GET['a'];
                $bilangan2 = $_GET['b'];
            
                $hasil_penjumlahan = $bilangan1 + $bilangan2;
                $hasil_pengurangan = $bilangan1 - $bilangan2;
                $hasil_perkalian = $bilangan1 * $bilangan2;
                $hasil_pembagian = $bilangan1 / $bilangan2;
                ?>
                <table class="table table-striped">
                    <tr>
                        <td>Hasil Penjumlahan</td>
                        <td>:</td>
                        <td><?php echo $hasil_penjumlahan; ?></td>
                    </tr>
                    <tr>
                        <td>Hasil Pengurangan</td>
                        <td>:</td>
                        <td><?php echo $hasil_pengurangan; ?></td>
                    </tr>
                    <tr>
                        <td>Hasil Perkalian</td>
                        <td>:</td>
                        <td><?php echo $hasil_perkalian; ?></td>
                    </tr>
                    <tr>
                        <td>Hasil Pembagian</td>
                        <td>:</td>
                        <td><?php echo round($hasil_pembagian, 2); ?></td>
                    </tr>
                </table>

            </div>
        </div>
    </div>
</body>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>

</html>