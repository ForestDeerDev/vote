<?php
include_once 'result_page.php';

$page = new ResultPage();
$page->set("username", $_POST["username"]);
$page->set("content", $_POST["content"]);

$page->Display();
