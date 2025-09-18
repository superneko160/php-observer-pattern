<?php
require_once __DIR__ . '/DeliveryStatus.php';

// 配達可能ステータス
class ReadyForShipmentDeliveryStatus implements DeliveryStatus {
    private string $status = '配達可能（準備完了）';

    public function __toString(): string {
        return $this->status;
    }
}
