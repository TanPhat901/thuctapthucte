<style>
/* Container chính với thiết kế hiện đại */
.container.my-5 {
    max-width: 1300px;
    padding: 40px;
    background: linear-gradient(135deg, #ffffff, #f5f7fa);
    border-radius: 20px;
    box-shadow: 0 4px 30px rgba(0, 0, 0, 0.08);
    margin: 2rem auto;
}

/* Bố cục lưới cho hình ảnh và thông tin sản phẩm */
.row {
    display: flex;
    align-items: stretch;
    gap: 30px;
}

/* Khu vực hình ảnh sản phẩm */
.col-md-6:first-child {
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    background-color: #fff;
    border-radius: 16px;
    padding: 20px;
    box-shadow: 0 2px 15px rgba(0, 0, 0, 0.05);
}

/* Hình ảnh chính */
.img-fluid.rounded.shadow {
    max-height: 500px;
    width: 100%;
    object-fit: cover;
    border-radius: 12px;
    transition: transform 0.4s ease, box-shadow 0.4s ease;
}

.img-fluid.rounded.shadow:hover {
    transform: scale(1.05);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
}

/* Hình ảnh thumbnail */
.mt-3.d-flex.flex-wrap.gap-2 {
    justify-content: center;
    margin-top: 20px;
    gap: 15px;
}

.thumbnail-image {
    width: 100px;
    height: 100px;
    object-fit: cover;
    border-radius: 10px;
    border: 2px solid #e9ecef;
    transition: border-color 0.3s ease, transform 0.3s ease, box-shadow 0.3s ease;
}

.thumbnail-image:hover {
    border-color: #007bff;
    transform: scale(1.1);
    box-shadow: 0 4px 15px rgba(0, 123, 255, 0.2);
}

/* Khu vực thông tin sản phẩm */
.col-md-6:last-child {
    flex: 1;
    padding: 20px;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.col-md-6 h2 {
    font-size: 2.2rem;
    font-weight: 700;
    color: #1a1a1a;
    margin-bottom: 15px;
    line-height: 1.2;
}

.text-danger.fs-4 {
    font-size: 2rem;
    font-weight: 800;
    color: #ff4757;
    margin-bottom: 20px;
}

p.text-muted {
    font-size: 1.15rem;
    line-height: 1.8;
    color: #4b5e7a;
    margin-bottom: 30px;
}

/* Badges cho màu sắc và kích thước */
.badge.bg-secondary {
    font-size: 1rem;
    padding: 12px 16px;
    border-radius: 50px;
    background-color: #576574;
    color: #fff;
    transition: background-color 0.3s ease, transform 0.2s ease;
}

.badge.bg-secondary:hover {
    background-color: #6c7a89;
    transform: translateY(-3px);
}

.badge.bg-info {
    font-size: 1rem;
    padding: 12px 16px;
    border-radius: 50px;
    background-color: #1e90ff;
    color: #fff;
    transition: background-color 0.3s ease, transform 0.2s ease;
}

.badge.bg-info:hover {
    background-color: #1a7adf;
    transform: translateY(-3px);
}

/* Nút bấm */
.btn-success {
    background-color: #2ed573;
    border: none;
    padding: 14px 30px;
    font-size: 1.15rem;
    font-weight: 600;
    border-radius: 12px;
    transition: background-color 0.3s ease, transform 0.2s ease, box-shadow 0.3s ease;
}

.btn-success:hover {
    background-color: #26b865;
    transform: translateY(-4px);
    box-shadow: 0 6px 20px rgba(46, 213, 115, 0.3);
}

.btn-primary {
    background-color: #1e90ff;
    border: none;
    padding: 14px;
    font-size: 1.15rem;
    font-weight: 600;
    border-radius: 12px;
    transition: background-color 0.3s ease, transform 0.2s ease, box-shadow 0.3s ease;
}

.btn-primary:hover {
    background-color: #1a7adf;
    transform: translateY(-4px);
    box-shadow: 0 6px 20px rgba(30, 144, 255, 0.3);
}

.btn-secondary.disabled {
    background-color: #b2bec3;
    opacity: 0.7;
    cursor: not-allowed;
    border-radius: 12px;
}

/* Modal */
.modal-content {
    border-radius: 20px;
    border: none;
    overflow: hidden;
    box-shadow: 0 6px 30px rgba(0, 0, 0, 0.2);
}

.modal-header {
    background: linear-gradient(135deg, #f5f7fa, #e9ecef);
    border-bottom: none;
    padding: 25px;
    border-top-left-radius: 20px;
    border-top-right-radius: 20px;
}

.modal-title {
    font-size: 1.8rem;
    font-weight: 700;
    color: #1a1a1a;
}

.modal-body {
    padding: 30px;
    background-color: #fff;
}

.form-label {
    font-weight: 600;
    color: #1a1a1a;
    margin-bottom: 12px;
}

.form-select,
.form-control {
    border-radius: 12px;
    border: 1px solid #e0e0e0;
    padding: 14px;
    font-size: 1.05rem;
    transition: border-color 0.3s ease, box-shadow 0.3s ease;
}

.form-select:focus,
.form-control:focus {
    border-color: #1e90ff;
    box-shadow: 0 0 10px rgba(30, 144, 255, 0.3);
}

.modal-footer {
    border-top: none;
    padding: 25px;
    background-color: #fff;
    border-bottom-left-radius: 20px;
    border-bottom-right-radius: 20px;
}

.modal-footer .btn-primary {
    width: 100%;
    padding: 16px;
}

/* Responsive */
@media (max-width: 991.98px) {
    .row {
        flex-direction: column;
        gap: 20px;
    }

    .col-md-6:first-child,
    .col-md-6:last-child {
        width: 100%;
    }

    .img-fluid.rounded.shadow {
        max-height: 400px;
    }

    .thumbnail-image {
        width: 80px;
        height: 80px;
    }
}

@media (max-width: 767.98px) {
    .container.my-5 {
        padding: 20px;
    }

    .col-md-6 h2 {
        font-size: 1.8rem;
    }

    .text-danger.fs-4 {
        font-size: 1.6rem;
    }

    .img-fluid.rounded.shadow {
        max-height: 350px;
    }

    .thumbnail-image {
        width: 70px;
        height: 70px;
    }

    .modal-title {
        font-size: 1.5rem;
    }

    .form-select,
    .form-control {
        font-size: 1rem;
    }
}
.rating-stars {
    letter-spacing: -3.5px; /* Thu hẹp khoảng cách giữa các ký tự sao */
    font-size: 1.1rem;     /* Tuỳ chỉnh kích thước nếu muốn */
}

/* Tăng khả năng tiếp cận */
:focus {
    outline: 3px solid #1e90ff;
    outline-offset: 3px;
}

/* Hiệu ứng mượt mà */
.thumbnail-image,
.btn,
.badge,
.img-fluid.rounded.shadow {
    transition: all 0.4s ease;
}
</style>
<div class="container my-5">
    <div class="row">
        <!-- Hình ảnh -->
        <div class="col-md-6">
            <img id="mainImage" src="../uploads/products/<?= $product['anhphu'][0] ?? 'no-image.jpg' ?>"
                class="img-fluid rounded shadow" style="max-height: 400px; object-fit: cover;">
            <div class="mt-3 d-flex flex-wrap gap-2">
                <?php foreach ($product['anhphu'] as $img): ?>
                <img src="../uploads/products/<?= $img ?>" class="img-thumbnail thumbnail-image"
                    style="width: 80px; height: 80px; cursor: pointer;">
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Thông tin sản phẩm -->
        <div class="col-md-6">
            <h2><?= htmlspecialchars($product['tensanpham']) ?></h2>
            <p class="text-danger fs-4 fw-bold"><?= number_format($product['giatien'], 0, ',', '.') ?>đ</p>
            <p><?= nl2br(htmlspecialchars($product['mota'])) ?></p>

            <div class="mb-3">
                <label class="form-label fw-semibold">Màu sắc khả dụng:</label><br>
                <?php foreach (array_unique(array_column($product['chitiet'], 'mausac')) as $color): ?>
                <span class="badge bg-secondary me-1"><?= htmlspecialchars($color) ?></span>
                <?php endforeach; ?>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Kích thước khả dụng:</label><br>
                <?php foreach (array_unique(array_column($product['chitiet'], 'kichthuoc')) as $size): ?>
                <span class="badge bg-info text-dark me-1"><?= htmlspecialchars($size) ?></span>
                <?php endforeach; ?>
            </div>

            <?php if ($product['trangthai'] === 'Hết hàng'): ?>
            <button class="btn btn-secondary" disabled>
                <i class="fas fa-ban"></i> Hết hàng
            </button>
            <?php else: ?>
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#buyModal">
                <i class="fas fa-cart-plus"></i> Mua ngay
            </button>
            <?php endif; ?>

        </div>
    </div>
    <!-- Đánh giá khách hàng -->
    <div class="mt-5">
        <h3 class="mb-4">Đánh giá của khách hàng</h3>
        <?php if (empty($feedbacks)): ?>
        <p>Chưa có đánh giá nào.</p>
        <?php else: ?>
        <?php foreach ($feedbacks as $fb): ?>
        <div class="mb-4 p-3 rounded" style="background: #f8f9fa; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">
            <div>
                <strong><?= htmlspecialchars($fb['tenkhachhang']) ?></strong>
                <span class="text-warning  rating-stars">
                    <?= str_repeat('★', (int)$fb['sao']) ?>
                    <?= str_repeat('☆', 5 - (int)$fb['sao']) ?>
                </span>
            </div>
            <div class="mt-2"><?= nl2br(htmlspecialchars($fb['noidung_danhgia'])) ?></div>
            <?php if (!empty($fb['hinhanh'])): ?>
            <div class="mt-3">
                <img src="../../uploads/reviews/<?= htmlspecialchars($fb['hinhanh']) ?>" alt="Ảnh đánh giá"
                    class="img-fluid rounded shadow" style="max-width: 200px; max-height: 200px; object-fit: cover;">
            </div>
            <?php endif; ?>
            <div class="text-muted mt-1" style="font-size: 0.9rem;">
                <?= date('d/m/Y H:i', strtotime($fb['ngay_danhgia'])) ?>
            </div>

            <?php if (!empty($fb['phanhoi'])): ?>
            <div class="mt-3 p-3 bg-white border rounded" style="border-left: 4px solid #1e90ff;">
                <strong>Phản hồi từ shop:</strong><br>
                <?= nl2br(htmlspecialchars($fb['phanhoi'])) ?>
                <div class="text-muted mt-1" style="font-size: 0.85rem;">
                    <?= date('d/m/Y H:i', strtotime($fb['ngay_phanhoi'])) ?>
                </div>
            </div>
            <?php else: ?>
            <div class="mt-3 text-muted fst-italic" style="font-size: 0.9rem;">
                Shop chưa phản hồi đánh giá này.
            </div>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
        <?php endif; ?>
    </div>

</div>
<!-- Modal chọn kích thước, màu sắc -->
<div class="modal fade" id="buyModal" tabindex="-1" aria-labelledby="buyModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="post" action="?mod=cart&act=add" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="buyModalLabel"><?= htmlspecialchars($product['tensanpham']) ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <input type="hidden" name="masanpham" value="<?= $product['masanpham'] ?>">

                <div class="mb-3">
                    <label class="form-label">Chọn kích thước</label>
                    <select name="kichthuoc" class="form-select" required>
                        <option value="">-- Chọn --</option>
                        <?php foreach (array_unique(array_column($product['chitiet'], 'kichthuoc')) as $size): ?>
                        <option value="<?= htmlspecialchars($size) ?>"><?= htmlspecialchars($size) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Chọn màu sắc</label>
                    <select name="mausac" class="form-select" required>
                        <option value="">-- Chọn --</option>
                        <?php foreach (array_unique(array_column($product['chitiet'], 'mausac')) as $color): ?>
                        <option value="<?= htmlspecialchars($color) ?>"><?= htmlspecialchars($color) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Số lượng</label>
                    <input type="number" name="soluong" min="1" value="1" class="form-control" required>
                </div>
            </div>

            <div class="modal-footer">
                <button type="submit" class="btn btn-primary w-100">Thêm vào giỏ hàng</button>
            </div>
        </form>
    </div>
</div>
<script>
document.addEventListener("DOMContentLoaded", function() {
    const mainImg = document.getElementById("mainImage");
    const thumbnails = document.querySelectorAll(".thumbnail-image");

    thumbnails.forEach(thumb => {
        thumb.addEventListener("click", function() {
            mainImg.src = this.src;
        });
    });
});
</script>