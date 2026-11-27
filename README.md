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
- `includes/`: configuração, conexão com o banco e funções de apoio.
- `assets/`: CSS, JavaScript e imagens.
- `sql/`: criação do banco (`schema.sql`) e dados iniciais (`seed.sql`).
