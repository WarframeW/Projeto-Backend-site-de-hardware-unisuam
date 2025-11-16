<header>
    <section class="top-header">
        <div class="interface">

            <div class="title">
                <img src="Logo_Warfeni.png" style="width: 3rem; height: 3rem;" alt="">
                <a href="./html/index.php">TECHBOX</a>
            </div>

            <div class="icons">
                <a href="<?php echo isset($_SESSION['usuario_logado']['id']) ? ' html/perfil.php' : 'login.php'; ?>">

                    <button>
                        <i class="bi bi-person"></i>
                    </button>
                </a>
                <a href="./html/atendimento.php">
                    <button>
                        <i class="bi bi-telephone"></i>
                    </button>
                </a>
                <a href="./html/favorito.php">
                    <button>
                        <i class="bi bi-heart"></i>
                    </button>
                </a>
                <a href="./html/carrinho.php">
                    <button>
                        <i class="bi bi-cart"></i>
                    </button>
                </a>
            </div>

        </div>
    </section>
</header>