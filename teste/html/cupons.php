<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>techbox</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">




    <!--css-->
    <link rel="stylesheet" href="../CSS/cupuns.css">



</head>

<body>

    <?php include 'headerFull.php'; ?>

    <main>



        <div class="cupons-container">
            <!-- Cupom 1 -->
            <div class="cupom">
                <div class="cupom-imagem">
                    <img src="../img/memoria/Corsair VENGEANCE RGB PRO DDR4 32GB (2 x 16GB) 3600MHz .jpg" alt="">
                </div>
                <div class="cupom-detalhes">
                    <h2>10% OFF</h2>
                    <p>para compras realizadas no APP</p>
                    <span class="codigo">PromoRam</span>
                </div>

            </div>

            <!-- Cupom 2 -->
            <div class="cupom">
                <div class="cupom-imagem">
                    <img src="../img/pc/Computador Gamer Ryzen 7 5700g Ram 32gb Ddr4 Ssd 480 Gb C 6 Cooler.jpg" alt="">
                </div>
                <div class="cupom-detalhes">
                    <h2>15% OFF</h2>
                    <p>para Periféricos selecionados</p>
                    <span class="codigo">PromoPc</span>
                </div>
            </div>

            <!-- Cupom 3 -->
            <div class="cupom">
                <div class="cupom-imagem">
                    <img src="../img/fonte/Fonte de Alimentação Redragon 500W 80 Plus Bronze PFC Ativo SCabo.jpg" Curvo 165Hz 1ms.jpg" alt="">
                </div>
                <div class="cupom-detalhes">
                    <h2>20% OFF</h2>
                    <p>para compras acima de R$ 1000,00</p>
                    <span class="codigo">PromoFonte</span>
                </div>
            </div>
            <!-- Cupom 4 -->
            <div class="cupom">
                <div class="cupom-imagem">
                    <img src="../img/video/4060.jpg" alt="">
                </div>
                <div class="cupom-detalhes">
                    <h2>25% OFF</h2>
                    <p>para compras acima de R$ 2000,00</p>
                    <span class="codigo">PromoPlaca</span>
                </div>




    </main>
    <footer></footer>

</body>

</html>