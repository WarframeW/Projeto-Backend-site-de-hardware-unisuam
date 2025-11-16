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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js
    ">



    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cal+Sans&display=swap" rel="stylesheet">



    <!--css-->
    <link rel="stylesheet" href="../CSS/videos.css">



</head>

<body>

    <?php include 'headerFull.php'; ?>

    <div class="container-principal">

        <main class="main">

            <!-- Filtros -->
            <aside class="filtros">
                <h3>Filtros</h3>

                <label for="serie">Série</label>
                <select id="serie">
                    <option></option>
                    <option>RTX 30</option>
                    <option>RTX 40</option>
                    <option>RX 6000</option>
                </select>

                <label for="marca">Marca</label>
                <select id="marca">
                    <option></option>
                    <option>Gigabyte</option>
                    <option>Asus</option>
                    <option>MSI</option>
                </select>

                <label for="memoria">Memória</label>
                <select id="memoria">
                    <option></option>
                    <option>4GB</option>
                    <option>6GB</option>
                    <option>8GB</option>
                    <option>12GB</option>
                </select>

                <label for="rgb">RGB</label>
                <select id="rgb">
                    <option></option>
                    <option>Sim</option>
                    <option>Não</option>
                </select>

                <div class="preco">

                    <label for="preco">Preço Máximo: <span id="valor-preco">R$ 0</span></label>
                    <input type="range" id="preco" min="0" max="9999" step="1" value="0" oninput="atualizarPreco(this.value)">

                </div>

                <button>Aplicar Filtros</button>
            </aside>

            <section class="produtos">
                <h2>Produtos</h2>
                <div class="grid-produtos">

                    <!-- Produto 1 -->
                    <div class="produto">
                        <div class="talugs">
                            <img src="../img/perifericos/Kit Combo Periféricos Teclado Abnt2 + Mouse Óptico + Mouse Pad Estampado.jpg" alt="">
                        </div>
                        <h3>Kit Combo Periféricos</h3>
                        <p>R$ 3.799,00</p>
                        <h6>Á vista no pix R$ 999,00</h6>
                        <h6>ou ate 12x de R$770</h6>
                        <button>ADCIONAR AO CARRINHO</button>
                    </div>

                    <!-- Produto 2 -->
                    <div class="produto">
                        <div class="talugs">
                            <img src="../img/perifericos/ELG CGDF41 - Combo Gamer Mouse + Teclado + Headset + Mousepad Delta Force.jpg" alt="">
                        </div>
                        <h3>Combo Gamer</h3>
                        <p>R$ 849,90</p>
                        <h6>Á vista no pix R$ 328,00</h6>
                        <h6>ou ate 12x de R$650</h6>
                        <button>ADCIONAR AO CARRINHO</button>

                    </div>

                    <!-- Produto 3 -->
                    <div class="produto">
                        <div class="talugs">
                            <img src="../img/perifericos/Kit Teclado Semi Mecânico Gamer Led Rgb Multimídia Mouse Laser 3 Botões Usb 2.0 Pc Computador Notebook Mac.jpg" alt="">
                        </div>
                        <h3>Kit Teclado Semi Mecânico Game</h3>
                        <p>R$ 399,90</p>
                        <h6>Á vista no pix R$ 500,00</h6>
                        <h6>ou ate 12x de R$650</h6>
                        <button>ADCIONAR AO CARRINHO</button>
                    </div>


                </div>
            </section>
        </main>




        <script>
            function atualizarPreco(valor) {
                document.getElementById("valor-preco").innerText = `R$ ${valor}`;
            }
        </script>


</body>

</html>