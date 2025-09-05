<?php

$produtos = require 'src/Produto.php';
require 'src/Carrinho.php';

$carrinho = criarCarrinho();

echo "Caso 1 — Adicionar produto id=1, quantidade 2:<br>";
echo adicionarAoCarrinho($carrinho, $produtos, 1, 2) . "<br><br>";

echo "Caso 2 — Adicionar produto id=3, quantidade 10:<br>";
echo adicionarAoCarrinho($carrinho, $produtos, 3, 10) . "<br><br>";

echo "Caso 3 — Remover produto id=2:<br>";
echo removerDoCarrinho($carrinho, $produtos, 2) . "<br><br>";

echo "Caso 4 — Itens no carrinho:<br>";
$itens = listarCarrinho($carrinho, $produtos);
foreach ($itens as $item) {
    echo "Produto: {$item['nome']} | Quantidade: {$item['quantidade']} | Subtotal: R$ {$item['subtotal']}<br>";
}

echo "Total sem desconto: R$ " . calcularTotal($carrinho, $produtos) . "<br>";
echo "Total com DESCONTO10: R$ " . calcularTotal($carrinho, $produtos, 'DESCONTO10') . "<br>";

?>
