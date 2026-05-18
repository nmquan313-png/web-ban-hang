<?php include 'app/views/shares/header.php'; ?>

<div class="row">
    <div class="col-12">
        <h2 class="mb-4"><i class="fas fa-box-open"></i> Sản phẩm</h2>
    </div>
</div>

<div class="row">
    <?php if (isset($products) && count($products) > 0): ?>
        <?php foreach ($products as $product): ?>
            <div class="col-md-3 col-sm-6">
                <div class="card product-card h-100">
                    <img src="public/uploads/<?php echo !empty($product['image']) ? htmlspecialchars($product['image']) : 'no-image.jpg'; ?>" 
                         class="card-img-top product-img" 
                         alt="<?php echo htmlspecialchars($product['name']); ?>"
                         onerror="this.src='https://via.placeholder.com/300x200?text=No+Image'">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                        <p class="card-text text-muted small">
                            <?php echo substr(htmlspecialchars($product['description']), 0, 80); ?>...
                        </p>
                        <div class="mb-2">
                            <?php if ($product['sale_price'] > 0): ?>
                                <span class="text-decoration-line-through text-muted small">
                                    <?php echo number_format($product['price'], 0, ',', '.'); ?> đ
                                </span>
                                <div class="price"><?php echo number_format($product['sale_price'], 0, ',', '.'); ?> đ</div>
                            <?php else: ?>
                                <div class="price"><?php echo number_format($product['price'], 0, ',', '.'); ?> đ</div>
                            <?php endif; ?>
                        </div>
                        <a href="/product/<?php echo $product['id']; ?>" class="btn btn-primary w-100">
                            <i class="fas fa-eye"></i> Xem chi tiết
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-12">
            <div class="alert alert-info">Không có sản phẩm nào</div>
        </div>
    <?php endif; ?>
</div>

<?php include 'app/views/shares/footer.php'; ?>