<?php
include 'admin/inc/db.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$stmt = $pdo->prepare("SELECT * FROM articles WHERE id = ?");
$stmt->execute([$id]);
$article = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$article) {
   echo "Статья не найдена.";
   exit;
}
?>
<!DOCTYPE html>
<html lang="ru">

<head>
   <meta charset="UTF-8">
   <title><?php echo htmlspecialchars($article['title']); ?> — Блог</title>
   <meta name="description" content="<?php echo htmlspecialchars($article['title']); ?>">
   <link rel="stylesheet" href="css/normalize.css">
   <link rel="stylesheet" href="css/styles.css">
   <style>
            body {
         margin: 0;
         padding: 0;
         background-color: #f4f4f4;
         font-family: Arial, sans-serif;
      }

      .container.article-page {
         max-width: 800px;
         margin: 40px auto;
         padding: 20px;
         background: #fff;
         border-radius: 10px;
         box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
         color: #222;
      }

      h1 {
         font-size: 2.2rem;
         margin-bottom: 15px;
         color: #0066cc;
         line-height: 1.2;
      }

      .post-meta {
         font-size: 0.9rem;
         color: #777;
         margin-bottom: 20px;
         font-style: italic;
      }

      .main-img {
         width: 100%;
         max-height: 400px;
         object-fit: cover;
         border-radius: 8px;
         margin-bottom: 25px;
      }

      .article-content {
         font-size: 1.1rem;
         line-height: 1.7;
         color: #333;
         overflow-wrap: break-word;
      }

      .article-content img {
         max-width: 100%;
         height: auto;
         display: block;
         margin: 20px auto;
         border-radius: 6px;
         box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
      }

      .back-button {
   display: inline-block;
   margin: 40px auto 0;
   padding: 14px 28px;
   background-color: #0066cc;
   color: #fff;
   font-weight: 600;
   font-size: 1rem;
   text-decoration: none;
   border-radius: 8px;
   transition: background-color 0.3s ease, transform 0.2s ease;
   text-align: center;
   box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
   line-height: 1.2;
   cursor: pointer;
}

.back-button:hover {
   background-color: #004999;
   transform: translateY(-2px);
}

@media (max-width: 480px) {
   .back-button {
      font-size: 1.05rem;
      padding: 16px 32px;
      margin-top: 30px;
      border-radius: 10px;
   }
}



      /* Responsive Styles */
      @media (max-width: 768px) {
         .container.article-page {
            margin: 20px 10px;
            padding: 15px;
         }

         h1 {
            font-size: 1.8rem;
         }

         .article-content {
            font-size: 1rem;
         }

         .main-img {
            max-height: 250px;
         }
      }

      @media (max-width: 480px) {
         h1 {
            font-size: 1.5rem;
         }

         .article-content {
            font-size: 0.95rem;
         }

         .post-meta {
            font-size: 0.85rem;
         }
      }

      @media (max-width: 360px) {
         .back-button {
            width: 100%;
            padding: 12px 0;
            font-size: 1rem;
         }
      }

      /* Image float helpers (optional) */
      img.align-left {
         float: left;
         margin: 0 15px 15px 0;
         max-width: 50%;
      }

      img.align-right {
         float: right;
         margin: 0 0 15px 15px;
         max-width: 50%;
      }

      img.align-center {
         display: block;
         margin: 15px auto;
         max-width: 100%;
      }
   </style>
</head>

<body>
<article itemscope itemtype="https://schema.org/BlogPosting">
   <main class="container article-page">
       <header>
      <h1 itemprop="headline"><?php echo htmlspecialchars($article['title']); ?></h1>

      <div class="post-meta">
          <meta itemprop="author" content="<?php echo htmlspecialchars($article['author']); ?>">
         <meta itemprop="datePublished" content="<?php echo date('d.m.Y', strtotime($article['created_at'])); ?>">
      </div>
</header>
      <?php if (!empty($article['image_url'])): ?>
         <img src="<?php echo htmlspecialchars($article['image_url']); ?>" alt="Изображение статьи" class="main-img">
      <?php endif; ?>
        
      <div itemprop="articleBody" class="article-content">
         <?php echo $article['content']; ?>
      </div>

      <a class="back-button" href="../creative_blog.php">← Назад к блогу</a>

   </main>
   </article>
</body>

</html>