<h3 class="mb-4">Viết đánh giá cho sản phẩm</h3>

<?php if (!empty($unratedProducts)): ?>
    <?php foreach ($unratedProducts as $item): ?>
        <div class="card mb-4">
            <div class="card-header bg-light">
                <strong><?= $item['tensanpham'] ?></strong> — Đơn #<?= $item['madonhang'] ?>
            </div>
            <div class="card-body">
                <form method="POST" action="?mod=review&act=submit" enctype="multipart/form-data">
                    <input type="hidden" name="masanpham" value="<?= $item['masanpham'] ?>">

                    <div class="mb-3">
                        <label class="form-label">Số sao:</label>
                        <select name="sao" class="form-select" required>
                            <option value="">Chọn sao</option>
                            <?php for ($i = 5; $i >= 1; $i--): ?>
                                <option value="<?= $i ?>"><?= $i ?> sao</option>
                            <?php endfor; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nội dung đánh giá:</label>
                        <textarea name="noidung" class="form-control" rows="3" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Hình ảnh minh hoạ (nếu có):</label>
                        <input type="file" name="hinhanh" class="form-control">
                    </div>

                    <button type="submit" class="btn btn-primary">Gửi đánh giá</button>
                </form>
            </div>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <div class="alert alert-info mb-4">Bạn đã đánh giá hết các sản phẩm rồi.</div>
<?php endif; ?>

<!-- Phần đánh giá đã gửi -->
<h4 class="mt-5 mb-3">Đánh giá bạn đã viết</h4>

<?php if (!empty($ratedProducts)): ?>
    <?php foreach ($ratedProducts as $item): ?>
        <div class="card mb-4">
            <div class="card-header bg-light">
                <strong><?= $item['tensanpham'] ?></strong> — Đơn #<?= $item['madonhang'] ?? 'Không xác định' ?>
            </div>
            <div class="card-body">
                <div class="d-flex mb-3">
                    <?php if (!empty($item['link_anh'])): ?>
                        <img src="../uploads/products/<?= $item['link_anh'] ?>" alt="Ảnh sản phẩm" width="60" height="60" class="me-3 rounded border">
                    <?php endif; ?>
                    <div>
                        <div class="text-warning">
                            <?= str_repeat('⭐', (int)$item['sao']) ?> (<?= $item['sao'] ?> sao)
                        </div>
                        <div class="text-muted small">Ngày đánh giá: <?= date('d/m/Y H:i', strtotime($item['ngaydg'])) ?></div>
                    </div>
                </div>
                <p><?= nl2br(htmlspecialchars($item['noidung'])) ?></p>

                <?php if (!empty($item['hinhanh_dg'])): ?>
                    <div>
                        <strong>Ảnh minh hoạ:</strong><br>
                        <img src="../uploads/reviews/<?= $item['hinhanh_dg'] ?>" alt="Ảnh minh hoạ" width="120" class="border rounded">

                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <div class="alert alert-warning">Bạn chưa có đánh giá nào trước đó.</div>
<?php endif; ?>

<!-- ✅ Toast nếu đánh giá thành công -->
<?php if (isset($_GET['status']) && $_GET['status'] === 'success'): ?>
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 9999">
  <div id="ratingSuccessToast" class="toast align-items-center text-white bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="d-flex">
      <div class="toast-body">
        🎉 Cảm ơn bạn đã đánh giá sản phẩm!
      </div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
  </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        var toastEl = document.getElementById('ratingSuccessToast');
        var toast = new bootstrap.Toast(toastEl);
        toast.show();
    });
</script>
<?php endif; ?>
