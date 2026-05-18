<?php include 'app/views/shares/header.php'; ?>

<div class="container mt-5">
    <div class="row">
        <div class="col-md-6">
            <img src="public/uploads/<?php echo !empty($product['image']) ? htmlspecialchars($product['image']) : 'no-image.jpg'; ?>" 
                 class="img-fluid rounded" 
                 alt="<?php echo htmlspecialchars($product['name']); ?>">
        </div>
        <div class="col-md-6">
            <h1><?php echo htmlspecialchars($product['name']); ?></h1>
            <p class="text-muted">Danh mục: <?php echo htmlspecialchars($product['category_name'] ?? 'N/A'); ?></p>
            
            <div class="my-4">
                <?php if ($product['sale_price'] > 0): ?>
                    <h3 class="text-danger">
                        <?php echo number_format($product['sale_price'], 0, ',', '.'); ?> đ
                        <small class="text-muted text-decoration-line-through">
                            <?php echo number_format($product['price'], 0, ',', '.'); ?> đ
                        </small>
                    </h3>
                <?php else: ?>
                    <h3 class="text-danger"><?php echo number_format($product['price'], 0, ',', '.'); ?> đ</h3>
                <?php endif; ?>
            </div>

            <div class="mb-4">
                <h5>Mô tả sản phẩm</h5>
                <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
            </div>

            <div class="mb-4">
                <p><strong>Tình trạng:</strong> 
                    <?php if ($product['quantity'] > 0): ?>
                        <span class="text-success">Còn hàng (<?php echo $product['quantity']; ?> sản phẩm)</span>
                    <?php else: ?>
                        <span class="text-danger">Hết hàng</span>
                    <?php endif; ?>
                </p>
            </div>

            <div class="d-grid gap-2">
                <button class="btn btn-primary btn-lg" type="button">
                    <i class="fas fa-shopping-cart"></i> Thêm vào giỏ hàng
                </button>
                <a href="/" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left"></i> Quay lại
                </a>
            </div>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>