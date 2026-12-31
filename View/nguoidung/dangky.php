<!DOCTYPE html>
<html lang="vi">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Đăng ký - TiMi Shop</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

</head>

<body class="bg-light">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-md-6 col-lg-5">

                <div class="card shadow-sm mt-5">

                    <div class="card-body p-4">

                        <h3 class="text-center mb-4">
                            Đăng ký tài khoản
                        </h3>

                        <form
                            action="/TiMiShop/index.php?url=NguoiDung/xuLyDangKy"
                            method="POST"
                        >

                            <!-- HỌ TÊN -->

                            <div class="mb-3">

                                <label class="form-label">
                                    Họ tên
                                </label>

                                <input
                                    type="text"
                                    name="hoTen"
                                    class="form-control"
                                    required
                                >

                            </div>


                            <!-- EMAIL -->

                            <div class="mb-3">

                                <label class="form-label">
                                    Email
                                </label>

                                <input
                                    type="email"
                                    name="email"
                                    class="form-control"
                                    required
                                >

                            </div>


                            <!-- MẬT KHẨU -->

                            <div class="mb-3">

                                <label class="form-label">
                                    Mật khẩu
                                </label>

                                <input
                                    type="password"
                                    name="matKhau"
                                    class="form-control"
                                    minlength="6"
                                    required
                                >

                            </div>


                            <!-- SỐ ĐIỆN THOẠI -->

                            <div class="mb-3">

                                <label class="form-label">
                                    Số điện thoại
                                </label>

                                <input
                                    type="text"
                                    name="sdt"
                                    class="form-control"
                                >

                            </div>


                            <!-- ĐỊA CHỈ -->

                            <div class="mb-3">

                                <label class="form-label">
                                    Địa chỉ
                                </label>

                                <input
                                    type="text"
                                    name="diaChi"
                                    class="form-control"
                                >

                            </div>


                            <button
                                type="submit"
                                class="btn btn-primary w-100"
                            >
                                Đăng ký
                            </button>

                        </form>


                        <div class="text-center mt-3">

                            <span class="text-muted">
                                Đã có tài khoản?
                            </span>

                            <a
                                href="/TiMiShop/index.php?url=NguoiDung/login"
                            >
                                Đăng nhập
                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</body>

</html>
