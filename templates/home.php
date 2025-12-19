<?php
$limit = 9;
$page = (int)($_GET['p'] ?? 1);
$offset = ($page - 1) * $limit;
$properties = $propertyModel->getAll($limit, $offset);
$total = $propertyModel->getTotal();
$totalPages = ceil($total / $limit);
?>
<?php include 'header.php'; ?>
<div class="hero-section">
    <div class="container">
        <h1 class="display-4 fw-bold">Find Your Dream Home</h1>
        <p class="lead">Discover amazing properties in your area</p>
        <a href="index.php?page=search" class="btn btn-light btn-lg btn-custom">Start Searching</a>
    </div>
</div>

<div class="container my-5">
    <h2 class="text-center mb-4">Featured Properties</h2>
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
                                <?php if (isset($_SESSION['user_id'])): ?>
                                    <div class="mt-2 d-flex gap-2">
                                        <a href="index.php?page=property&id=<?php echo $property['id']; ?>" class="btn btn-primary btn-custom flex-fill">
                                            <i class="fas fa-eye"></i> View Details
                                        </a>
                                        <button class="btn btn-outline-secondary btn-custom" onclick="openLeadModal(<?php echo $property['id']; ?>, '<?php echo addslashes($property['title']); ?>')">
                                            <i class="fas fa-envelope"></i> Contact
                                        </button>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
    
    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
        <nav aria-label="Property pagination">
            <ul class="pagination justify-content-center">
                <?php if ($page > 1): ?>
                    <li class="page-item">
                        <a class="page-link" href="index.php?p=<?php echo $page - 1; ?>" aria-label="Previous">
                            <span aria-hidden="true">&laquo;</span>
                        </a>
                    </li>
                <?php endif; ?>
                <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
                    <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                        <a class="page-link" href="index.php?p=<?php echo $i; ?>"><?php echo $i; ?></a>
                    </li>
                <?php endfor; ?>
                <?php if ($page < $totalPages): ?>
                    <li class="page-item">
                        <a class="page-link" href="index.php?p=<?php echo $page + 1; ?>" aria-label="Next">
                            <span aria-hidden="true">&raquo;</span>
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </nav>
    <?php endif; ?>
    
    <?php if (empty($properties)): ?>
        <div class="text-center mt-5">
            <i class="fas fa-home fa-5x text-muted mb-3"></i>
            <h3>No Properties Available</h3>
            <p>Check back later or add your own property!</p>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="index.php?page=add_property" class="btn btn-primary btn-custom">Add Property</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<!-- Lead Modal -->
<div class="modal fade" id="leadModal" tabindex="-1" aria-labelledby="leadModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="leadModalLabel">Contact Owner</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="leadForm">
                    <input type="hidden" id="property_id" name="property_id">
                    <div class="mb-3">
                        <label for="leadName" class="form-label">Name</label>
                        <input type="text" class="form-control" id="leadName" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="leadEmail" class="form-label">Email</label>
                        <input type="email" class="form-control" id="leadEmail" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="leadPhone" class="form-label">Phone</label>
                        <input type="tel" class="form-control" id="leadPhone" name="phone">
                    </div>
                    <div class="mb-3">
                        <label for="leadMessage" class="form-label">Message</label>
                        <textarea class="form-control" id="leadMessage" name="message" rows="3" placeholder="I'm interested in this property..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Send Message</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function openLeadModal(propertyId, title) {
    document.getElementById('property_id').value = propertyId;
    document.getElementById('leadModalLabel').textContent = 'Contact Owner - ' + title;
    new bootstrap.Modal(document.getElementById('leadModal')).show();
}

document.getElementById('leadForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    fetch('index.php?page=submit_lead', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Message sent successfully!');
            bootstrap.Modal.getInstance(document.getElementById('leadModal')).hide();
            this.reset();
        } else {
            alert('Failed to send message.');
        }
    });
});
</script>

<?php include 'footer.php'; ?>