<h2>Danh sách đơn hàng</h2>

<table class="table table-bordered table-hover mt-4 bg-white">
  <thead class="table-dark">
    <tr>
      <th>Mã đơn hàng</th>
      <th>Khách hàng</th>
      <th>Ngày đặt</th>
      <th>Trạng thái</th>
      <th>Tổng tiền</th>
      <th>Chi tiết</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($orders as $order): ?>
      <tr>
        <td><?= $order['madonhang'] ?></td>
        <td><?= $order['tenkhachhang'] ?></td>
        <td><?= $order['ngaydat'] ?></td>
        <td><?= $order['trangthai'] ?></td>
        <td><?= number_format($order['tongtien'], 0, ',', '.') ?>₫</td>
        <td><a href="?mod=order&act=detail&id=<?= $order['madonhang'] ?>" class="btn btn-sm btn-info">Xem</a></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
