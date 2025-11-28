<div class="container">
  <h2>Chỉnh sửa sản phẩm #<?= $product['masanpham'] ?></h2>

  <?php if (!empty($msg)) echo "<div class='alert alert-info'>$msg</div>"; ?>

  <form action="?mod=product&act=edit&id=<?= $product['masanpham'] ?>" method="post" enctype="multipart/form-data">

    <div class="mb-3">
      <label>Tên sản phẩm</label>
      <input type="text" name="tensanpham" class="form-control" required value="<?= htmlspecialchars($product['tensanpham']) ?>">
    </div>

    <div class="mb-3">
      <label>Danh mục</label>
      <select name="madanhmuc" class="form-select" required>
        <?php foreach ($categories as $cat): ?>
          <option value="<?= $cat['madanhmuc'] ?>" <?= ($cat['madanhmuc'] == $product['madanhmuc']) ? 'selected' : '' ?>>
            <?= htmlspecialchars($cat['tendanhmuc']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="mb-3">
      <label>Giá tiền</label>
      <input type="number" name="giatien" class="form-control" required value="<?= $product['giatien'] ?>">
    </div>

    <div class="mb-3">
      <label>Trạng thái</label>
      <select name="trangthai" class="form-select" required>
        <option value="Đang bán" <?= ($product['trangthai'] == 'Đang bán') ? 'selected' : '' ?>>Đang bán</option>
        <option value="Hết hàng" <?= ($product['trangthai'] == 'Hết hàng') ? 'selected' : '' ?>>Hết hàng</option>
        <option value="Ngưng bán" <?= ($product['trangthai'] == 'Ngưng bán') ? 'selected' : '' ?>>Ngưng bán</option>
      </select>
    </div>

    <div class="mb-3">
      <label>Mô tả</label>
      <textarea name="mota" class="form-control" rows="4"><?= htmlspecialchars($product['mota']) ?></textarea>
    </div>

    <!-- Ảnh chính hiện tại -->
    <div class="mb-3">
      <label>Ảnh chính hiện tại</label><br>
      <?php if (!empty($product['anhchinh'])): ?>
        <img src="../uploads/products/<?= $product['anhchinh'] ?>" alt="Ảnh chính" width="150" class="mb-2">
      <?php else: ?>
        <p>Chưa có ảnh chính</p>
      <?php endif; ?>
      <input type="file" name="anh_chinh" accept="image/*" class="form-control">
      <small class="text-muted">Chọn ảnh mới để thay thế ảnh chính</small>
    </div>

    <!-- Ảnh phụ hiện tại -->
    <div class="mb-3">
      <label>Ảnh phụ hiện tại</label><br>
      <?php if (!empty($product['anh_phu'])): ?>
        <?php foreach ($product['anh_phu'] as $img): ?>
          <img src="../uploads/products/<?= $img ?>" alt="Ảnh phụ" width="80" style="margin-right:10px; margin-bottom:10px;">
        <?php endforeach; ?>
      <?php else: ?>
        <p>Chưa có ảnh phụ</p>
      <?php endif; ?>
      <input type="file" name="anh_phu[]" accept="image/*" multiple class="form-control">
      <small class="text-muted">Chọn ảnh mới để thêm ảnh phụ (ảnh cũ vẫn giữ nguyên)</small>
    </div>

    <!-- Chi tiết kích thước - số lượng - màu sắc -->
    <div class="mb-3">
      <label>Chi tiết kích thước, số lượng, màu sắc</label>
      <div id="details-container">
        <?php if (!empty($product['chitiet'])): ?>
          <?php foreach ($product['chitiet'] as $i => $detail): ?>
            <div class="row mb-2 detail-item">
              <div class="col">
                <input type="text" name="kichthuoc[]" class="form-control" placeholder="Kích thước" value="<?= htmlspecialchars($detail['kichthuoc']) ?>" required>
              </div>
              <div class="col">
                <input type="number" name="soluong[]" class="form-control" placeholder="Số lượng" value="<?= $detail['soluong'] ?>" required>
              </div>
              <div class="col">
                <input type="text" name="mausac[]" class="form-control" placeholder="Màu sắc" value="<?= htmlspecialchars($detail['mausac']) ?>" required>
              </div>
              <div class="col-auto">
                <button type="button" class="btn btn-danger btn-remove-detail">&times;</button>
              </div>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <!-- Nếu không có chi tiết nào, cho ít nhất 1 dòng trống -->
          <div class="row mb-2 detail-item">
            <div class="col">
              <input type="text" name="kichthuoc[]" class="form-control" placeholder="Kích thước" required>
            </div>
            <div class="col">
              <input type="number" name="soluong[]" class="form-control" placeholder="Số lượng" required>
            </div>
            <div class="col">
              <input type="text" name="mausac[]" class="form-control" placeholder="Màu sắc" required>
            </div>
            <div class="col-auto">
              <button type="button" class="btn btn-danger btn-remove-detail">&times;</button>
            </div>
          </div>
        <?php endif; ?>
      </div>
      <button type="button" id="add-detail" class="btn btn-primary btn-sm mt-2">Thêm chi tiết</button>
    </div>

    <button type="submit" class="btn btn-success">Cập nhật sản phẩm</button>
  </form>
</div>

<script>
  // Thêm dòng chi tiết mới
  document.getElementById('add-detail').addEventListener('click', () => {
    const container = document.getElementById('details-container');
    const div = document.createElement('div');
    div.classList.add('row', 'mb-2', 'detail-item');
    div.innerHTML = `
      <div class="col">
        <input type="text" name="kichthuoc[]" class="form-control" placeholder="Kích thước" required>
      </div>
      <div class="col">
        <input type="number" name="soluong[]" class="form-control" placeholder="Số lượng" required>
      </div>
      <div class="col">
        <input type="text" name="mausac[]" class="form-control" placeholder="Màu sắc" required>
      </div>
      <div class="col-auto">
        <button type="button" class="btn btn-danger btn-remove-detail">&times;</button>
      </div>`;
    container.appendChild(div);
  });

  // Xoá dòng chi tiết
  document.getElementById('details-container').addEventListener('click', (e) => {
    if (e.target.classList.contains('btn-remove-detail')) {
      e.target.closest('.detail-item').remove();
    }
  });
</script>
