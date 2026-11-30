<!-- Texto copiado de docs/Briefing_Voltra_Tech.docx e docs/Documentacao_Voltra_Tech.docx (versão 1.0) -->
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
  <p class="texto-cinza mb-0">Briefing, requisitos, regras de negócio e diagramas da Voltra Tech. As linhas marcadas como novas ou atualizadas vieram depois da versão 1.0 do documento.</p>
  <?php if ($pdfs) { ?>
    <a href="<?= escapar($pdfs[0]) ?>" class="btn btn-outline-primary" download>Baixar PDF</a>
  <?php } ?>
</div>

<section class="mb-5">
  <h2 class="h5 fw-bold">Briefing</h2>
  <div class="painel p-4">
    <dl class="row mb-0">
      <dt class="col-md-4">1. Ramo de atuação da empresa e tempo de mercado:</dt>
      <dd class="col-md-8">Comércio varejista de hardware e periféricos de informática (peças para computadores, notebooks e acessórios gamer). A Voltra Tech é uma empresa fictícia criada para este projeto, com 3 anos de mercado, atuando hoje com uma loja física em Brasília (DF) e vendas por redes sociais e WhatsApp.</dd>
      <dt class="col-md-4">2. Número de filiais/franquias:</dt>
      <dd class="col-md-8">Apenas a loja matriz em Brasília (DF). Não possui filiais nem franquias. A intenção é expandir as vendas para todo o Brasil por meio do site.</dd>
      <dt class="col-md-4">3. Produtos e/ou serviços oferecidos:</dt>
      <dd class="col-md-8">Produtos: processadores, placas-mãe, memórias RAM, placas de vídeo, armazenamento (SSD e HD), fontes, gabinetes, coolers, monitores e periféricos (teclados, mouses e headsets).<br>Serviços: montagem de computadores sob encomenda, com conferência de compatibilidade entre as peças escolhidas pelo cliente.</dd>
      <dt class="col-md-4">4. Endereço do site atual:</dt>
      <dd class="col-md-8">A empresa ainda não possui site próprio. As vendas são feitas pela loja física, pelo Instagram e pelo WhatsApp. Endereço pretendido: www.voltratech.com.br (fictício).</dd>
      <dt class="col-md-4">5. Vantagens/desvantagens sobre os concorrentes:</dt>
      <dd class="col-md-8">Vantagens: atendimento próximo e especializado, preços competitivos no Pix e o diferencial do montador de PC, que verifica automaticamente se as peças são compatíveis (soquete do processador com a placa-mãe e potência da fonte com o consumo do sistema).<br>Desvantagens: marca ainda pouco conhecida, estoque menor que o das grandes lojas e prazo de entrega maior fora do Distrito Federal.</dd>
      <dt class="col-md-4">6. Referências de sites (outras empresas):</dt>
      <dd class="col-md-8">KaBuM! (kabum.com.br), Pichau (pichau.com.br) e Terabyte Shop (terabyteshop.com.br), pela organização do catálogo por categorias, pelo destaque do preço à vista no Pix e pelas ferramentas de montagem de PC. O site deve ter identidade visual própria, sem copiar o layout dessas lojas.</dd>
      <dt class="col-md-4">7. Objetivos a serem alcançados:</dt>
      <dd class="col-md-8">Vender pela internet para todo o Brasil, reduzindo a dependência da loja física.<br>Facilitar a escolha de peças para clientes leigos por meio do montador de PC com verificação de compatibilidade.<br>Permitir que a equipe da loja cadastre e atualize produtos, preços e estoque sem depender de programadores.<br>Fortalecer a marca Voltra Tech no segmento gamer e entusiasta.</dd>
      <dt class="col-md-4">8. Público-alvo:</dt>
      <dd class="col-md-8">Jovens e adultos de 16 a 35 anos, gamers, estudantes e profissionais de tecnologia que desejam montar ou fazer upgrade do próprio computador. Também atende clientes leigos que querem montar um PC com segurança, sem risco de comprar peças incompatíveis.</dd>
      <dt class="col-md-4">9. Conteúdo do site:</dt>
      <dd class="col-md-8">Página inicial com banners de promoções e produtos em destaque; catálogo com filtro por categoria e faixa de preço; página de detalhes do produto; carrinho de compras com cálculo de frete por região, cupom de desconto, desconto de 10% no Pix e simulação de parcelamento em até 12x; montador de PC (“Voltra Build”) com soma do valor total e verificação de compatibilidade; cadastro e login de clientes; página institucional e de contato; painel administrativo para cadastrar, consultar, editar e excluir produtos (CRUD).</dd>
      <dt class="col-md-4">10. Imagem a ser transmitida para os usuários (tradição ou modernidade, layout clean ou popular, cores mais adequadas etc,);</dt>
      <dd class="col-md-8">Modernidade e confiança. Layout clean, com fundo escuro (preto e grafite) e detalhes em azul elétrico, remetendo à energia e à tecnologia. Tipografia sem serifa, fotos dos produtos em fundo neutro, preços em destaque e navegação simples, sem poluição visual.</dd>
      <dt class="col-md-4">11. Documentação disponível (logotipo, folders, manuais etc):</dt>
      <dd class="col-md-8">Logotipo da Voltra Tech (letra “V” estilizada como um raio), paleta de cores definida, fotos e especificações técnicas dos produtos fornecidas pelos fabricantes e tabela de preços e estoque em planilha.</dd>
      <dt class="col-md-4">12. Tecnologias ou linguagens desejadas (ex: html, flash, php, jsp e outras):</dt>
      <dd class="col-md-8">HTML5 e CSS3 para a estrutura e o layout das páginas; JavaScript para o carrinho, os cálculos (frete, descontos, parcelamento) e o montador de PC; PHP para o sistema de cadastro (CRUD) de produtos e clientes; banco de dados MySQL. Protótipo desenvolvido no Figma.</dd>
      <dt class="col-md-4">13. Ferramentas de marketing utilizadas atualmente:</dt>
      <dd class="col-md-8">Perfil no Instagram com divulgação de produtos e promoções, atendimento e vendas pelo WhatsApp Business e indicação de clientes (boca a boca).</dd>
      <dt class="col-md-4">14. Objeções (não utilizar a cor x ou o estilo y etc,):</dt>
      <dd class="col-md-8">Evitar layout poluído e excesso de banners piscando ou pop-ups. Não usar fundo branco puro em todas as páginas nem cores muito chamativas, como vermelho e amarelo em excesso. Não copiar a identidade visual de concorrentes.</dd>
      <dt class="col-md-4">15. Mínimo e máximo de verba disponível para o projeto:</dt>
      <dd class="col-md-8">Mínimo de R$ 5.000,00 e máximo de R$ 12.000,00 (valores fictícios para fins acadêmicos).</dd>
      <dt class="col-md-4">16. Prazo para desenvolvimento e/ou cronograma:</dt>
      <dd class="col-md-8">Entrega do projeto completo (documentação e aplicação) até 30/11/2026 e apresentação do sistema funcionando em 08/12/2026.</dd>
      <dt class="col-md-4">17. Contato (Nome/tel/email):</dt>
      <dd class="col-md-8">Ricardo Almeida (sócio-proprietário, contato fictício) – Telefone: (61) 99999-0000 – E-mail: contato@voltratech.com.br.</dd>
      <dt class="col-md-4">18. Observação:</dt>
      <dd class="col-md-8">Regras de negócio solicitadas pelo cliente: somente clientes cadastrados e logados podem finalizar uma compra; não é permitido adicionar ao carrinho quantidade maior que o estoque disponível; o desconto do Pix não é acumulativo com cupons; frete grátis para compras acima de R$ 1.000,00; o montador de PC deve alertar o cliente quando houver peças incompatíveis.</dd>
    </dl>  </div>
