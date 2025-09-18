<?php
require_once __DIR__ . '/DeliveryStatus.php';

// 配達完了ステータス
class DeliveredDeliveryStatus implements DeliveryStatus {
    private string $status = '配達完了（配達済み）';

    public function __toString(): string {
        return $this->status;
    }
}
