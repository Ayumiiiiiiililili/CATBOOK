<?php
// Script de migração simples — execute apenas uma vez como administrador
require_once 'conexao.php';

$con = conexao::getInstance();

try {
    // 1) criar tabela favoritos se não existir
    $create = "CREATE TABLE IF NOT EXISTS favoritos (
        id_favorito INT(10) UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
        id_cliente INT(10) UNSIGNED NOT NULL,
        id_livro INT(10) UNSIGNED NOT NULL,
        criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        INDEX (id_cliente),
        INDEX (id_livro),
        FOREIGN KEY (id_cliente) REFERENCES clientes(id_cliente),
        FOREIGN KEY (id_livro) REFERENCES livros(id_livro)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
    $con->exec($create);
    echo "Tabela 'favoritos' criada (ou já existia).<br>";

    // 2) verificar se existe livrosfavoritos e se tem coluna id_livro
    $stmt = $con->prepare("SELECT 1 FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'livrosfavoritos'");
    $stmt->execute();
    $hasLivrosFav = (bool)$stmt->fetchColumn();

    if ($hasLivrosFav) {
        $col = $con->prepare("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'livrosfavoritos' AND COLUMN_NAME = 'id_livro'");
        $col->execute();
        if ($col->fetch()) {
            // copiar dados existentes (evita duplicatas)
            $copy = "INSERT INTO favoritos (id_cliente, id_livro, criado_em)
                     SELECT lf.id_cliente, lf.id_livro, lf.lifav_data
                     FROM livrosfavoritos lf
                     LEFT JOIN favoritos f ON f.id_cliente = lf.id_cliente AND f.id_livro = lf.id_livro
                     WHERE f.id_favorito IS NULL";
            $count = $con->exec($copy);
            echo "Migração concluída. Linhas copiadas: " . ($count === false ? '0' : $count) . "<br>";
        } else {
            echo "Tabela 'livrosfavoritos' existe, mas não contém coluna 'id_livro'. Não é possível migrar automaticamente.<br>";
            echo "Se tiver como mapear os livros, adicione a coluna e execute novamente.<br>";
        }
    } else {
        echo "Tabela 'livrosfavoritos' não encontrada. Nada a migrar.<br>";
    }

    echo "Verifique agora em conta.php se os favoritos aparecem.";
} catch (PDOException $e) {
    echo "Erro: " . htmlspecialchars($e->getMessage());
}
?>
