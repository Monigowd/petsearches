<?php
session_start();
include "../../config/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

// DELETE ITEM
if(isset($_GET['delete'])){
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM pet_items WHERE id=?");
    $stmt->execute([$id]);
    header("Location: pet_items.php");
    exit;
}

// ADD ITEM
if(isset($_POST['add_item'])){
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $quantity = $_POST['quantity'];
    $quality = $_POST['quality'];
    $image_name = $_FILES['image']['name'] ?? '';
    $tmp = $_FILES['image']['tmp_name'] ?? '';
    $folder = "../../uploads/".$image_name;
    if ($image_name && $tmp) {
        move_uploaded_file($tmp, $folder);
    }
    $stmt = $conn->prepare("INSERT INTO pet_items (name,description,price,category,quantity,quality,image,status) VALUES(?,?,?,?,?,?,?, 'active')");
    $stmt->execute([$name,$description,$price,$category,$quantity,$quality,$image_name]);
}


// Filtering and searching
$filter = isset($_GET['filter']) ? $_GET['filter'] : '';
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$query = "SELECT * FROM pet_items WHERE 1";

if ($filter === 'Birds') {
    $query .= " AND category = 'Birds'";
}

if (!empty($search)) {
    $query .= " AND (name LIKE :search OR breed LIKE :search)";
}

$query .= " ORDER BY id DESC";

if (!empty($search)) {
    $stmt = $conn->prepare($query);
    $stmt->execute([':search' => '%' . $search . '%']);
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $items = $conn->query($query)->fetchAll(PDO::FETCH_ASSOC);
}

?>

/* DELETE ITEM */

