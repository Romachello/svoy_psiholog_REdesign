<?php
require_once 'admin/inc/db.php';

$limit = 10; // ← Вот здесь меняем количество статей на странице
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $limit;

$tag = isset($_GET['tag']) ? trim($_GET['tag']) : null;

// Подготовка WHERE-условия
$params = [];
$where = '';
if ($tag) {
  $where = 'WHERE FIND_IN_SET(:tag, tags)';
  $params[':tag'] = $tag;
}

// Получение общего количества
$totalStmt = $pdo->prepare("SELECT COUNT(*) FROM articles $where");
$totalStmt->execute($params);
$totalArticles = $totalStmt->fetchColumn();
$totalPages = ceil($totalArticles / $limit);

// Получение статей
$sql = "SELECT * FROM articles $where ORDER BY created_at DESC LIMIT :limit OFFSET :offset";
$stmt = $pdo->prepare($sql);

foreach ($params as $key => $val) {
  $stmt->bindValue($key, $val);
}
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$articles = $stmt->fetchAll();

// Получение всех тегов
$tagListStmt = $pdo->query("SELECT GROUP_CONCAT(tags SEPARATOR ',') as all_tags FROM articles");
$allTags = explode(',', $tagListStmt->fetchColumn());
$uniqueTags = array_unique(array_map('trim', $allTags));
?>

<!DOCTYPE html>
<html lang="ru">

<head>
  <meta charset="UTF-8">
  <title>Блог</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="/css/normalize.css">
  <link rel="stylesheet" href="/css/blog.css">
  <style>
      /* Базовый контейнер */
.container {
  max-width: 1000px;
  margin: 0 auto;
  padding: 20px;
  font-family: Arial, sans-serif;
  color: #222;
}

/* Заголовок страницы */
.container h1 {
  font-size: 2.4rem;
  margin-bottom: 20px;
  word-break: break-word;
  line-height: 1.2;
  text-align: center;
}

/* Фильтр тегов */
.tags-filter {
  margin-bottom: 30px;
  font-size: 1rem;
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
}

.tags-filter a {
  text-decoration: none;
  color: #0066cc;
  padding: 6px 12px;
  border-radius: 6px;
  background-color: #f0f0f0;
  transition: background-color 0.3s ease;
  font-weight: 500;
}

.tags-filter a.active,
.tags-filter a:hover {
  background-color: #0066cc;
  color: white;
}

/* Карточки статей */
.post-card {
  display: flex;
  flex-direction: row;
  gap: 20px;
  margin-bottom: 40px;
  border-bottom: 1px solid #eee;
  padding-bottom: 20px;
  align-items: flex-start;
}

.post-thumb img {
  width: 180px;
  height: 120px;
  object-fit: cover;
  border-radius: 8px;
  background-color: #f5f5f5;
}

.post-content {
  flex: 1;
  word-break: break-word;
}

.post-content h2 {
  font-size: 1.4rem;
  margin: 0 0 10px;
  line-height: 1.3;
}

.post-content h2 a {
  text-decoration: none;
  color: #222;
}

.post-content p {
  margin: 0 0 10px;
  color: #444;
}

.read-more {
  display: inline-block;
  margin-top: 5px;
  font-weight: bold;
  text-decoration: none;
  color: #0066cc;
}

.read-more:hover {
  text-decoration: underline;
}

.post-meta {
  font-size: 0.9rem;
  color: #777;
  margin-top: 8px;
}

/* Пагинация */
.pagination {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 8px;
  margin-top: 30px;
}

.pagination a {
  text-decoration: none;
  color: #0066cc;
  padding: 8px 14px;
  border: 1px solid #ccc;
  border-radius: 6px;
  transition: background-color 0.2s ease;
  font-weight: 500;
}

.pagination a.active {
  background-color: #0066cc;
  color: white;
  border-color: #0066cc;
}

.pagination a:hover {
  background-color: #004999;
  color: white;
  border-color: #004999;
}

