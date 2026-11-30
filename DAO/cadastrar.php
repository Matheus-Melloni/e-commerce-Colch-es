<?php
    namespace lojaColchoes\Projeto\DAO;

    use lojaColchoes\Projeto\DAO\Conexao;
    use Exception;

    class Cadastrar {
        public function cadastrarCliente(
            Conexao $conexao,
            string $nome,
            string $cpf,
            string $telefone,
            string $dtNascimento,
            string $email,
            string $senha,
            int $enderecoCodigo
        ) {
            try {
                $conn = $conexao->conectar();
                $sql = "INSERT INTO cliente (nome, cpf, telefone, dtNascimento, email, senha, endereco_codigo) 
                        VALUES ('$nome', '$cpf', '$telefone', '$dtNascimento', '$email', '$senha', '$enderecoCodigo')";
                $result = mysqli_query($conn, $sql);

                if ($result) {
                    return "<p style='color: green;'>Cadastrado com sucesso!</p>";
                }
                return "<p style='color: red;'>Não cadastrado: " . mysqli_error($conn) . "</p>";
            } catch (Exception $erro) {
                return "<p style='color: red;'>Algo deu errado: " . $erro->getMessage() . "</p>";
            }
        }
    }
?>
