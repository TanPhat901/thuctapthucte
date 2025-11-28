<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<div class="container my-4">
    <?php if (!empty($sliders)): ?>
    <div id="homeSlider" class="carousel slide" data-bs-ride="carousel">
        <!-- Indicators -->
        <div class="carousel-indicators">
            <?php foreach ($sliders as $index => $s): ?>
            <button type="button" data-bs-target="#homeSlider" data-bs-slide-to="<?= $index ?>"
                <?= $index === 0 ? 'class="active" aria-current="true"' : '' ?>
                aria-label="Slide <?= $index + 1 ?>"></button>
            <?php endforeach; ?>
        </div>

        <!-- Slides -->
        <div class="carousel-inner rounded shadow">
            <?php foreach ($sliders as $index => $s): ?>
            <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                <img src="../uploads/sliders/<?= $s['hinhanh'] ?>" class="d-block w-100"
                    alt="<?= htmlspecialchars($s['tieude']) ?>" style="height: 400px; object-fit: cover;">
                <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded p-3">
                    <h5 class="text-light"><?= htmlspecialchars($s['tieude']) ?></h5>
                    <p class="text-light"><?= htmlspecialchars($s['mota']) ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Controls -->
        <button class="carousel-control-prev" type="button" data-bs-target="#homeSlider" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Trước</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#homeSlider" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Tiếp</span>
        </button>
    </div>
    <?php else: ?>
    <div class="alert alert-warning text-center">Không có slider nào để hiển thị.</div>
    <?php endif; ?>
</div>

<div class="container my-5">
    <div class="row">
        <!-- Cột bên trái: Gợi ý sản phẩm và sắp xếp -->
        <div class="col-md-3 mb-4">
            <div class="p-3 bg-light rounded shadow-sm">
                <h5 class="fw-bold mb-3">Gợi ý </h5>
                <ul class="list-group mb-3">
                    <!-- Tiêu đề Bán chạy -->
                    <?php if (!empty($suggestedProducts['banchay'])): ?>
                    <li class="list-group-item active text-center small fw-bold">
                        Bán chạy nhất
                    </li>
                    <?php foreach ($suggestedProducts['banchay'] as $sugg): 
        $anh = !empty($sugg['anhchinh']) ? "../uploads/products/" . $sugg['anhchinh'] : "https://via.placeholder.com/50x50?text=No+Img";
    ?>
                    <li class="list-group-item d-flex align-items-center">
                        <img src="<?= $anh ?>" alt="<?= htmlspecialchars($sugg['tensanpham']) ?>" width="50"
                            class="me-2 rounded">
                        <div>
                            <div class="small fw-semibold"><?= htmlspecialchars($sugg['tensanpham']) ?></div>
                            <div class="text-danger small"><?= number_format($sugg['giatien'], 0, ',', '.') ?>đ</div>
                        </div>
                    </li>
                    <?php endforeach; ?>
                    <?php endif; ?>

                    <!-- Tiêu đề Đã từng mua -->
                    <?php if (!empty($suggestedProducts['lichsu'])): ?>
                    <li class="list-group-item active text-center small fw-bold">
                        Đã từng mua gần đây
                    </li>
                    <?php foreach ($suggestedProducts['lichsu'] as $sugg): 
        $anh = !empty($sugg['anhchinh']) ? "../uploads/products/" . $sugg['anhchinh'] : "https://via.placeholder.com/50x50?text=No+Img";
    ?>
                    <li class="list-group-item d-flex align-items-center">
                        <img src="<?= $anh ?>" alt="<?= htmlspecialchars($sugg['tensanpham']) ?>" width="50"
                            class="me-2 rounded">
                        <div>
                            <div class="small"><?= htmlspecialchars($sugg['tensanpham']) ?></div>
                            <div class="text-muted small"><?= number_format($sugg['giatien'], 0, ',', '.') ?>đ</div>
                        </div>
                    </li>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </ul>



                <!-- Nút sắp xếp theo giá -->
                <form method="get" action="" class="text-center">
                    <input type="hidden" name="mod" value="home">
                    <input type="hidden" name="act" value="sort">
                    <select name="sort_by" class="form-select mb-2">
                        <option value="asc">Giá tăng dần</option>
                        <option value="desc">Giá giảm dần</option>
                    </select>
                    <button type="submit" class="btn btn-outline-primary btn-sm w-100">Sắp xếp</button>
                </form>
            </div>
        </div>

        <!-- Cột bên phải: Danh sách sản phẩm -->
        <div class="col-md-9">
            <h2 class="mb-4 text-center fw-bold">Sản phẩm mới</h2>

            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-2 row-cols-lg-3 g-4">
                <?php foreach ($products as $product): ?>
                <div class="col">
                    <div class="card h-100 shadow-sm border-0 product-card position-relative">

                        <!-- Label khuyến mãi -->
                        <?php if (!empty($product['giamgia']) && $product['giamgia'] > 0): ?>
                        <span class="badge bg-danger position-absolute top-0 start-0 m-2">
                            -<?= $product['giamgia'] ?>%
                        </span>
                        <?php endif; ?>
                        <?php if ($product['trangthai'] === 'Hết hàng'): ?>
                        <span class="badge bg-dark position-absolute top-0 end-0 m-2">
                            Hết hàng
                        </span>
                        <?php endif; ?>

                        <!-- Ảnh sản phẩm -->
                        <?php if (!empty($product['anhchinh'])): ?>
                        <img src="../uploads/products/<?= $product['anhchinh'] ?>" class="card-img-top"
                            alt="<?= $product['tensanpham'] ?>">
                        <?php else: ?>
                        <img src="https://via.placeholder.com/300x200?text=No+Image" class="card-img-top"
                            alt="Không có ảnh">
                        <?php endif; ?>

                        <div class="card-body">
                            <!-- Tên sản phẩm -->
                            <h5 class="card-title fw-semibold"><?= htmlspecialchars($product['tensanpham']) ?></h5>
