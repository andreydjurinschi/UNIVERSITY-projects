# Лабораторная работа номер 6
# Тема: "Создание многоконтейнерного приложения"
# Выполнил: Джуринский Андрей

# Задание:
Создать php приложение на базе трех контейнеров: nginx, php-fpm, mariadb, используя docker-compose.

# Процесс работы
1. Репозиторий создан.

2. Создана директория `mounts/site`, в которую был помещен сайт на php (табличка с графиком работы)

3. Создан файл `gitignore`, в который добавлен `mounts/site`

```bash
# Ignore files and directories
mounts/site/*
```

4. Создаем папку `nginx` и помещаем туда файл конфигурации `default.conf` с содержимым:

```nginx
server {
    listen 80;
    server_name _;
    root /var/www/html;
    index index.php;
    location / {
        try_files $uri $uri/ /index.php?$args;
    }
    location ~ \.php$ {
        fastcgi_pass backend:9000;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

> Этот файл — фрагмент конфигурации веб-сервера Nginx, который определяет, как обрабатывать HTTP-запросы на порт 80. Он настраивает работу сервера с PHP-приложением

5.  Создан файл `docker-compose.yml` с содержимым:
`docker-compose.yml` - это файл конфигурации для Docker Compose, который описывает многоконтейнерное приложение. Он определяет сервисы, а также их настройки, такие как образы, порты, тома и зависимости между сервисами. Каждый сервис имеет свои настройки, такие как порты, тома и переменные окружения
```yaml
version: '3.9'

services:
  frontend:
    image: nginx:1.19
    volumes:
      - ./mounts/site:/var/www/html
      - ./nginx/default.conf:/etc/nginx/conf.d/default.conf
    ports:
      - "80:80"
    networks:
      - internal
  backend:
    image: php:7.4-fpm
    volumes:
      - ./mounts/site:/var/www/html
    networks:
      - internal
    env_file:
      - mysql.env
  database:
    image: mysql:8.0
    env_file:
      - mysql.env
    networks:
      - internal
    volumes:
      - db_data:/var/lib/mysql

networks:
  internal: {}

volumes:
  db_data: {}
```

> Здесь определены три сервиса: `frontend`, `backend` и `database`. Каждый сервис использует свои образы Docker и настраивает порты, тома и сети. Сервис `frontend` использует Nginx, `backend` - PHP-FPM, а `database` - MariaDB. Все сервисы подключены к одной внутрефыывнней сети для обеспечения связи между ними

6. Создан файл `mysql.env` с содержимым:
```env
MYSQL_ROOT_PASSWORD=secret
MYSQL_DATABASE=app
MYSQL_USER=user
MYSQL_PASSWORD=secret
```
> Этот файл содержит переменные окружения для настройки базы данных MariaDB. Он определяет пароль для пользователя root, имя базы данных, имя пользователя и пароль для этого пользователя

7. Запускаем контейнеры в фоновом режиме с помощью команды:
```bash
docker-compose up -d
```

пошла жара
![ОПА](https://i.imgur.com/p6CyLFW.png)

все работает
![ОПА2](https://i.imgur.com/LtoEnxJ.png)

# Ответы на вопросы
Ответьте на вопросы:
> 1. В каком порядке запускаются контейнеры?

Сначала запускается сервис `database`, затем `backend`, и в последнюю очередь `frontend`. Это происходит потому, что `frontend` зависит от `backend`, а `backend` - от `database`. Docker Compose автоматически определяет порядок запуска контейнеров на основе зависимостей между ними.


> 2. Где хранятся данные базы данных?

Данные базы данных хранятся в томе `db_data`, который монтируется в контейнер `database` по пути `/var/lib/mysql`

> 3. Как называются контейнеры проекта?

Контейнеры проекта называются `containers07-database-1`, `containers07-backend-1` и `containers07-frontend-1`. Они имеют префикс, который соответствует имени директории, в которой находится файл `docker-compose.yml` (containers07)

> 4. Вам необходимо добавить еще один файл app.env с переменной окружения APP_VERSION для сервисов backend и frontend. Как это сделать?

Для добавления файла `app.env` с переменной окружения `APP_VERSION` для сервисов `backend` и `frontend`, нужно создать файл `app.env`:
```env
APP_VERSION=some_version
```


