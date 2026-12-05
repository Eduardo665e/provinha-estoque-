Aqui está uma explicação simples e direta de cada arquivo que compõe o projeto:

* **`Dockerfile`**
Prepara o ambiente do servidor web instalando o PHP e os recursos necessários para o sistema funcionar.
* **`docker-compose.yml`**
Liga e executa ao mesmo tempo os dois contêineres principais: o site (PHP) e o banco de dados (MySQL).
* **`config.php`**
Faz a conexão oficial entre o site e o banco de dados dentro do ambiente do Docker.
* **`banco.sql`**
Cria a estrutura da base de dados e já insere os três equipamentos iniciais de exemplo (Switch, Arduino e Monitor).
* **`index.php`**
A página web principal onde você preenche o formulário, cadastra novos itens e visualiza a tabela completa.
* **`READ-me.md`**
Um pequeno guia com o passo a passo de como rodar o projeto na sua máquina.