</section>

<section class="mb-5">
  <h2 class="h5 fw-bold">Requisitos funcionais</h2>
  <div class="painel p-3 table-responsive">
    <table class="table align-middle mb-0">
      <thead><tr><th>Código</th><th>Nome</th><th>Descrição</th></tr></thead>
      <tbody>
        <tr><td>RF01</td><td>Cadastrar cliente</td><td>O sistema deve permitir que o visitante crie uma conta informando nome, e-mail, telefone e senha, salvando os dados no banco de dados (RN02, RN11). Prioridade: essencial.</td></tr>
        <tr><td>RF02</td><td>Realizar login e logout</td><td>O sistema deve permitir que clientes e administradores entrem com e-mail e senha e saiam da conta quando desejarem. Prioridade: essencial.</td></tr>
        <tr><td>RF03</td><td>Exibir página inicial</td><td>O sistema deve exibir na página inicial os banners de promoção, as ofertas do dia, os departamentos e os produtos mais vendidos. Prioridade: essencial.</td></tr>
        <tr><td>RF04</td><td>Exibir ofertas do dia</td><td>O sistema deve exibir os produtos em oferta com um contador regressivo, atualizado a cada segundo, até o fim da promoção (RN13). Prioridade: importante.</td></tr>
        <tr><td>RF05</td><td>Listar catálogo de produtos</td><td>O sistema deve listar os produtos de uma categoria com foto, nome, preço antigo, preço no Pix e valor das parcelas. Prioridade: essencial.</td></tr>
        <tr><td>RF06</td><td>Buscar produtos</td><td>O sistema deve permitir buscar produtos pelo nome, a partir do campo de busca presente no cabeçalho de todas as páginas. Prioridade: essencial.</td></tr>
        <tr><td>RF07</td><td>Filtrar e ordenar produtos</td><td>O sistema deve permitir filtrar o catálogo por categoria e faixa de preço e ordenar os resultados por menor preço, maior preço e mais vendidos. Prioridade: importante.</td></tr>
        <tr><td>RF08</td><td>Visualizar detalhes do produto</td><td>O sistema deve exibir a página do produto com imagens, descrição, especificações técnicas, preço, parcelas e quantidade em estoque. Prioridade: essencial.</td></tr>
        <tr><td>RF09</td><td>Gerenciar carrinho</td><td>O sistema deve permitir adicionar e remover produtos do carrinho e alterar a quantidade de cada item, atualizando o subtotal automaticamente (RN03). Prioridade: essencial.</td></tr>
        <tr><td>RF10</td><td>Calcular frete e cupom</td><td>O sistema deve calcular o frete de acordo com a região escolhida e aplicar o desconto do cupom informado, exibindo o total da compra (RN06, RN07, RN12). Prioridade: essencial.</td></tr>
        <tr><td>RF11</td><td>Simular forma de pagamento</td><td>O sistema deve calcular o valor final no Pix, com 10% de desconto, e o valor de cada parcela no cartão, de 1x a 12x (RN04, RN05). Prioridade: essencial.</td></tr>
        <tr><td>RF12</td><td>Montar PC (Voltra Build)</td><td>O sistema deve permitir que o cliente escolha um processador, uma placa-mãe, uma memória, um armazenamento, uma fonte, um gabinete e, opcionalmente, uma placa de vídeo, exibindo o valor total a cada escolha (RN08). Prioridade: importante.</td></tr>
        <tr><td>RF13</td><td>Verificar compatibilidade</td><td>O sistema deve verificar se o soquete do processador é igual ao da placa-mãe e se a potência da fonte atende ao consumo das peças, exibindo um alerta em caso de incompatibilidade (RN08, RN09). Prioridade: importante.</td></tr>
        <tr><td>RF14</td><td>Adicionar montagem ao carrinho</td><td>O sistema deve enviar todas as peças da montagem para o carrinho de uma só vez, desde que a montagem esteja completa e compatível (RN08). Prioridade: importante.</td></tr>
        <tr><td>RF15</td><td>Finalizar pedido</td><td>O sistema deve registrar o pedido no banco de dados com os itens, o valor total e a forma de pagamento escolhida, e dar baixa no estoque (RN01, RN03). Prioridade: essencial.</td></tr>
        <tr><td>RF16</td><td>Cadastrar produto</td><td>O sistema deve permitir que o administrador cadastre um produto com nome, categoria, preço, preço antigo, estoque, imagem, descrição e dados técnicos (RN10). Prioridade: essencial.</td></tr>
        <tr><td>RF17</td><td>Consultar produtos</td><td>O sistema deve exibir ao administrador todos os produtos cadastrados em uma tabela, com busca pelo nome (RN10). Prioridade: essencial.</td></tr>
        <tr><td>RF18</td><td>Editar produto</td><td>O sistema deve permitir que o administrador altere os dados de um produto já cadastrado (RN10). Prioridade: essencial.</td></tr>
        <tr><td>RF19</td><td>Excluir produto</td><td>O sistema deve permitir que o administrador remova um produto, após confirmação (RN10). Prioridade: essencial.</td></tr>
        <tr><td>RF20</td><td>Acompanhar pedidos <span class="badge selo-frete">nova</span></td><td>O sistema deve permitir que o cliente liste os próprios pedidos e veja o status e o detalhe de cada um (RN14). Prioridade: importante.</td></tr>
        <tr><td>RF21</td><td>Consultar pedidos <span class="badge selo-frete">nova</span></td><td>O sistema deve exibir ao administrador todos os pedidos da loja e permitir abrir o detalhe de cada um (RN10). Prioridade: importante.</td></tr>
        <tr><td>RF22</td><td>Atualizar status do pedido <span class="badge selo-frete">nova</span></td><td>O sistema deve permitir que o administrador mude o status de um pedido para Recebido, Pago, Enviado ou Entregue (RN15). Prioridade: importante.</td></tr>
        <tr><td>RF23</td><td>Favoritar produtos <span class="badge selo-frete">nova</span></td><td>O sistema deve permitir que o cliente marque produtos como favoritos, salvos no navegador, e veja a lista de favoritos. Prioridade: desejável.</td></tr>
      </tbody>
    </table>
  </div>
