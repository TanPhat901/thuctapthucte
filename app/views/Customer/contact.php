<div class="container my-5">
  <h2 class="mb-4 text-center">Liên hệ với chúng tôi</h2>
  <div class="row g-4">
    
    <!-- Google Map -->
    <div class="col-md-6">
      <div class="ratio ratio-4x3">
        <iframe
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3918.6203065181556!2d106.84532587484449!3d10.84133408931668!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31752955393c9c6b%3A0x92a8d992eb0c061d!2zSOG7jWMgVmnhu4d0IFTDom4gVGjDoG5oIFTDom4gVHl1w6puLCBN4bqhaSBUcuG6pXQ!5e0!3m2!1svi!2s!4v1720344921055!5m2!1svi!2s"
          width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
          referrerpolicy="no-referrer-when-downgrade">
        </iframe>
      </div>
    </div>

    <!-- Thông tin và form liên hệ -->
    <div class="col-md-6">
      <ul class="list-group mb-4">
        <li class="list-group-item"><strong>📍 Địa chỉ:</strong><br>Lô A9, A10, A11 đường N5 KCN Nam Tân Uyên mở rộng, P. Hội Nghĩa, TP Tân Uyên, Bình Dương</li>
        <li class="list-group-item"><strong>📧 Email:</strong> <a href="mailto:marketing@taiyangshoes.com.vn">marketing@taiyangshoes.com.vn</a></li>
        <li class="list-group-item"><strong>📞 Điện thoại:</strong> <a href="tel:1800282279">1800 28 2279</a></li>
        <li class="list-group-item"><strong>🕒 Thời gian làm việc:</strong><br>Thứ 2 đến Thứ 6 từ 8h–18h; Thứ 7 & CN từ 8h–17h</li>
      </ul>

      <!-- FORM LIÊN HỆ -->
      <!-- <h5>Gửi ý kiến đến chúng tôi</h5>
      <form method="post" action="?mod=home&act=contact" class="needs-validation" novalidate>
        <div class="mb-3">
          <label for="name" class="form-label">Họ tên</label>
          <input type="text" class="form-control" name="name" required>
        </div>
        <div class="mb-3">
          <label for="email" class="form-label">Email của bạn</label>
          <input type="email" class="form-control" name="email" required>
        </div>
        <div class="mb-3">
          <label for="message" class="form-label">Nội dung</label>
          <textarea class="form-control" name="message" rows="4" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Gửi liên hệ</button>
      </form> -->
    </div>
  </div>
</div>

<!-- Toast -->
<?php if (!empty($_SESSION['toast'])): ?>
  <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 9999;">
    <div class="toast show align-items-center text-bg-success border-0" role="alert">
      <div class="d-flex">
        <div class="toast-body"><?= $_SESSION['toast'] ?></div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
      </div>
    </div>
  </div>
  <script>
    setTimeout(() => document.querySelector('.toast').remove(), 3000);
  </script>
  <?php unset($_SESSION['toast']); ?>
<?php endif; ?>
