<?php

namespace Hubleto\App\Custom\IpInfoTest;

class Controller {

    public function showFormAndResult() {
        // Получаем IP из формы, если есть
        $ip = $_POST['ip'] ?? null;

        $data = null;   // сюда будем класть данные API
        $error = null;  // сюда ошибки
        $favoritesModel = new FavoriteIPs();

        if ($ip) {
            // Проверяем валидность IP
            if (filter_var($ip, FILTER_VALIDATE_IP)) {
                // Запрашиваем данные с API
                $response = file_get_contents("http://ip-api.com/json/$ip");
                
                if ($response !== false) {
                    $data = json_decode($response, true);

                    // Если нажата кнопка "Add to favorites"
                    if (isset($_POST['add_favorite'])) {
                        $favoritesModel->add($data);
                    }

                } else {
                    $error = "We couldn't receive an IP";
                }
            } else {
                $error = "This is not a valid IP";
            }
        }

        // Получаем все сохранённые IP
        $favorites = $favoritesModel->getAll();

        // Подключаем view
        require __DIR__ . '/views/index.php';
    }
}
