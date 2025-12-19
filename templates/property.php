<?php include 'header.php'; ?>
<div class="container my-5">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <?php $images = json_decode($property['image_paths'] ?? '[]', true) ?: []; ?>
                    <?php $validImages = array_filter($images, function($img) { return file_exists(__DIR__ . '/../public/' . $img); }); ?>
                    <?php if (!empty($validImages)): ?>
                        <div id="propertyCarousel" class="carousel slide mb-3" data-bs-ride="carousel">
                            <div class="carousel-inner">
                                <?php foreach ($validImages as $index => $img): ?>
                                    <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>">
                                        <img src="<?php echo htmlspecialchars($img); ?>" class="d-block w-100" alt="Property Image" style="max-height: 400px; object-fit: cover;">
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <button class="carousel-control-prev" type="button" data-bs-target="#propertyCarousel" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Previous</span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#propertyCarousel" data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Next</span>
                            </button>
                        </div>
                    <?php elseif ($property['image_path'] && file_exists(__DIR__ . '/../public/' . $property['image_path'])): ?>
                        <img src="<?php echo htmlspecialchars($property['image_path']); ?>" class="card-img-top mb-3" alt="Property Image" style="max-height: 400px; object-fit: cover;">
                    <?php else: ?>
                        <div class="bg-secondary text-white d-flex align-items-center justify-content-center mb-3" style="height: 400px;">
                            <i class="fas fa-home fa-5x"></i>
                        </div>
                    <?php endif; ?>
                    <h1 class="card-title"><?php echo htmlspecialchars($property['title']); ?></h1>
                    <?php if ($averageRating): ?>
                        <div class="mb-2">
                            <span class="badge bg-warning text-dark">
                                <i class="fas fa-star"></i> <?php echo number_format($averageRating, 1); ?> / 5 (<?php echo count($reviews); ?> reviews)
                            </span>
                        </div>
                    <?php endif; ?>
                    <p class="card-text"><?php echo nl2br(htmlspecialchars($property['description'])); ?></p>
                    <div class="mb-3">
                        <strong>Share:</strong>
                        <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode('http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>" target="_blank" class="btn btn-outline-primary btn-sm ms-2">
                            <i class="fab fa-facebook-f"></i> Facebook
                        </a>
                        <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode('http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>&text=<?php echo urlencode($property['title']); ?>" target="_blank" class="btn btn-outline-info btn-sm ms-2">
                            <i class="fab fa-twitter"></i> Twitter
                        </a>
                        <a href="https://wa.me/?text=<?php echo urlencode($property['title'] . ' ' . 'http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>" target="_blank" class="btn btn-outline-success btn-sm ms-2">
                            <i class="fab fa-whatsapp"></i> WhatsApp
                        </a>
                    </div>
                    <div class="row">
                        <div class="col-sm-6">
                            <p class="mb-2"><strong>Price:</strong> $<?php echo number_format($property['price']); ?></p>
                            <p class="mb-2"><strong>Location:</strong> <?php echo htmlspecialchars($property['location']); ?></p>
                        </div>
                        <div class="col-sm-6">
                            <?php if ($property['bedrooms']): ?>
                                <p class="mb-2"><strong>Bedrooms:</strong> <?php echo $property['bedrooms']; ?></p>
                            <?php endif; ?>
                            <?php if ($property['bathrooms']): ?>
                                <p class="mb-2"><strong>Bathrooms:</strong> <?php echo $property['bathrooms']; ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                    <p class="text-muted">Listed on <?php echo date('F j, Y', strtotime($property['created_at'])); ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <?php if (isset($_SESSION['user_id'])): ?>
                <div class="card">
                    <div class="card-header">
                        <h5>Book a Viewing</h5>
                    </div>
                    <div class="card-body">
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        <?php if (isset($success)): ?>
                            <div class="alert alert-success"><?php echo $success; ?></div>
                        <?php endif; ?>
                        <form method="post">
                            <div class="mb-3">
                                <label for="booking_date" class="form-label">Preferred Date</label>
                                <input type="date" class="form-control" id="booking_date" name="booking_date" min="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="message" class="form-label">Message (optional)</label>
                                <textarea class="form-control" id="message" name="message" rows="3"></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Request Booking</button>
                        </form>
                    </div>
                </div>
            <?php else: ?>
                <div class="card">
                    <div class="card-body text-center">
                        <p>Login to book a viewing</p>
                        <a href="index.php?page=login" class="btn btn-primary">Login</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Map Section -->
    <?php if ($property['latitude'] && $property['longitude']): ?>
        <div class="row mt-4">
            <div class="col-12">
                <h3>Location</h3>
                <div id="map" style="height: 400px;"></div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Reviews Section -->
    <div class="row mt-5">
        <div class="col-12">
            <h3>Reviews</h3>
            <?php if (!empty($reviews)): ?>
                <?php foreach ($reviews as $review): ?>
                    <div class="card mb-3">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <strong><?php echo htmlspecialchars($review['username']); ?></strong>
                                <div>
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <i class="fas fa-star <?php echo $i <= $review['rating'] ? 'text-warning' : 'text-muted'; ?>"></i>
                                    <?php endfor; ?>
                                </div>
                            </div>
                            <p class="card-text"><?php echo nl2br(htmlspecialchars($review['review_text'])); ?></p>
                            <small class="text-muted"><?php echo date('F j, Y', strtotime($review['created_at'])); ?></small>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No reviews yet. Be the first to review!</p>
            <?php endif; ?>

            <?php if (isset($_SESSION['user_id']) && !$reviewModel->hasReviewed($_SESSION['user_id'], $property['id'])): ?>
                <div class="card mt-4">
                    <div class="card-header">
                        <h5>Write a Review</h5>
                    </div>
                    <div class="card-body">
                        <form method="post">
                            <div class="mb-3">
                                <label for="rating" class="form-label">Rating</label>
                                <select class="form-control" id="rating" name="rating" required>
                                    <option value="">Select Rating</option>
                                    <option value="5">5 Stars</option>
                                    <option value="4">4 Stars</option>
                                    <option value="3">3 Stars</option>
                                    <option value="2">2 Stars</option>
                                    <option value="1">1 Star</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="review_text" class="form-label">Review</label>
                                <textarea class="form-control" id="review_text" name="review_text" rows="3" placeholder="Share your experience..."></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Submit Review</button>
                        </form>
                    </div>
                </div>
            <?php elseif (isset($_SESSION['user_id'])): ?>
                <p class="mt-3">You have already reviewed this property.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php if ($property['latitude'] && $property['longitude']): ?>
<script>
    var map = L.map('map').setView([<?php echo $property['latitude']; ?>, <?php echo $property['longitude']; ?>], 13);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);
    L.marker([<?php echo $property['latitude']; ?>, <?php echo $property['longitude']; ?>]).addTo(map)
        .bindPopup('<?php echo htmlspecialchars($property['title']); ?>')
        .openPopup();
</script>
<?php endif; ?>
<?php include 'footer.php'; ?>