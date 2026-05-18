<?php include 'app/views/shares/header.php'; ?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>Cập nhật sản phẩm</h3>
                </div>
                <div class="card-body">
                    <form action="/product/edit/<?php echo $product['id']; ?>" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label">Tên sản phẩm</label>
                            <input type="text" class="form-control" name="name" 
                                   value="<?php echo htmlspecialchars($product['name']); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Mô tả</label>
                            <textarea class="form-control" name="description" rows="4" required><?php echo htmlspecialchars($product['description']); ?></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Giá</label>
                                <input type="number" class="form-control" name="price" 
                                       value="<?php echo $product['price']; ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Giá khuyến mãi</label>
                                <input type="number" class="form-control" name="sale_price" 
                                       value="<?php echo $product['sale_price']; ?>">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Danh mục</label>
                            <select class="form-select" name="category_id" required>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat['id']; ?>" 
                                            <?php echo $cat['id'] == $product['category_id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($cat['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Số lượng</label>
                            <input type="number" class="form-control" name="quantity" 
                                   value="<?php echo $product['quantity']; ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Hình ảnh hiện tại</label><br>
                            <?php if (!empty($product['image'])): ?>
                                <img src="public/uploads/<?php echo htmlspecialchars($product['image']); ?>" 
                                     alt="Product" class="img-thumbnail" style="max-width: 200px;">
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Đổi hình ảnh mới</label>
                            <input type="file" class="form-control" name="image" accept="image/*">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Trạng thái</label>
                            <select class="form-select" name="status">
                                <option value="1" <?php echo $product['status'] == 1 ? 'selected' : ''; ?>>Hiển thị</option>
                                <option value="0" <?php echo $product['status'] == 0 ? 'selected' : ''; ?>>Ẩn</option>
                            </select>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Cập nhật
                            </button>
                            <a href="/admin/products" class="btn btn-secondary">Hủy</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>