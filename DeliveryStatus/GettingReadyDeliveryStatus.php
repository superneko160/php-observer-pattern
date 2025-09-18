<?php
require_once __DIR__ . '/DeliveryStatus.php';

// 準備中ステータス
class GettingReadyDeliveryStatus implements DeliveryStatus {
    private string $status = '準備中';

    public function __toString(): string {
        return $this->status;
    }
}
