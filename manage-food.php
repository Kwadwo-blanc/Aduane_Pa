<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$feedback = '';

// Database Auto-Migration: check if image_path exists, if not add it
$result = $conn->query("SHOW COLUMNS FROM `menu_items` LIKE 'image_path'");
if ($result && $result->num_rows == 0) {
    $conn->query("ALTER TABLE `menu_items` ADD COLUMN `image_path` VARCHAR(255) DEFAULT NULL");
}

$is_edit = false;
$edit_id = 0;
$edit_name = '';
$edit_desc = '';
$edit_price = '';
$edit_category = '';
$edit_image = '';

$upload_dir = '../assets/images/uploads/';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

// Handle Create Operations
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'add_item') {
    $name = htmlspecialchars(trim($_POST['name']));
    $desc = htmlspecialchars(trim($_POST['description']));
    $price = floatval($_POST['price']);
    $cat = htmlspecialchars(trim($_POST['category']));
    
    $image_path = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $file_tmp = $_FILES['image']['tmp_name'];
        $file_name = $_FILES['image']['name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed_exts = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        
        if (in_array($file_ext, $allowed_exts)) {
            $new_file_name = uniqid('food_', true) . '.' . $file_ext;
            $dest_path = $upload_dir . $new_file_name;
            if (move_uploaded_file($file_tmp, $dest_path)) {
                $image_path = 'assets/images/uploads/' . $new_file_name;
            }
        }
    }
    
    if(!empty($name) && $price > 0 && !empty($cat)) {
        $stmt = $conn->prepare("INSERT INTO menu_items (name, description, price, category, image_path) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdss", $name, $desc, $price, $cat, $image_path);
        if($stmt->execute()) {
            $feedback = "<div class='alert alert-success'>Menu element initialized perfectly!</div>";
        } else {
            $feedback = "<div class='alert alert-danger'>Database insert execution malfunction.</div>";
        }
        $stmt->close();
    }
}

// Handle Update Operations
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'edit_item') {
    $id = intval($_POST['item_id']);
    $name = htmlspecialchars(trim($_POST['name']));
    $desc = htmlspecialchars(trim($_POST['description']));
    $price = floatval($_POST['price']);
    $cat = htmlspecialchars(trim($_POST['category']));
    
    $image_path = isset($_POST['existing_image']) ? $_POST['existing_image'] : null;
    
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $file_tmp = $_FILES['image']['tmp_name'];
        $file_name = $_FILES['image']['name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed_exts = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        
        if (in_array($file_ext, $allowed_exts)) {
            $new_file_name = uniqid('food_', true) . '.' . $file_ext;
            $dest_path = $upload_dir . $new_file_name;
            if (move_uploaded_file($file_tmp, $dest_path)) {
                // Delete old image if it exists and is in the uploads folder
                if (!empty($image_path) && file_exists('../' . $image_path) && strpos($image_path, 'assets/images/uploads/') === 0) {
                    unlink('../' . $image_path);
                }
                $image_path = 'assets/images/uploads/' . $new_file_name;
            }
        }
    }
    
    if(!empty($name) && $price > 0 && !empty($cat)) {
        $stmt = $conn->prepare("UPDATE menu_items SET name=?, description=?, price=?, category=?, image_path=? WHERE item_id=?");
        $stmt->bind_param("ssdssi", $name, $desc, $price, $cat, $image_path, $id);
        if($stmt->execute()) {
            $feedback = "<div class='alert alert-success'>Menu item updated successfully!</div>";
        } else {
            $feedback = "<div class='alert alert-danger'>Database update execution malfunction.</div>";
        }
        $stmt->close();
    }
}

// Handle Delete Operations
if(isset($_GET['delete'])) {
    $id_to_delete = intval($_GET['delete']);
    
    // Fetch image path to delete it from disk
    $img_stmt = $conn->prepare("SELECT image_path FROM menu_items WHERE item_id = ?");
    $img_stmt->bind_param("i", $id_to_delete);
    $img_stmt->execute();
    $img_res = $img_stmt->get_result();
    if ($img_res && $img_res->num_rows === 1) {
        $item_data = $img_res->fetch_assoc();
        if (!empty($item_data['image_path']) && file_exists('../' . $item_data['image_path']) && strpos($item_data['image_path'], 'assets/images/uploads/') === 0) {
            unlink('../' . $item_data['image_path']);
        }
    }
    $img_stmt->close();
    
    $stmt = $conn->prepare("DELETE FROM menu_items WHERE item_id = ?");
    $stmt->bind_param("i", $id_to_delete);
    if($stmt->execute()) {
        $feedback = "<div class='alert alert-success'>Selected entry wiped cleanly.</div>";
    }
    $stmt->close();
}

