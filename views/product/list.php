<?php include 'app/views/shares/header.php'; ?>

<div class="container mt-4">
    <div class="row">
        <div class="col-12">
            <h2 class="mb-4">
                <?php echo isset($category) ? $category['name'] : 'Sản phẩm nổi bật'; ?>
            </h2>
        </div>
    </div>

    <div class="row">
        <?php if (isset($products) && count($products) > 0): ?>
            <?php foreach ($products as $product): ?>
                <div class="col-md-3 col-sm-6">
                    <div class="card product-card h-100">
                        <img src="public/uploads/<?php echo !empty($product['image']) ? htmlspecialchars($product['image']) : 'no-image.jpg'; ?>" 
                             class="card-img-top product-img" 
                             alt="<?php echo htmlspecialchars($product['name']); ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                            <p class="card-text text-muted small">
                                <?php echo substr(htmlspecialchars($product['description']), 0, 80); ?>...
                            </p>
                            <div class="mb-2">
                                <?php if ($product['sale_price'] > 0): ?>
                                    <span class="sale-price"><?php echo number_format($product['price'], 0, ',', '.'); ?> đ</span>
                                    <span class="price"><?php echo number_format($product['sale_price'], 0, ',', '.'); ?> đ</span>
                                <?php else: ?>
                                    <span class="price"><?php echo number_format($product['price'], 0, ',', '.'); ?> đ</span>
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
</div>

<?php include 'app/views/shares/footer.php'; ?>