</section>

<section class="mb-5">
  <h2 class="h5 fw-bold">Requisitos não funcionais</h2>
  <div class="painel p-3 table-responsive">
    <table class="table align-middle mb-0">
      <thead><tr><th>Código</th><th>Nome</th><th>Descrição</th></tr></thead>
      <tbody>
        <tr><td>RNF01</td><td>Tecnologias</td><td>O sistema deve ser desenvolvido com HTML5, CSS3 e JavaScript, usando o framework Bootstrap 5 para o layout e os componentes visuais, e PHP 8 com PDO e banco de dados MySQL.</td></tr>
        <tr><td>RNF02</td><td>Ambiente de execução</td><td>A aplicação deve funcionar em servidor local com Apache, PHP 8 e MySQL, como o pacote XAMPP.</td></tr>
        <tr><td>RNF03</td><td>Compatibilidade</td><td>O site deve funcionar nas versões atuais dos navegadores Google Chrome, Mozilla Firefox e Microsoft Edge.</td></tr>
        <tr><td>RNF04</td><td>Responsividade</td><td>As páginas devem ser exibidas corretamente em telas de 360 px a 1920 px de largura, sem rolagem horizontal.</td></tr>
        <tr><td>RNF05</td><td>Desempenho</td><td>As páginas devem carregar em até 3 segundos em uma conexão de 10 Mbps, e cada imagem de produto deve ter no máximo 200 KB.</td></tr>
        <tr><td>RNF06</td><td>Usabilidade</td><td>Qualquer produto deve ser acessível em até 3 cliques a partir da página inicial, e todas as páginas devem ter o mesmo cabeçalho, com busca e acesso ao carrinho.</td></tr>
        <tr><td>RNF07</td><td>Segurança</td><td>As senhas devem ser armazenadas criptografadas com password_hash, as consultas ao banco devem usar prepared statements e o painel administrativo deve ser protegido por sessão.</td></tr>
        <tr><td>RNF08</td><td>Acessibilidade</td><td>Todas as imagens devem ter texto alternativo, todos os campos de formulário devem ter rótulo e os textos devem ter contraste mínimo de 4,5:1 com o fundo.</td></tr>
      </tbody>
    </table>
  </div>