// Fetch Item details for Editing
if(isset($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    $stmt = $conn->prepare("SELECT * FROM menu_items WHERE item_id = ?");
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $res = $stmt->get_result();
    if($res && $res->num_rows === 1) {
        $is_edit = true;
        $item = $res->fetch_assoc();
        $edit_name = $item['name'];
        $edit_desc = $item['description'];
        $edit_price = $item['price'];
        $edit_category = $item['category'];
        $edit_image = $item['image_path'];
    }
    $stmt->close();
}

$menu_res = $conn->query("SELECT * FROM menu_items ORDER BY item_id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Food Items CRUD</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header>
        <div class="logo">ADEHYE CRUD ENGINE</div>
        <div class="admin-nav">
            <a href="index.php">Analytics Home</a>
            <a href="manage-food.php" style="color: var(--accent-color);">Manage Food CRUD</a>
            <a href="manage-enquiries.php">Manage Enquiries</a>
            <a href="completed-orders.php">Completed Orders</a>
            <a href="logout.php" style="border: 1px solid #f87171; padding: 0.3rem 0.8rem; border-radius: 4px; color: #f87171;">Logout</a>
        </div>
    </header>

    <main style="width: 100%; max-width: 1200px; margin: 0 auto; display: flex; flex-direction: row; flex-wrap: wrap; gap: 2rem; align-items: flex-start;">
        
        <div style="width: 100%;"><?php echo $feedback; ?></div>

        <div class="glass-container" style="flex: 1; min-width: 320px;">
            <h3><?php echo $is_edit ? 'Edit Catering Meal Entry' : 'Append New Catering Meal Entry'; ?></h3>
            <form action="manage-food.php" method="POST" enctype="multipart/form-data" style="margin-top: 1rem;">
                <input type="hidden" name="action" value="<?php echo $is_edit ? 'edit_item' : 'add_item'; ?>">
                <?php if ($is_edit): ?>
                    <input type="hidden" name="item_id" value="<?php echo $edit_id; ?>">
                    <input type="hidden" name="existing_image" value="<?php echo htmlspecialchars($edit_image); ?>">
                <?php endif; ?>

                <?php if ($is_edit && !empty($edit_image)): ?>
                    <div style="margin-bottom: 1rem; text-align: center;">
                        <label style="display: block; margin-bottom: 0.5rem; text-align: left; font-size: 0.95rem; color: #e2e8f0;">Current Image Preview</label>
                        <img src="../<?php echo htmlspecialchars($edit_image); ?>" style="max-width: 100%; max-height: 150px; border-radius: 8px; border: 1px solid var(--glass-border); object-fit: cover;">
                    </div>
                <?php endif; ?>
                
                <div class="form-group">
                    <label>Meal/Package Designation</label>
                    <input type="text" name="name" class="glass-input" required value="<?php echo htmlspecialchars($edit_name); ?>">
                </div>
                <div class="form-group">
                    <label>Category Group</label>
                    <select name="category" class="glass-input" style="background: #1e1b4b; color: white;" required>
                        <option value="Local Dishes" <?php if($edit_category == 'Local Dishes') echo 'selected'; ?>>Local Dishes</option>
                        <option value="Continental Delicacies" <?php if($edit_category == 'Continental Delicacies') echo 'selected'; ?>>Continental Delicacies</option>
                        <option value="Pastries & Desserts" <?php if($edit_category == 'Pastries & Desserts') echo 'selected'; ?>>Pastries & Desserts</option>
                        <option value="Event Packages" <?php if($edit_category == 'Event Packages') echo 'selected'; ?>>Event Packages</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Price Computation (GH₵)</label>
                    <input type="number" step="0.01" name="price" class="glass-input" required value="<?php echo htmlspecialchars($edit_price); ?>">
                </div>
                <div class="form-group">
                    <label>Meal Image Upload</label>
                    <input type="file" name="image" class="glass-input" accept="image/*">
                </div>
                <div class="form-group">
                    <label>Composition Specifications Description</label>
                    <textarea name="description" class="glass-input" rows="3"><?php echo htmlspecialchars($edit_desc); ?></textarea>
                </div>
                <button type="submit" class="glass-btn"><?php echo $is_edit ? 'Update Entry in DB' : 'Commit Entry to DB'; ?></button>
                <?php if ($is_edit): ?>
                    <a href="manage-food.php" class="glass-btn" style="display: block; text-align: center; text-decoration: none; margin-top: 0.5rem; background: transparent; border: 1px solid var(--glass-border); color: #fff;">Cancel Edit</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="glass-container" style="flex: 1.8; min-width: 400px;">
            <h3>Active Menu Registries</h3>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Operations</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if($menu_res && $menu_res->num_rows > 0): ?>
                            <?php while($item = $menu_res->fetch_assoc()): ?>
                                <tr>
                                    <td>
                                        <?php if(!empty($item['image_path'])): ?>
                                            <img src="../<?php echo htmlspecialchars($item['image_path']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px; border: 1px solid var(--glass-border);">
                                        <?php else: ?>
                                            <span style="font-size: 0.8rem; color: #94a3b8;">No Image</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><strong><?php echo htmlspecialchars($item['name']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($item['category']); ?></td>
                                    <td>GH₵ <?php echo number_format($item['price'], 2); ?></td>
                                    <td>
                                        <a href="manage-food.php?edit=<?php echo $item['item_id']; ?>" style="color: var(--accent-color); text-decoration: none; font-weight: bold; margin-right: 1rem;">Edit</a>
                                        <a href="manage-food.php?delete=<?php echo $item['item_id']; ?>" onclick="return confirm('Confirm removal of this meal item?');" style="color: #f87171; text-decoration: none; font-weight: bold;">Wipe Entry</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" style="text-align: center; color:#94a3b8;">No records loaded into system catalogs yet.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </main>
</body>
</html>