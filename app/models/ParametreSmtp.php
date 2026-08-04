<?php

namespace App\Models;

use App\Core\Model;

class ParametreSmtp extends Model
{
    public function get(): ?array
    {
        $stmt = $this->pdo->query("SELECT * FROM parametres_smtp WHERE id = 1");
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function update(array $data): bool
    {
        if (!empty($data['smtp_pass'])) {
            $stmt = $this->pdo->prepare(
                "UPDATE parametres_smtp SET smtp_host=?, smtp_port=?, smtp_user=?, smtp_pass=?, smtp_from_name=?, date_modification=NOW() WHERE id=1"
            );
            return $stmt->execute([$data['smtp_host'], $data['smtp_port'], $data['smtp_user'], $data['smtp_pass'], $data['smtp_from_name']]);
        }
        $stmt = $this->pdo->prepare(
            "UPDATE parametres_smtp SET smtp_host=?, smtp_port=?, smtp_user=?, smtp_from_name=?, date_modification=NOW() WHERE id=1"
        );
        return $stmt->execute([$data['smtp_host'], $data['smtp_port'], $data['smtp_user'], $data['smtp_from_name']]);
    }
}