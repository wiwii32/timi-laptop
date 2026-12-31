
<?php

class App
{
    protected $controller = "DanhMucController";
    protected $method = "index";
    protected $params = [];

    public function __construct()
    {
        // 1. Lấy URL từ trình duyệt
        $url = $this->parseURL();

        // 2. Xác định controller
        if (isset($url[0]) && $url[0] !== "") {
            $tenController = $url[0] . "Controller";

            $duongDanController = __DIR__
                . "/../Controller/"
                . $tenController
                . ".php";

            if (!file_exists($duongDanController)) {
                die(
                    "Không tìm thấy controller: "
                    . htmlspecialchars($tenController, ENT_QUOTES, "UTF-8")
                );
            }

            $this->controller = $tenController;

            unset($url[0]);
        }

        // 3. Nạp file controller
        $duongDanController = __DIR__
            . "/../Controller/"
            . $this->controller
            . ".php";

        require_once $duongDanController;

        // 4. Khởi tạo đối tượng controller
        if (!class_exists($this->controller)) {
            die(
                "Không tìm thấy class: "
                . htmlspecialchars($this->controller, ENT_QUOTES, "UTF-8")
            );
        }

        $this->controller = new $this->controller();

        // 5. Xác định method
        if (isset($url[1]) && $url[1] !== "") {
            $tenMethod = $url[1];

            if (!method_exists($this->controller, $tenMethod)) {
                die(
                    "Không tìm thấy method: "
                    . htmlspecialchars($tenMethod, ENT_QUOTES, "UTF-8")
                );
            }

            $this->method = $tenMethod;

            unset($url[1]);
        }

        // 6. Lấy các tham số còn lại trên URL
        $this->params = $url
            ? array_values($url)
            : [];

        // 7. Gọi method và truyền tham số
        call_user_func_array(
            [$this->controller, $this->method],
            $this->params
        );
    }

    // Đọc URL từ tham số GET
    private function parseURL()
    {
        if (isset($_GET["url"]) && $_GET["url"] !== "") {
            $url = trim($_GET["url"], "/");

            return explode("/", $url);
        }

        return [];
    }
}
