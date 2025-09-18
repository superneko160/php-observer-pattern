<?php
require_once __DIR__ . '/DeliverySubject.php';
require_once __DIR__ . '/../Observer/DeliveryObserver.php';
require_once __DIR__ . '/../DeliveryStatus/DeliveryStatus.php';

// ConcreteSubject
final class DeliveryTracker implements DeliverySubject {
    private array $observers = [];
    private DeliveryStatus $deliveryStatus;

    public function setDeliveryStatus(DeliveryStatus $status): void {
        $this->deliveryStatus = $status;
        $this->notifyObservers();
    }

    public function notifyObservers(): void {
        foreach ($this->observers as $observer) {
            $observer->update($this->deliveryStatus);
        }
    }

    public function addObserver(DeliveryObserver $observer): void {
        $this->observers[] = $observer;
    }
}
