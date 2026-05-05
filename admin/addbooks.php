<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: adminlogin.php");
    exit();
}

$conn = mysqli_connect('localhost', 'root', '', 'bookbuddydb');
if (!$conn) die("Connection failed: " . mysqli_connect_error());
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Book</title>
<style>
body {
    font-family: Arial;
    background: url('bookpic1.jpg') no-repeat center center/cover;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}
.container {
    background: rgba(255,255,255,0.95);
    padding: 30px;
    border-radius: 12px;
    width: 500px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.2);
}
h2 { text-align: center; color: #4E3B31; }
.form-group { margin-bottom: 15px; }
label { display: block; margin-bottom: 5px; color: #6F4C3E; }
input, textarea, select { width: 100%; padding: 10px; border: 1px solid #C2B280; border-radius: 6px; }
button { width: 100%; padding: 12px; background: #8B5A2B; color: white; border: none; border-radius: 6px; cursor: pointer; }
button:hover { background: #A0522D; }
.back-btn { display: inline-block; margin-bottom: 10px; color: white; background: red; padding: 6px 10px; border-radius: 5px; text-decoration: none; }
</style>
</head>
<body>

<div class="container">
<a href="admindashboard.php" class="back-btn">Back</a>

<form action="addbooks_db.php" method="POST" enctype="multipart/form-data">
<h2>Add Book</h2>

<div class="form-group">
<label>Title</label>
<input type="text" name="title" required>
</div>

<div class="form-group">
<label>Author</label>
<input type="text" name="author" required>
</div>

<div class="form-group">
<label>ISBN</label>
<input type="text" name="isbn" required>
</div>

<div class="form-group">
<label>Genres</label>
<select name="genres[]" multiple required>
<?php
$res = mysqli_query($conn,"SELECT * FROM genre");
while($row = mysqli_fetch_assoc($res)){
    echo "<option value='{$row['genre_id']}'>{$row['genre_name']}</option>";
}
?>
</select>
</div>

<div class="form-group">
<label>Upload PDF</label>
<input type="file" name="pdf" accept=".pdf" required>
</div>

<div class="form-group">
<label>Description</label>
<textarea name="description" required></textarea>
</div>

<div class="form-group">
<label>Access Type</label>
<select name="access_type" id="access_type" onchange="togglePrice()">
<option value="0">Free</option>
<option value="1">Premium</option>
</select>
</div>

<div class="form-group" id="priceField" style="display:none;">
<label>Price (Rs)</label>
<input type="number" name="price">
</div>

<div class="form-group">
<label>Upload Cover Image</label>
<input type="file" name="image" accept="image/*" required>
</div>

<button type="submit" name="add_book">Add Book</button>
</form>
</div>

<script>
function togglePrice(){
    let type = document.getElementById("access_type").value;
    document.getElementById("priceField").style.display = (type == "1") ? "block" : "none";
}
</script>
</body>
</html>