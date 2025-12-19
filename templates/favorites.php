<?php include 'header.php'; ?>
<div class="container my-5">
    <h1 class="text-center mb-4">
        <i class="fas fa-heart text-danger"></i> My Favorites
    </h1>
    <div class="row">
        <?php foreach ($favorites as $property): ?>
            <div class="col-lg-4 col-md-6 mb-4">
                <a href="index.php?page=property&id=<?php echo $property['id']; ?>" class="text-decoration-none">
                    <div class="card property-card h-100">
                        <?php $images = json_decode($property['image_paths'] ?? '[]', true) ?: []; ?>
                        <?php if (!empty($images)): ?>
                            <img src="<?php echo htmlspecialchars($images[0]); ?>" class="card-img-top property-img" alt="Property Image">
                        <?php elseif ($property['image_path']): ?>
                            <img src="<?php echo htmlspecialchars($property['image_path']); ?>" class="card-img-top property-img" alt="Property Image">
                        <?php else: ?>
                            <div class="card-img-top property-img bg-secondary d-flex align-items-center justify-content-center text-white">
                                <i class="fas fa-home fa-3x"></i>
                            </div>
                        <?php endif; ?>
                        <a href="index.php?page=toggle_favorite&id=<?php echo $property['id']; ?>" class="favorite-btn" title="Remove from Favorites">
                            <i class="fas fa-heart text-danger"></i>
                        </a>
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
    <?php if (empty($favorites)): ?>
        <div class="text-center mt-5">
            <i class="fas fa-heart fa-5x text-muted mb-3"></i>
            <h3>No Favorites Yet</h3>
            <p>Start exploring properties and add them to your favorites!</p>
            <a href="index.php" class="btn btn-primary btn-custom">Browse Properties</a>
        </div>
    <?php endif; ?>
</div>
<?php include 'footer.php'; ?>