# Лабораторная работа 06
## Джуринский Андрей. I2302

### Цель:
Выполнив данную работу студент сможет управлять взаимодействием нескольких контейнеров.
### Задание:
Создать php приложение на базе двух контейнеров: nginx, php-fpm.

### Выполнение:

1. Первым делом создаю репозиторий и копирую его себе на устройство
2. создаем директорию `mounts/site`, в который я помещаю файлы своего созданного сайта
в рамках лаб работы по PHP
![](https://i.imgur.com/rgVC5p6.png)
3. Создаем файл гит игнор, для того чтобы не добавлять в репозиторий лишние файлы
```gitignore
# Ignore files and directories
mounts/site/*
```
4. Создаем в директории containers05 файл nginx/default.conf со следующим содержимым:

```nginx
server {
    listen 80;
    server_name _;
    root /var/www/html/public; # путь к index.php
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

Этот файл — фрагмент конфигурации веб-сервера Nginx, который определяет, как обрабатывать HTTP-запросы на порт 80. Он настраивает работу сервера с PHP-приложением

5. Создаем 2 контейнера для backend и frontend

- начинаем с сети internal:

```bash
docker network create internal
```

- создаю 2 Dockerfile:

1) Dockerfile-frontend
```dockerfile
FROM nginx:1.23-alpine
COPY nginx/default.conf /etc/nginx/conf.d/default.conf
```
копируем файл конфигурации nginx в контейнер

2) Dockerfile-backend
```dockerfile
FROM php:7.4-fpm
RUN docker-php-ext-install mysqli pdo pdo_mysql
WORKDIR /var/www/html
```
устанавливаем php и создаем рабочую директорию и расширение для работы с mysql

- создаем образы для контейнеров
```bash
docker build -t frontend -f Dockerfile-frontend .
docker build -t backend -f Dockerfile-backend .
```
- создаем сами контейнеры
```bash
docker run -d --name frontend --network internal -v $(pwd)/mounts/site:/var/www/html -p 80:80 frontend
docker run -d --name backend --network internal -v $(pwd)/mounts/site:/var/www/html backend
```
контейнеры подключены к одной сети, что позволяет им взаимодействовать друг с другом.

> в последствии мне пришлось порыться в файлах и создать себе еще больше проблем, их фиксировать в отчете я не буду

![](https://i.imgur.com/68cmo2m.png)
файл конфигурации скопирован

![](https://i.imgur.com/BMYHEH8.png)
файла веб сайта тоже

> в последствии я поменял примонтированную директорию (убрал public, чтобы перенести ВСЕ файлы, а не только index.php и подпапки)

![](https://i.imgur.com/4c4vDws.png)
сайт запущен, однако есть проблема с путями, попробуем исправить это

![](https://i.imgur.com/4psG7tg.png)
извиняюсь, больше пробовать не буду

### Ответы на контрольные вопросы

> Каким образом в данном примере контейнеры могут взаимодействовать друг с другом?

Контейнеры могут взаимодействовать друг с другом через внутреннюю сеть, к которой они подключены. Это позволяет им обмениваться данными и выполнять запросы друг к другу

> Как видят контейнеры друг друга в рамках сети internal?

Контейнеры видят друг друга по имени контейнера, которое было задано при его создании

> Почему необходимо было переопределять конфигурацию nginx?

Переопределение нкжно было для того, чтобы указать путь к index.php и настроить обработку PHP-файлов