<?php if (!empty($_SESSION['toast'])): ?>
<div class="toast-message alert">
    <?= $_SESSION['toast'] ?>
</div>
<?php unset($_SESSION['toast']); ?>
<?php endif; ?>
<link rel="stylesheet" href="../../../public/css/cart.css">
<?php if (empty($cartItems)): ?>
<div class="empty-cart">
    <i class="fas fa-shopping-cart"></i>
    <h4>Giỏ hàng của bạn đang trống.</h4>
    <a href="?mod=home" class="btn btn-primary mt-3">Mua sắm ngay</a>
</div>
<?php else: ?>

<form id="cartForm" method="post" action="?mod=order&act=checkout">
    <table class="table text-center align-middle">
        <thead>
            <tr>
                <th>Chọn</th>
                <th>Sản phẩm</th>
                <th>Giá</th>
                <th>Số lượng</th>
                <th>Thành tiền</th>
                <th>Xóa</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($cartItems as $item): ?>
            <tr data-id="<?= $item['id'] ?>">
                <td><input type="checkbox" class="chon-checkbox" name="chon[]" value="<?= $item['id'] ?>"></td>
                <td class="text-start">
                    <img src="../uploads/products/<?= $item['anh'] ?>" width="50" class="me-2">
                    <?= htmlspecialchars($item['tensanpham']) ?><br>
                    <small>Size: <?= $item['kichthuoc'] ?> | Màu: <?= $item['mausac'] ?></small>
                </td>
                <td><span class="gia"><?= $item['giatien'] ?></span>đ</td>
                <td>
                    <div class="input-group justify-content-center">
                        <button type="button" class="btn btn-outline-secondary btn-sm btn-minus">-</button>
                        <input type="number" name="soluong[<?= $item['id'] ?>]"
                            class="form-control text-center soluong-input" value="<?= $item['soluong'] ?>" min="1">
                        <button type="button" class="btn btn-outline-secondary btn-sm btn-plus">+</button>
                    </div>
                </td>
                <td><span class="thanhtien">0</span>đ</td>
               <td>
    <a href="?mod=cart&act=delete&id=<?= $item['id'] ?>"
       onclick="return confirm('❗ Bạn có chắc chắn xoá sản phẩm này khỏi giỏ hàng?')"
       title="Xoá"
       class="btn btn-outline-danger btn-sm">
       <i class="fas fa-trash-alt"></i>
    </a>
</td>

            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="text-end">
        <input type="hidden" name="amount" id="amount_hidden">

        <strong>Tổng tiền đã chọn: <span id="tongtien">0</span>vnđ</strong>
    </div>
<div class="mb-3">
  <label for="payment_method">Phương thức thanh toán</label>
  <select name="payment_method" id="payment_method" class="form-select" required>
    <option value="">-- Chọn --</option>
    <option value="COD">Thanh toán khi nhận hàng (COD)</option>
    <option value="VNPay">Thanh toán qua VNPay</option>

  </select>
</div>
    <div class="text-end mt-3">
        <button type="submit" class="btn btn-primary">Tiến hành đặt hàng</button>
    </div>
    
</form>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const checkboxes = document.querySelectorAll('.chon-checkbox');
    const tongTienEl = document.getElementById('tongtien');

    function updateTotal() {
        let total = 0;
        document.querySelectorAll('tbody tr').forEach(row => {
            const checkbox = row.querySelector('.chon-checkbox');
            const gia = parseFloat(row.querySelector('.gia').textContent);
            const soluong = parseInt(row.querySelector('.soluong-input').value);
            const thanhtien = gia * soluong;
            row.querySelector('.thanhtien').textContent = thanhtien.toLocaleString();

            if (checkbox.checked) {
                total += thanhtien;
            }
        });
        tongTienEl.textContent = total.toLocaleString();
         document.getElementById('amount_hidden').value = total;
    }

    function updateQuantityToServer(id, quantity) {
        fetch('?mod=cart&act=update', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: new URLSearchParams({
                id,
                soluong: quantity
            })
        });
    }

    // Nút tăng giảm
    document.querySelectorAll('.btn-plus').forEach(btn => {
        btn.addEventListener('click', function() {
            const row = this.closest('tr');
            const input = row.querySelector('.soluong-input');
            input.value = parseInt(input.value) + 1;
            updateQuantityToServer(row.dataset.id, input.value);
            updateTotal();
        });
    });

    document.querySelectorAll('.btn-minus').forEach(btn => {
        btn.addEventListener('click', function() {
            const row = this.closest('tr');
            const input = row.querySelector('.soluong-input');
            if (parseInt(input.value) > 1) {
                input.value = parseInt(input.value) - 1;
                updateQuantityToServer(row.dataset.id, input.value);
                updateTotal();
            }
        });
    });

    // Khi sửa số lượng thủ công
    document.querySelectorAll('.soluong-input').forEach(input => {
        input.addEventListener('change', function() {
            const row = this.closest('tr');
            const val = parseInt(this.value);
            if (val >= 1) {
                updateQuantityToServer(row.dataset.id, val);
                updateTotal();
            }
        });
    });

    // Khi check chọn
    checkboxes.forEach(cb => cb.addEventListener('change', updateTotal));

    // Khởi tạo tổng tiền
    updateTotal();
});
</script>
<?php endif; ?>