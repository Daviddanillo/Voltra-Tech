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

## Acesso de teste
| Tipo | E-mail | Senha |
|---|---|---|
| Administrador | admin@voltra.test | voltra2026 |

Para testar como cliente, crie uma conta na página **Entrar ou cadastre-se**.

## Arquitetura: MVC com classes
Cada pedido segue o caminho **página → controller → model → view**:
- **Páginas** (`index.php`, `catalogo.php`, `produto.php`... na raiz): só criam o controller e chamam a ação.
- **Controllers** (`controllers/`): classes que recebem o pedido, usam os models e escolhem a view.
- **Models** (`models/`): classes com as consultas SQL (prepared statements).
- **Views** (`views/`): o HTML. `views/layout/` tem o cabeçalho e o rodapé; `views/componentes/` tem o card de produto.
- `includes/`: configuração, conexão com o banco, funções de apoio e a classe `Base`, que models e controllers herdam para receber a conexão.
- `assets/`: CSS, JavaScript e imagens.
- `sql/`: criação do banco (`schema.sql`) e dados iniciais (`seed.sql`).

## Fotos dos produtos (SerpApi) – opcional
As fotos foram buscadas no Google Imagens pela [SerpApi](https://serpapi.com), dando preferência às fotos de vitrine
das lojas Pichau, KaBuM! e Terabyte e ao site do fabricante. O `seed.sql` já aponta para as imagens em
`assets/img/produtos/`, então **não é preciso chave para instalar**.

Para buscar fotos de produtos novos: coloque a chave em `$serpapi_chave` no `includes/config.php` e rode no terminal:
```
php sql/importar_produtos.php
```
O script pula os produtos que já têm foto, roda só pelo terminal (nunca pelo navegador)
e o site nunca chama a API ao abrir uma página. Uma foto também pode ser trocada pelo painel admin.
