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
    <link rel="stylesheet" href="../CSS/fav.css">



</head>

<body>

    <?php include 'headerFull.php'; ?>

    <main>
        <div class="produto">
            <div class="produto-imagem">
                <img src="../img/fonte/Fonte de Alimentação Redragon 500W 80 Plus Bronze PFC Ativo SCabo.jpg" alt="Headset Gamer">
            </div>
            <div class="produto-detalhes">
                <span class="marca">Redragon</span>
                <h2 class="nome-produto">Redragon 500W 80 Plus Bronze</h2>
                <div class="avaliacao">
                    <span class="estrelas">★★★★★</span>
                    <span class="comentarios">(33)</span>
                </div>
            </div>
            <div class="produto-preco">
                <span class="preco-antigo">R$ 199,99</span>
                <span class="preco-atual">R$ 169,99</span>
                <span class="preco-pix">À vista no Pix</span>
            </div>
            <div class="produto-acoes">
                <button class="btn-comprar">
                    <i class="bi bi-cart"></i> COMPRAR
                </button>
            </div>
        </div>
    </main>
    <footer></footer>


</body>

</html>