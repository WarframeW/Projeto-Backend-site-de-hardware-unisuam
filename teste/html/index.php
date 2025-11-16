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
  <link rel="stylesheet" href="../CSS/inde.css">



</head>

<body>

  <?php include 'headerFull.php'; ?>

  <main>


    <div class="conteudo">

      <section class="banner">
        <img src="../img/Designer (2).jpeg" alt="Banner TechBox">
      </section>

      <section class="produtos" style="background: linear-gradient(to right,#1A001A, #380a41, #1A001A);">
        <h2>PRODUTOS</h2>
        <div class="grid-produtos">

          <!-- Produto 1 -->
          <div class="produto">
            <div class="talugs">
              <img src="../img/video/4060.jpg" alt="Placa de Vídeo">
            </div>
            <h3>RTX 4060 Super</h3>
            <p>R$ 3.799,00</p>
            <h6>À vista no pix R$ 3.299,00</h6>
            <h6>ou até 12x de R$ 379,90</h6>
            <button class="btn btn-primary">ADICIONAR AO CARRINHO</button>
          </div>

          <!-- Produto 2 -->
          <div class="produto">
            <div class="talugs">
              <img src="../img/processadores/AMD Ryzen 5 5600GT 6-Core, 24-Thread.jpg" alt="Processador">
            </div>
            <h3>AMD Ryzen 5 5600GT</h3>
            <p>R$ 849,90</p>
            <h6>À vista no pix R$ 749,00</h6>
            <h6>ou até 12x de R$ 84,90</h6>
            <button class="btn btn-primary">ADICIONAR AO CARRINHO</button>
          </div>

          <!-- Produto 3 -->
          <div class="produto">
            <div class="talugs">
              <img src="../img/ssd/SSD ADATA SU650 240GB.jpg" alt="SSD">
            </div>
            <h3>SSD ADATA SU650 240GB</h3>
            <p>R$ 399,90</p>
            <h6>À vista no pix R$ 349,00</h6>
            <h6>ou até 12x de R$ 39,90</h6>
            <button class="btn btn-primary">ADICIONAR AO CARRINHO</button>
          </div>

        </div>
      </section>


    </div>

  </main>



  <footer>
    <p>2025 TECHBOX - Todos os direitos reservados.</p>
    <p>tem alguma duvida? fale com o nosso suporte <a href="../html/atendimento.php">SUPORTE</a></p>

  </footer>





  <script>
    document.addEventListener("DOMContentLoaded", function() {
      const dropLinks = document.querySelectorAll(".drop-hover > a");

      dropLinks.forEach(link => {
        link.addEventListener("click", function(event) {
          const dropMenu = link.nextElementSibling;

          // Se o dropdown estiver visível e for clicado novamente, fecha
          if (dropMenu.classList.contains("open")) {
            dropMenu.classList.remove("open");
          } else {
            // Caso contrário, abre o dropdown
            dropMenu.classList.add("open");
          }

          // Fecha todos os outros dropdowns ao clicar em um novo
          dropLinks.forEach(otherLink => {
            if (otherLink !== link) {
              const otherDropMenu = otherLink.nextElementSibling;
              otherDropMenu.classList.remove("open");
            }
          });

          // Impede o comportamento padrão do link
          event.preventDefault();
        });
      });
    });
  </script>





</body>

</html>