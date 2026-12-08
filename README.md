# Diário de Saúde Mental e Hábitos

Aplicação web com área restrita (login) em que o usuário registra seu **humor**, a **qualidade do sono** e os **gatilhos de estresse** do dia e acompanha a evolução em gráficos simples. Projeto acadêmico desenvolvido como trabalho de conclusão do curso técnico em Desenvolvimento de Sistemas (SENAI).

> Esta ferramenta é de autoconhecimento e **não substitui acompanhamento médico ou psicológico**. Se precisar de apoio emocional, ligue para o CVV: **188** (24 horas, gratuito).

## Funcionalidades

**Para o usuário**
- Cadastro e login, com aceite do termo de uso dos dados (LGPD) registrado com data e hora
- Check-in diário: humor (1 a 5), horas de sono, hábitos, gatilhos de estresse e anotação opcional (um registro por dia, editável)
- Painel com média de humor e de sono da semana, dias seguidos registrando e gráfico de 7 ou 30 dias
- Histórico com filtro por mês e por humor, edição e exclusão de registros
- Relatório mensal para imprimir ou salvar em PDF
- Página **Minha conta**: baixar todos os dados (CSV ou JSON) e excluir a conta

**Para o administrador**
- Login próprio e lista de contas (nome, e-mail, datas e quantidade de registros)
- Relatórios agregados e anônimos por período, em quantidade ilimitada
- Geração e remoção de contas de teste para conferir o funcionamento
- O administrador **não vê o conteúdo dos registros** dos usuários (humor, sono, gatilhos e anotações)

## Tecnologias

| Camada | Tecnologia |
|---|---|
| Front-end | HTML5, CSS3, JavaScript e Bootstrap 5 |
| Gráficos | Chart.js |
| Back-end | PHP (PDO) |
| Banco de dados | MySQL / MariaDB |
| Autenticação | Sessões do PHP e `password_hash` |

## Como rodar no seu computador

Requisitos: [XAMPP](https://www.apachefriends.org) (ou outro ambiente com PHP e MySQL) e acesso à internet, pois Bootstrap e Chart.js são carregados por CDN.

1. Copie esta pasta para `C:\xampp\htdocs\diario` e inicie o **Apache** e o **MySQL** pelo painel do XAMPP.
2. Abra `http://localhost/phpmyadmin`, vá em **Importar** e importe o arquivo `schema.sql`. Isso cria o banco `diario_saude` com todas as tabelas.
3. Confira as credenciais do banco em `config.php`. No XAMPP padrão, o usuário é `root` e a senha é vazia.
4. Acesse `http://localhost/diario/` e crie uma conta.

### Criar o administrador

Pelo terminal, dentro da pasta do projeto:

```bash
php criar_admin.php "Administrador" admin SuaSenhaForte123
```

Depois entre em `http://localhost/diario/admin_login.php` com o usuário e a senha escolhidos. Nessa área, o botão de dados de teste cria contas fictícias para você ver os gráficos e relatórios funcionando.

> Bancos criados com uma versão antiga do `schema.sql` podem ser atualizados com o arquivo `atualizar_banco.sql`.

## Estrutura do projeto

```
.
├── assets/             # style.css e app.js (gráficos)
├── config.php          # conexão com o banco e funções comuns
├── schema.sql          # criação do banco e das tabelas
├── index.php           # página inicial
├── cadastro.php / login.php / logout.php
├── dashboard.php       # painel do usuário
├── checkin.php / salvar.php
├── historico.php / relatorio.php
├── conta.php / exportar.php
├── admin_login.php / admin.php
├── admin_relatorios.php / admin_relatorio.php
└── criar_admin.php     # cria o administrador pelo terminal
```

## Modelo de dados

- `usuarios`: nome, e-mail, senha (hash), perfil de administrador, conta de teste e data do consentimento
- `registros`: um registro por usuário por dia (humor, horas de sono, anotação)
- `tags`: hábitos e gatilhos disponíveis
- `registro_tags`: liga cada registro às suas tags
- `relatorios_admin`: relatórios agregados gerados pelo administrador

## Segurança e privacidade

- Senhas guardadas com `password_hash`
- Consultas preparadas (PDO) contra SQL injection e token CSRF nos formulários
- Cada usuário acessa apenas os próprios registros
- Coleta mínima de dados: nome, e-mail e os registros do diário
- Limitações do protótipo: não usa HTTPS nem criptografia dos dados em repouso; em produção, ambos seriam necessários

## Próximos passos

- Recuperação de senha
- Lembretes diários
- Gráfico de correlação entre sono e humor

## Autor

**Mickaell Lima Andrade** · [github.com/mickazx0](https://github.com/mickazx0)
