<?php
include "db.php";

$sql = "
    SELECT posts.id, posts.title, posts.content, posts.created_at, 
    users.username AS author
    FROM posts
    JOIN users ON posts.author_id = users.id
    ORDER BY posts.created_at DESC
";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Blog Posts</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        .post {
            border: 1px solid #ccc;
            border-radius: 5px;
            padding: 15px;
            margin-bottom: 15px;
        }
        .title {
            font-size: 22px;
            font-weight: bold;
        }
        .meta {
            color: gray;
            font-size: 14px;
        }
    </style>
</head>
<body>

<h1>Latest Blog Posts</h1>

<?php if ($result && mysqli_num_rows($result) > 0): ?>
    <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <div class="post">
            <div class="title"><?= htmlspecialchars($row['title']); ?></div>
            <div class="meta">
                By <?= htmlspecialchars($row['author']); ?> — 
                <?= htmlspecialchars($row['created_at']); ?>
            </div>
            <p><?= nl2br(htmlspecialchars($row['content'])); ?></p>
        </div>
    <?php endwhile; ?>
<?php else: ?>
    <p>No posts found.</p>
<?php endif; ?>

</body>
</html>
