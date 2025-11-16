<header>
    <section class="top-header">
        <div class="interface">

            <div class="title">
                <img src="../img/Logo_Warfeni.png" style="width: 3rem; height: 3rem;" alt="">
                <a href="../html/index.php">TECHBOX</a>
            </div>



            <div class="icons">
                <a href="<?php
                            if (isset($_SESSION['usuario_logado'])) {
                                echo $_SESSION['usuario_logado']['tipo'] === 'admin'
                                    ? '../html/admin.php'
                                    : 'perfil.php';
                            } else {
                                echo '../login.php';
                            }
                        ?>">


                    <button>
                        <i class="bi bi-person"></i>
                    </button>
                </a>
                <a href="../html/atendimento.php"><button>
                        <i class="bi bi-telephone"></i>
                    </button></a>

                <a href="../html/favorito.php"><button>
                        <i class="bi bi-heart"></i>
                    </button></a>
                <a href="../html/carrinho.php"><button>
                        <i class="bi bi-cart"></i>
                    </button></a>


            </div>
        </div>
    </section>






    <section class="bottom-header">
        <nav class="navbar-segundo">
            <ul>
                <li class="drop-hover">
                    <a href="#">DEPARTAMENTOS <i class="bi bi-caret-down-fill"></i></a>
                    <div class="drop">
                        <a href="../html/video.php">PLACA DE VIDEO</a>
                        <a href="../html/processador.php">PROCESSADOR</a>
                        <a href="../html/fonte.php">FONTE</a>
                        <a href="../html/ssd.php">SSD</a>
                        <a href="../html/memoria.php">RAM</a>
                    </div>
                </li>

                <li><a href="../html/cupons.php">CUPONS</a></li>
                <li><a href="../html/tudo.php">HARDWARE</a></li>
                <li><a href="../html/pc.php">COMPUTADORES</a></li>
                <li><a href="../html/perifericos.php">PERIFÉRICOS</a></li>
            </ul>
        </nav>
    </section>

</header>