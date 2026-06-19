<?php
require 'vote_page.php';

$page = new VotePage();
$page->set("username", $_POST["username"]);
$page->Display();