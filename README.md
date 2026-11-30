# Voltra Tech

Loja virtual de hardware e periféricos, com montador de PC (Voltra Build).
Projeto final de Desenvolvimento Web – CEUB – Grupo 3: Ádan Couto, David Danilo, Samuel Maciel e Vinícius Lopes.

**Tecnologias:** HTML, CSS (Bootstrap 5.3), JavaScript puro, PHP 8 com PDO e MySQL.

## Como instalar no XAMPP
1. Copie a pasta `Voltra-Tech` para `C:\xampp\htdocs\`.
2. No XAMPP Control Panel, inicie o **Apache** e o **MySQL**.
3. Abra `http://localhost/phpmyadmin`, vá em **Importar** e importe `sql/schema.sql` e depois `sql/seed.sql`.
4. Copie `includes/config.exemplo.php` para `includes/config.php` (já vem configurado para o XAMPP padrão: usuário `root`, sem senha).
5. Acesse `http://localhost/Voltra-Tech`.

**Banco criado antes do status dos pedidos?** Importe também `sql/migracao_status.sql` uma vez (ele acrescenta a coluna `status` em `pedidos`). Quem importou o `schema.sql` atual não precisa.

Sem XAMPP, dá para usar Docker: um contêiner MariaDB com os dois `.sql` importados e o servidor embutido do PHP (`php -S localhost:8000`) numa imagem PHP com `pdo_mysql`, apontando o `includes/config.php` para o banco.

## Acesso de teste
| Tipo | E-mail | Senha |
|---|---|---|
| Administrador | admin@voltra.test | voltra2026 |
| Cliente (já tem 3 pedidos: Entregue, Enviado e Recebido) | cliente@voltra.test | voltra2026 |

Também dá para criar uma conta nova na página **Entrar ou cadastre-se**.

## Páginas de pedidos e apresentação
- **Meus pedidos** (`pedidos.php`): o cliente vê só os próprios pedidos; `pedidos.php?id=N` mostra o andamento (Recebido, Pago, Enviado, Entregue), os itens e o total.
- **Pedidos da loja** (`admin_pedidos.php`, só administrador): lista todos os pedidos; `admin_pedidos.php?id=N` mostra o detalhe com os dados do cliente e muda o status.
- **Apresentação do projeto** (`apresentacao.php`, link no rodapé): abas **Componentes** (galeria com as classes reais do site), **Wireframes** (wireframe e print de cada página) e **Docs** (briefing, requisitos e diagramas).

O carrinho e os favoritos (coração nos produtos) ficam salvos no navegador, com `localStorage`. Os favoritos aparecem em `catalogo.php?favoritos=1`, pelo coração do cabeçalho.

## Arquitetura: MVC com classes
Cada pedido segue o caminho **página → controller → model → view**:
- **Páginas** (`index.php`, `catalogo.php`, `produto.php`... na raiz): só criam o controller e chamam a ação.
- **Controllers** (`controllers/`): classes que recebem o pedido, usam os models e escolhem a view.
- **Models** (`models/`): classes com as consultas SQL (prepared statements).
- **Views** (`views/`): o HTML. `views/layout/` tem o cabeçalho e o rodapé; `views/componentes/` tem o card de produto, o resumo do pedido e o menu do admin.
- `includes/`: configuração, conexão com o banco, funções de apoio e a classe `Base`, que models e controllers herdam para receber a conexão.
- `assets/`: CSS, JavaScript e imagens.
- `sql/`: criação do banco (`schema.sql`), dados iniciais (`seed.sql`) e a migração do status dos pedidos (`migracao_status.sql`).
- `tools/`: ferramenta de documentação que gera os wireframes (fora do site).

## Wireframes (opcional)
Os wireframes e prints da aba Wireframes ficam em `assets/img/wireframes/` e são gerados pelo script `tools/wireframes.js` (Node.js + Playwright), com o site rodando em `http://localhost:8000`:

```sh
cd tools && npm install && npx playwright install chromium && node wireframes.js
```

O script abre as 14 páginas em 1280 px, salva o print real (`<página>-real.jpg`), aplica `tools/wireframe.css` (esqueleto sem texto: textos viram barras cinza, fotos viram caixa com X, sem cor), salva `<página>-wireframe.png` e grava `paginas.json`. No mesmo roteiro ele faz um teste de fumaça com 3 conferências: o total do carrinho bate com a conta, o pedido aparece em Meus pedidos e nasce com status Recebido. **Atenção:** cada execução faz uma compra de verdade como `cliente@voltra.test` (pedido novo e baixa de estoque); para zerar, reimporte `schema.sql` e `seed.sql`. O site não depende dessa ferramenta.

## Fotos dos produtos (SerpApi) – opcional
As fotos foram buscadas no Google Imagens pela [SerpApi](https://serpapi.com), dando preferência às fotos de vitrine
das lojas Pichau, KaBuM! e Terabyte e ao site do fabricante. O `seed.sql` já aponta para as imagens em
`assets/img/produtos/`, então **não é preciso chave para instalar**.

Com a chave em `$serpapi_chave` no `includes/config.php`, dá para usar a API de dois jeitos:
- **Painel admin:** o botão **SerpApi**, ao lado do nome do produto, mostra 6 fotos e os 3 menores preços de mercado (Google Shopping). Clique na foto escolhida e salve.
- **Terminal:** `php sql/importar_produtos.php` baixa a foto de todos os produtos que ainda não têm uma.

Toda a lógica fica na classe `models/SerpApi.php`. A API só é chamada pelo admin ou pelo terminal, nunca quando um visitante abre uma página.
Cada resposta é guardada em `cache/`, então repetir a mesma busca não gasta requisição do plano.
