<?php
namespace lojaColchoes\Projeto\Telas;

ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once '../DAO/conexao.php';
require_once '../DAO/cadastrar.php';

use lojaColchoes\Projeto\DAO\Conexao;
use lojaColchoes\Projeto\DAO\Cadastrar;
use Throwable;

$mensagem = "";

if (isset($_POST['btn_cadastrar'])) {
    $nome           = $_POST['nome'];
    $cpf            = preg_replace('/\D/', '', $_POST['cpf']);
    $dtNascimento   = $_POST['dt_nascimento'];
    $telefone       = $_POST['telefone'];
    $email          = $_POST['email'];
    $senha          = $_POST['senha'];
    $confirmarSenha = $_POST['confirmar_senha'];

    if ($senha !== $confirmarSenha) {
        $mensagem = "<p style='color: red;'>As senhas não coincidem!</p>";
    } else {
        try {
            $conexao   = new Conexao();
            $cadastrar = new Cadastrar();

            // O código 1 precisa existir na tabela endereco caso haja chave estrangeira
            $enderecoCodigo = 1;

            $mensagem = $cadastrar->cadastrarCliente(
                $conexao,
                $nome,
                $cpf,
                $telefone,
                $dtNascimento,
                $email,
                $senha,
                $enderecoCodigo
            );
        } catch (Throwable $e) {
            $mensagem = "<p style='color: red;'>Erro detectado: " . $e->getMessage() . "</p>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cadastrar - Colchões &amp; Camas</title>
  <link rel="icon" href="../img/icone.ico">
  <link rel="stylesheet" href="../css/cssCadastrar.css">
</head>
<body>

  <!-- CABEÇALHO -->
  <header>
    <div id="menu">
      <a href="index.php">
        <img src="../img/barramaisopc.png" alt="Menu">
      </a>
      <span class="titulo-pagina">MINHA CONTA</span>
    </div>

    <div id="pesquisa">
      <input type="search" placeholder="Pesquisar em toda a loja">
    </div>

    <nav>
      <ul>
        <li>
          <a href="login.php">
            <img src="../img/usuario.png" alt="Minha conta">
            <div class="texto-conta">
              <small>Olá visitante!</small>
              <span>Entrar</span>
            </div>
          </a>
        </li>
        <li>
          <a href="#">
            <img src="../img/carrinho.png" alt="Carrinho">
          </a>
        </li>
      </ul>
    </nav>
  </header>

  <!-- CONTEÚDO PRINCIPAL -->
  <main>

    <!-- BARRA DE NAVEGAÇÃO -->
    <section id="navegacao-conta">
      <div class="breadcrumb">
        <a href="index.php">Início</a> /
        <a href="login.php">Minha conta</a>
      </div>
      <span class="etiqueta-acesso">ACESSO À SUA CONTA</span>
    </section>

    <!-- CARD DE CADASTRO -->
    <section id="card-cadastro">
      <h1>Cadastrar</h1>

      <form method="POST">
        <div class="campo">
          <label for="nome">Nome</label>
          <input type="text" id="nome" name="nome" placeholder="Nome completo" required>
        </div>

        <div class="campo">
          <label for="cpf">CPF</label>
          <input type="text" id="cpf" name="cpf" placeholder="CPF" required>
        </div>

        <div class="campo">
          <label for="endereco">Endereço</label>
          <input type="text" id="endereco" name="endereco" placeholder="Rua exemplo do exemplos" required>
        </div>

        <div class="campo">
          <label for="dt_nascimento">Data Nascimento</label>
          <input type="text" id="dt_nascimento" name="dt_nascimento" placeholder="00/00/0000" maxlength="10" required>
        </div>

        <div class="campo">
          <label for="telefone">Telefone</label>
          <input type="tel" id="telefone" name="telefone" placeholder="(11) 99999-9999" required>
        </div>

        <div class="campo">
          <label for="email">E-mail</label>
          <input type="email" id="email" name="email" placeholder="seuemail@exemplo.com" required>
        </div>

        <div class="campo">
          <label for="senha">Senha</label>
          <div class="input-senha">
            <input type="password" id="senha" name="senha" placeholder="Mínimo 12 dígitos" minlength="12" required>
            <button type="button" class="toggle-senha" data-target="senha">Mostrar</button>
          </div>
        </div>

        <div class="campo">
          <label for="confirmar_senha">Confirmar Senha</label>
          <div class="input-senha">
            <input type="password" id="confirmar_senha" name="confirmar_senha" placeholder="Confirmar senha" minlength="12" required>
            <button type="button" class="toggle-senha" data-target="confirmar_senha">Mostrar</button>
          </div>
        </div>

        <button type="submit" name="btn_cadastrar" class="btn-enviar">Cadastrar</button>

        <!-- MENSAGEM DE RETORNO DO PHP -->
        <div class="mensagem-retorno">
          <?php
            if (!empty($mensagem)) {
                echo $mensagem;
            }
          ?>
        </div>
      </form>
    </section>

  </main>

  <!-- RODAPÉ -->
  <footer>
    <section id="informacoes">
      <div class="sobre-loja">
        <img src="../img/logo.png" alt="Logotipo">
        <p>
          Dormir bem custa pouco. Oferecemos as melhores soluções em colchões e camas
          para o seu descanso, com entrega qualidade garantida.
        </p>
      </div>

      <div class="links-uteis">
        <h3>LINKS ÚTEIS</h3>
        <ul>
          <li><a href="#">Quem Somos</a></li>
          <li><a href="#">Nossas Lojas</a></li>
          <li><a href="#">Trabalhe Conosco</a></li>
          <li><a href="#">Políticas de Privacidade</a></li>
          <li><a href="#">Termos de Uso</a></li>
          <li><a href="#">Blog</a></li>
        </ul>
      </div>

      <div class="contato">
        <h3>FALE CONOSCO</h3>
        <ul>
          <li>Central de Ajuda / FAQ</li>
          <li>Fale Conosco</li>
          <li>Meus Pedidos</li>
          <li>Trocas e Devoluções</li>
          <li>Políticas de Entrega</li>
          <li>atendimento@colcoes.com.br</li>
          <li>(11) 99999-9999</li>
        </ul>
      </div>
    </section>

    <!-- REDES SOCIAIS E PAGAMENTOS -->
    <section id="rodape-inferior">
      <div class="redes-sociais">
        <h3>NOSSAS REDES SOCIAIS</h3>
        <div class="icones-redes">
          <a href="#"><img src="../img/instagram.png" alt="Instagram"></a>
          <a href="#"><img src="../img/whatsapp.png" alt="WhatsApp"></a>
          <a href="#"><img src="../img/facebook.png" alt="Facebook"></a>
          <a href="#"><img src="../img/youtube.png" alt="YouTube"></a>
        </div>
      </div>

      <div class="pagamentos">
        <h3>FORMAS DE PAGAMENTO</h3>
        <div class="icones-pagamento">
          <img src="../img/mastercard.png" alt="Mastercard">
          <img src="../img/visa.png" alt="Visa">
          <img src="../img/pix.png" alt="Pix">
        </div>
      </div>
    </section>

    <!-- COPYRIGHT -->
    <div id="copyright">
      <p>
        © 2026 Colchões &amp; Camas Ltda. Todos os direitos reservados.
      </p>
      <p>
        CNPJ: 00.000.000/0001-00. Endereço: Av. Principal, 1234 - São Paulo/SP.
      </p>
    </div>
  </footer>

  <script>
    document.querySelectorAll('.toggle-senha').forEach((btn) => {
      btn.addEventListener('click', () => {
        const input = document.getElementById(btn.dataset.target);
        if (!input) return;

        const isPassword = input.type === 'password';
        input.type = isPassword ? 'text' : 'password';
        btn.textContent = isPassword ? 'Ocultar' : 'Mostrar';
      });
    });
  </script>

</body>
</html>
