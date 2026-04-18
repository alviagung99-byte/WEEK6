<?php
class Motor {
    public function maju() {
        echo "Motor bergerkan maju ";
    }

    public function berhenti() {
        echo "Motor Berhenti ";
    }

    public function belok($arah) {
        echo "Motor berbelok ke " . $arah;
    }
}

$myCar = new Motor();

$myCar->maju();
$myCar->berhenti();
$myCar->belok("kanan");
?>