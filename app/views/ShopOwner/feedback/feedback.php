<div class="feedback-container">
<h2>Danh sách đánh giá</h2>

<form method="GET" class="mb-4">
    <input type="hidden" name="mod" value="feedback">
    <input type="hidden" name="act" value="filter">
    <input name="tensanpham" placeholder="Tìm theo sản phẩm">
    <select name="sao">
        <option value="">Tất cả sao</option>
        <?php for ($i = 1; $i <= 5; $i++): ?>
            <option value="<?= $i ?>"><?= $i ?> sao</option>
        <?php endfor; ?>
    </select>
    <select name="trangthai">
        <option value="">Tất cả trạng thái</option>
        <option value="Chưa phản hồi">Chưa phản hồi</option>
        <option value="Đã phản hồi">Đã phản hồi</option>
    </select>
    <a href="index.php?mod=feedback&act=reply" class="btn btn-outline-secondary">Xóa lọc</a>

    <button type="submit">Lọc</button>
</form>

<table class="table table-bordered">
    <thead class="table-light">
        <tr>
            <th>Sản phẩm</th>
            <th>Khách hàng</th>
            <th>Số sao</th>
            <th>Nội dung</th>
            <th>Ảnh</th>
            <th>Ngày</th>
            <th>Trạng thái</th>
            <th>Phản hồi</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($reviews as $item): 
        $reply = (new Feedback())->getReplyByReview($item['id']);
    ?>
        <tr>
            <td><?= htmlspecialchars($item['tensanpham']) ?></td>
            <td><?= htmlspecialchars($item['tenkhachhang']) ?></td>
            <td>
                <?php if (!empty($item['sao'])): ?>
                    <?php for ($i = 0; $i < (int)$item['sao']; $i++): ?>
                        <i class="fa fa-star text-warning"></i>
                    <?php endfor; ?>
                <?php endif; ?>
            </td>
            <td><?= htmlspecialchars($item['noidung']) ?></td>
            <td>
                <?php if (!empty($item['hinhanh'])): ?>
                    <img src="../uploads/reviews/<?= htmlspecialchars($item['hinhanh']) ?>" width="80">

                <?php endif; ?>
            </td>
            <td><?= htmlspecialchars($item['ngaydg']) ?></td>
            <td><?= $reply ? 'Đã phản hồi' : 'Chưa phản hồi' ?></td>
            <td>
                <!-- Nút mở modal -->
                <button class="btn btn-sm btn-<?= $reply ? 'secondary' : 'primary' ?>" 
                        data-bs-toggle="modal" 
                        data-bs-target="#replyModal<?= $item['id'] ?>">
                    <?= $reply ? 'Xem' : 'Phản hồi' ?>
                </button>

                <!-- Modal -->
                <div class="modal fade" id="replyModal<?= $item['id'] ?>" tabindex="-1" aria-labelledby="replyLabel<?= $item['id'] ?>" aria-hidden="true">
                  <div class="modal-dialog">
                    <form action="index.php?mod=feedback&act=sendReply" method="POST">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="replyLabel<?= $item['id'] ?>">Phản hồi đánh giá</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                          </div>
                          <div class="modal-body">
                                <input type="hidden" name="madanhgia" value="<?= $item['id'] ?>">
                                <div class="mb-3">
                                    <label class="form-label">Nội dung phản hồi</label>
                                    <textarea name="noidung" class="form-control" rows="4" required><?= $reply['noidung'] ?? '' ?></textarea>
                                </div>
                          </div>
                          <div class="modal-footer">
                            <button type="submit" class="btn btn-success">Gửi</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                          </div>
                        </div>
                    </form>
                  </div>
                </div>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<style>
    /* CSS cho phần feedback - không ảnh hưởng layout chính */
.feedback-container h2 {
    color: #2d3748;
    font-weight: 600;
    margin-bottom: 2rem;
    font-size: 1.75rem;
    position: relative;
}

.feedback-container h2:after {
    content: '';
    position: absolute;
    bottom: -8px;
    left: 0;
    width: 60px;
    height: 3px;
    background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
    border-radius: 2px;
}

/* Filter Form Styling */
.feedback-container form.mb-4 {
    background: #f8fafc;
    padding: 1.5rem;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    margin-bottom: 2rem;
    display: flex;
    gap: 1rem;
    align-items: end;
    flex-wrap: wrap;
}

.feedback-container form.mb-4 input[name="tensanpham"],
.feedback-container form.mb-4 select {
    border: 1px solid #d1d5db;
    border-radius: 8px;
    padding: 0.75rem 1rem;
    font-size: 0.95rem;
    transition: all 0.2s ease;
    background: white;
    min-width: 180px;
}