/* ---------- Адаптив ---------- */
@media (max-width: 768px) {
  .post-card {
    flex-direction: column;
  }

  .post-thumb img {
    width: 100%;
    height: auto;
  }

  .post-content h2 {
    font-size: 1.25rem;
  }

  .container h1 {
    font-size: 2rem;
  }
}

@media (max-width: 480px) {
  .container {
    padding: 15px;
  }

  .container h1 {
    font-size: 1.6rem;
  }

  .post-content h2 {
    font-size: 1.1rem;
  }

  .post-content p,
  .post-meta {
    font-size: 0.95rem;
  }

  .read-more {
    font-size: 0.95rem;
  }

  .pagination a {
    padding: 6px 10px;
    font-size: 0.9rem;
  }

  .tags-filter {
    font-size: 0.9rem;
    gap: 6px;
  }

  .tags-filter a {
    padding: 4px 10px;
  }
}

  </style>
</head>

<body>

  <div class="container">
    <h1>Блог психолога - Леоновой Анастасии</h1>

    <!-- Фильтр по тегам -->
    <div class="tags-filter">
      
      <?php foreach ($uniqueTags as $t): ?>
        <?php if ($t): ?>
          <a href="/blog/tag/<?= urlencode($t) ?>" class="<?= $t === $tag ? 'active' : '' ?>">

            #<?= htmlspecialchars($t) ?>
          </a>
        <?php endif; ?>
      <?php endforeach; ?>
    </div>

    <!-- Статьи -->
    <?php foreach ($articles as $article): ?>
      <article class="post-card">

        <div class="post-thumb">
          <a href="/article/<?= $article['id'] ?>">

            <img
              src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw=="
              data-src="<?= htmlspecialchars($article['image_url']) ?>"
              alt="<?= htmlspecialchars($article['title']) ?>"
              class="lazy">
          </a>
        </div>
        <div class="post-content">
          <h2>
            <a href="/article/<?= $article['id'] ?>">

              <?= htmlspecialchars($article['title']) ?>
            </a>
          </h2>
          <p><?= htmlspecialchars($article['excerpt']) ?></p>
          <a class="read-more" href="/article.php?id=<?= $article['id'] ?>">Читать далее →</a>
          <div class="post-meta">
            <?= htmlspecialchars($article['author']) ?> • <?= date('d.m.Y', strtotime($article['created_at'])) ?>
          </div>
        </div>

      </article>
    <?php endforeach; ?>

    <!-- Пагинация -->
    <div class="pagination">
      <?php if ($page > 1): ?>
        <a href="<?= $tag ? "/blog/tag/" . urlencode($tag) . "/page/" . ($page - 1) : "/blog/page/" . ($page - 1) ?>">&laquo; Назад</a>
      <?php endif; ?>

      <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <a href="<?= $tag ? "/blog/tag/" . urlencode($tag) . "/page/" . $i : "/blog/page/" . $i ?>" class="<?= $i === $page ? 'active' : '' ?>">
          <?= $i ?>
        </a>
      <?php endfor; ?>

      <?php if ($page < $totalPages): ?>
        <a href="<?= $tag ? "/blog/tag/" . urlencode($tag) . "/page/" . ($page + 1) : "/blog/page/" . ($page + 1) ?>">Вперёд &raquo;</a>
      <?php endif; ?>
    </div>



    <!-- Lazy load -->
    <script>
      document.addEventListener("DOMContentLoaded", function() {
        const lazyImages = document.querySelectorAll("img.lazy");
        if ('IntersectionObserver' in window) {
          const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
              if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.classList.remove("lazy");
                observer.unobserve(img);
              }
            });
          });
          lazyImages.forEach(img => observer.observe(img));
        } else {
          lazyImages.forEach(img => {
            img.src = img.dataset.src;
            img.classList.remove("lazy");
          });
        }
      });
    </script>

</body>

</html>