# Gerenciador de Tarefas

## Como rodar

-   De início, precisamos ter os containers funcionando para rodar a aplicação. Abra um terminal na raiz do projeto e execute (precisa ter o docker instalado):

```sh
docker-compose up -d --build
```

-   Depois, precisamos executar a instalação de dependências e a migration.

```sh
docker exec -it laravel-app bash
composer install
php artisan migrate
exit
```

-   Se aparecer um erro de falha de permissão ao tentar escrever arquivos, execute:

```sh
sudo chmod -R 777 storage bootstrap/cache
```

-   Em seguida precisamos instalar as dependências do JavaScript para rodar nosso tailwind

```sh
npm install
```

-   E rodar o servidor do JS (Precisa ter o Node.js instalado):

```sh
npm run dev
```

-   Se tudo tiver ocorrido nos conformes, basta acessar [Localhost](http://localhost:8080) no seu navegador, criar sua conta, logar e aproveitar :D
