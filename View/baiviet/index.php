<?php require_once __DIR__ . "/../layouts/header.php"; ?>
<?php
$danhSach = $danhSach ?? [];
$tuKhoa = $tuKhoa ?? "";
?>

<link rel="stylesheet" href="/TiMiShop/View/baiviet/baiviet.css">

<div class="container-fluid baiviet-page">

    <!-- Tiêu đề -->
    <div class="d-flex justify-content-between align-items-center mb-4 page-header">
        <div>
            <h3 class="page-title mb-1">Quản lý bài viết</h3>
            <p class="page-description mb-0">
                Quản lý bài viết và tin tức của cửa hàng
            </p>
        </div>

        <a href="/TiMiShop/index.php?url=BaiViet/them"
           class="btn btn-add">
            <i class="bi bi-plus-circle me-1"></i>
            Thêm bài viết
        </a>
    </div>

    <!-- Tìm kiếm -->
    <div class="card mb-4">
        <div class="card-body">
            <form action="/TiMiShop/index.php" method="GET" class="row g-2">

                <input type="hidden" name="url" value="BaiViet/index">

                <div class="col-md-5">
                    <input type="text"
                           name="tuKhoa"
                           class="form-control"
                           placeholder="Nhập tiêu đề bài viết..."
                           value="<?= htmlspecialchars($tuKhoa) ?>">
                </div>

                <div class="col-auto">
                    <button type="submit" class="btn btn-search">
                        <i class="bi bi-search me-1"></i>
                        Tìm kiếm
                    </button>

                    <a href="/TiMiShop/index.php?url=BaiViet/index"
                       class="btn btn-reset">
                        Làm mới
                    </a>
                </div>

            </form>
        </div>
    </div>

    <!-- Danh sách -->
    <div class="card">

        <div class="card-header bg-white">
            <h5 class="mb-0 fw-bold">Danh sách bài viết</h5>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead>
                        <tr>
                            <th class="text-center">Mã</th>
                            <th>Hình ảnh</th>
                            <th>Tiêu đề</th>
                            <th>Loại</th>
                            <th>Ngày tạo</th>
                            <th class="text-center">Trạng thái</th>
                            <th class="text-center">Thao tác</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($danhSach)): ?>

                            <?php foreach ($danhSach as $bv): ?>

                                <tr>

                                    <td class="text-center">
                                        <?= $bv["maBV"] ?>
                                    </td>

                                    <td>
                                        <?php if (!empty($bv["hinhAnh"])): ?>

                                            <img
                                                src="/TiMiShop/<?= htmlspecialchars($bv["hinhAnh"]) ?>"
                                                class="article-image"
                                                alt="Ảnh bài viết"
                                                style="width: 65px; height: 65px; object-fit: cover; border-radius: 8px;"
                                            >

                                        <?php else: ?>

                                            <span class="text-muted small">
                                                Không có ảnh
                                            </span>

                                        <?php endif; ?>
                                    </td>

                                    <td style="min-width: 200px;">

                                        <div class="article-title">
                                            <?= htmlspecialchars($bv["tieuDe"]) ?>
                                        </div>

                                        <div class="article-description">
                                            <?= htmlspecialchars($bv["moTaNgan"] ?? "") ?>
                                        </div>

                                    </td>

                                    <td>
                                        <?php if ($bv["loai"] == "tin_tuc"): ?>

                                            <span class="badge bg-info">
                                                Tin tức
                                            </span>

                                        <?php else: ?>

                                            <span class="badge bg-primary">
                                                Bài viết
                                            </span>

                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <?= date("d/m/Y", strtotime($bv["ngayTao"])) ?>
                                    </td>

                                    <td class="text-center">

                                        <?php if ($bv["trangThai"] == "hien"): ?>

                                            <span class="badge bg-success">
                                                Đang hiển thị
                                            </span>

                                        <?php else: ?>

                                            <span class="badge bg-secondary">
                                                Đang ẩn
                                            </span>

                                        <?php endif; ?>

                                    </td>

                                    <td class="text-center" style="min-width: 150px;">

                                        <!-- Sửa -->
                                        <a href="/TiMiShop/index.php?url=BaiViet/sua/<?= $bv["maBV"] ?>"
                                           class="action-btn btn-edit"
                                           title="Sửa">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <!-- Ẩn / hiện -->
                                        <a href="/TiMiShop/index.php?url=BaiViet/doiTrangThai/<?= $bv["maBV"] ?>"
                                        class="action-btn btn-toggle"
                                        onclick="return confirm('Bạn có chắc chắn muốn ẩn/hiện bài viết này không?')"
                                        title="Ẩn/hiện">
                                            <i class="bi bi-eye"></i>
                                        </a>

                                        <!-- Xóa -->
                                        <a href="/TiMiShop/index.php?url=BaiViet/xoa/<?= $bv["maBV"] ?>"
                                           class="action-btn btn-delete"
                                           onclick="return confirm('Bạn có chắc chắn muốn xóa bài viết này không?')"
                                           title="Xóa">
                                            <i class="bi bi-trash"></i>
                                        </a>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="7" class="text-center empty-data">
                                    <i class="bi bi-file-earmark-text"></i>
                                    Không tìm thấy bài viết nào.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>
        </div>

    </div>

</div>
