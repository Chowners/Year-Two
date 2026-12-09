<?php
class Banner {
    private $msg;
    private $level;

    public function __construct($msg, $level = "alert-primary") {
        $this->msg = $msg;
        $this->level = $level;
    }

    public function __toString() {
        $text = htmlspecialchars($this->msg);
        return "<div class='alert {$this->level}' role='alert'>$text</div>";
    }
}
?>