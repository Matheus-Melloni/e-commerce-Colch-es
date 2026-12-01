<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gerenciamento de Usuário - Dormir Bem Custa Pouco</title>
<link rel="stylesheet" href="../css/cssGrncUsuario.css">
<link rel="icon" href="../img/icone.ico">
</head>
<body>
<header>
<div id="menu">
<a href="#">
<img src="../img/barramaisopc.png" alt="Menu">
</a>
<span>MINHA CONTA</span>
</div>
<div id="pesquisa">
<input type="search" placeholder="Pesquisar em toda a loja">
</div>
<nav>
<ul>
<li>
<a href="login.php">
<img src="../img/usuario.png" alt="Minha conta">
<span>Olá visitante!<br><strong>Entrar</strong></span>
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
 
    <main>
<nav id="breadcrumb" aria-label="Navegação estrutural">
<a href="index.php">Início</a> / <span>Gerenciamento de Usuário</span>
</nav>
 
        <section id="titulo-pagina">
<h1>Gerenciamento de Usuário</h1>
<p>Gerencie seus dados pessoais, endereços de entrega ou administre os usuários do sistema.</p>
</section>
 
        <div id="conteudo-usuario">
<div class="coluna-esquerda">
<section class="card" id="dados-pessoais">
<div class="card-topo">
<h2><img src="../img/usuario.png" alt=""> Dados Pessoais</h2>
<span class="verificada">Conta Verificada</span>
</div>
 
                    <form action="#" method="post">
<div class="campo">
<label for="nome">Nome Completo</label>
<input type="text" id="nome" name="nome" value="Mariana dos Santos Oliveira">
</div>
 
                        <div class="linha">
<div class="campo">
<label for="cpf">CPF</label>
<input type="text" id="cpf" name="cpf" placeholder="999.999.999-00">
</div>
<div class="campo">
<label for="nascimento">Data de Nascimento</label>
<input type="date" id="nascimento" name="nascimento">
</div>
</div>
 
                        <div class="linha">
<div class="campo">
<label for="email">E-mail</label>
<input type="email" id="email" name="email" placeholder="seuemail@exemplo.com">
</div>
<div class="campo">
<label for="telefone">Telefone / WhatsApp</label>
<input type="tel" id="telefone" name="telefone" placeholder="(11) 99999-9999">
</div>
</div>
 
                        <div class="acoes">
<button type="submit" class="botao-preto">
<img src="../img/check.png" alt="">
                                Salvar Alterações
</button>
</div>
</form>
</section>
 
                <section class="card" id="alterar-senha">
<div class="card-topo">
<h2><img src="../img/chave.png" alt=""> Alterar Senha</h2>
</div>
 
                    <form action="#" method="post">
<div class="campo">
<label for="senha-atual">Senha Atual</label>
<input type="password" id="senha-atual" name="senha_atual" placeholder="••••••••••">
</div>
<div class="campo">
<label for="nova-senha">Nova Senha</label>
<input type="password" id="nova-senha" name="nova_senha" placeholder="••••••••••">
</div>
<div class="campo">
<label for="confirmar-senha">Confirmar Nova Senha</label>
<input type="password" id="confirmar-senha" name="confirmar_senha" placeholder="••••••••••">
</div>
 
                        <div class="acoes">
<button type="submit" class="botao-preto">Atualizar Senha</button>
</div>
</form>
</section>
</div>
 
            <section class="card" id="enderecos">
<div class="card-topo">
<h2><img src="../img/localizacao.png" alt=""> Endereços de Entrega</h2>
<button type="button" class="botao-preto">+ Novo Endereço</button>
</div>
 
                <article class="endereco principal">
<div class="endereco-titulo">
<h3>Casa (Principal)</h3>
<span class="selo">Principal</span>
</div>
<p>
<strong>Rua das Acácias, 450 - Apto 82</strong><br>
<strong>Jardim do Mar • São Bernardo do Campo - SP</strong><br>
<strong>CEP: 09750-610</strong>
</p>
<div class="endereco-acoes">
<button type="button" class="botao-excluir">Excluir</button>
</div>
</article>
 
                <article class="endereco">
<div class="endereco-titulo">
<h3>Casa de Campo</h3>
</div>
<p>
<strong>Estrada Municipal do Sol, Km 12</strong><br>
<strong>Vale Verde • Atibaia - SP</strong><br>
<strong>CEP: 12940-000</strong>
</p>
<div class="endereco-acoes">
<button type="button" class="botao-excluir">Excluir</button>
<button type="button" class="botao-preto">Definir principal</button>
</div>
</article>
</section>
</div>
</main>
 
    <footer>
<section id="informacoes">
<div class="sobre-loja">
<img src="../img/logo.png" alt="Dormir Bem Custa Pouco">
<p>
                    Dormir bem custa pouco. Oferecemos as melhores soluções em colchões e camas para o seu descanso, com entrega de qualidade garantida.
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
<li>atendimento@colchoes.com.br</li>
<li>(11) 99999-9999</li>
</ul>
</div>
</section>
 
        <section id="rodape-inferior">
<div class="redes-sociais">
<h3>NOSSAS REDES SOCIAIS</h3>
<a href="#"><img src="../img/instagram.png" alt="Instagram"></a>
<a href="#"><img src="../img/whatsapp.png" alt="WhatsApp"></a>
<a href="#"><img src="../img/facebook.png" alt="Facebook"></a>
<a href="#"><img src="../img/youtube.png" alt="YouTube"></a>
</div>
<div class="pagamentos">
<h3>FORMAS DE PAGAMENTO</h3>
<img src="../img/mastercard.png" alt="Mastercard">
<img src="../img/visa.png" alt="Visa">
<img src="../img/elo.png" alt="Elo">
<img src="../img/pix.png" alt="Pix">
</div>
</section>
 
        <div id="copyright">
<p>© 2026 Dormir Bem Custa Pouco. Todos os direitos reservados.</p>
<p>CNPJ: 00.000.000/0001-00</p>
</div>
</footer>
</body>
</html>