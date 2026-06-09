<?php
$page_title = "Manage Cars";
require_once 'includes/header.php';

$success = '';
$error = '';
$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$car_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Handle Add/Edit Car
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_car'])) {
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $body_type = mysqli_real_escape_string($conn, trim($_POST['body_type']));
    $fuel_type = mysqli_real_escape_string($conn, trim($_POST['fuel_type']));
    $transmission = mysqli_real_escape_string($conn, trim($_POST['transmission']));
    $seating_capacity = intval($_POST['seating_capacity']);
    $price_min = floatval($_POST['price_min']);
    $price_max = floatval($_POST['price_max']);
    $mileage = mysqli_real_escape_string($conn, trim($_POST['mileage']));
    $description = mysqli_real_escape_string($conn, trim($_POST['description']));
    $image = mysqli_real_escape_string($conn, trim($_POST['image']));
    
    if ($car_id > 0) {
        // Update
        $sql = "UPDATE cars SET name='$name', body_type='$body_type', fuel_type='$fuel_type', 
                transmission='$transmission', seating_capacity=$seating_capacity, price_min=$price_min, 
                price_max=$price_max, mileage='$mileage', description='$description', image='$image' 
                WHERE id=$car_id";
        
        if (mysqli_query($conn, $sql)) {
            $success = "Car updated successfully!";
            $action = 'list';
        } else {
            $error = "Failed to update car";
        }
    } else {
        // Insert
        $sql = "INSERT INTO cars (name, body_type, fuel_type, transmission, seating_capacity, price_min, price_max, mileage, description, image) 
                VALUES ('$name', '$body_type', '$fuel_type', '$transmission', $seating_capacity, $price_min, $price_max, '$mileage', '$description', '$image')";
        
        if (mysqli_query($conn, $sql)) {
            $success = "Car added successfully!";
            $action = 'list';
        } else {
            $error = "Failed to add car";
        }
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    if (mysqli_query($conn, "DELETE FROM cars WHERE id=$delete_id")) {
        $success = "Car deleted successfully!";
    } else {
        $error = "Failed to delete car";
    }
}

// Fetch car data for edit
$car_data = null;
if ($action == 'edit' && $car_id > 0) {
    $car_result = mysqli_query($conn, "SELECT * FROM cars WHERE id=$car_id");
    $car_data = mysqli_fetch_assoc($car_result);
}

// Fetch all cars
$cars_sql = "SELECT * FROM cars ORDER BY id DESC";
$cars_result = mysqli_query($conn, $cars_sql);
?>

<?php if ($action == 'list'): ?>
    <!-- List View -->
    <?php if ($success): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle"></i> <?php echo $success; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-circle"></i> <?php echo $error; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <div class="card shadow-sm border-0" style="border-radius: 0;">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="mb-0" style="font-family: 'Playfair Display', serif; letter-spacing: 2px;"><i class="bi bi-car-front-fill text-luxury-gold"></i> All Cars</h5>
                <a href="?action=add" class="btn btn-primary-custom">
                    <i class="bi bi-plus-circle"></i> Add New Car
                </a>
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-dark" style="text-transform: uppercase; font-size: 0.8rem; letter-spacing: 1px;">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Body Type</th>
                            <th>Fuel Type</th>
                            <th>Price Range</th>
                            <th>Seating</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($car = mysqli_fetch_assoc($cars_result)): ?>
                            <tr>
                                <td><?php echo $car['id']; ?></td>
                                <td><strong><?php echo htmlspecialchars($car['name']); ?></strong></td>
                                <td><?php echo htmlspecialchars($car['body_type']); ?></td>
                                <td><?php echo htmlspecialchars($car['fuel_type']); ?></td>
                                <td>₹<?php echo number_format($car['price_min']/100000, 2); ?> - <?php echo number_format($car['price_max']/100000, 2); ?>L</td>
                                <td><?php echo $car['seating_capacity']; ?> Seater</td>
                                <td>
                                    <a href="?action=edit&id=<?php echo $car['id']; ?>" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="?delete=<?php echo $car['id']; ?>" class="btn btn-sm btn-outline-danger" 
                                       onclick="return confirmDelete('Are you sure you want to delete this car?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

