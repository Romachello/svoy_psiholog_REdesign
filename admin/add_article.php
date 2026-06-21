
<?php include '../admin/inc/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Функция загрузки изображения
    function uploadImage($fileInputName)
    {
        if (isset($_FILES[$fileInputName]) && $_FILES[$fileInputName]['error'] === UPLOAD_ERR_OK) {
            $ext = pathinfo($_FILES[$fileInputName]['name'], PATHINFO_EXTENSION);
            $fileName = uniqid() . '.' . $ext;
            $targetPath = '../uploads/' . $fileName;

            if (move_uploaded_file($_FILES[$fileInputName]['tmp_name'], $targetPath)) {
                return '/uploads/' . $fileName; // Относительный путь от корня сайта
            }
        }
        return null;
    }

    // Получаем поля
    $title = $_POST['title'] ?? '';
    $excerpt = $_POST['excerpt'] ?? '';
    $content = $_POST['content'] ?? '';
    $author = $_POST['author'] ?? 'Админ';

    $image_url = uploadImage('image_url');

    // Сохраняем в БД
    $stmt = $pdo->prepare("
        INSERT INTO articles (title, excerpt, content, image_url, author)
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt->execute([
        $title,
        $excerpt,
        $content,
        $image_url,
        $author
    ]);

    echo "<p>Статья успешно добавлена.</p><a href='add_article.php'>Добавить ещё</a>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <title>Добавить статью</title>
    <script src="/admin/js/tinymce/tinymce.min.js"></script>
    <script>
        tinymce.init({
            selector: 'textarea[name="content"]',
            plugins: 'image code link lists directionality',
            toolbar: 'undo redo | bold italic | alignleft aligncenter alignright | image link | ltr rtl | code',
            automatic_uploads: true,
            images_upload_url: '/admin/upload_image.php',
            image_class_list: [{
                    title: 'По умолчанию',
                    value: ''
                },
                {
                    title: 'Слева',
                    value: 'align-left'
                },
                {
                    title: 'По центру',
                    value: 'align-center'
                },
                {
                    title: 'Справа',
                    value: 'align-right'
                }
            ],
            style_formats: [{
                    title: 'Обтекание: Слева',
                    selector: 'img',
                    classes: 'align-left'
                },
                {
                    title: 'Обтекание: Справа',
                    selector: 'img',
                    classes: 'align-right'
                },
                {
                    title: 'По центру',
                    selector: 'img',
                    classes: 'align-center'
                }
            ],
            setup: function(editor) {
                editor.on('change', function() {
                    editor.save(); // сохраняет контент обратно в textarea
                });
            },
            images_upload_handler: async function(blobInfo) {
                const formData = new FormData();
                formData.append('file', blobInfo.blob(), blobInfo.filename());

                const response = await fetch('/admin/upload_image.php', {
                    method: 'POST',
                    body: formData
                });

                if (!response.ok) {
                    throw new Error('Ошибка загрузки: ' + response.status);
                }

                const json = await response.json();
                if (!json || typeof json.location !== 'string') {
                    throw new Error('Неверный ответ от сервера');
                }

                return json.location;
            }
        });
    </script>
    <style>
        body {
  font-family: "Segoe UI", sans-serif;
  background-color: #f9f9f9;
  padding: 30px 15px;
  color: #333;
}

h1 {
  text-align: center;
  margin-bottom: 30px;
  font-size: 2rem;
  color: #222;
}

form {
  max-width: 800px;
  margin: 0 auto;
  background: white;
  padding: 30px;
  border-radius: 12px;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
}

label {
  display: block;
  font-weight: 600;
  margin-bottom: 6px;
  margin-top: 20px;
  color: #222;
}

input[type="text"],
textarea,
input[type="file"] {
  width: 100%;
  padding: 10px 12px;
  font-size: 1rem;
  border: 1px solid #ccc;
  border-radius: 8px;
  box-sizing: border-box;
  transition: border-color 0.2s ease;
}

input[type="text"]:focus,
textarea:focus {
  border-color: #0077cc;
  outline: none;
}

button[type="submit"] {
  margin-top: 25px;
  background-color: #0077cc;
  color: white;
  border: none;
  padding: 14px 28px;
  font-size: 1rem;
  font-weight: bold;
  border-radius: 8px;
  cursor: pointer;
  transition: background-color 0.2s ease;
}

button[type="submit"]:hover {
  background-color: #005fa3;
}

/* Мобильная адаптация */
@media (max-width: 768px) {
  body {
    padding: 20px 10px;
  }

  form {
    padding: 20px;
  }

  h1 {
    font-size: 1.6rem;
  }

  button[type="submit"] {
    width: 100%;
    padding: 14px;
  }
}

@media (max-width: 480px) {
  form {
    padding: 15px;
  }

  label {
    font-size: 0.95rem;
  }

  input[type="text"],
  textarea {
    font-size: 0.95rem;
  }

  button[type="submit"] {
    font-size: 0.95rem;
  }
}

    </style>
</head>

<body>
    <h1>Добавление статьи</h1>
    <form method="POST" action="" enctype="multipart/form-data">
        <label>Заголовок</label><br>
        <input type="text" name="title" style="width:100%" required><br><br>

        <label>Краткое описание</label><br>
        <textarea name="excerpt" rows="4" style="width:100%" required></textarea><br><br>

        <label>Текст статьи</label><br>
        <textarea name="content" rows="15" style="width:100%"></textarea><br><br>

        <label>Автор</label><br>
        <input type="text" name="author" value="Админ" style="width:100%"><br><br>

        <label>Изображение для превью</label><br>
        <input type="file" name="image_url" accept="image/*"><br><br>

        <button type="submit">Сохранить статью</button>
    </form>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.querySelector('form');
            form.addEventListener('submit', function(e) {
                const content = tinymce.get('content').getContent({
                    format: 'text'
                }).trim();
                if (content === '') {
                    alert('Поле "Текст статьи" не должно быть пустым.');
                    e.preventDefault();
                    return false;
                }
            });

            tinymce.init({
                selector: 'textarea[name="content"]',
                plugins: 'image code link lists',
                toolbar: 'undo redo | bold italic | alignleft aligncenter alignright | bullist numlist | image link | code',
                automatic_uploads: true,
                images_upload_url: '/admin/upload_image.php',
                setup: function(editor) {
                    editor.on('change', function() {
                        editor.save(); // Сохраняем содержимое в скрытый textarea
                    });
                },
                images_upload_handler: async function(blobInfo) {
                    const formData = new FormData();
                    formData.append('file', blobInfo.blob(), blobInfo.filename());

                    const response = await fetch('/admin/upload_image.php', {
                        method: 'POST',
                        body: formData
                    });

                    if (!response.ok) {
                        throw new Error('Ошибка загрузки: ' + response.status);
                    }

                    const json = await response.json();
                    if (!json || typeof json.location !== 'string') {
                        throw new Error('Неверный ответ от сервера');
                    }

                    return json.location;
                }
            });
        });
    </script>

</body>

</html>