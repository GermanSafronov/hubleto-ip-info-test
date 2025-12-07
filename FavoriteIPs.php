<?php

namespace Hubleto\App\Custom\IpInfoTest;

class FavoriteIPs {

    private $file;

    public function __construct() {
        $this->file = __DIR__ . '/favorites.json';
        if (!file_exists($this->file)) {
            file_put_contents($this->file, json_encode([]));
        }
    }

    public function add(array $data) {
        $favorites = $this->getAll();
        $favorites[] = $data;
        file_put_contents($this->file, json_encode($favorites));
    }

    public function getAll(): array {
        $json = file_get_contents($this->file);
        return json_decode($json, true) ?? [];
    }
}
