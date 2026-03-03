# Dashboard de Gestão Financeira

Este projeto é um sistema web para controle financeiro pessoal, desenvolvido em PHP seguindo o padrão de arquitetura MVC (Model-View-Controller). O objetivo é permitir ao usuário registrar movimentações financeiras, visualizar relatórios detalhados e simular investimentos.

## Funcionalidades

- **Tela de Login e Cadastro**  
  Autenticação de usuários para acesso ao painel.

- **Dashboard**  
  Painel administrativo com menu lateral para navegação entre as opções:
  - Registrar movimentações financeiras (proventos e débitos)
  - Exibir relatório financeiro do mês
  - Simular investimentos em ativos de renda fixa

- **Registro de Movimentações**
  - Formulário para cadastrar proventos (acúmulo do mês anterior, proventos do mês, descrição, data)
  - Formulário para cadastrar débitos (valor, descrição, tipo de débito, data)
  - Tipos de débito: conta fixa, gasto por fora, gasto necessário, gasto no crédito

- **Relatórios**
  - Exibição da soma dos proventos, débitos e total final do mês
  - Listagem detalhada dos débitos por categoria e descrição
  - Gráficos ilustrativos dos dados financeiros

- **Simulação de Investimentos**
  - Cálculo de rendimento potencial em ativos de renda fixa

## Estrutura do Projeto

- **index.php**  
  Ponto de entrada do sistema, responsável por inicializar a aplicação e definir constantes de caminho.

- **Controller/**  
  Controladores responsáveis pela lógica das páginas e comunicação entre Model e View.
  - [`Controller/HomeControler.php`](Controller/HomeControler.php): Gerencia registro de proventos e débitos.
  - [`Controller/relatorioControler.php`](Controller/relatorioControler.php): Gerencia exibição dos relatórios.

- **Model/**  
  Classes de acesso ao banco de dados e manipulação dos dados financeiros.
  - [`Model/ConexaoBD.php`](Model/ConexaoBD.php): Conexão com o banco de dados.
  - [`Model/MySql.php`](Model/MySql.php): Classe auxiliar para conexão PDO.
  - [`Model/relatorioBD.php`](Model/relatorioBD.php): Operações de consulta e registro de dados financeiros.

- **View/**  
  Renderização das páginas e componentes visuais.
  - [`View/ViewRender.php`](View/ViewRender.php): Classe para renderizar páginas.
  - [`View/pages/`](View/pages/): Páginas do sistema (home, relatório, erro404).
  - [`View/pages/include/sidebar.php`](View/pages/include/sidebar.php): Menu lateral.
  - [`View/pages/estilo/style.css`](View/pages/estilo/style.css): Estilos CSS.
  - [`View/pages/javascript/`](View/pages/javascript/): Scripts JS para interatividade.

## Banco de Dados

O sistema utiliza tabelas para armazenar proventos, débitos e descrições:
- **proventos**: id, cumulativo_mes_anterior, proventos_mes_atual, descricao_proventos, mes_ano
- **debitos**: id, debito, tipo, mes_ano
- **descricao_debitos**: id, debitos_id, descricao

## Como Executar

1. Configure o ambiente PHP e o banco de dados MySQL.
2. Ajuste os caminhos em `index.php` conforme necessário.
3. Acesse `index.php` pelo navegador para utilizar o sistema.

## Observações

- O projeto utiliza autoload para as classes.
- Os dados são exibidos em tempo real após registro.
- O sistema pode ser expandido para incluir novas funcionalidades, como gráficos avançados ou integração com APIs financeiras.
