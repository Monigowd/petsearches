<?php
session_start();
include "../../config/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Fetch item
$stmt = $conn->prepare("SELECT * FROM pet_items WHERE id = ?");
$stmt->execute([$id]);
$item = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$item) {
    echo "<div class='container mt-5'><div class='alert alert-danger'>Pet item not found.</div></div>";
    exit;
}

// Handle update
if (isset($_POST['update_item'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $image_name = $item['image'];
    if (!empty($_FILES['image']['name'])) {
        $image_name = $_FILES['image']['name'];
        $tmp = $_FILES['image']['tmp_name'];
        $folder = "../../uploads/" . $image_name;
        move_uploaded_file($tmp, $folder);
    }
    $stmt = $conn->prepare("UPDATE pet_items SET name=?, description=?, price=?, category=?, image=? WHERE id=?");
    $stmt->execute([$name, $description, $price, $category, $image_name, $id]);
    header("Location: pet_items.php");
    exit;
}

include "../../includes/header.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Pet Item</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
  <h2>Edit Pet Item</h2>
  <form method="POST" enctype="multipart/form-data" class="mt-4">
    <div class="mb-3">
      <label class="form-label">Item Name</label>
      <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($item['name']) ?>" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Category</label>
      <input type="text" name="category" class="form-control" value="<?= htmlspecialchars($item['category']) ?>">
    </div>
    <div class="mb-3">
      <label class="form-label">Price</label>
      <input type="number" step="0.01" name="price" class="form-control" value="<?= htmlspecialchars($item['price']) ?>">
    </div>
    <div class="mb-3">
      <label class="form-label">Description</label>
      <textarea name="description" class="form-control"><?= htmlspecialchars($item['description']) ?></textarea>
    </div>
    <div class="mb-3">
      <label class="form-label">Image</label><br>
      <?php if ($item['image']): ?>
        <img src="../../uploads/<?= htmlspecialchars($item['image']) ?>" width="80" class="mb-2"><br>
      <?php endif; ?>
      <input type="file" name="image" class="form-control">
    </div>
    <button type="submit" name="update_item" class="btn btn-primary">Update Item</button>
    <a href="pet_items.php" class="btn btn-secondary">Cancel</a>
  </form>
</div>
</body>
</html>
<?php include "../../includes/footer.php"; ?>
