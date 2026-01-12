# 🍇 Sistema Tropical - Gestão de Estoque & PDV

Sistema desenvolvido sob medida para gerenciamento de açaiteria, focado em agilidade no PDV, controle visual de estoque e experiência de usuário premium (UI Glassmorphism).

## 🚀 Tecnologias Utilizadas

- **Backend:** Laravel 10+ (PHP 8.1+)
- **Frontend:** Blade Templates, Tailwind CSS (Customizado), Alpine.js
- **Banco de Dados:** MySQL (via XAMPP)
- **Autenticação:** Laravel Breeze (Customizado com Roles e Foto de Perfil)

## ✨ Funcionalidades Principais

- **PDV Ágil (Ponto de Venda):**
  - Modos: Balcão (Rápido), Delivery (Com endereço) e Produção (Entrada).
  - Seleção dinâmica de temas de cor baseada no modo.
  - Carrinho via Javascript sem recarregamento de página.
- **Gestão de Estoque:**
  - Alertas visuais: Linhas Vermelhas (Esgotado) e Amarelas (Baixo).
  - Histórico de movimentações.
- **Dashboard Executiva:**
  - Gráficos de vendas diárias.
  - Lucro projetado e Ticket Médio.
  - Ranking de produtos mais vendidos.
- **Controle de Acesso:**
  - Admin/Gerente: Acesso total (Categorias, Edição de Produtos, Relatórios).
  - Equipe: Acesso apenas ao PDV e Visualização de Estoque.

## 🛠️ Instalação (Ambiente de Desenvolvimento)

1. **Clone o repositório ou mova os arquivos:**
   Coloque o projeto em `C:\SistemaTropical`.

2. **Instale as dependências:**
   ```bash
   composer install
   npm install && npm run build
3.Configuração de Ambiente:

Copie o .env.example para .env.

Configure o banco de dados no .env (DB_DATABASE, DB_USERNAME, etc).

4.Setup Inicial:
php artisan key:generate
php artisan migrate
php artisan storage:link  # Essencial para as fotos de perfil

5.Rodar Localmente: Utilize o script Iniciar Sistema.bat na raiz ou:
php artisan serve

📂 Estrutura de Pastas Importantes
app/Http/Controllers: Lógica de Vendas e Produtos.

resources/views/products/batch.blade.php: Tela do PDV.

public/images: Assets do sistema (Logos, Backgrounds).
