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
    <link rel="stylesheet" href="../CSS/atendimento.css">



</head>

<body>

    <?php include 'headerFull.php'; ?>
    
    <main class="d-flex justify-content-center align-items-center" style="height: 80vh;">
        <form class="container" style="background-color: whitesmoke; width: 580px; border-radius: 15px; padding: 30px; ">
            <div class="mb-3">
                <label for="nome" class="form-label">Seu Nome:</label>
                <input type="text" class="form-control" id="nome" name="nome" placeholder="Digite seu nome" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Seu Email:</label>
                <input type="email" class="form-control" id="email" name="email" placeholder="Digite seu email" required>
            </div>
            <div class="mb-3">
                <label for="assunto" class="form-label">Assunto:</label>
                <input type="text" class="form-control" id="assunto" name="assunto" placeholder="Digite o assunto" required>
            </div>
            <div class="mb-3">
                <label for="mensagem" class="form-label">Mensagem:</label>
                <textarea class="form-control" id="mensagem" name="mensagem" rows="5" placeholder="Digite sua mensagem" required></textarea>
            </div>
            <div class="text-center">
                <button type="submit" style="margin-right: 15px;">Entrar</button>
                <button type="reset">Limpar</button>
            </div>
        </form>
    </main>
    <footer></footer>

</body>

</html>