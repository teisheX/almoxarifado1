<div align="center">

# Almoxarifado de TI · PHP

**Minha primeira versão de um controle de estoque de TI, em PHP e MySQL**

![PHP](https://img.shields.io/badge/PHP-777BB4?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=flat-square&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap_5-7952B3?style=flat-square&logo=bootstrap&logoColor=white)

</div>

---

## Sobre

Foi o ponto de partida de uma ideia que depois evoluiu para o [almoxarifado-ti](https://github.com/teisheX/almoxarifado-ti) (React + Supabase) e para o [3rn-ativos](https://github.com/teisheX/3rn-ativos) (Node + PostgreSQL).

> [!WARNING]
> Projeto de aprendizado, mantido como histórico. Tem páginas sem verificação de sessão e consultas SQL sem parâmetros. **Não use em produção.**

## O que faz

- Login com senha em hash (`password_hash`)
- Cadastro de itens com quantidade, categoria, marca, modelo, time e baia
- Listagem com busca por time
- Edição e exclusão de itens
- Gestão de usuários
- Exportação para Excel com PhpSpreadsheet

## Arquivos principais

| Arquivo | Função |
|:--|:--|
| `login.php` e `verifica_login.php` | Autenticação |
| `index.php` e `cadastrar.php` | Cadastro de itens |
| `listar.php` | Listagem e busca |
| `editar.php` e `excluir.php` | Manutenção dos itens |
| `criar_usuario.php` | Gestão de usuários |
| `exportar_excel.php` | Planilha do estoque |

## Como rodar localmente

1. Crie um banco MySQL chamado `almoxarifado`, com as tabelas `itens` e `usuarios`
2. Ajuste a conexão em `conexao.php`
3. Para exportar em Excel: `composer require phpoffice/phpspreadsheet`
4. Suba com `php -S localhost:8000` e abra `login.php`
