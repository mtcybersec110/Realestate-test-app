<?php include 'header.php'; ?>
<div class="container my-5">
    <h1 class="text-center mb-4">
        <i class="fas fa-search text-primary"></i> Search Properties
    </h1>
    <div class="card shadow mb-5">
        <div class="card-body p-4">
            <form method="GET" action="index.php">
                <input type="hidden" name="page" value="search">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label for="q" class="form-label">
                            <i class="fas fa-search"></i> Keywords
                        </label>
                        <input type="text" name="q" class="form-control" placeholder="e.g., apartment, villa" value="<?php echo htmlspecialchars($_GET['q'] ?? ''); ?>">
                    </div>
                    <div class="col-md-2">
                        <label for="min_price" class="form-label">
                            <i class="fas fa-dollar-sign"></i> Min Price
                        </label>
                        <input type="number" name="min_price" class="form-control" placeholder="0" value="<?php echo htmlspecialchars($_GET['min_price'] ?? ''); ?>">
                    </div>
                    <div class="col-md-2">
                        <label for="max_price" class="form-label">
                            <i class="fas fa-dollar-sign"></i> Max Price
                        </label>
                        <input type="number" name="max_price" class="form-control" placeholder="1000000" value="<?php echo htmlspecialchars($_GET['max_price'] ?? ''); ?>">
                    </div>
                    <div class="col-md-2">
                        <label for="location" class="form-label">
                            <i class="fas fa-map-marker-alt"></i> Location
                        </label>
                        <input type="text" name="location" class="form-control" placeholder="e.g., New York" value="<?php echo htmlspecialchars($_GET['location'] ?? ''); ?>">
                    </div>
                    <div class="col-md-3">
                        <label for="property_type" class="form-label">
                            <i class="fas fa-home"></i> Property Type
                        </label>
                        <select name="property_type" class="form-control">
                            <option value="">Any</option>
                            <option value="apartment" <?php echo ($_GET['property_type'] ?? '') === 'apartment' ? 'selected' : ''; ?>>Apartment</option>
                            <option value="house" <?php echo ($_GET['property_type'] ?? '') === 'house' ? 'selected' : ''; ?>>House</option>
                            <option value="condo" <?php echo ($_GET['property_type'] ?? '') === 'condo' ? 'selected' : ''; ?>>Condo</option>
                            <option value="villa" <?php echo ($_GET['property_type'] ?? '') === 'villa' ? 'selected' : ''; ?>>Villa</option>
                        </select>
                    </div>
                </div>
                <div class="row g-3 mt-2">
                    <div class="col-md-2">
                        <label for="bedrooms" class="form-label">
                            <i class="fas fa-bed"></i> Min Bedrooms
                        </label>
                        <input type="number" name="bedrooms" class="form-control" placeholder="0" min="0" value="<?php echo htmlspecialchars($_GET['bedrooms'] ?? ''); ?>">
                    </div>
                    <div class="col-md-2">
                        <label for="bathrooms" class="form-label">
                            <i class="fas fa-bath"></i> Min Bathrooms
                        </label>
                        <input type="number" name="bathrooms" class="form-control" placeholder="0" min="0" value="<?php echo htmlspecialchars($_GET['bathrooms'] ?? ''); ?>">
                    </div>
                    <div class="col-md-3">
                        <label for="order_by" class="form-label">
                            <i class="fas fa-sort"></i> Sort By
                        </label>
                        <select name="order_by" class="form-control">
                            <option value="created_at DESC" <?php echo ($_GET['order_by'] ?? 'created_at DESC') === 'created_at DESC' ? 'selected' : ''; ?>>Newest First</option>
                            <option value="price ASC" <?php echo ($_GET['order_by'] ?? '') === 'price ASC' ? 'selected' : ''; ?>>Price: Low to High</option>
                            <option value="price DESC" <?php echo ($_GET['order_by'] ?? '') === 'price DESC' ? 'selected' : ''; ?>>Price: High to Low</option>
                            <option value="title ASC" <?php echo ($_GET['order_by'] ?? '') === 'title ASC' ? 'selected' : ''; ?>>Title A-Z</option>
                        </select>
                    </div>
                    <div class="col-md-5 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="fas fa-search"></i> Search
                        </button>
                        <a href="index.php?page=search" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Clear
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <h2 class="mb-4">Search Results</h2>
    <div class="row">
        <?php foreach ($properties as $property): ?>
            <div class="col-lg-4 col-md-6 mb-4">
                <a href="index.php?page=property&id=<?php echo $property['id']; ?>" class="text-decoration-none">
                    <div class="card property-card h-100">
                        <?php $images = json_decode($property['image_paths'] ?? '[]', true) ?: []; ?>
                        <?php $validImages = array_filter($images, function($img) { return file_exists(__DIR__ . '/../public/' . $img); }); ?>
                        <?php if (!empty($validImages)): ?>
                            <img src="<?php echo htmlspecialchars($validImages[0]); ?>" class="card-img-top property-img" alt="Property Image" loading="lazy">
                        <?php elseif ($property['image_path'] && file_exists(__DIR__ . '/../public/' . $property['image_path'])): ?>
                            <img src="<?php echo htmlspecialchars($property['image_path']); ?>" class="card-img-top property-img" alt="Property Image" loading="lazy">
                        <?php else: ?>
                            <div class="card-img-top property-img bg-secondary d-flex align-items-center justify-content-center text-white">
                                <i class="fas fa-home fa-3x"></i>
                            </div>
                        <?php endif; ?>
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <a href="index.php?page=toggle_favorite&id=<?php echo $property['id']; ?>" class="favorite-btn" title="Toggle Favorite">
                                <i class="fas fa-heart <?php echo $userModel->isFavorite($_SESSION['user_id'], $property['id']) ? 'text-danger' : 'text-white'; ?>"></i>
                            </a>
                        <?php endif; ?>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title text-dark"><?php echo htmlspecialchars($property['title']); ?></h5>
                            <?php $avgRating = $reviewModel->getAverageRating($property['id']); ?>
                            <?php if ($avgRating): ?>
                                <div class="mb-1">
                                    <small class="text-warning">
                                        <i class="fas fa-star"></i> <?php echo number_format($avgRating, 1); ?>
                                    </small>
                                </div>
                            <?php endif; ?>
                            <p class="card-text flex-grow-1 text-dark"><?php echo htmlspecialchars(substr($property['description'], 0, 100)); ?>...</p>
                            <div class="mt-auto">
                                <p class="card-text fw-bold text-primary">$<?php echo number_format($property['price']); ?></p>
                                <p class="card-text text-dark"><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($property['location']); ?></p>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
    <?php $mappableProperties = array_filter($properties, fn($p) => $p['latitude'] && $p['longitude']); ?>
    <?php if (!empty($mappableProperties)): ?>
        <div class="mt-5">
            <h3>Map View</h3>
            <div id="searchMap" style="height: 500px;"></div>
        </div>
    <?php endif; ?>
    <?php if (empty($properties)): ?>
        <div class="text-center mt-5">
            <i class="fas fa-search fa-5x text-muted mb-3"></i>
            <h3>No Properties Found</h3>
            <p>Try adjusting your search criteria.</p>
            <a href="index.php" class="btn btn-secondary btn-custom">Back to Home</a>
        </div>
    <?php endif; ?>
</div>
<?php if (!empty($mappableProperties)): ?>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    var map = L.map('searchMap').setView([<?php echo $mappableProperties[0]['latitude']; ?>, <?php echo $mappableProperties[0]['longitude']; ?>], 10);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);
    <?php foreach ($mappableProperties as $property): ?>
        L.marker([<?php echo $property['latitude']; ?>, <?php echo $property['longitude']; ?>]).addTo(map)
            .bindPopup('<a href="index.php?page=property&id=<?php echo $property['id']; ?>"><?php echo htmlspecialchars($property['title']); ?></a><br>$<?php echo number_format($property['price']); ?>');
    <?php endforeach; ?>
</script>
<?php endif; ?>
<?php include 'footer.php'; ?>