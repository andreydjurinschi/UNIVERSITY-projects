## Лабораторная работа 9
### Цель работы:

Целью работы является знакомство с методами оптимизации образов.

### Задание:

Сравнить различные методы оптимизации образов:
- Удаление неиспользуемых зависимостей и временных файлов
- Уменьшение количества слоев
- Минимальный базовый образ
- Перепаковка образа
- Использование всех методов 

### Выполнил:

Джуринский Андрей I2302

### Процесс выполнения:

1. Создан и скопирован репозиторий
2. Создана папка `site`, содержащая файлы сайта
3. Создан файл `Dockerfile.raw`, содержащий инструкции для сборки образа

- Собираем данный файл
```bash
docker image build -t mynginx:raw -f Dockerfile.alpine.few.clean.raw .
```
![](https://i.imgur.com/aEc2tJ8.png)

4. Удаляем временные файлы и неиспользуемые зависимости в Dockerfile.clean
```dockerfile
# create from ubuntu image
FROM ubuntu:latest

# update system
RUN apt-get update && apt-get upgrade -y

# install nginx
RUN apt-get install -y nginx

# remove apt cache
RUN apt-get clean && rm -rf /var/lib/apt/lists/* /tmp/* /var/tmp/*

# copy site
COPY site /var/www/html

# expose port 80
EXPOSE 80

# run nginx
CMD ["nginx", "-g", "daemon off;"] 
```

- Собираем данный файл с именем mynginx:clean
```bash
docker image build -t mynginx:clean -f Dockerfile.alpine.few.clean .
```

- Проверяем его размер
```bash
docker image ls
```

![](https://i.imgur.com/amcJgdX.png)

5. Уменьшаем количество слоев в Dockerfile.few
```dockerfile
# create from ubuntu image
FROM ubuntu:latest

# update system
RUN apt-get update && apt-get upgrade -y && \
    apt-get install -y nginx && \
    apt-get clean && rm -rf /var/lib/apt/lists/* /tmp/* /var/tmp/*

# copy site
COPY site /var/www/html

# expose port 80
EXPOSE 80

# run nginx
CMD ["nginx", "-g", "daemon off;"]
```

- собираем и проверяем размеры
> 94.5MB

5. Минимальный базовый образ
```dockerfile
# create from alpine image
FROM alpine:latest

# update system
RUN apk update && apk upgrade

# install nginx
RUN apk add nginx

# copy site
COPY site /var/www/html

# expose port 80
EXPOSE 80

# run nginx
CMD ["nginx", "-g", "daemon off;"]
```
- Собираем и проверяем размеры
```bash
docker image build -t mynginx:alpine -f Dockerfile.alpine .
docker image ls
```

> 11.8MB

6. Перепаковка образа `raw` в `repack`
```dockerfile
docker container create --name mynginx mynginx:raw
docker container export mynginx | docker image import - mynginx:repack
docker container rm mynginx
docker image list
```
> docker container create --name mynginx mynginx:raw

даная команда создает контейнер с именем mynginx из образа mynginx:raw

> docker container export mynginx | docker image import - mynginx:repack

данная команда экспортирует контейнер mynginx и импортирует его в образ mynginx:repack

7. Использование всех методов
```dockerfile
# create from alpine image
FROM alpine:latest

# update system, install nginx and clean
RUN apk update && apk upgrade && \
    apk add nginx && \
    rm -rf /var/cache/apk/*

# copy site
COPY site /var/www/html

# expose port 80
EXPOSE 80

# run nginx
CMD ["nginx", "-g", "daemon off;"]
```
- Собираем, перепаковываем и проверяем размеры
```bash
docker image build -t mynginx:minx -f Dockerfile.min .
docker container create --name mynginx mynginx:minx
docker container export mynginx | docker image import - mynginx:min
docker container rm mynginx
docker image list
```

8. Сравнение размеров образов

| образ          | размер |
|----------------|--------|
| mynginx.min    | 9.26   |
| mynginx.minx   | 9.28   |
| mynginx.repack | 134    |
| alpine         | 11.8   |
| few            | 94.5   |
| clean          | 143    |
| raw            | 143    |


### Ответы на вопросы:

> Какой метод оптимизации образов вы считаете наиболее эффективным?

Наиболее эффективным методом оптимизации образов является использование минимального базового образа, так как он позволяет значительно уменьшить размер образа и ускорить его загрузку

> Почему очистка кэша пакетов в отдельном слое не уменьшает размер образа?

Очистка кэша пакетов в отдельном слое не уменьшает размер образа, так как Docker хранит все слои образа и не удаляет их при очистке кэша. Поэтому, чтобы уменьшить размер образа, необходимо объединить команды обновления системы, установки пакетов и очистки кэша в один слой.

> Что такое перепаковка образа?

Перепаковка образа - это процесс создания нового образа из существующего контейнера. Это позволяет уменьшить размер образа, так как в процессе перепаковки удаляют��я все временные файлы и неиспользуемые зависимости, которые были установлены в контейнере.

### Выводы:
В ходе выполнения лабораторной работы были изучены методы оптимизации образов Docker. Были рассмотрены различные способы уменьшения размера образов, такие как удаление неиспользуемых зависимостей и временных файлов, уменьшение количества слоев, использование минимального базового образа и перепаковка образа. Наиболее эффективным методом оптимизации является использование минимального базового образа, так как он позволяет значительно уменьшить размер образа и ускорить его загрузку.


