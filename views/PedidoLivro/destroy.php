<?php
require "../../autoload.php";

// Coletar os valores enviados pela URL
$idPedido = $_GET['idPedido'];
$idLivro = $_GET['idLivro'];

// Instanciar o DAO
$dao = new PedidoLivroDAO();

// Excluir o livro do pedido
$dao->destroy($idPedido, $idLivro);

// Redirecionar para a página de cadastro
header('Location: create.php?id=' . $idPedido);
exit;
?>