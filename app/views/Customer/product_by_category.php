<div class="container my-5">
    <div class="row">
        <!-- Cột bên trái: Danh mục -->
        <div class="col-md-3 mb-4">
            <div class="p-3 bg-light rounded shadow-sm">
                <h5 class="fw-bold mb-3">📋 Danh mục sản phẩm</h5>
                <ul class="list-group mb-3">
                    <?php foreach ($categories as $cat): ?>
                        <li class="list-group-item">
                            <a href="?mod=product&act=byCategory&id=<?= $cat['madanhmuc'] ?>" class="text-decoration-none">
                                <?= htmlspecialchars($cat['tendanhmuc']) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>

        <!-- Cột bên phải: Danh sách sản phẩm -->
        <div class="col-md-9">
            <h2 class="mb-4 text-center fw-bold">✨ Sản phẩm trong danh mục: <?= htmlspecialchars($categoryName) ?> ✨</h2>

            <?php if (empty($products)): ?>
                <div class="alert alert-warning text-center">Không có sản phẩm nào trong danh mục này.</div>
            <?php else: ?>
                <div class="row row-cols-1 row-cols-sm-2 row-cols-md-2 row-cols-lg-3 g-4">
                    <?php foreach ($products as $product): ?>
                        <?php
                        $sizes = array_unique(array_column($product['chitiet'], 'kichthuoc'));
                        $colors = array_unique(array_column($product['chitiet'], 'mausac'));
                        ?>
                        <div class="col">
                            <div class="card h-100 shadow-sm border-0 product-card position-relative">
                                <!-- Ảnh sản phẩm -->
                                <?php if (!empty($product['anhchinh'])): ?>
                                    <img src="../Uploads/products/<?= htmlspecialchars($product['anhchinh']) ?>" class="card-img-top" alt="<?= htmlspecialchars($product['tensanpham']) ?>">
                                <?php else: ?>
                                    <img src="https://via.placeholder.com/300x200?text=No+Image" class="card-img-top" alt="Không có ảnh">
                                <?php endif; ?>

                                <div class="card-body">
                                    <!-- Tên sản phẩm -->
                                    <h5 class="card-title fw-semibold"><?= htmlspecialchars($product['tensanpham']) ?></h5>

                                    <!-- Đánh giá sao -->
                                    <div class="mb-2">
                                        <?php 
                                        $rating = round($product['sao'] ?? 4);
                                        for ($i = 1; $i <= 5; $i++): ?>
                                            <i class="fa<?= $i <= $rating ? 's' : 'r' ?> fa-star text-warning"></i>
                                        <?php endfor; ?>
                                    </div>

                                    <!-- Giá tiền -->
                                    <p class="card-text mb-1 text-danger fw-bold">
                                        <?= number_format($product['giatien'], 0, ',', '.') ?>đ
                                    </p>

                                    <!-- Mô tả ngắn -->
                                    <p class="small text-muted"><?= mb_strimwidth(strip_tags($product['mota'] ?? ''), 0, 60, "...") ?></p>
                                </div>

                                <div class="card-footer d-flex justify-content-between">
                                    <!-- Nút xem chi tiết -->
                                    <a href="?mod=product&act=detail&id=<?= $product['masanpham'] ?>" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i> Xem
                                    </a>

                                    <!-- Nút mở form chọn thuộc tính -->
                                    <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#productModal<?= $product['masanpham'] ?>" <?= empty($sizes) || empty($colors) ? 'disabled' : '' ?>>
                                        <i class="fas fa-cart-plus"></i> Mua
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Modal chọn kích thước, màu sắc, số lượng -->
                        <div class="modal fade" id="productModal<?= $product['masanpham'] ?>" tabindex="-1" aria-labelledby="productModalLabel<?= $product['masanpham'] ?>" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="productModalLabel<?= $product['masanpham'] ?>"><?= htmlspecialchars($product['tensanpham']) ?></h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <form method="post" action="?mod=cart&act=add">
                                            <input type="hidden" name="masanpham" value="<?= $product['masanpham'] ?>">

                                            <!-- Chọn kích thước -->
                                            <div class="mb-3">
                                                <label for="kichthuoc<?= $product['masanpham'] ?>" class="form-label">Kích thước</label>
                                                <select name="kichthuoc" id="kichthuoc<?= $product['masanpham'] ?>" class="form-select" required>
                                                    <option value="">Chọn kích thước</option>
                                                    <?php foreach ($sizes as $size): ?>
                                                        <option value="<?= htmlspecialchars($size) ?>"><?= htmlspecialchars($size) ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>

                                            <!-- Chọn màu sắc -->
                                            <div class="mb-3">
                                                <label for="mausac<?= $product['masanpham'] ?>" class="form-label">Màu sắc</label>
                                                <select name="mausac" id="mausac<?= $product['masanpham'] ?>" class="form-select" required>
                                                    <option value="">Chọn màu sắc</option>
                                                    <?php foreach ($colors as $color): ?>
                                                        <option value="<?= htmlspecialchars($color) ?>"><?= htmlspecialchars($color) ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>

                                            <!-- Chọn số lượng -->
                                            <div class="mb-3">
                                                <label for="soluong<?= $product['masanpham'] ?>" class="form-label">Số lượng</label>
                                                <input type="number" name="soluong" id="soluong<?= $product['masanpham'] ?>" class="form-control" min="1" max="999" value="1" required>
                                            </div>

                                            <button type="submit" class="btn btn-primary w-100">Thêm vào giỏ hàng</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>