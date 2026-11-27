<?php
require __DIR__ . '/conexao.php';
$produtos = $pdo->query("SELECT id, nome, descricao, preco, parcelas, etiqueta, imagem_url FROM produtos WHERE ativo = 1 ORDER BY id")->fetchAll();
$catalogo = [];
foreach ($produtos as $p) { $catalogo[$p['id']] = ['nome' => $p['nome'], 'preco' => (float)$p['preco']]; }
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Roger Pesca & Aventura / Equipamentos de Pesca</title>
<style>
*{ margin:0; padding:0; box-sizing:border-box; }

body{
    font-family:Arial, Helvetica, sans-serif;
    background:#e8f4fa;
    color:#222;
    font-size:15px;
}

header{
    background:#4bb3e0;
    border-bottom:4px solid #1a5f80;
    padding:15px 20px;
    position:sticky;
    top:0;
    z-index:100;
}
.header-topo{
    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;
    gap:10px;
}
.logo{
    font-size:24px;
    font-weight:bold;
    color:#fff;
    text-shadow:2px 2px 0 #1a5f80;
    letter-spacing:-.5px;
}
.logo span{ color:#ffd400; }

.busca{
    flex:1;
    max-width:400px;
    display:flex;
}
.busca input{
    flex:1;
    padding:8px 10px;
    border:2px solid #1a5f80;
    border-right:none;
    font-size:14px;
    outline:none;
}
.busca button{
    background:#ffd400;
    border:2px solid #1a5f80;
    padding:0 16px;
    cursor:pointer;
    font-weight:bold;
    color:#1a5f80;
}

.topo-carrinho{
    background:#fff;
    border:2px solid #1a5f80;
    padding:8px 14px;
    font-weight:bold;
    color:#1a5f80;
    cursor:pointer;
    font-size:14px;
}
.topo-carrinho:hover{ background:#ffd400; }

nav{
    background:#1a5f80;
    padding:0 20px;
    margin-top:12px;
}
nav ul{
    list-style:none;
    display:flex;
    gap:0;
    flex-wrap:wrap;
}
nav a{
    display:block;
    color:#fff;
    text-decoration:none;
    padding:10px 18px;
    font-size:14px;
    font-weight:bold;
}
nav a:hover{ background:#4bb3e0; }


.faixa-promo{
    background:#ffd400;
    color:#1a5f80;
    text-align:center;
    padding:10px;
    font-weight:bold;
    font-size:14px;
    border-bottom:2px dashed #1a5f80;
}

.banner{
    background:#4bb3e0;
    padding:30px 20px;
    text-align:center;
    border-bottom:4px solid #1a5f80;
}
.banner h1{
    color:#fff;
    font-size:32px;
    text-shadow:2px 2px 0 #1a5f80;
    margin-bottom:8px;
}
.banner p{
    color:#fff;
    font-size:16px;
    margin-bottom:18px;
}
.banner a{
    display:inline-block;
    background:#ffd400;
    color:#1a5f80;
    padding:12px 30px;
    text-decoration:none;
    font-weight:bold;
    font-size:15px;
    border:3px solid #1a5f80;
}
.banner a:hover{ background:#fff; }

.secao{
    max-width:1100px;
    margin:0 auto;
    padding:25px 20px;
}
.titulo-secao{
    color:#1a5f80;
    font-size:22px;
    border-bottom:3px solid #4bb3e0;
    padding-bottom:8px;
    margin-bottom:20px;
    font-weight:bold;
}

.produtos{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(210px,1fr));
    gap:15px;
}
.produto{
    background:#fff;
    border:2px solid #b8d9e8;
    border-radius:6px;
    overflow:hidden;
    display:flex;
    flex-direction:column;
    position:relative;
}
.produto:hover{ border-color:#4bb3e0; }
.produto img{
    width:100%;
    height:170px;
    object-fit:cover;
}
.produto .etiqueta{
    position:absolute;
    top:8px;
    left:8px;
    background:#d32f2f;
    color:#fff;
    font-size:11px;
    font-weight:bold;
    padding:3px 8px;
    text-transform:uppercase;
}
.produto-info{
    padding:10px;
    display:flex;
    flex-direction:column;
    flex:1;
}
.produto-info h3{
    font-size:14px;
    color:#1a5f80;
    margin-bottom:6px;
    line-height:1.3;
}
.produto-info .desc{
    font-size:12px;
    color:#666;
    flex:1;
    margin-bottom:8px;
}
.preco{
    font-size:20px;
    color:#d32f2f;
    font-weight:bold;
    margin-bottom:2px;
}
.parcelas{
    font-size:11px;
    color:#666;
    margin-bottom:8px;
}
.btn-comprar{
    background:#ffd400;
    border:2px solid #1a5f80;
    color:#1a5f80;
    padding:9px;
    font-weight:bold;
    font-size:13px;
    cursor:pointer;
    width:100%;
    font-family:Arial,sans-serif;
}
.btn-comprar:hover{ background:#1a5f80; color:#ffd400; }

.carrinho-box{
    background:#fff;
    border:3px solid #4bb3e0;
    border-radius:6px;
    padding:20px;
    margin-top:30px;
}
.carrinho-box h2{
    color:#1a5f80;
    font-size:20px;
    margin-bottom:15px;
    padding-bottom:8px;
    border-bottom:2px dashed #b8d9e8;
}
.item-carrinho{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:12px 0;
    border-bottom:1px solid #e0e0e0;
    font-size:14px;
    gap:10px;
}
.item-carrinho .info{ flex:1; }
.item-carrinho strong{ color:#1a5f80; display:block; margin-bottom:2px; }
.item-carrinho .subtotal{ color:#d32f2f; font-weight:bold; }
.btn-remover{
    background:#d32f2f;
    color:#fff;
    border:none;
    padding:6px 12px;
    cursor:pointer;
    font-size:12px;
    font-weight:bold;
    font-family:Arial,sans-serif;
}
.btn-remover:hover{ background:#a01a1a; }

.total-carrinho{
    font-size:22px;
    font-weight:bold;
    color:#d32f2f;
    text-align:right;
    margin-top:15px;
    padding-top:15px;
    border-top:3px solid #1a5f80;
}

.btn-finalizar{
    display:block;
    width:100%;
    background:#1a5f80;
    color:#fff;
    border:none;
    padding:14px;
    font-size:16px;
    font-weight:bold;
    cursor:pointer;
    margin-top:12px;
    font-family:Arial,sans-serif;
}
.btn-finalizar:hover{ background:#4bb3e0; }


.sobre{
    background:#fff;
    border:2px solid #b8d9e8;
    padding:20px;
    margin-top:30px;
    border-radius:6px;
}
.sobre h2{
    color:#1a5f80;
    font-size:20px;
    margin-bottom:12px;
}
.sobre p{
    line-height:1.6;
    color:#444;
    font-size:14px;
}


footer{
    background:#1a5f80;
    color:#fff;
    text-align:center;
    padding:20px;
    margin-top:40px;
    font-size:13px;
}


.modal-overlay{
    position:fixed;
    inset:0;
    background:rgba(0,0,0,.6);
    display:none;
    justify-content:center;
    align-items:center;
    z-index:999;
    padding:15px;
    overflow-y:auto;
}
.modal-overlay.ativo{ display:flex; }

.modal{
    background:#fff;
    border:3px solid #1a5f80;
    max-width:500px;
    width:100%;
    padding:25px;
    max-height:90vh;
    overflow-y:auto;
}
.modal h2{
    color:#1a5f80;
    font-size:20px;
    margin-bottom:15px;
    border-bottom:2px dashed #b8d9e8;
    padding-bottom:8px;
}
.resumo{
    background:#e8f4fa;
    padding:12px;
    margin-bottom:15px;
    max-height:150px;
    overflow-y:auto;
    border:1px solid #b8d9e8;
}
.resumo-linha{
    display:flex;
    justify-content:space-between;
    padding:5px 0;
    font-size:13px;
    border-bottom:1px dotted #b8d9e8;
}
.resumo-total{
    text-align:right;
    font-size:18px;
    font-weight:bold;
    color:#d32f2f;
    margin-top:10px;
}

.campo{
    display:flex;
    flex-direction:column;
    gap:4px;
    margin-bottom:12px;
}
.campo label{
    font-size:13px;
    font-weight:bold;
    color:#1a5f80;
}
.campo input{
    padding:9px;
    border:2px solid #b8d9e8;
    font-size:14px;
    font-family:Arial,sans-serif;
}
.campo input:focus{ outline:none; border-color:#4bb3e0; }

.pagamentos{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:8px;
    margin-bottom:15px;
}
.pagamentos label{
    display:flex;
    align-items:center;
    gap:6px;
    padding:9px;
    border:2px solid #b8d9e8;
    font-size:13px;
    cursor:pointer;
    font-weight:bold;
    color:#1a5f80;
}
.pagamentos label:has(input:checked){
    background:#ffd400;
    border-color:#1a5f80;
}

.botoes-modal{
    display:flex;
    gap:10px;
    margin-top:15px;
}
.btn-cancelar{
    flex:1;
    background:#ccc;
    color:#333;
    border:none;
    padding:12px;
    font-weight:bold;
    cursor:pointer;
    font-family:Arial,sans-serif;
    font-size:14px;
}
.btn-confirmar{
    flex:2;
    background:#1a5f80;
    color:#fff;
    border:none;
    padding:12px;
    font-weight:bold;
    cursor:pointer;
    font-family:Arial,sans-serif;
    font-size:14px;
}
.btn-confirmar:hover{ background:#4bb3e0; }


.sucesso{
    text-align:center;
    padding:10px;
}
.sucesso .icone{
    font-size:60px;
    margin-bottom:10px;
}
.sucesso h2{
    border:none;
    color:#1a5f80;
    font-size:22px;
}
.sucesso p{
    margin:8px 0;
    font-size:14px;
    color:#444;
}
.codigo{
    background:#e8f4fa;
    border:2px dashed #1a5f80;
    padding:12px;
    font-weight:bold;
    color:#1a5f80;
    margin:15px 0;
    font-size:16px;
}

@media(max-width:700px){
    .logo{ font-size:18px; }
    .busca{ display:none; }
    .banner h1{ font-size:22px; }
    .pagamentos{ grid-template-columns:1fr; }
}
</style>
</head>
<body>

<header>
    <div class="header-topo">
        <div class="logo"> Roger <span>Pesca</span></div>
        <div class="busca">
            <input type="text" placeholder="O que você procura?">
            <button>Buscar</button>
        </div>
        <button class="topo-carrinho" onclick="irParaCarrinho()">
            Carrinho (<span id="contadorTopo">0</span>)
        </button>
    </div>
    <nav>
        <ul>
            <li><a href="#">Início</a></li>
            <li><a href="#produtos">Produtos</a></li>
            <li><a href="#carrinho">Carrinho</a></li>
            <li><a href="#sobre">Sobre</a></li>
            <li><a href="#contato">Contato</a></li>
        </ul>
    </nav>
</header>

<section class="banner">
    <h1>Equipamentos de Pesca</h1>
    <p>Tudo para sua próxima pescaria varas, molinetes, iscas e acessórios</p>
    <a href="#produtos">CONFIRA OS PRODUTOS</a>
</section>

<section class="secao" id="produtos">
    <h2 class="titulo-secao">PRODUTOS EM DESTAQUE</h2>

    <div class="produtos">
<?php foreach ($produtos as $p): ?>
        <div class="produto">
            <?php if ($p['etiqueta']): ?><span class="etiqueta"><?= htmlspecialchars($p['etiqueta']) ?></span><?php endif; ?>
            <img src="<?= htmlspecialchars($p['imagem_url']) ?>" alt="<?= htmlspecialchars($p['nome']) ?>">
            <div class="produto-info">
                <h3><?= htmlspecialchars($p['nome']) ?></h3>
                <p class="desc"><?= htmlspecialchars($p['descricao']) ?></p>
                <div class="preco">R$ <?= number_format($p['preco'], 2, ',', '.') ?></div>
                <?php if ($p['parcelas'] > 1): ?>
                <div class="parcelas">ou <?= (int)$p['parcelas'] ?>x de R$ <?= number_format($p['preco'] / $p['parcelas'], 2, ',', '.') ?></div>
                <?php endif; ?>
                <button class="btn-comprar" onclick="adicionarCarrinho(<?= (int)$p['id'] ?>)">COMPRAR</button>
            </div>
        </div>
<?php endforeach; ?>
    </div>
</section>

<section class="secao" id="carrinho">
    <div class="carrinho-box">
        <h2>MEU CARRINHO</h2>
        <div id="listaCarrinho">
            <p style="color:#888; font-size:14px;">Nenhum produto adicionado.</p>
        </div>
        <div class="total-carrinho" id="totalCarrinho">Total: R$ 0,00</div>
        <button class="btn-finalizar" onclick="abrirCheckout()">FINALIZAR PEDIDO</button>
    </div>
</section>

<section class="secao" id="sobre">
    <div class="sobre">
        <h2>Sobre a Loja</h2>
        <p>Sobre a Roger Pesca & Aventura

            A Roger Pesca & Aventura é a loja ideal para quem vive a paixão pela pesca, seja você um pescador iniciante ou um profissional experiente. Nosso compromisso é oferecer equipamentos de alta qualidade para que cada pescaria se torne uma experiência inesquecível, com produtos selecionados e preços justos.
            
            Em nosso catálogo você encontra tudo o que precisa para montar seu kit completo: varas, molinetes, carretilhas, iscas e muito mais, sempre com marcas confiáveis e itens testados para garantir durabilidade e desempenho. Sabemos que cada pescador tem seu estilo e suas preferências, por isso trabalhamos para oferecer variedade e orientação na escolha dos melhores equipamentos.
            
            Além da qualidade dos produtos, a Roger Pesca & Aventura se destaca pelo atendimento próximo e pela entrega rápida em toda a região. Queremos que você receba seu equipamento no menor prazo possível, com segurança e comodidade, para que nada atrapalhe seus planos de pesca.
            
            Seja para uma pescaria de fim de semana com a família, seja para desafios profissionais, a Roger Pesca & Aventura está ao seu lado, oferecendo equipamentos de qualidade, preço justo e o atendimento que você merece. Explore nossa loja e prepare-se para a próxima aventura!</p>
    </div>
</section>

<footer id="contato">
    <strong>Roger Pesca & Aventura</strong><br>
    (47) 99999-0000 · contato@rogerpesca.com.br<br><br>
    © 2026 Todos os direitos reservados.
</footer>

<div class="modal-overlay" id="modalCheckout">
    <div class="modal">

        <div id="etapaCheckout">
            <h2>FINALIZAR COMPRA</h2>
            <div class="resumo" id="resumoCheckout"></div>

            <div class="campo">
                <label>Nome completo</label>
                <input type="text" id="nomeCliente" placeholder="Seu nome">
            </div>
            <div class="campo">
                <label>Endereço de entrega</label>
                <input type="text" id="enderecoCliente" placeholder="Rua, número, cidade">
            </div>

            <label style="font-size:13px; font-weight:bold; color:#1a5f80;">Forma de pagamento</label>
            <div class="pagamentos" style="margin-top:6px;">
                <label><input type="radio" name="pagamento" value="Pix" checked> PIX</label>
                <label><input type="radio" name="pagamento" value="Cartão de Crédito"> Crédito</label>
                <label><input type="radio" name="pagamento" value="Cartão de Débito"> Débito</label>
                <label><input type="radio" name="pagamento" value="Boleto"> Boleto</label>
            </div>

            <div class="botoes-modal">
                <button class="btn-cancelar" onclick="fecharCheckout()">Cancelar</button>
                <button class="btn-confirmar" onclick="confirmarPedido()">Confirmar Pedido</button>
            </div>
        </div>

        <div id="etapaSucesso" style="display:none;">
            <div class="sucesso">
                <div class="icone">✅</div>
                <h2>PEDIDO CONFIRMADO!</h2>
                <p>Obrigado, <strong id="nomeSucesso"></strong>!</p>
                <p>Pagamento: <strong id="pagamentoSucesso"></strong></p>
                <div class="codigo">Pedido nº: <span id="codigoPedido"></span></div>
                <p style="font-size:12px; color:#888;">Você receberá os detalhes por e-mail.</p>
                <button class="btn-confirmar" style="width:100%; margin-top:15px;" onclick="fecharCheckout(true)">Voltar à Loja</button>
            </div>
        </div>

    </div>
</div>

<script>
const catalogo = <?= json_encode($catalogo, JSON_UNESCAPED_UNICODE) ?>;
let carrinho = [];

function adicionarCarrinho(id){
    const prod = catalogo[id];
    const item = carrinho.find(i => i.id === id);
    if(item){
        item.quantidade++;
    } else {
        carrinho.push({ id, nome: prod.nome, preco: prod.preco, quantidade:1 });
    }
    atualizarCarrinho();
}

function removerCarrinho(id){
    const i = carrinho.findIndex(i => i.id === id);
    if(i !== -1){
        carrinho[i].quantidade--;
        if(carrinho[i].quantidade <= 0) carrinho.splice(i,1);
    }
    atualizarCarrinho();
}

function atualizarCarrinho(){
    const lista = document.getElementById("listaCarrinho");
    const total = document.getElementById("totalCarrinho");
    const contador = document.getElementById("contadorTopo");
    lista.innerHTML = "";
    let soma = 0;
    let qtdTotal = 0;

    if(carrinho.length === 0){
        lista.innerHTML = '<p style="color:#888; font-size:14px;">Nenhum produto adicionado.</p>';
        total.innerHTML = "Total: R$ 0,00";
        contador.textContent = "0";
        return;
    }

    carrinho.forEach(p => {
        const sub = p.preco * p.quantidade;
        soma += sub;
        qtdTotal += p.quantidade;
        lista.innerHTML += `
            <div class="item-carrinho">
                <div class="info">
                    <strong>${p.nome}</strong>
                    <span>Qtd: ${p.quantidade} · R$ ${p.preco.toFixed(2)} cada</span>
                </div>
                <span class="subtotal">R$ ${sub.toFixed(2)}</span>
                <button class="btn-remover" onclick="removerCarrinho(${p.id})">Remover</button>
            </div>
        `;
    });

    total.innerHTML = "Total: R$ " + soma.toFixed(2);
    contador.textContent = qtdTotal;
}

function irParaCarrinho(){
    document.getElementById("carrinho").scrollIntoView({ behavior:"smooth" });
}

function abrirCheckout(){
    if(carrinho.length === 0){
        alert("Seu carrinho está vazio. Adicione produtos antes de finalizar.");
        return;
    }
    const resumo = document.getElementById("resumoCheckout");
    let soma = 0, html = "";
    carrinho.forEach(p => {
        const sub = p.preco * p.quantidade;
        soma += sub;
        html += `<div class="resumo-linha"><span>${p.quantidade}x ${p.nome}</span><span>R$ ${sub.toFixed(2)}</span></div>`;
    });
    html += `<div class="resumo-total">Total: R$ ${soma.toFixed(2)}</div>`;
    resumo.innerHTML = html;

    document.getElementById("etapaCheckout").style.display = "block";
    document.getElementById("etapaSucesso").style.display = "none";
    document.getElementById("modalCheckout").classList.add("ativo");
}

function fecharCheckout(limpar){
    document.getElementById("modalCheckout").classList.remove("ativo");
    if(limpar){
        carrinho = [];
        atualizarCarrinho();
        document.getElementById("nomeCliente").value = "";
        document.getElementById("enderecoCliente").value = "";
    }
}

async function confirmarPedido(){
    const nome = document.getElementById("nomeCliente").value.trim();
    const endereco = document.getElementById("enderecoCliente").value.trim();
    const pagamento = document.querySelector('input[name="pagamento"]:checked').value;

    if(!nome || !endereco){
        alert("Preencha seu nome e endereço de entrega.");
        return;
    }

    const botao = document.querySelector(".btn-confirmar");
    botao.disabled = true;

    try {
        const resp = await fetch("salvar_pedido.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({
                nome, endereco, pagamento,
                itens: carrinho.map(i => ({ id: i.id, quantidade: i.quantidade }))
            })
        });
        const dados = await resp.json();
        if(!resp.ok || !dados.ok){
            throw new Error(dados.erro || "Erro ao salvar o pedido.");
        }

        document.getElementById("nomeSucesso").textContent = nome.split(" ")[0];
        document.getElementById("pagamentoSucesso").textContent = pagamento;
        document.getElementById("codigoPedido").textContent = dados.codigo;
        document.getElementById("etapaCheckout").style.display = "none";
        document.getElementById("etapaSucesso").style.display = "block";
    } catch(e){
        alert(e.message);
    } finally {
        botao.disabled = false;
    }
}
</script>

</body>
</html>