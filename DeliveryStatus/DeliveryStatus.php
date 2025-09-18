<?php

interface DeliveryStatus {
    // マジックメソッドの実装強制は一般的ではないので、実際は独自メソッドを宣言すべき
    function __toString();
}
