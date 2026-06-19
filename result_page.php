<?php
include_once "page.php";

class ResultPage extends Page {
    public function __construct() {
        parent::__construct("投票结果");
    }

    public function DisplayContent() {
        echo $this->data["username"] . " : " . $this->data["content"];
    }
}