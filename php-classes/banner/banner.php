<?php
class Banner {
    private $msg;
    private $level;

    // assign each banner a message and alert severity level
    public function __construct($msg, $level = "alert-primary") {
        $this->msg = $msg;
        $this->level = $level;
    }

    // sanitise and return the created banner
    public function __toString() {
        $text = htmlspecialchars($this->msg);
        return "<div class='alert {$this->level}' role='alert'>$text</div>";
    }
}
?>