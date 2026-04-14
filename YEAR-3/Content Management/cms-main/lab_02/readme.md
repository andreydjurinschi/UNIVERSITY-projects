
## Lucrarea de laborator nr. 3. Dezvoltarea unei teme WordPress simple

#### Джуринский Андрей. I2302

_________

### Этап 1. Подготовка окружения

1) файлы с будующей темой будут тут: `PS C:\xampp\htdocs\wp-content\themes`

2) создаю ` wp-config.php` и определяю константу `define('WP_DEBUG', true);`, который включает режим отладки

### Этап 2. Стили и компоненты

1) создаю css файл, в котором описаны стили будующей темы. к концу лабораторной работы файл был заполнен следующими стилями:

```css
//*  Reset  */
*, *::before, *::after {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
}

/*  Variables ===*/
:root {
  --primary: #2c3e50;
  --accent: #e74c3c;
  --light: #ecf0f1;
  --text: #2d2d2d;
  --muted: #7f8c8d;
  --white: #ffffff;
  --radius: 6px;
}

/*  Base  */
body {
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  background: #f0f2f5;
  color: var(--text);
  line-height: 1.7;
  font-size: 16px;
}

a {
  color: var(--accent);
  text-decoration: none;
  transition: color 0.2s;
}

a:hover {
  color: var(--primary);
}

/*  Layout  */
.container {
  max-width: 1140px;
  margin: 0 auto;
  padding: 0 24px;
}

.main-content {
  float: left;
  width: 66%;
  padding: 32px 0;
}

.sidebar {
  float: right;
  width: 30%;
  padding: 32px 0;
}

/*  Header  */
#site-header {
  background: var(--primary);
  padding: 28px 0;
  border-bottom: 4px solid var(--accent);
}

#site-header h1 {
  font-size: 26px;
  font-weight: 700;
  letter-spacing: 0.5px;
}

#site-header h1 a {
  color: var(--white);
}

#site-header h1 a:hover {
  color: var(--light);
}

#site-header .tagline {
  font-size: 13px;
  color: var(--light);
  opacity: 0.7;
  margin-top: 4px;
}

/*  Navigation  */
nav {
  background: #1a252f;
  padding: 0;
}

nav ul {
  list-style: none;
  display: flex;
  gap: 0;
  padding: 0;
}

nav ul li a {
  display: block;
  color: #bdc3c7;
  font-size: 14px;
  padding: 14px 20px;
  transition: background 0.2s, color 0.2s;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

nav ul li a:hover {
  background: var(--accent);
  color: var(--white);
  text-decoration: none;
}

/*  Posts  */
.post {
  background: var(--white);
  margin-bottom: 24px;
  padding: 28px;
  border-radius: var(--radius);
  border-left: 4px solid var(--accent);
  box-shadow: 0 2px 8px rgba(0,0,0,0.06);
  transition: transform 0.2s, box-shadow 0.2s;
}

.post:hover {
  transform: translateY(-2px);
  box-shadow: 0 6px 16px rgba(0,0,0,0.1);
}

.post h1,
.post h2 {
  font-size: 20px;
  margin-bottom: 8px;
  color: var(--primary);
}

.post h2 a {
  color: var(--primary);
}

.post h2 a:hover {
  color: var(--accent);
}

.post-meta {
  font-size: 12px;
  color: var(--muted);
  margin-bottom: 12px;
  text-transform: uppercase;
  letter-spacing: 0.3px;
}

.post-content {
  line-height: 1.8;
}

/*  Sidebar  */
.sidebar h3 {
  font-size: 14px;
  text-transform: uppercase;
  letter-spacing: 1px;
  color: var(--muted);
  margin-bottom: 12px;
  border-bottom: 2px solid var(--accent);
  padding-bottom: 6px;
}

.widget {
  background: var(--white);
  padding: 20px;
  border-radius: var(--radius);
  margin-bottom: 20px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.05);
}

/*  Comments  */
#comments {
  margin-top: 32px;
  background: var(--white);
  padding: 28px;
  border-radius: var(--radius);
  box-shadow: 0 2px 8px rgba(0,0,0,0.06);
}

#comments h3 {
  font-size: 18px;
  margin-bottom: 16px;
  color: var(--primary);
}

.comment-list {
  list-style: none;
  margin-bottom: 24px;
}

.comment-list li {
  padding: 12px 0;
  border-bottom: 1px solid var(--light);
}

/*  Footer  */
#site-footer {
  background: var(--primary);
  color: #7f8c8d;
  text-align: center;
  padding: 24px 0;
  margin-top: 40px;
  clear: both;
  font-size: 13px;
  border-top: 4px solid var(--accent);
}

/*  Clearfix  */
.container::after {
  content: '';
  display: table;
  clear: both;
}
```

