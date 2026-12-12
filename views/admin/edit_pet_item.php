<?php
session_start();
include "../../config/db.php";

$id=$_GET['id'];

$stmt=$conn->prepare("SELECT * FROM pet_items WHERE id=?");
$stmt->execute([$id]);
$item=$stmt->fetch(PDO::FETCH_ASSOC);

if(isset($_POST['update_item'])){

$name=$_POST['name'];
$description=$_POST['description'];
$price=$_POST['price'];
$category=$_POST['category'];
$quantity=$_POST['quantity'];
$quality=$_POST['quality'];

if($_FILES['image']['name']!=""){

$image=$_FILES['image']['name'];
$tmp=$_FILES['image']['tmp_name'];

move_uploaded_file($tmp,"../../uploads/".$image);

$stmt=$conn->prepare("UPDATE pet_items
SET name=?,description=?,price=?,category=?,quantity=?,quality=?,image=?
WHERE id=?");

$stmt->execute([$name,$description,$price,$category,$quantity,$quality,$image,$id]);

}else{

$stmt=$conn->prepare("UPDATE pet_items
SET name=?,description=?,price=?,category=?,quantity=?,quality=?
WHERE id=?");

$stmt->execute([$name,$description,$price,$category,$quantity,$quality,$id]);

}

header("Location: pet_items.php");
}

?>

<?php include "../../includes/admin_theme.php"; ?>

<div class="container mt-5">

<h2>Edit Item</h2>

<div class="card">

<div class="card-body">

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">
<label>Name</label>
<input type="text" name="name" value="<?= $item['name'] ?>" class="form-control">
</div>

<div class="mb-3">
<label>Description</label>
<input type="text" name="description" value="<?= $item['description'] ?>" class="form-control">
</div>

<div class="mb-3">
<label>Price</label>
<input type="number" name="price" value="<?= $item['price'] ?>" class="form-control">
</div>

<div class="mb-3">
<label>Category</label>
<input type="text" name="category" value="<?= $item['category'] ?>" class="form-control">
</div>

<div class="mb-3">
<label>Quantity</label>
<input type="number" name="quantity" value="<?= $item['quantity'] ?>" class="form-control">
</div>

<div class="mb-3">
<label>Quality</label>

<select name="quality" class="form-control">

<option <?= $item['quality']=="High"?'selected':'' ?>>High</option>
<option <?= $item['quality']=="Medium"?'selected':'' ?>>Medium</option>
<option <?= $item['quality']=="Low"?'selected':'' ?>>Low</option>

</select>

</div>

<div class="mb-3">

<label>Image</label><br>

<img src="../../uploads/<?= $item['image'] ?>" width="80"><br><br>

<input type="file" name="image">

</div>

<button class="btn btn-success" name="update_item">
Update Item
</button>

</form>

</div>

</div>

</div>

<?php include "../../includes/footer.php"; ?>