.feedback-container form.mb-4 input[name="tensanpham"]:focus,
.feedback-container form.mb-4 select:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.feedback-container form.mb-4 button[type="submit"] {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    border-radius: 8px;
    padding: 0.75rem 1.5rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s ease;
}

.feedback-container form.mb-4 button[type="submit"]:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
}

.feedback-container form.mb-4 .btn-outline-secondary {
    background: white;
    color: #6b7280;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    padding: 0.75rem 1rem;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.2s ease;
    display: inline-flex;
    align-items: center;
}

.feedback-container form.mb-4 .btn-outline-secondary:hover {
    background: #f9fafb;
    border-color: #9ca3af;
    text-decoration: none;
}

/* Table Styling */
.feedback-container .table {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    border: none;
}

.feedback-container .table thead.table-light th {
    background: #f8fafc;
    border: none;
    color: #374151;
    font-weight: 600;
    font-size: 0.875rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    padding: 1rem 0.75rem;
}

.feedback-container .table tbody tr {
    border-bottom: 1px solid #f1f5f9;
    transition: background-color 0.15s ease;
}

.feedback-container .table tbody tr:hover {
    background: #fafbfc;
}

.feedback-container .table tbody td {
    padding: 1rem 0.75rem;
    border: none;
    vertical-align: middle;
    color: #4b5563;
    font-size: 0.9rem;
}

/* Star Rating */
.feedback-container .fa-star.text-warning {
    color: #fbbf24 !important;
    margin-right: 2px;
}

/* Product Image */
.feedback-container td img {
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    transition: transform 0.2s ease;
}

.feedback-container td img:hover {
    transform: scale(1.1);
}

/* Status Badges */
.feedback-container td:nth-child(7) {
    font-weight: 500;
}

.feedback-container tr:has(.btn-primary) td:nth-child(7) {
    color: #dc2626;
}

.feedback-container tr:has(.btn-secondary) td:nth-child(7) {
    color: #16a34a;
}

/* Action Buttons */
.feedback-container .btn-sm {
    border-radius: 6px;
    padding: 0.5rem 1rem;
    font-size: 0.875rem;
    font-weight: 500;
    transition: all 0.2s ease;
    border: none;
}

.feedback-container .btn-primary {
    background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
    color: white;
}

.feedback-container .btn-primary:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
}

.feedback-container .btn-secondary {
    background: #e5e7eb;
    color: #4b5563;
}

.feedback-container .btn-secondary:hover {
    background: #d1d5db;
}

/* Modal Styling */
.feedback-container .modal-content {
    border-radius: 12px;
    border: none;
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
}

.feedback-container .modal-header {
    background: #f8fafc;
    border-bottom: 1px solid #e5e7eb;
    border-radius: 12px 12px 0 0;
    padding: 1.5rem;
}

.feedback-container .modal-title {
    color: #374151;
    font-weight: 600;
    font-size: 1.25rem;
}

.feedback-container .btn-close {
    background: none;
    border: none;
    font-size: 1.5rem;
    opacity: 0.5;
}

.feedback-container .btn-close:hover {
    opacity: 0.75;
}

.feedback-container .modal-body {
    padding: 1.5rem;
}

.feedback-container .form-label {
    color: #374151;
    font-weight: 500;
    margin-bottom: 0.5rem;
}

.feedback-container .form-control {
    border: 1px solid #d1d5db;
    border-radius: 8px;
    padding: 0.75rem;
    font-size: 0.95rem;
    transition: all 0.2s ease;
    resize: vertical;
}

.feedback-container .form-control:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.feedback-container .modal-footer {
    background: #f8fafc;
    border-top: 1px solid #e5e7eb;
    border-radius: 0 0 12px 12px;
    padding: 1.5rem;
    gap: 0.75rem;
}

.feedback-container .modal-footer .btn-success {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    color: white;
    border: none;
    border-radius: 8px;
    padding: 0.75rem 1.5rem;
    font-weight: 500;
    transition: all 0.2s ease;
}

.feedback-container .modal-footer .btn-success:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
}

.feedback-container .modal-footer .btn-secondary {
    background: white;
    color: #6b7280;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    padding: 0.75rem 1.5rem;
    font-weight: 500;
}

.feedback-container .modal-footer .btn-secondary:hover {
    background: #f9fafb;
}

/* Responsive Design */
@media (max-width: 768px) {
    .feedback-container form.mb-4 {
        flex-direction: column;
        align-items: stretch;
    }
    
    .feedback-container form.mb-4 input,
    .feedback-container form.mb-4 select,
    .feedback-container form.mb-4 button,
    .feedback-container form.mb-4 .btn-outline-secondary {
        min-width: 100%;
        margin-bottom: 0.5rem;
    }
    
    .feedback-container .table-responsive {
        margin: 0 -15px;
    }
}
</style>