2) создаю header файл с содержимым:

```php
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <!-- мета-тег для viewport -->
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- заголовок страницы -->
  <title><?php wp_title('|', true, 'right'); ?><?php bloginfo('name'); ?></title>
  <!-- хук wordpress для head -->
  <?php wp_head(); ?>
<!-- закрытие head -->
</head>
<!-- открытие body с классами -->
<body <?php body_class(); ?>>

<!-- заголовок сайта -->
<header id="site-header">
  <!-- контейнер -->
  <div class="container">
    <!-- заголовок сайта с ссылкой -->
    <h1><a href="<?php echo home_url('/'); ?>"><?php bloginfo('name'); ?></a></h1>
    <!-- слоган -->
    <p class="tagline"><?php bloginfo('description'); ?></p>
  </div>
</header>

<!-- навигация -->
<nav>
  <div class="container">
    <!-- меню wordpress -->
    <?php wp_nav_menu(['theme_location' => 'primary', 'fallback_cb' => false]); ?>
  </div>
</nav>
<!-- основной контейнер -->
<div class="container">
```

2) `footer.php` с содержимым:

```php
</div><!-- /.container -->

<footer id="site-footer">
  <div class="container">
    <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. All rights reserved.</p>
  </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>

```

3) `sidebar.php` : 

```php
<aside class="sidebar">
  <?php if (is_active_sidebar('main-sidebar')): ?>
    <?php dynamic_sidebar('main-sidebar'); ?>
  <?php else: ?>
    <h3>Sidebar</h3>
    <p>Add widgets from Appearance → Widgets.</p>
  <?php endif; ?>
</aside>

```

4) `index.php` - очередной обязательный файл, который будет выступать в роли fallback-a если WP не найдет необходимый шаблон:

```php
<?php
<!-- подключение header -->
<?php get_header(); ?>
<!-- основное содержимое -->
<main class="main-content">
  <!-- проверка на наличие постов -->
  <?php if (have_posts()): ?>
    <?php
      $args = ['posts_per_page' => 5];
      $query = new WP_Query($args);
      while ($query->have_posts()): $query->the_post();
    ?>
    <!-- статья поста -->
    <article class="post">
      <!-- заголовок поста с ссылкой -->
      <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
      <p class="post-meta">
        <?php echo get_the_date(); ?> | by <?php the_author(); ?>
      </p>
      <!-- отрывок поста -->
      <?php the_excerpt(); ?>
    <!-- закрытие статьи -->
    </article>
    <!-- конец цикла и сброс данных -->
    <?php endwhile; wp_reset_postdata(); ?>
  <!-- иначе -->
  <?php else: ?>
    <!-- сообщение об отсутствии постов -->
    <p>No posts found.</p>
  <?php endif; ?>
<!-- закрытие main -->
</main>

<!-- подключение sidebar -->
<?php get_sidebar(); ?>
<!-- подключение footer -->
<?php get_footer(); ?>
```

5) `single.php` - представляет собой одиночный пост

```php
<?php get_header(); ?> // включает заголовок сайта

<main class="main-content">
  <?php if (have_posts()): while (have_posts()): the_post(); ?> // проверка постов и начало цикла для каждого
    <article class="post">
      <h1><?php the_title(); ?></h1> // вывод заголовка поста
      <p class="post-meta"><?php echo get_the_date(); ?> | by <?php the_author(); ?></p> // дата и автор поста
      <div class="post-content"><?php the_content(); ?></div> // вывод полного содержания поста
    </article>
    <?php comments_template(); ?> // включает шаблон комментариев
  <?php endwhile; endif; ?> // конец цикла постов
</main>

<?php get_sidebar(); ?> // включает боковую панель
<?php get_footer(); ?> // включает подвал сайта
```

6) `page.php` - статические страницы

