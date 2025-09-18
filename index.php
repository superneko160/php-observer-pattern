<?php
require_once __DIR__ . '/DeliveryStatus/GettingReadyDeliveryStatus.php';
require_once __DIR__ . '/DeliveryStatus/ReadyForShipmentDeliveryStatus.php';
require_once __DIR__ . '/DeliveryStatus/TransportingDeliveryStatus.php';
require_once __DIR__ . '/DeliveryStatus/DeliveredDeliveryStatus.php';
require_once __DIR__ . '/Observer/AppNotifier.php';
require_once __DIR__ . '/Observer/EmailNotifier.php';
require_once __DIR__ . '/Subject/DeliveryTracker.php';

// 配送通知システムを担うオブジェクトの生成
$deliveryTracker = new DeliveryTracker();

// 各配送方法を設定
$deliveryTracker->addObserver(new AppNotifier());
$deliveryTracker->addObserver(new EmailNotifier());

// 配送ステータスを「準備中」に更新
$deliveryTracker->setDeliveryStatus(new GettingReadyDeliveryStatus());

echo "-------\n";
sleep(2);

// 配送ステータスを「配達可能」に更新
$deliveryTracker->setDeliveryStatus(new ReadyForShipmentDeliveryStatus());

echo "-------\n";
sleep(2);

// 配送ステータスを「配達中」に更新
$deliveryTracker->setDeliveryStatus(new TransportingDeliveryStatus());

echo "-------\n";
sleep(2);

// 配送ステータスを「配達完了」に更新
$deliveryTracker->setDeliveryStatus(new DeliveredDeliveryStatus());
