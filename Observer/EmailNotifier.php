<?php
require_once __DIR__ . '/DeliveryObserver.php';
require_once __DIR__ . '/../DeliveryStatus/DeliveryStatus.php';

// ConcreteObserver
// Eメールで通知
final class EmailNotifier implements DeliveryObserver {
    public function update(DeliveryStatus $status): void {
        $datetime = date('Y/m/d H:i:s');
        echo "{$datetime} [Eメール通知]配送ステータスが更新されました: {$status}\n";
    }
}
