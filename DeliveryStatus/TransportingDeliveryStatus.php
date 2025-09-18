<?php
require_once __DIR__ . '/DeliveryStatus.php';

// 配達中ステータス
class TransportingDeliveryStatus implements DeliveryStatus {
    private string $status = '配達中';

    public function __toString(): string {
        return $this->status;
    }
}
