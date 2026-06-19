<?php
include_once "page.php";

class VotePage extends Page {
    public $username = "";
    
    public function __construct() {
        parent::__construct("谁能获得世界杯冠军？");
    }

    public function DisplayContent() {
        ?>
        <form action="result.php" method="post">
            <input type="hidden" name="username" value="<?php echo $this->data['username']; ?>">
            <div>
                <label><input type="radio" name="content" value="中国">中国</label>
                <label><input type="radio" name="content" value="美国">美国</label>
                <label><input type="radio" name="content" value="巴西">巴西</label>
                <label><input type="radio" name="content" value="意大利">意大利</label>
                <label><input type="radio" name="content" value="英国">英国</label>
                <label><input type="radio" name="content" value="德国">德国</label>
                <label><input type="radio" name="content" value="法国">法国</label>
            </div>
            <br />
            <button type="submit">确定</button>
        </form>
        <?php
    }
}