<?php else: ?>
    <!-- Add/Edit Form -->
    <div class="card shadow-sm border-0" style="border-radius: 0;">
        <div class="card-body p-4">
            <h5 class="mb-4" style="font-family: 'Playfair Display', serif; letter-spacing: 2px;">
                <i class="bi bi-<?php echo $action == 'edit' ? 'pencil' : 'plus-circle'; ?> text-luxury-gold"></i>
                <?php echo $action == 'edit' ? 'Edit' : 'Add New'; ?> Car
            </h5>
            
            <form method="POST" action="?action=<?php echo $action; ?>&id=<?php echo $car_id; ?>">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Car Name *</label>
                        <input type="text" class="form-control" name="name" 
                               value="<?php echo $car_data ? htmlspecialchars($car_data['name']) : ''; ?>" required>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Body Type *</label>
                        <select class="form-select" name="body_type" required>
                            <option value="">Select...</option>
                            <?php 
                            $body_types = ['Hatchback', 'Sedan', 'SUV', 'MUV', 'Pickup Truck', 'Luxury MPV'];
                            foreach($body_types as $type):
                            ?>
                                <option value="<?php echo $type; ?>" <?php echo ($car_data && $car_data['body_type'] == $type) ? 'selected' : ''; ?>>
                                    <?php echo $type; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Fuel Type *</label>
                        <input type="text" class="form-control" name="fuel_type" placeholder="e.g., Petrol, Diesel, Hybrid"
                               value="<?php echo $car_data ? htmlspecialchars($car_data['fuel_type']) : ''; ?>" required>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Transmission *</label>
                        <input type="text" class="form-control" name="transmission" placeholder="e.g., Manual/Automatic"
                               value="<?php echo $car_data ? htmlspecialchars($car_data['transmission']) : ''; ?>" required>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Seating Capacity *</label>
                        <input type="number" class="form-control" name="seating_capacity" min="2" max="10"
                               value="<?php echo $car_data ? $car_data['seating_capacity'] : ''; ?>" required>
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Min Price (₹) *</label>
                        <input type="number" class="form-control" name="price_min" step="0.01"
                               value="<?php echo $car_data ? $car_data['price_min'] : ''; ?>" required>
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Max Price (₹) *</label>
                        <input type="number" class="form-control" name="price_max" step="0.01"
                               value="<?php echo $car_data ? $car_data['price_max'] : ''; ?>" required>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Mileage *</label>
                        <input type="text" class="form-control" name="mileage" placeholder="e.g., 22.35 km/l"
                               value="<?php echo $car_data ? htmlspecialchars($car_data['mileage']) : ''; ?>" required>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label"><i class="bi bi-image"></i> Image URL *</label>
                        <input type="url" class="form-control" name="image" placeholder="https://images.unsplash.com/photo-example.jpg"
                               value="<?php echo $car_data ? htmlspecialchars($car_data['image']) : ''; ?>" required>
                        <small class="text-muted"><i class="bi bi-info-circle"></i> Enter full image URL (Unsplash, Pexels, Imgur, etc.) - Recommended: 1200x800px</small>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Description *</label>
                    <textarea class="form-control" name="description" rows="4" required><?php echo $car_data ? htmlspecialchars($car_data['description']) : ''; ?></textarea>
                </div>
                
                <div class="d-flex gap-2">
                    <button type="submit" name="save_car" class="btn btn-primary-custom">
                        <i class="bi bi-save"></i> Save Car
                    </button>
                    <a href="cars.php" class="btn btn-outline-secondary">
                        <i class="bi bi-x-circle"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
