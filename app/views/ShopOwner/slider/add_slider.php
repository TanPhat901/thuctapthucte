<div class="container">
  <h2>Thêm Slider</h2>

  <?php if (!empty($msg)): ?>
    <div class="alert <?= $result ? 'alert-success' : 'alert-danger' ?>"><?= $msg ?></div>
  <?php endif; ?>

  <form action="" method="post" enctype="multipart/form-data">
    <div class="mb-3">
      <label for="tieude" class="form-label">Tiêu đề</label>
      <input type="text" class="form-control" id="tieude" name="tieude" required>
    </div>

    <div class="mb-3">
      <label for="mota" class="form-label">Mô tả</label>
      <textarea class="form-control" id="mota" name="mota" rows="3"></textarea>
    </div>

    <div class="mb-3">
      <label for="hinhanh" class="form-label">Ảnh slider</label>
      <input class="form-control" type="file" id="hinhanh" name="hinhanh" accept="image/*" required>
    </div>

    <div class="mb-3">
      <label for="trangthai" class="form-label">Trạng thái</label>
      <select class="form-select" id="trangthai" name="trangthai">
        <option value="hiển thị" selected>Hiển thị</option>
        <option value="ẩn">Ẩn</option>
      </select>
    </div>

    <button type="submit" class="btn btn-primary">Thêm slider</button>
  </form>
</div>
