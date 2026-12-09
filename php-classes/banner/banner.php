<?php
    class Banner {
        private $msg;

        public function __construct($msg) {
            $this->msg = $msg;
        }

        public function __toString() {
            $text = htmlspecialchars($this->msg);
            return "<div class='alert-primary' role='alert'>$text</div>";
        }
    }
?>