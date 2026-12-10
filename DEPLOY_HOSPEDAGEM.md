# Guia de Materiais do Cliente & Hospedagem (`homesportebar.com`)

Este guia mostra exatamente onde inserir os materiais oficiais do cliente e como publicar o site na internet dentro do orçamento de **R$ 1.000,00**.

---

## 1. Como inserir os Materiais Reais da HomeSports&Bar

O sistema já está programado para reconhecer automaticamente os arquivos oficiais da marca sem precisar mexer em código:

1. **Logo Oficial:**
   * Salve a imagem da logo dentro de `public/assets/img/` com o nome **`logo.png`** (ou `logo.svg` / `logo.webp` / `logo.jpg`).
   * Assim que o arquivo existir nessa pasta, o topo do site troca automaticamente o ícone provisório pela logo oficial!
2. **Foto Principal da Capa (Home):**
   * Salve a melhor foto real da quadra em `public/assets/img/` com o nome **`capa.jpg`** (ou `capa.png` / `capa.webp`).
   * A página inicial passará a exibir essa foto imediatamente.
3. **Fotos Reais das FutFestas (Vitrine Instagram):**
   * Acesse `http://localhost/projeto_homeSportsBar/admin/` -> aba **Bloqueios e Fotos** e envie as fotos reais direto do computador (`Enviar Foto do Computador`), que ficam salvas em `public/uploads/`.
4. **WhatsApp Oficial, Instagram, WebArena e Endereço do Mapa:**
   * Acesse o Painel Admin -> aba **Preços e Contatos** e preencha:
     * **WhatsApp com DDI 55 + DDD** (ex: `5551999999999`);
     * **`@` do Instagram**;
     * **Endereço Completo em Canoas** (ex: `Rua X, 123 - Bairro, Canoas - RS`) — o mapa da página inicial apontará automaticamente para esse endereço!
5. **Paleta de Cores da Marca:**
   * As cores principais ficam concentradas no `tailwind.config` em `includes/header.php` e nos botões de `public/assets/css/style.css` (`.btn-verde`, `.btn-amarelo`, `.card-escuro`).

---

## 2. Passo a Passo para Hospedagem e Domínio (`homesportebar.com`)

### Estimativa de Custos de Infraestrutura (Cabe com folga no orçamento de R$ 1.000)
* **Domínio `homesportebar.com`:** ~R$ 55 a R$ 75 / ano (Namecheap, Hostinger, Registro.br se optar por `.com.br` por R$ 40/ano).
* **Hospedagem Compartilhada PHP 8 + MySQL (cPanel ou hPanel):** ~R$ 120 a R$ 180 no plano anual (ex: Hostinger Single/Premium ou HostGator P), já com **Certificado SSL (HTTPS) gratuito** incluso.

### Roteiro de Publicação (Deploy em 5 passos)

1. **Criar o Banco MySQL no Painel da Hospedagem:**
   * No painel da hospedagem (hPanel / cPanel), vá em **Bancos de Dados MySQL** e crie um banco, um usuário e uma senha forte.
   * Abra o **phpMyAdmin** da hospedagem, selecione o banco criado, clique em **Importar** e envie o arquivo `database/schema.sql`.
2. **Configurar as Credenciais de Produção:**
   * Na pasta `config/`, faça uma cópia de `producao.php.exemplo` com o nome **`producao.php`** e preencha `DB_HOST`, `DB_NAME`, `DB_USER` e `DB_PASS` criados na hospedagem.
3. **Subir os Arquivos via Gerenciador de Arquivos ou FTP:**
   * Compacte os arquivos do projeto em `.zip` (exceto a pasta `.git`) e extraia dentro da pasta **`public_html/`** da hospedagem.
   * Os arquivos `.htaccess` já incluídos no projeto protegem automaticamente as pastas `config/` e `database/` contra acesso externo.
4. **Ativar HTTPS (Cadeado SSL):**
   * Ative o SSL gratuito no painel da hospedagem e descomente as 3 linhas de redirecionamento HTTPS no arquivo `.htaccess` da raiz.
5. **Trocar a Senha Inicial do Painel Admin:**
   * Altere a senha inicial (`admin123`) gerando um novo hash com `password_hash('SUA_NOVA_SENHA', PASSWORD_DEFAULT)` na tabela `admins` pelo phpMyAdmin da hospedagem.
