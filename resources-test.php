
<?php
require __DIR__ . '/connect.php';

$sql = "SELECT
            r.ResourceID,
            r.Title,
            r.ResourceType,
            r.ResourceURL,
            r.ThumbnailFile,
            c.Title AS CourseName
        FROM Learning_Resources r
        INNER JOIN Courses c
            ON r.CourseID = c.CourseID
        ORDER BY r.ResourceID DESC";

$stmt = $pdo->query($sql);
$resources = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Learning Resources Test</title>
</head>
<body>

<h1>Learning Resources</h1>

<?php if (count($resources) > 0): ?>

    <?php foreach ($resources as $resource): ?>

        <div>
            <h2>
                <?= htmlspecialchars($resource['Title']) ?>
            </h2>

            <p>
                Course:
                <?= htmlspecialchars($resource['CourseName']) ?>
            </p>

            <p>
                Type:
                <?= htmlspecialchars($resource['ResourceType'] ?? '') ?>
            </p>

            <p>
                URL:
                <?= htmlspecialchars($resource['ResourceURL'] ?? '') ?>
            </p>
        </div>

        <hr>

    <?php endforeach; ?>

<?php else: ?>

    <p>No records found.</p>

<?php endif; ?>

</body>
</html>
