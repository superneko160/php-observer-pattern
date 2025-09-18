<?php
require_once __DIR__ . '/../Observer/DeliveryObserver.php';

// Subject
interface DeliverySubject {
    function notifyObservers();
    function addObserver(DeliveryObserver $observer);
}
