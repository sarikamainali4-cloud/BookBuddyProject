<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: /BookBuddyproject/login.php");
    exit();
}

$book_id = isset($_GET['book_id']) ? intval($_GET['book_id']) : 0;
if ($book_id == 0) die("Invalid Book ID.");

$preview_file = '../Previews/Preview_' . $book_id . '.pdf';
if (!file_exists($preview_file)) die("Preview not available.");

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Book Preview</title>
</head>
<body>
<h2>Book Preview</h2>
<iframe src="<?php echo $preview_file; ?>" width="100%" height="600px"></iframe>
<br>
<a href="book_details.php?book_id=<?php echo $book_id; ?>">⬅ Back to Book</a>
</body>
</html>