</section>

<section class="mb-5">
  <h2 class="h5 fw-bold">Regras de negócio</h2>
  <div class="painel p-3 table-responsive">
    <table class="table align-middle mb-0">
      <thead><tr><th>Código</th><th>Nome</th><th>Descrição</th></tr></thead>
      <tbody>
        <tr><td>RN01</td><td>Compra somente com cadastro</td><td>Somente clientes cadastrados e logados podem finalizar um pedido.</td></tr>
        <tr><td>RN02</td><td>E-mail único</td><td>Não é permitido cadastrar dois usuários com o mesmo e-mail.</td></tr>
        <tr><td>RN03</td><td>Limite de estoque</td><td>Não é permitido adicionar ao carrinho uma quantidade maior que a disponível em estoque.</td></tr>
        <tr><td>RN04</td><td>Desconto no Pix</td><td>Pagamentos via Pix recebem 10% de desconto sobre o valor dos produtos. Esse desconto não é acumulativo com cupons.</td></tr>
        <tr><td>RN05</td><td>Parcelamento</td><td>O pagamento no cartão de crédito pode ser parcelado em até 12 vezes sem juros.</td></tr>
        <tr><td>RN06</td><td>Frete por região</td><td>O frete é calculado por região: Distrito Federal R$ 15,00; Centro-Oeste R$ 25,00; Sudeste e Sul R$ 35,00; Norte e Nordeste R$ 45,00.</td></tr>
        <tr><td>RN07</td><td>Frete grátis</td><td>Compras com subtotal acima de R$ 1.000,00 têm frete grátis.</td></tr>
        <tr><td>RN08</td><td>Montagem completa e compatível</td><td>Uma montagem só pode ser adicionada ao carrinho se tiver processador, placa-mãe, memória, armazenamento, fonte e gabinete, e se todas as peças forem compatíveis. A placa de vídeo é opcional.</td></tr>
        <tr><td>RN09</td><td>Potência da fonte</td><td>A potência da fonte deve ser, no mínimo, 20% maior que o consumo total estimado das peças da montagem.</td></tr>
        <tr><td>RN10</td><td>Acesso administrativo <span class="badge selo-frete">atualizada</span></td><td>Apenas usuários do tipo administrador podem acessar o painel de cadastro, consulta, edição e exclusão de produtos e as telas de consulta e atualização de pedidos.</td></tr>
        <tr><td>RN11</td><td>Dados do cadastro</td><td>Nome, e-mail e senha são obrigatórios no cadastro. A senha deve ter no mínimo 8 caracteres e ser igual à confirmação.</td></tr>
        <tr><td>RN12</td><td>Uso de cupom</td><td>É permitido apenas um cupom por pedido, válido somente para pagamento no cartão. O cupom BEMVINDO5 concede 5% de desconto e só pode ser usado na primeira compra do cliente.</td></tr>
        <tr><td>RN13</td><td>Ofertas do dia <span class="badge selo-frete">atualizada</span></td><td>As ofertas do dia são os produtos marcados como oferta no banco. O contador da página inicial mostra o tempo até a meia-noite, quando o dia de ofertas termina.</td></tr>
        <tr><td>RN14</td><td>Pedidos do próprio cliente <span class="badge selo-frete">nova</span></td><td>O cliente só pode ver os próprios pedidos.</td></tr>
        <tr><td>RN15</td><td>Status do pedido <span class="badge selo-frete">nova</span></td><td>Todo pedido nasce com o status "Recebido" e só o administrador pode mudar o status.</td></tr>
      </tbody>
    </table>
  </div>
</section>

<section class="mb-5">
  <h2 class="h5 fw-bold">Diagramas</h2>
  <p class="small texto-cinza">Versão 1.0 dos diagramas: ainda não mostram o acompanhamento e a gestão de pedidos.</p>
  <div class="row g-3">
    <figure class="col-lg-6 mb-0">
      <a href="assets/img/docs/caso_uso.png" class="d-block painel p-2">
        <img src="assets/img/docs/caso_uso.png" alt="Diagrama de caso de uso: o cliente navega, compra e monta o PC; o administrador gerencia os produtos" loading="lazy" class="img-fluid">
      </a>
      <figcaption class="small texto-cinza mt-1">Figura 1: Diagrama de caso de uso do sistema Voltra Tech</figcaption>
    </figure>
    <figure class="col-lg-6 mb-0">
      <a href="assets/img/docs/fluxo.png" class="d-block painel p-2">
        <img src="assets/img/docs/fluxo.png" alt="Diagrama de fluxo: da página inicial até a compra, o montador de PC e o painel do administrador" loading="lazy" class="img-fluid">
      </a>
      <figcaption class="small texto-cinza mt-1">Figura 2: Diagrama de fluxo do sistema Voltra Tech</figcaption>
    </figure>
  </div>
</section>
