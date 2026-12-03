# DoaCerto

Sistema web para conectar doadores a instituições sociais de Guarulhos: as instituições publicam suas necessidades (alimentos, higiene, roupas), os doadores agendam a entrega e o administrador aprova instituições e acompanha as doações.

Projeto acadêmico — ENIAC.

## Tecnologias

- PHP (PDO)
- MySQL
- HTML e CSS

## Como rodar (XAMPP)

1. Copie esta pasta para `C:\xampp\htdocs\DoaCerto`.
2. No painel do XAMPP, ligue o **Apache** e o **MySQL**.
3. Importe o banco `database/doacerto.sql` (pelo phpMyAdmin ou rodando `resetar-banco.bat`).
4. Acesse `http://localhost/DoaCerto`.

A conexão com o banco fica em `config/database.php` (padrão do XAMPP: usuário `root`, sem senha).

## Contas de teste

Senha de todas: `123456`

| Perfil        | E-mail                |
|---------------|-----------------------|
| Administrador | admin@doacerto.org    |
| Doador        | doador@doacerto.org   |

## Resetar o banco

`resetar-banco.bat` apaga o banco `doacerto` e recria a partir de `database/doacerto.sql`, voltando os dados ao estado original. Use com o MySQL do XAMPP ligado.

## Estrutura

```
index.php            roteamento das telas
config/database.php  conexão com o MySQL
includes/            ações (login, cadastro, agendamento) e cabeçalho/rodapé
views/               telas (home, instituições, agendar, admin, perfil...)
assets/css/          estilos
database/            script SQL com tabelas e dados de exemplo
```
