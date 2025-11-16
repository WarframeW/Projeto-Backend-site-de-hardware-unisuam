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
    <link rel="stylesheet" href="../CSS/carrinho.css">



</head>

<body>

    <?php include 'headerFull.php'; ?>

    <main class="carrinho-container">
        <h1><i class="bi bi-cart"></i> MEU CARRINHO</h1>

        <!-- Produtos no carrinho -->
        <section class="carrinho-produtos">
            <div class="produto">
                <div class="produto-imagem">
                    <img src="../img/placa-mae.jpg" alt="Placa Mãe Gigabyte">
                </div>
                <div class="produto-detalhes">
                    <h2>Placa Mãe Gigabyte B550M K</h2>
                    <p>Preço no cartão em até 12x sem juros: <strong>R$ 647,05</strong></p>
                    <p>SKU: B550M-K</p>
                </div>
                <div class="produto-qtd-preco">
                    <div class="produto-qtd">
                        <button class="btn-qtd">-</button>
                        <span>1</span>
                        <button class="btn-qtd">+</button>
                    </div>
                    <div class="produto-preco">
                        <span>1 x <strong>R$ 549,99</strong></span>
                    </div>
                </div>
                <div class="produto-remover">
                    <button class="btn-remover"><i class="bi bi-trash"></i></button>
                </div>
            </div>
        </section>

        <section class="carrinho-detalhes">
            <!-- Cupom e Frete -->
            <div class="carrinho-opcoes">
                <div class="cupom">
                    <h3>Cupom de desconto:</h3>
                    <input type="text" placeholder="Cupom">
                    <button class="btn-aplicar"><i class="bi bi-ticket"></i> APLICAR</button>
                </div>
                <div class="frete">
                    <h3>Frete e Prazos:</h3>
                    <input type="text" placeholder="CEP *">
                    <button class="btn-calcular"><i class="bi bi-truck"></i> CALCULAR</button>
                </div>
            </div>

            <!-- Resumo -->
            <section class="carrinho-resumo">
                <h3>Resumo</h3>
                <div class="resumo-detalhes">
                    <p>Subtotal <span>R$ 647,05</span></p>
                    <p>Total <span>R$ 647,05</span></p>
                    <p class="desconto">à vista <strong>R$ 549,99</strong></p>
                    <p class="parcelado">em até 12x de <strong>R$ 53,92</strong></p>
                <button class="btn-finalizar"><i class="bi bi-cart-check"></i> FINALIZAR PEDIDO</button>
            </section>
        </section>
    </main>
    <footer></footer>

</body>

</html>