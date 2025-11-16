<?php
$senha = 'aaaaaaaa'; // Coloque aqui a senha que você quer usar
$hash = password_hash($senha, PASSWORD_DEFAULT);
echo "Hash da senha: " . $hash;
