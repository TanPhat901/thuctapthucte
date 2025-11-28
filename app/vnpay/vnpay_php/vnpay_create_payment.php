<?php
session_start();
require_once("config.php"); // Đường dẫn tương đối đến file config

date_default_timezone_set('Asia/Ho_Chi_Minh');

// Lấy số tiền thanh toán từ GET (hoặc bạn có thể lấy từ session)
$amount = isset($_GET['amount']) ? (int)$_GET['amount'] : 0;

// Kiểm tra số tiền hợp lệ theo yêu cầu VNPAY (5.000 VNĐ đến dưới 1 tỷ)
if ($amount < 5000 || $amount >= 1000000000) {
    echo "❌ Số tiền giao dịch không hợp lệ. Số tiền phải từ 5,000 đến dưới 1 tỷ đồng.";
    exit();
}

// Tạo mã giao dịch và thông tin đơn hàng
$vnp_TxnRef = rand(10000, 999999); // Mã đơn hàng ngẫu nhiên
$vnp_OrderInfo = "Thanh toan don hang #" . $vnp_TxnRef;
$vnp_OrderType = "billpayment";
$vnp_Amount = $amount * 100; // VNPAY yêu cầu đơn vị là VND x100
$vnp_Locale = "vn"; // Ngôn ngữ giao diện VNPAY
$vnp_BankCode = ""; // Để trống để người dùng tự chọn
$vnp_IpAddr = $_SERVER['REMOTE_ADDR']; // IP người dùng

// Tạo mảng dữ liệu gửi đến VNPAY
$inputData = array(
    "vnp_Version" => "2.1.0",
    "vnp_TmnCode" => $vnp_TmnCode,
    "vnp_Amount" => $vnp_Amount,
    "vnp_Command" => "pay",
    "vnp_CreateDate" => date('YmdHis'),
    "vnp_CurrCode" => "VND",
    "vnp_IpAddr" => $vnp_IpAddr,
    "vnp_Locale" => $vnp_Locale,
    "vnp_OrderInfo" => $vnp_OrderInfo,
    "vnp_OrderType" => $vnp_OrderType,
    "vnp_ReturnUrl" => $vnp_Returnurl,
    "vnp_TxnRef" => $vnp_TxnRef
);

// 👉 Nếu muốn test QR VNPAY App, bạn có thể KHÔNG truyền bankCode
// Nếu bạn muốn test 1 ngân hàng cụ thể (ví dụ NCB), thêm:
// $inputData['vnp_BankCode'] = "NCB";

// Bước tạo chuỗi dữ liệu ký và query
ksort($inputData);
$hashdata = "";
$query = "";
$i = 0;

foreach ($inputData as $key => $value) {
    if ($i == 1) {
        $hashdata .= '&' . urlencode($key) . "=" . urlencode($value);
    } else {
        $hashdata .= urlencode($key) . "=" . urlencode($value);
        $i = 1;
    }
    $query .= urlencode($key) . "=" . urlencode($value) . '&';
}

// Tạo URL chuyển hướng và chữ ký bảo mật
$vnp_Url = $vnp_Url . "?" . $query;
$vnp_SecureHash = hash_hmac('sha512', $hashdata, $vnp_HashSecret);
$vnp_Url .= "vnp_SecureHash=" . $vnp_SecureHash;

// ✅ Chuyển hướng sang cổng VNPAY để thanh toán
header('Location: ' . $vnp_Url);
exit();
