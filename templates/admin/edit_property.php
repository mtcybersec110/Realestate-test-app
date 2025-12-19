<?php include __DIR__ . '/../header.php'; ?>
<div class="d-flex">
    <?php include 'admin_sidebar.php'; ?>
    <div class="flex-fill p-3">
        <h1>Edit Property</h1>
        <form method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" class="form-control" id="title" name="title" value="<?php echo htmlspecialchars($property['title']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" rows="3" required><?php echo htmlspecialchars($property['description']); ?></textarea>
            </div>
            <div class="mb-3">
                <label for="price" class="form-label">Price</label>
                <input type="number" step="0.01" class="form-control" id="price" name="price" value="<?php echo $property['price']; ?>" required>
            </div>
            <div class="mb-3">
                <label for="location" class="form-label">Location</label>
                <input type="text" class="form-control" id="location" name="location" value="<?php echo htmlspecialchars($property['location']); ?>" required>
            </div>
            <input type="hidden" id="latitude" name="latitude" value="<?php echo $property['latitude'] ?? ''; ?>">
            <input type="hidden" id="longitude" name="longitude" value="<?php echo $property['longitude'] ?? ''; ?>">
            <div class="mb-3">
                <label for="property_type" class="form-label">Property Type</label>
                <select class="form-control" id="property_type" name="property_type">
                    <option value="">Select Type</option>
                    <option value="apartment" <?php echo ($property['property_type'] ?? '') === 'apartment' ? 'selected' : ''; ?>>Apartment</option>
                    <option value="house" <?php echo ($property['property_type'] ?? '') === 'house' ? 'selected' : ''; ?>>House</option>
                    <option value="condo" <?php echo ($property['property_type'] ?? '') === 'condo' ? 'selected' : ''; ?>>Condo</option>
                    <option value="villa" <?php echo ($property['property_type'] ?? '') === 'villa' ? 'selected' : ''; ?>>Villa</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="bedrooms" class="form-label">Bedrooms</label>
                <input type="number" class="form-control" id="bedrooms" name="bedrooms" value="<?php echo $property['bedrooms']; ?>">
            </div>
            <div class="mb-3">
                <label for="bathrooms" class="form-label">Bathrooms</label>
                <input type="number" class="form-control" id="bathrooms" name="bathrooms" value="<?php echo $property['bathrooms']; ?>">
            </div>
            <div class="mb-3">
                <label for="images" class="form-label">Images (add more)</label>
                <input type="file" class="form-control" id="images" name="images[]" accept="image/*" multiple>
                <small class="form-text text-muted">Select additional images for the property gallery.</small>
                <?php if (!empty($property['image_paths'])): ?>
                    <div class="mt-2">
                        <p>Current Images:</p>
                        <?php foreach (json_decode($property['image_paths'], true) as $img): ?>
                            <img src="<?php echo htmlspecialchars($img); ?>" style="max-width: 100px; margin-right: 10px;">
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
            <button type="submit" class="btn btn-primary">Update Property</button>
            <a href="index.php?page=admin" class="btn btn-secondary">Cancel</a>
        </form>
        <?php if ($property['latitude'] && $property['longitude']): ?>
            <div class="mt-4">
                <h3>Location Map</h3>
                <div id="editMap" style="height: 400px;"></div>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php if ($property['latitude'] && $property['longitude']): ?>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    var map = L.map('editMap').setView([<?php echo $property['latitude']; ?>, <?php echo $property['longitude']; ?>], 13);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);
    var marker = L.marker([<?php echo $property['latitude']; ?>, <?php echo $property['longitude']; ?>], {draggable: true}).addTo(map)
        .bindPopup('Drag to adjust location')
        .openPopup();

    marker.on('dragend', function(e) {
        var latlng = marker.getLatLng();
        document.getElementById('latitude').value = latlng.lat;
        document.getElementById('longitude').value = latlng.lng;
        // Optionally reverse geocode to update location
        fetch('https://nominatim.openstreetmap.org/reverse?format=json&lat=' + latlng.lat + '&lon=' + latlng.lng)
            .then(response => response.json())
            .then(data => {
                if (data.display_name) {
                    document.getElementById('location').value = data.display_name;
                }
            });
    });
</script>
<?php endif; ?>
<?php include __DIR__ . '/../footer.php'; ?>