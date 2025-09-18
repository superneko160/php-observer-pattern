<?php
require_once __DIR__ . '/../DeliveryStatus/DeliveryStatus.php';

// Observer
interface DeliveryObserver {
    function update(DeliveryStatus $status);
}