<div class="mb-2">
    <?php if (!empty($product['sao']) && $product['sao'] > 0): ?>
        <?php for ($i = 1; $i <= 5; $i++): ?>
            <i class="fa<?= $i <= round($product['sao']) ? 's' : 'r' ?> fa-star text-warning"></i>
        <?php endfor; ?>
    <?php else: ?>
        <span class="text-muted">Chưa có đánh giá</span>
    <?php endif; ?>
</div>


                            <!-- Giá tiền -->
                            <p class="card-text mb-1 text-danger fw-bold">
                                <?= number_format($product['giatien'], 0, ',', '.') ?>đ
                            </p>

                            <!-- Mô tả ngắn -->
                            <p class="small text-muted">
                                <?= mb_strimwidth(strip_tags($product['mota'] ?? ''), 0, 60, "...") ?></p>
                        </div>

                        <div class="card-footer d-flex justify-content-between">
                            <!-- Nút xem chi tiết -->
                            <a href="?mod=product&act=detail&id=<?= $product['masanpham'] ?>"
                                class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-eye"></i> Xem
                            </a>

                            <!-- Nút thêm giỏ hàng -->
                            <?php if ($product['trangthai'] === 'Đang bán'): ?>
                            <button class="btn btn-sm btn-success" data-bs-toggle="modal"
                                data-bs-target="#productModal<?= $product['masanpham'] ?>"
                                <?= empty($product['chitiet']) ? 'disabled' : '' ?>>
                                <i class="fas fa-cart-plus"></i> Mua
                            </button>
                            <?php else: ?>
                            <button class="btn btn-sm btn-secondary" disabled>
                                <i class="fas fa-ban"></i> Hết hàng
                            </button>
                            <?php endif; ?>

                            </form>
                            <!-- Modal chọn kích thước, màu sắc, số lượng -->
                            <div class="modal fade" id="productModal<?= $product['masanpham'] ?>" tabindex="-1"
                                aria-labelledby="productModalLabel<?= $product['masanpham'] ?>" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form method="post" action="?mod=cart&act=add">
                                            <div class="modal-header">
                                                <h5 class="modal-title"
                                                    id="productModalLabel<?= $product['masanpham'] ?>">
                                                    <?= htmlspecialchars($product['tensanpham']) ?></h5>
                                                <button type="button" class="btn-close"
                                                    data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <input type="hidden" name="masanpham"
                                                    value="<?= $product['masanpham'] ?>">

                                                <!-- Kích thước -->
                                                <div class="mb-3">
                                                    <label class="form-label">Kích thước</label>
                                                    <select name="kichthuoc" class="form-select" required>
                                                        <option value="">Chọn kích thước</option>
                                                        <?php foreach (array_unique(array_column($product['chitiet'], 'kichthuoc')) as $size): ?>
                                                        <option value="<?= htmlspecialchars($size) ?>">
                                                            <?= htmlspecialchars($size) ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>

                                                <!-- Màu sắc -->
                                                <div class="mb-3">
                                                    <label class="form-label">Màu sắc</label>
                                                    <select name="mausac" class="form-select" required>
                                                        <option value="">Chọn màu sắc</option>
                                                        <?php foreach (array_unique(array_column($product['chitiet'], 'mausac')) as $color): ?>
                                                        <option value="<?= htmlspecialchars($color) ?>">
                                                            <?= htmlspecialchars($color) ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>

                                                <!-- Số lượng -->
                                                <div class="mb-3">
                                                    <label class="form-label">Số lượng</label>
                                                    <input type="number" name="soluong" value="1" min="1" max="999"
                                                        class="form-control" required>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" class="btn btn-primary w-100">Thêm vào giỏ
                                                    hàng</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>