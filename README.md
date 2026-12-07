# Gerenciador de Tarefas

Aplicação web desenvolvida com o objetivo de auxiliar na organização de tarefas pessoais, acadêmicas e profissionais, permitindo que o usuário organize suas atividades e acompanhe seus prazos.

O projeto foi desenvolvido em etapas, começando pela criação da interface e das funcionalidades de gerenciamento de tarefas com HTML, CSS e JavaScript. Posteriormente, foi desenvolvido um back-end em PHP puro para implementar o cadastro de usuários, login, logout e controle de acesso por sessões.

## Versões do projeto

O desenvolvimento do Gerenciador de Tarefas está dividido em duas versões:

- **Versão inicial - Front-end:** [Acessar repositório no GitHub](https://github.com/Karen-Borges-10/Gerenciador-de-Tarefas)

- **Versão atual - Front-end e Back-end:** Esta versão completa o projeto inicial com funcionalidades desenvolvidas em PHP puro.

## Melhorias futuras

O projeto poderá receber novas melhorias ao longo do seu desenvolvimento, principalmente na apresentação e na experiência de uso da área de cadastro e conta do usuário.

Entre as melhorias planejadas estão:

- Aprimorar a apresentação das informações da conta do usuário.
- Desenvolver um card de perfil com foto e informações cadastrais.
- Melhorar a interface e a experiência de uso das páginas de cadastro e conta.

## Pré-requisitos

- XAMPP com Apache e PHP.
- Navegador web.
- Visual Studio Code ou outro editor de código.

Não é necessário utilizar MySQL, Composer ou frameworks PHP.

## Como executar localmente

### Utilizando XAMPP

1. Coloque a pasta `Gerenciador_de_Tarefas` dentro do diretório `htdocs/projeto` do XAMPP.
2. Abra o painel de controle do XAMPP.
3. Inicie o Apache.
4. Acesse o endereço abaixo no navegador:

`http://localhost/projeto/Gerenciador_de_Tarefas/public/`

5. Utilize a página de cadastro para criar uma conta.
6. Após o cadastro, será possível acessar a conta e utilizar o login e as demais funcionalidades disponíveis.

## Funcionalidades desenvolvidas

- Cadastro de usuários.
- Validação dos dados informados no cadastro.
- Verificação de e-mail e nome de usuário já cadastrados.
- Armazenamento seguro das senhas utilizando `password_hash()`.
- Login utilizando nome de usuário ou e-mail e senha.
- Verificação de senha com `password_verify()`.
- Controle de acesso por meio de sessões PHP.
- Logout para encerrar a sessão do usuário.
- Exibição das informações da conta cadastrada.
- Gerenciamento de tarefas por meio de JavaScript e armazenamento no `localStorage`.
- Preferência de tema mantida por cookie.

## Armazenamento de dados

Os dados dos usuários são armazenados em arquivos JSON, localizados na pasta `storage/`, fora do diretório público da aplicação.

As senhas são armazenadas utilizando a função `password_hash()` e verificadas por meio de `password_verify()`.

As tarefas continuam sendo gerenciadas pelo JavaScript, utilizando o `localStorage` do navegador. Portanto, o armazenamento das tarefas não é realizado pelo PHP.

## Organização do projeto

| Pasta ou arquivo | Responsabilidade |
|---|---|
| `config/` | Configurações gerais e inicialização da sessão. |
| `funcoes/` | Funções de autenticação e manipulação dos arquivos JSON. |
| `public/` | Páginas HTML, arquivos PHP, JavaScript, CSS e recursos acessados pelo navegador. |
| `storage/` | Armazenamento dos dados dos usuários em arquivos JSON. |

## Tecnologias utilizadas

- HTML5
- CSS3
- JavaScript
- PHP puro
- JSON
- LocalStorage
- Cookies e sessões PHP
- Font Awesome