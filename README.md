# Laravel API Test
Este é um teste técnico para avaliar a capacidade de criar uma API RESTful usando o framework Laravel. O objetivo é criar um endpoint para cadastrar produtos, onde cada produto deve conter as seguintes informações: nome, preço, estoque e categoria_id.

## Banco de Dados 
 [3 pts] Escreva uma query SQL que retorne o nome do cliente, o total de pedidos
realizados e o valor total gasto, apenas para clientes que fizeram mais de 3 pedidos,
ordenado pelo valor total gasto de forma decrescente.

Resposta:
utilizei as tabelas "clientes" e "pedidos", onde "clientes" tem as colunas "id" e "nome", e "pedidos" tem as colunas "id", "cliente_id" e "valor_total". A query faz um JOIN entre as duas tabelas, agrupa os resultados pelo cliente e filtra apenas aqueles que fizeram mais de 3 pedidos, ordenando pelo valor total gasto em ordem decrescente.

```sql
SELECT 
    c.nome,
    COUNT(p.id) AS total_pedidos,
    SUM(p.valor_total) AS valor_total_gasto
FROM clientes c
JOIN pedidos p ON p.cliente_id = c.id
GROUP BY c.id, c.nome
HAVING COUNT(p.id) > 3
ORDER BY valor_total_gasto DESC;
```

Crie uma stored procedure (MySQL ou PostgreSQL) chamada
sp_relatorio_mensal que receba como parâmetro um mes e ano e retorne o faturamento
total agrupado por cidade naquele período .

Resposta:

Eu não tenho muito conhecimento sobre stored procedures, apenas o conhecimento superficial, realizei uma pesquisa utilizando a IA e alguns sites de referência para criar a stored procedure "sp_relatorio_mensal". A procedure recebe dois parâmetros, "mes" e "ano", e retorna o faturamento total agrupado por cidade para o período especificado. A query dentro da procedure faz um JOIN entre as tabelas "pedidos" e "clientes", filtra os pedidos pelo mês e ano fornecidos, agrupa os resultados por cidade e calcula o faturamento total.

```sql

CREATE PROCEDURE sp_relatorio_mensal(IN p_mes INT, IN p_ano INT)
BEGIN
    SELECT 
        c.cidade,
        SUM(p.valor_total) AS faturamento_total
    FROM pedidos p
    JOIN clientes c ON c.id = p.cliente_id
    WHERE MONTH(p.data_pedido) = p_mes
      AND YEAR(p.data_pedido) = p_ano
    GROUP BY c.cidade
    ORDER BY faturamento_total DESC;
END $$

DELIMITER ;
```

Explique o conceito de normalização de banco de dados. Descreva as três
primeiras formas normais (1FN, 2FN e 3FN) com exemplos práticos. Em que situação
você optaria por desnormalizar uma tabela?

```Resposta:
Essa é uma ótima pergunta, mas sendo bem transparente, eu ainda não tenho domínio suficiente para explicar com segurança os conceitos de normalização e as formas normais (1FN, 2FN e 3FN).

Tenho noção de que está relacionado à organização das tabelas para evitar redundância e melhorar a integridade dos dados, mas ainda estou estudando esse tema e prefiro não arriscar uma explicação incompleta ou incorreta.
````

[3 pts] Como você utilizaria o comando grep, awk e sed para, respectivamente: (1)
encontrar todas as linhas com erro 500 em um arquivo de log; (2) extrair a terceira coluna
de um CSV separado por vírgula; (3) substituir todas as ocorrências de 'localhost' por
'127.0.0.1' em um arquivo de configuração.

 ```bash
 cat logs.log | grep a.txt
awk -F"," '{print $3}' usuarios.csv
sed -i 's/localhost/127.0.0.1/g' configs.conf
 
 ```

```html
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <h2 class="mb-4 text-center">Cadastro</h2>

            <form class="needs-validation" novalidate>

                <div class="mb-3">
                    <label class="form-label">Nome Completo</label>
                    <input type="text" class="form-control" required>
                    <div class="invalid-feedback">
                        Informe seu nome completo.
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">E-mail</label>
                    <input type="email" class="form-control" required>
                    <div class="invalid-feedback">
                        Informe um e-mail válido.
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Senha</label>
                    <input type="password" class="form-control" required minlength="6">
                    <div class="invalid-feedback">
                        A senha deve ter pelo menos 6 caracteres.
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Confirmar Senha</label>
                    <input type="password" class="form-control" required>
                    <div class="invalid-feedback">
                        Confirme sua senha.
                    </div>
                </div>

               
                <div class="mb-3">
                    <label class="form-label">Função</label>
                    <select class="form-select" required>
                        <option value="">Selecione...</option>
                        <option>Dev Junior</option>
                        <option>Dev Pleno</option>
                        <option>Dev Sênior</option>
                    </select>
                    <div class="invalid-feedback">
                        Selecione uma função.
                    </div>
                </div>

                <button class="btn btn-primary w-100" type="submit">
                    Cadastrar
                </button>

            </form>

        </div>
    </div>
</div>```