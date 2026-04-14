# Лабораторная работа №3. Мониторинг ИТ-инфраструктуры с использованием Zabbix
## Цель работы

Ознакомиться с системой мониторинга Zabbix, научиться устанавливать сервер мониторинга, подключать агенты, собирать метрики и настраивать оповещения.

_______________________

1) установка репозитория Zabbix

устанавливаю сервер по документации [link](https://www.zabbix.com/download?zabbix=7.4&os_distribution=ubuntu&os_version=24.04&components=server_frontend_agent&db=mysql&ws=apache)

```bash
aiai@aiai-VirtualBox:~/Desktop$ wget https://repo.zabbix.com/zabbix/6.0/ubuntu/pool/main/z/zabbix-release/zabbix-release_6.0-4+ubuntu22.04_all.deb
```

```bash
sudo dpkg -i zabbix-release_6.0-4+ubuntu22.04_all.deb
Selecting previously unselected package zabbix-release.
(Reading database ... 155637 files and directories currently installed.)
Preparing to unpack zabbix-release_6.0-4+ubuntu22.04_all.deb ...
Unpacking zabbix-release (1:6.0-4+ubuntu22.04) ...
Setting up zabbix-release (1:6.0-4+ubuntu22.04) ...
```

2) установка сервера, интерфейса и агента 

> материалы и утилиты копипастились с ссылки выше 

```bash
sudo apt install zabbix-server-mysql zabbix-frontend-php zabbix-apache-conf zabbix-sql-scripts zabbix-agent
```

3) далее по докам устанавливаем и создаем бд

```bash
sudo apt install mariadb-server # 1

aiai@aiai-VirtualBox:~/Desktop$ sudo mysql -uroot -p #2
Enter password: 
Welcome to the MariaDB monitor.  Commands end with ; or \g.
Your MariaDB connection id is 31
Server version: 10.11.13-MariaDB-0ubuntu0.24.04.1 Ubuntu 24.04

Copyright (c) 2000, 2018, Oracle, MariaDB Corporation Ab and others.

Type 'help;' or '\h' for help. Type '\c' to clear the current input statement.

MariaDB [(none)]> CREATE DATABASE zabbix CHARACTER SET utf8mb4 COLLATE utf8mb4_bin; #3
Query OK, 1 row affected (0.001 sec)

MariaDB [(none)]> CREATE USER 'zabbix'@'localhost' IDENTIFIED BY 'lala'; #4
Query OK, 0 rows affected (0.018 sec)

MariaDB [(none)]> GRANT ALL PRIVILEGES ON zabbix.* TO 'zabbix'@'localhost'; #5
Query OK, 0 rows affected (0.005 sec)

MariaDB [(none)]> FLUSH PRIVILEGES; #6
Query OK, 0 rows affected (0.001 sec)

MariaDB [(none)]> EXIT;
Bye

```

4) далее указываем пароль в db конфиге

```bash
sudo nano /etc/zabbix/zabbix_server.conf
```

меняем на пароль к пользователю zabbix

```txt
### Option: DBPassword
#	Database password.
#	Comment this line if no password is used.
#
# Mandatory: no
# Default:
DBPassword=lala
```

5) запускаем сервис

```bash
sudo systemctl enable zabbix-server zabbix-agent apache2
```

```bash
iai@aiai-VirtualBox:~/Desktop$ systemctl status zabbix-server
● zabbix-server.service - Zabbix Server
     Loaded: loaded (/usr/lib/systemd/system/zabbix-server.service; enabled; pr>
     Active: active (running) since Thu 2025-11-27 00:42:06 EET; 43s ago
   Main PID: 22658 (zabbix_server)
      Tasks: 77 (limit: 4602)
     Memory: 64.7M (peak: 65.4M)
```
**круто**

6) 

![alt text](image.png)

![alt text](image-1.png)

![alt text](image-2.png)

![alt text](image-3.png)

![alt text](image-4.png)

на фото ниже можно увидеть, как создать триггер

![alt text](image-5.png)

добавляем новый виджет

![alt text](image-6.png)

![alt text](image-7.png)


### 1. Роли основных компонентов Zabbix
- Server (Zabbix Server)
    - Центральный компонент: собирает данные, оценивает триггеры, генерирует события и запускает действия.
    - Хранит конфигурацию в базе данных и распределяет нагрузку на Proxy/агентов.
- Agent (Zabbix Agent)
    - Собирает метрики с хоста (CPU, память, диски, пользовательские скрипты) и передаёт их серверу/прокси.
    - Поддерживает активные и пассивные проверки, TLS/PSK-шифрование.
- Proxy (Zabbix Proxy)
    - Промежуточный компонент для сбора данных в удалённых/сегментированных сетях.
    - Локально буферизует данные и периодически отправляет их на Server; уменьшает нагрузку и необходимость прямого доступа к хостам из сервера.
- Database (БД)
    - Хранит исторические и конфигурационные данные (items, триггеры, события, пользователи и т.д.).
    - Используется Zabbix Server для работы и Frontend для отображения.
- Frontend (Веб-интерфейс)
    - Визуализация данных, настройка элементов мониторинга, управление пользователями и просмотр событий/графиков.

### 2. Связь между Zabbix Server и Zabbix Agent
- Два основных режима:
    - Пасcивные проверки (Server → Agent): Server инициирует соединение к агенту на TCP-порт 10050 и запрашивает значение конкретного item.
    - Активные проверки (Agent → Server/Proxy): Agent сам подключается к Server/Proxy на TCP-порт 10051, получает список активных item и отправляет собранные данные.
- Безопасность:
    - Шифрование TLS (сертификаты) или PSK можно включить для защищённой передачи.
- Proxy и NAT:
    - Proxy облегчает работу в сетях с ограниченным доступом: агенты подключаются к Proxy, Proxy отправляет данные на Server.

### 3. Что такое «items» и «triggers»
- Items
    - Элементы данных (метрики), которые собирает агент/прокси/сервер: имеют ключ (key), тип (agent, SNMP, IPMI, external и т.д.), интервал опроса и историю хранения.
    - Примеры: system.cpu.load[percpu,avg1], net.if.in[eth0], vfs.file.size[/var/log/syslog].
- Triggers
    - Логические выражения над значениями items, которые оцениваются как истинные/ложные и генерируют события/алерты.
    - Содержат выражение, уровень серьезности, описание и опционально зависимости/временные условия.
    - Пример выражения: {host:system.cpu.load.last()}>5 — сработает, если последняя загрузка CPU > 5.
- Взаимодействие
    - Items собирают данные, triggers анализируют эти данные и создают события, которые могут запускать Actions (уведомления, скрипты и т.п.).
- Полезные функции в выражениях: last(), avg(), min(), max(), nodata(), count() — помогают строить гибкие правила.
