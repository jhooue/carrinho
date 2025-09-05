<?php

// Inicializa carrinho vazio
function criarCarrinho(): array
{
    return [];
}

// Busca produto pelo id na lista de produtos
function buscarProduto(array $produtos, int $idProduto): ?array
{
    foreach ($produtos as $produto) {
        if ($produto['id'] === $idProduto) {
            return $produto;
        }
    }
    return null;
}

// Atualiza estoque dos produtos
function atualizarEstoque(array &$produtos, int $idProduto, int $quantidade): void
{
    foreach ($produtos as &$produto) {
        if ($produto['id'] === $idProduto) {
            $produto['estoque'] -= $quantidade;
            break;
        }
    }
}

// Restitui estoque (quando remove do carrinho)
function restituirEstoque(array &$produtos, int $idProduto, int $quantidade): void
{
    foreach ($produtos as &$produto) {
        if ($produto['id'] === $idProduto) {
            $produto['estoque'] += $quantidade;
            break;
        }
    }
}

// Adiciona item ao carrinho
function adicionarAoCarrinho(array &$carrinho, array &$produtos, int $idProduto, int $quantidade): string
{
    $produto = buscarProduto($produtos, $idProduto);
    if (!$produto) {
        return "Produto não encontrado.";
    }
    if ($produto['estoque'] < $quantidade) {
        return "Estoque insuficiente.";
    }
    foreach ($carrinho as &$item) {
        if ($item['id_produto'] === $idProduto) {
            $item['quantidade'] += $quantidade;
            atualizarEstoque($produtos, $idProduto, $quantidade);
            return "Produto adicionado ao carrinho.";
        }
    }
    $carrinho[] = [
        'id_produto' => $idProduto,
        'quantidade' => $quantidade,
    ];
    atualizarEstoque($produtos, $idProduto, $quantidade);
    return "Produto adicionado ao carrinho.";
}

// Remove item do carrinho
function removerDoCarrinho(array &$carrinho, array &$produtos, int $idProduto): string
{
    foreach ($carrinho as $key => $item) {
        if ($item['id_produto'] === $idProduto) {
            restituirEstoque($produtos, $idProduto, $item['quantidade']);
            unset($carrinho[$key]);
            // Reindexa array para evitar buracos
            $carrinho = array_values($carrinho);
            return "Produto removido do carrinho.";
        }
    }
    return "Produto não está no carrinho.";
}

// Lista itens do carrinho com nome, quantidade, subtotal
function listarCarrinho(array $carrinho, array $produtos): array
{
    $resultado = [];
    foreach ($carrinho as $item) {
        $produto = buscarProduto($produtos, $item['id_produto']);
        if ($produto) {
            $subtotal = $produto['preco'] * $item['quantidade'];
            $resultado[] = [
                'nome' => $produto['nome'],
                'quantidade' => $item['quantidade'],
                'subtotal' => $subtotal,
            ];
        }
    }
    return $resultado;
}

// Calcula total com ou sem desconto
function calcularTotal(array $carrinho, array $produtos, string $cupom = ''): float
{
    $total = 0;
    foreach ($carrinho as $item) {
        $produto = buscarProduto($produtos, $item['id_produto']);
        if ($produto) {
            $total += $produto['preco'] * $item['quantidade'];
        }
    }
    if ($cupom === 'DESCONTO10') {
        $total *= 0.9;
    }
    return $total;
}
?>