```php
<?php get_header(); ?> // включает заголовок сайта

<main class="main-content">
  <?php if (have_posts()): while (have_posts()): the_post(); ?> // проверка постов и начало цикла для каждого
    <article class="post">
      <h1><?php the_title(); ?></h1> // вывод заголовка поста
      <div class="post-content"><?php the_content(); ?></div> // вывод полного содержания поста
    </article>
    <?php comments_template(); ?> // включает шаблон комментариев
  <?php endwhile; endif; ?> // конец цикла постов
</main>

<?php get_sidebar(); ?> // включает боковую панель
<?php get_footer(); ?> // включает подвал сайта
```

7) `archive.php`

```php
<?php get_header(); ?> // включает заголовок сайта

<main class="main-content">
  <h1><?php the_archive_title(); ?></h1> // вывод заголовка архива или категории
  <?php if (have_posts()): while (have_posts()): the_post(); ?> // проверка постов и начало цикла для каждого
    <article class="post">
      <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2> // ссылка на полный пост с заголовком
      <p class="post-meta"><?php echo get_the_date(); ?></p> // дата публикации поста
      <?php the_excerpt(); ?> // вывод краткого отрывка поста
    </article>
  <?php endwhile; else: ?> // конец цикла, иначе если нет постов
    <p>No posts found.</p> // сообщение о отсутствии постов
  <?php endif; ?> // конец условия
</main>

<?php get_sidebar(); ?> // включает боковую панель
<?php get_footer(); ?> // включает подвал сайта
```

8) `comments.php`

```php
<?php if (post_password_required()) return; ?> // если пост защищен паролем, прекратить выполнение

<div id="comments">
  <?php if (have_comments()): ?> // если есть комментарии
    <h3><?php comments_number('No comments', '1 comment', '% comments'); ?></h3> // заголовок с числом комментариев
    <ol class="comment-list">
      <?php wp_list_comments(['style' => 'ol']); ?> // вывод списка комментариев в виде нумерованного списка
    </ol>
    <?php the_comments_pagination(); ?> // пагинация для комментариев
  <?php endif; ?> // конец условия комментариев

  <?php comment_form(); ?> // вывод формы для добавления комментария
</div>
```

9) `functions.php`

```php
<?php

function usm_theme_enqueue_styles() { // функция для подключения стилей темы
  wp_enqueue_style( // подключение css файла
    'usm-theme-style', // идентификатор стиля
    get_stylesheet_uri(), // путь к файлу стилей
    [], // зависимости
    '1.0' // версия
  );
}
add_action('wp_enqueue_scripts', 'usm_theme_enqueue_styles'); // хук для подключения скриптов и стилей

// регистрация сайдбара
function usm_theme_widgets_init() {
  register_sidebar([ // регистрация области виджетов
    'name'          => 'Main Sidebar', // название
    'id'            => 'main-sidebar', // id
    'before_widget' => '<div class="widget">', // html перед виджетом
    'after_widget'  => '</div>', // html после виджета
    'before_title'  => '<h3>', // html перед заголовком
    'after_title'   => '</h3>', // html после заголовка
  ]);
}
add_action('widgets_init', 'usm_theme_widgets_init'); // хук для инициализации виджетов

// регистрация меню навигации
function usm_theme_setup() {
  register_nav_menus(['primary' => 'Primary Menu']); // регистрация меню
  add_theme_support('title-tag'); // поддержка автоматического title
  add_theme_support('post-thumbnails'); // поддержка миниатюр постов
}
add_action('after_setup_theme', 'usm_theme_setup'); // хук после настройки темы
```

_______ 

### Ответы на вопросы:

| Вопрос                             | Ответ                                                                                                    |
| ---------------------------------- | -------------------------------------------------------------------------------------------------------- |
 Два обязательных файла             | style.css (метаданные + стили) и index.php (главный шаблон)                                      |
| Как включать header/footer/sidebar | get_header(), get_footer(), get_sidebar() — стандартные функции WordPress                                |
| Разница index/single/page          | index.php — fallback для всего; single.php — для постов; page.php — для статических страниц tonjoostudio |
| Роль functions.php                 | Регистрирует стили, скрипты, меню, виджеты и хуки через add_action() deliciousbrains                     |

### Демонстрация работы приложения:
> // НЕПРАВИЛЬНОЕ ИСПОЛЬЗЩОВАНИЕ !!!!!!!!

![](/lab_02/photos/1.png)

> // иконка темы (случайное изображениес фрипика)

![](/lab_02/photos/2.png)

> // сама тема

![](/lab_02/photos/3.png)

![](/lab_02/photos/4.png)






> в последствии тема была перенесена в папку с wordpress