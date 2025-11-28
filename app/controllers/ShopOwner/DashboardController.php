<?php
require_once __DIR__ . '/../../models/Statistical.php';

class DashboardController {
    public function index() {
        $stat = new Statistical();

        $from = $_GET['from_date'] ?? null;
        $to = $_GET['to_date'] ?? null;

        $tongdoanhthu = (float) ($stat->getTongDoanhThu($from, $to)['doanhthu'] ?? 0);
        $tongdonhang = (int) ($stat->getSoDonHang($from, $to)['tongdon'] ?? 0);
        $tongkhachhang = (int) ($stat->getTongKhachHang() ?? 0);

        $aov = ($tongdonhang > 0) ? $tongdoanhthu / $tongdonhang : 0;

        $data_ngay = $stat->getDoanhThuTheoNgay($from, $to); 
        $doanhthu_labels = array_column($data_ngay, 'ngay');
        $doanhthu_data = array_column($data_ngay, 'doanhthu');

        $topsanpham = $stat->getTopSanPhamBanChay();
        $trangthai = $stat->getDonHangTheoTrangThai();
        $danhmuc = $stat->getDoanhThuTheoDanhMuc();
        $tonkho = $stat->getTonKho();

        $content = __DIR__ . '/../../views/ShopOwner/dashboard.php';
        include __DIR__ . '/../../views/ShopOwner/layout.php';
    }
}