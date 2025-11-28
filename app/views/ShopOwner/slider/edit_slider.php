<div class="container">
  <h2>Chỉnh sửa Slider</h2>

  <?php if (!empty($msg)): ?>
    <div class="alert alert-danger"><?= $msg ?></div>
  <?php endif; ?>

  <form action="" method="post" enctype="multipart/form-data">
    <div class="mb-3">
      <label for="tieude" class="form-label">Tiêu đề</label>
      <input type="text" class="form-control" id="tieude" name="tieude" required value="<?= htmlspecialchars($slider['tieude']) ?>">
    </div>

    <div class="mb-3">
      <label for="mota" class="form-label">Mô tả</label>
      <textarea class="form-control" id="mota" name="mota" rows="3"><?= htmlspecialchars($slider['mota']) ?></textarea>
    </div>

    <div class="mb-3">
      <label>Ảnh hiện tại</label><br>
      <img src="../uploads/sliders/<?= $slider['hinhanh'] ?>" alt="Ảnh slider" width="200" class="mb-3">
    </div>

    <div class="mb-3">
      <label for="hinhanh" class="form-label">Ảnh mới (nếu muốn thay đổi)</label>
      <input class="form-control" type="file" id="hinhanh" name="hinhanh" accept="image/*">
    </div>

    <div class="mb-3">
      <label for="trangthai" class="form-label">Trạng thái</label>
      <select class="form-select" id="trangthai" name="trangthai">
        <option value="hiển thị" <?= $slider['trangthai'] === 'hiển thị' ? 'selected' : '' ?>>Hiển thị</option>
        <option value="ẩn" <?= $slider['trangthai'] === 'ẩn' ? 'selected' : '' ?>>Ẩn</option>
      </select>
    </div>

    <button type="submit" class="btn btn-primary">Cập nhật slider</button>
  </form>
</div>
