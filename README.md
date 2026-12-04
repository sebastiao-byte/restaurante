Sistema web de gerenciamento de restaurante desenvolvido como projeto acadêmico.

Tecnologias utilizadas

HTML

CSS

JavaScript

PHP

MySQL

XAMPP

Como executar o projeto

1. Baixar o projeto

Clone o repositório ou baixe os arquivos pelo GitHub.

2. Colocar no XAMPP

Copie a pasta restaurante para dentro da pasta:

C:\xampp\htdocs\

3. Iniciar o XAMPP

Abra o painel do XAMPP e inicie:

Apache

MySQL

4. Criar o banco de dados

Acesse http://localhost/phpmyadmin.

Clique na opção Importar.

Selecione o arquivo banco.sql.

Execute a importação.

5. Acessar o sistema

Abra o navegador e acesse:

http://localhost/restaurante/frontend/index.html

Observação

Verifique as configurações de conexão com o banco de dados no arquivo backend/conexao.php.

O token utilizado pela API está definido em backend/config_token.php e deve ser igual ao configurado no JavaScript do front-end.
