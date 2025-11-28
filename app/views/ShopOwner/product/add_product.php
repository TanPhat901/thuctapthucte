<div class="container">
  <h2>Thêm Sản Phẩm</h2>
  <?php if (!empty($msg)) echo "<div class='alert alert-info'>$msg</div>"; ?>
  <form action="?mod=product&act=add" method="post" enctype="multipart/form-data">
    <div class="mb-3">
      <label>Tên sản phẩm</label>
      <input type="text" name="tensanpham" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Danh mục</label>
      <select name="madanhmuc" class="form-select">
        <?php foreach ($categories as $cat): ?>
          <option value="<?= $cat['madanhmuc'] ?>"><?= $cat['tendanhmuc'] ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="mb-3">
      <label>Giá tiền</label>
      <input type="number" name="giatien" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Mô tả</label>
      <textarea name="mota" class="form-control" rows="3"></textarea>
    </div>
    <div class="mb-3">
      <label>Trạng thái</label>
      <select name="trangthai" class="form-select">
  <option value="Đang bán">Đang bán</option>
  <option value="Ngưng bán">Ngưng bán</option>
  <option value="Hết hàng">Hết hàng</option>
</select>

    </div>
    <div class="mb-3">
      <label>Ảnh chính</label>
      <input type="file" name="anh_chinh" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Ảnh phụ</label>
      <input type="file" name="anh_phu[]" class="form-control" multiple>
    </div>
    <div class="mb-3">
      <label>Chi tiết kích thước</label>
      <div id="size-area">
        <div class="row mb-2">
          <div class="col"><input type="text" name="kichthuoc[]" placeholder="Size" class="form-control"></div>
          <div class="col"><input type="text" name="mausac[]" class="form-control" placeholder="Màu"></div>
          <div class="col"><input type="number" name="soluong[]" placeholder="Số lượng" class="form-control"></div>
        </div>
      </div>
      <button type="button" onclick="addSize()" class="btn btn-sm btn-secondary">+ Thêm size</button>
    </div>
    <button type="submit" class="btn btn-primary">Lưu sản phẩm</button>
  </form>
</div>
<script>
  function addSize() {
    const area = document.getElementById('size-area');
    const html = `<div class="row mb-2">
      <div class="col"><input type="text" name="kichthuoc[]" class="form-control" placeholder="Size"></div>
      <div class="col"><input type="text" name="mausac[]" class="form-control" placeholder="Màu"></div>
      <div class="col"><input type="number" name="soluong[]" class="form-control" placeholder="Số lượng"></div>
    </div>`;
    area.insertAdjacentHTML('beforeend', html);
  }
</script>
