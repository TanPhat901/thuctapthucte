<?php
  $dangban = 0;
  $hethang = 0;
  $ngungban = 0;

  foreach ($products as $p) {
    switch ($p['trangthai']) {
      case 'Đang bán': $dangban++; break;
      case 'Hết hàng': $hethang++; break;
      case 'Ngưng bán': $ngungban++; break;
    }
  }
?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="./../../../../public/css/listpro.css">
<div class="modern-container">
  <!-- Status Cards -->
  <div class="status-grid">
    <div class="status-card total">
      <div class="status-icon"><i class="fa-solid fa-box"></i></div> 
      <div class="status-content">
        <div class="status-number"><?= count($products) ?></div>
        <div class="status-title">Tổng sản phẩm</div>
      </div>
    </div>
    
    <div class="status-card selling">
      <div class="status-icon"><i class="fa-solid fa-check"></i></div>
      <div class="status-content">
        <div class="status-number"><?= $dangban ?></div>
        <div class="status-title">Đang bán</div>
      </div>
    </div>
    
    <div class="status-card out-of-stock">
      <div class="status-icon"><i class="fa-solid fa-triangle-exclamation"></i></div>
      <div class="status-content">
        <div class="status-number"><?= $hethang ?></div>
        <div class="status-title">Hết hàng</div>
      </div>
    </div>
    
    <div class="status-card discontinued">
     <div class="status-icon"><i class="fa-solid fa-ban"></i></div> 
      <div class="status-content">
        <div class="status-number"><?= $ngungban ?></div>
        <div class="status-title">Ngưng bán</div>
      </div>
    </div>
  </div>

  <!-- Header -->
  <div class="page-header">
    <h2>Danh Sách Sản Phẩm</h2>
  </div>

  <?php if (!empty($msg)) echo "<div class='modern-alert'>$msg</div>"; ?>

  <!-- Table Container -->
  <div class="table-container">
    <table class="modern-table">
      <thead>
        <tr>
          <th>#</th>
          <th>Sản phẩm</th>
          <th>Giá</th>
          <th>Danh mục</th>
          <th>Trạng thái</th>
          <th>Ảnh chính</th>
          <th>Ảnh phụ</th>
          <th>Chi tiết</th>
          <th>Hành động</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($products as $p): ?>
          <tr>
            <td class="id-cell"><?= $p['masanpham'] ?></td>
            
            <td class="product-name">
              <div class="product-title"><?= htmlspecialchars($p['tensanpham']) ?></div>
            </td>
            
            <td class="price-cell"><?= number_format($p['giatien'], 0, ',', '.') ?>đ</td>
            
            <td class="category-cell"><?= htmlspecialchars($p['tendanhmuc'] ?? 'Không rõ') ?></td>
            
            <td>
              <span class="status-badge <?= strtolower(str_replace([' ', 'ư', 'ă'], ['', 'u', 'a'], $p['trangthai'])) ?>">
                <?= htmlspecialchars($p['trangthai']) ?>
              </span>
            </td>

            <!-- Ảnh chính -->
            <td class="image-cell">
              <?php if (!empty($p['anhchinh'])): ?>
                <div class="image-wrapper">
                  <img src="../uploads/products/<?= $p['anhchinh'] ?>" alt="Product image">
                </div>
              <?php else: ?>
                <div class="no-image">Không có</div>
              <?php endif; ?>
            </td>

            <!-- Ảnh phụ -->
            <td class="sub-images">
              <?php if (!empty($p['anh_phu'])): ?>
                <div class="sub-images-grid">
                  <?php foreach ($p['anh_phu'] as $img): ?>
                    <div class="sub-image-wrapper">
                      <img src="../uploads/products/<?= $img ?>" alt="Sub image">
                    </div>
                  <?php endforeach; ?>
                </div>
              <?php else: ?>
                <div class="no-image">Không có</div>
              <?php endif; ?>
            </td>

            <!-- Chi tiết -->
            <td class="details-cell">
              <?php if (!empty($p['chitiet'])): ?>
                <div class="details-list">
                  <?php foreach ($p['chitiet'] as $ct): ?>
                    <div class="detail-item">
                      <span class="size"><?= $ct['kichthuoc'] ?></span>
                      <span class="quantity">SL: <?= $ct['soluong'] ?></span>
                      <span class="color">Màu: <?= $ct['mausac'] ?></span>
                    </div>
                  <?php endforeach; ?>
                </div>
              <?php else: ?>
                <div class="no-details">Không có</div>
              <?php endif; ?>
            </td>

            <!-- Actions -->
            <td class="actions-cell">
              <div class="action-buttons">
                <a href="?mod=product&act=edit&id=<?= $p['masanpham'] ?>" class="btn-action edit">
                  <span><i class="fa-solid fa-pen"></i></span> Sửa
                </a>
                
                <a href="?mod=product&act=delete&id=<?= $p['masanpham'] ?>" 
                   class="btn-action delete" 
                   onclick="return confirm('Bạn có chắc muốn xoá sản phẩm này không?')">
                  <span><i class="fa-solid fa-trash"></i></span> Xoá
                </a>
                
                <?php
                  $next = match ($p['trangthai']) {
                      'Đang bán' => 'Hết hàng',
                      'Hết hàng' => 'Ngưng bán',
                      'Ngưng bán' => 'Đang bán',
                      default => 'Đang bán'
                  };
                ?>
                
                <a href="?mod=product&act=toggle&id=<?= $p['masanpham'] ?>" 
                   class="btn-action toggle"
                   title="Đổi trạng thái sang: <?= $next ?>">
                  <span><i class="fa-solid fa-rotate"></i></span> → <?= $next ?>
                </a>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>