if(isset($_GET['delete'])){

@keyframes shimmer {


/* custom card look for add form */
.card.custom-form {
    backdrop-filter: blur(10px);
    background: rgba(255,255,255,0.8);
    border-radius: 15px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.15);
}
</style>


<div class="main-container">
<div class="container mt-5">

<h2 class="page-title">Pet Items</h2>

<!-- FILTER & SEARCH BAR -->
<div class="row mb-3">
    <div class="col-md-8">
        <a href="pet_items.php" class="btn btn-outline-secondary btn-sm<?= $filter==''?' active':'' ?>">All</a>
        <a href="pet_items.php?filter=Birds" class="btn btn-outline-info btn-sm<?= $filter=='Birds'?' active':'' ?>">Birds</a>
        <!-- Add more category filters as needed -->
    </div>
    <div class="col-md-4">
        <form method="GET" action="pet_items.php" class="d-flex">
            <input type="text" name="search" class="form-control form-control-sm me-2" placeholder="Search by Pet Name or Breed" value="<?= htmlspecialchars($search) ?>">
            <?php if ($filter): ?><input type="hidden" name="filter" value="<?= htmlspecialchars($filter) ?>"><?php endif; ?>
            <button type="submit" class="btn btn-primary btn-sm">Search</button>
            <?php if ($search): ?>
                <a href="pet_items.php<?= $filter ? '?filter='.urlencode($filter) : '' ?>" class="btn btn-danger btn-sm ms-2">Clear</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<!-- ADD ITEM -->

<div class="card mb-4 custom-form">

<div class="card-header">
Add New Item
</div>

<div class="card-body">

<form method="POST" enctype="multipart/form-data">

<div class="row g-3">

<div class="col-md-3">
<input type="text" name="name" class="form-control" placeholder="Item Name" required>
</div>

<div class="col-md-3">
<input type="text" name="description" class="form-control" placeholder="Description">
</div>

<div class="col-md-2">
<input type="number" step="0.01" name="price" class="form-control" placeholder="Price">
</div>

<div class="col-md-2">
<input type="text" name="category" class="form-control" placeholder="Category">
</div>

<div class="col-md-2">
<input type="number" name="quantity" class="form-control" placeholder="Quantity">
</div>

<div class="col-md-2">
<select name="quality" class="form-control">

<option value="High">High</option>
<option value="Medium">Medium</option>
<option value="Low">Low</option>

</select>
</div>

<div class="col-md-3">
<input type="file" name="image" class="form-control">
</div>

<div class="col-md-2">
<button class="btn btn-primary" name="add_item">
Add Item
</button>
</div>

</div>

</form>

</div>
</div>

<!-- ITEMS TABLE -->

<table class="table table-bordered table-hover">

<thead class="table-dark">

<tr>

<th>ID</th>
<th>Image</th>
<th>Name</th>
<th>Description</th>
<th>Price</th>
<th>Quantity</th>
<th>Quality</th>
<th>Category</th>
<th>Actions</th>

</tr>

</thead>

<tbody>

<?php foreach($items as $item): ?>

<tr>

<td><?= $item['id'] ?></td>

<td>
<img src="../../uploads/<?= $item['image'] ?>" width="60">
</td>

<td><?= $item['name'] ?></td>

<td><?= $item['description'] ?></td>

<td>$<?= $item['price'] ?></td>

<td><?= $item['quantity'] ?></td>

<td><?= $item['quality'] ?></td>

<td><?= $item['category'] ?></td>

<td>

<a href="edit_item.php?id=<?= $item['id'] ?>" class="btn btn-warning btn-sm">
Edit
</a>

<a href="?delete=<?= $item['id'] ?>" onclick="return confirm('Delete Item?')" class="btn btn-danger btn-sm">
Delete
</a>

</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div> <!-- end container -->
</div> <!-- end main-container -->

</div>

<?php include "../../includes/footer.php"; ?>

/* --- Gradient Theme for Admin Pages (Background & Text) --- */
:root {
  --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  --primary-gradient-hover: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
  --admin-bg: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  --admin-text: #fff;
}

body.admin-section {
  background: var(--admin-bg) !important;
  color: var(--admin-text) !important;
}

.admin-section .page-header, .admin-section .card, .admin-section .sidebar, .admin-section .table, .admin-section .btn, .admin-section .badge {
  color: var(--admin-text) !important;
}

.admin-section .table th, .admin-section .table td {
  color: var(--admin-text) !important;
}

.admin-section .sidebar {
  background: rgba(102,126,234,0.15);
}

.admin-section .card {
  background: rgba(255,255,255,0.10);
}

.admin-section .btn, .admin-section .badge {
  background: var(--primary-gradient);
  color: var(--admin-text);
}

/* --- Gradient Theme for Admin Pages --- */
:root {
  --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  --primary-gradient-hover: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
  --card-bg: rgba(255,255,255,0.97);
  --header-bg: var(--primary-gradient);
  --search-bg: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  --badge-bg: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  --btn-bg: var(--primary-gradient);
  --btn-bg-hover: var(--primary-gradient-hover);
  --btn-color: #fff;
}

.page-header, .user-header, .doctor-header, .settings-card .card-header, .content-header {
  background: var(--header-bg) !important;
  color: #fff !important;
  border-radius: 18px;
  box-shadow: 0 8px 32px rgba(102,126,234,0.12);
  padding: 2rem 2.5rem 1.5rem 2.5rem;
}

.page-title, .user-header h4, .doctor-header h4, .settings-card .card-header h5, .content-header h3 {
  background: var(--header-bg);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
  font-weight: 700;
  font-size: 2.2rem;
  margin-bottom: 0.5rem;
}

.card, .user-card, .doctor-card, .settings-card, .content-wrapper {
  background: var(--card-bg);
  border-radius: 18px;
  box-shadow: 0 8px 32px rgba(102,126,234,0.12);
  border: 1px solid rgba(102,126,234,0.08);
}

.header-actions, .filters-section, .search-bar {
  background: var(--search-bg);
  border-radius: 12px;
  box-shadow: 0 4px 16px rgba(102,126,234,0.08);
  padding: 1rem 1.5rem;
}

.status-badge, .badge, .stat-badge {
  background: var(--badge-bg);
  color: #fff;
  border-radius: 20px;
  font-weight: 600;
  box-shadow: 0 2px 8px rgba(102,126,234,0.08);
}

.action-btn, .btn, .add-btn {
  background: var(--btn-bg);
  color: var(--btn-color);
  border-radius: 10px;
  font-weight: 600;
  transition: background 0.3s, color 0.3s, box-shadow 0.3s;
  box-shadow: 0 2px 8px rgba(102,126,234,0.08);
}
.action-btn:hover, .btn:hover, .add-btn:hover {
  background: var(--btn-bg-hover);
  color: #fff;
  box-shadow: 0 4px 16px rgba(102,126,234,0.12);
}

/* Responsive adjustments */
@media (max-width: 768px) {
  .page-header, .user-header, .doctor-header, .settings-card .card-header, .content-header {
    padding: 1.2rem 1rem;
  }
  .card, .user-card, .doctor-card, .settings-card, .content-wrapper {
    padding: 1rem;
  }
}