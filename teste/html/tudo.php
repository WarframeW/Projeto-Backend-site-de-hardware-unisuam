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
                            <img src="../img/fonte/Fonte de Alimentação Redragon 500W 80 Plus Bronze PFC Ativo SCabo.jpg" alt="">
                        </div>
                        <h3>Redragon 500W 80 Plus Bronze</h3>
                        <p>R$ 3.799,00</p>
                        <h6>Á vista no pix R$ 999,00</h6>
                        <h6>ou ate 12x de R$770</h6>
                        <button>ADCIONAR AO CARRINHO</button>
                    </div>

                    <!-- Produto 2 -->
                    <div class="produto">
                        <div class="talugs">
                            <img src="../img/fonte/Fonte Mancer Thunder 500W.jpg" alt="">
                        </div>
                        <h3>Fonte Mancer Thunder 500W</h3>
                        <p>R$ 849,90</p>
                        <h6>Á vista no pix R$ 328,00</h6>
                        <h6>ou ate 12x de R$650</h6>
                        <button>ADCIONAR AO CARRINHO</button>

                    </div>

                    <!-- Produto 3 -->
                    <div class="produto">
                        <div class="talugs">
                            <img src="../img/fonte/GAMEMAX Fonte Gamer GP650 80 Plus Bronze PFC Ativo Preta 650W, PRETO.jpg" alt="">
                        </div>
                        <h3>GAMEMAX Fonte Gamer</h3>
                        <p>R$ 399,90</p>
                        <h6>Á vista no pix R$ 500,00</h6>
                        <h6>ou ate 12x de R$650</h6>
                        <button>ADCIONAR AO CARRINHO</button>
                    </div>




                    <div class="produto">
                        <div class="talugs">
                            <img src="../img/memoria/Corsair VENGEANCE RGB PRO DDR4 32GB (2 x 16GB) 3600MHz .jpg" alt="">
                        </div>
                        <h3>Corsair VENGEANCE RGB</h3>
                        <p>R$ 3.799,00</p>
                        <h6>Á vista no pix R$ 999,00</h6>
                        <h6>ou ate 12x de R$770</h6>
                        <button>ADCIONAR AO CARRINHO</button>
                    </div>

                    <!-- Produto 2 -->
                    <div class="produto">
                        <div class="talugs">
                            <img src="../img/memoria/Gammix D35 8GB DDR4 3200 Mhz.jpg" alt="">
                        </div>
                        <h3>Gammix D35 8GB DDR4 3200</h3>
                        <p>R$ 849,90</p>
                        <h6>Á vista no pix R$ 328,00</h6>
                        <h6>ou ate 12x de R$650</h6>
                        <button>ADCIONAR AO CARRINHO</button>

                    </div>

                    <!-- Produto 3 -->
                    <div class="produto">
                        <div class="talugs">
                            <img src="../img/memoria/HyperX Fury (2 de 8GB) DIMM DDR4.jpg" alt="">
                        </div>
                        <h3>HyperX Fury (2 de 8GB)</h3>
                        <p>R$ 399,90</p>
                        <h6>Á vista no pix R$ 500,00</h6>
                        <h6>ou ate 12x de R$650</h6>
                        <button>ADCIONAR AO CARRINHO</button>
                    </div>

                    <!-- Produto 1 -->
                    <div class="produto">
                        <div class="talugs">
                            <img src="../img/pc/Computador Gamer Ryzen 7 5700g Ram 32gb Ddr4 Ssd 480 Gb C 6 Cooler.jpg" alt="">
                        </div>
                        <h3>Computador Gamer Ryzen 7 5700g</h3>
                        <p>R$ 3.799,00</p>
                        <h6>Á vista no pix R$ 999,00</h6>
                        <h6>ou ate 12x de R$770</h6>
                        <button>ADCIONAR AO CARRINHO</button>
                    </div>

                    <!-- Produto 2 -->
                    <div class="produto">
                        <div class="talugs">
                            <img src="../img/pc/PC Gamer Mancer, AMD Ryzen 5, RX Vega 11, 16GB DDR4, SSD 480GB, Fonte 500W 80 Plus.jpg" alt="">
                        </div>
                        <h3>PC Gamer Mancer</h3>
                        <p>R$ 849,90</p>
                        <h6>Á vista no pix R$ 328,00</h6>
                        <h6>ou ate 12x de R$650</h6>
                        <button>ADCIONAR AO CARRINHO</button>

                    </div>

                    <!-- Produto 3 -->
                    <div class="produto">
                        <div class="talugs">
                            <img src="../img/pc/PC GAMER RYZEN 5 5600GT, 16GB DDR4, SSD M.2 NVME 500GB, VEGA 7, GB1791jpg.jpg" alt="">
                        </div>
                        <h3>PC GAMER RYZEN 5 5600GT</h3>
                        <p>R$ 399,90</p>
                        <h6>Á vista no pix R$ 500,00</h6>
                        <h6>ou ate 12x de R$650</h6>
                        <button>ADCIONAR AO CARRINHO</button>
                    </div>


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



                    <!-- Produto 1 -->
                    <div class="produto">
                        <div class="talugs">
                            <img src="../img/processadores/AMD Ryzen 5 5600GT 6-Core, 24-Thread.jpg" alt="">
                        </div>
                        <h3>AMD Ryzen 5 5600GT 6-Core</h3>
                        <p>R$ 3.799,00</p>
                        <h6>Á vista no pix R$ 999,00</h6>
                        <h6>ou ate 12x de R$770</h6>
                        <button>ADCIONAR AO CARRINHO</button>
                    </div>

                    <!-- Produto 2 -->
                    <div class="produto">
                        <div class="talugs">
                            <img src="../img/processadores/Intel Core i5-11600 2.8GHz.jpg" alt="">
                        </div>
                        <h3>Intel Core i5-11600</h3>
                        <p>R$ 849,90</p>
                        <h6>Á vista no pix R$ 328,00</h6>
                        <h6>ou ate 12x de R$650</h6>
                        <button>ADCIONAR AO CARRINHO</button>

                    </div>

                    <!-- Produto 3 -->
                    <div class="produto">
                        <div class="talugs">
                            <img src="../img/processadores/PROCESSADOR AMD RYZEN 7 5700G 3.8GHz (MAX TURBO 4.6GHz) 16MB CACHE AM4 100-100000263BOXjpg.jpg" alt="">
                        </div>
                        <h3>PROCESSADOR AMD RYZEN 7 5700G</h3>
                        <p>R$ 399,90</p>
                        <h6>Á vista no pix R$ 500,00</h6>
                        <h6>ou ate 12x de R$650</h6>
                        <button>ADCIONAR AO CARRINHO</button>
                    </div>


                    <!-- Produto 1 -->
                    <div class="produto">
                        <div class="talugs">
                            <img src="../img/ssd/SSD ADATA SU650 240GB.jpg" alt="">
                        </div>
                        <h3>SSD ADATA SU650 240GB</h3>
                        <p>R$ 3.799,00</p>
                        <h6>Á vista no pix R$ 999,00</h6>
                        <h6>ou ate 12x de R$770</h6>
                        <button>ADCIONAR AO CARRINHO</button>
                    </div>

                    <!-- Produto 2 -->
                    <div class="produto">
                        <div class="talugs">
                            <img src="../img/ssd/SSD Adata SU650 480GB SATA III 2.5.jpg" alt="">
                        </div>
                        <h3>SSD Adata SU650 480GB SATA III 2.5</h3>
                        <p>R$ 849,90</p>
                        <h6>Á vista no pix R$ 328,00</h6>
                        <h6>ou ate 12x de R$650</h6>
                        <button>ADCIONAR AO CARRINHO</button>

                    </div>

                    <!-- Produto 3 -->
                    <div class="produto">
                        <div class="talugs">
                            <img src="../img/ssd/SSD Interno GREEN 1TB, Western Digital, Armazenamento Interno SSD WDS100T2G0A.jpg" alt="">
                        </div>
                        <h3>SSD Interno GREEN 1TB, Western Digital</h3>
                        <p>R$ 399,90</p>
                        <h6>Á vista no pix R$ 500,00</h6>
                        <h6>ou ate 12x de R$650</h6>
                        <button>ADCIONAR AO CARRINHO</button>
                    </div>


                    <!-- Produto 1 -->
                    <div class="produto">
                        <div class="talugs">
                            <img src="../img/video/4060.jpg" alt="">
                        </div>
                        <h3>GEFORCE RTX 4060</h3>
                        <p>R$ 3.799,00</p>
                        <h6>Á vista no pix R$ 999,00</h6>
                        <h6>ou ate 12x de R$770</h6>
                        <button>ADCIONAR AO CARRINHO</button>
                    </div>

                    <!-- Produto 2 -->
                    <div class="produto">
                        <div class="talugs">
                            <img src="../img/video/GPU RX 550 4GB GDDR5 128 .jpg" alt="">
                        </div>
                        <h3>GTX 950</h3>
                        <p>R$ 849,90</p>
                        <h6>Á vista no pix R$ 328,00</h6>
                        <h6>ou ate 12x de R$650</h6>
                        <button>ADCIONAR AO CARRINHO</button>

                    </div>

                    <!-- Produto 3 -->
                    <div class="produto">
                        <div class="talugs">
                            <img src="../img/video/rtx3050.jpg" alt="">
                        </div>
                        <h3>GEFORCE RTX 3050</h3>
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