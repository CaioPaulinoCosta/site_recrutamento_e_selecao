<?php
require_once("templates/header.php");
?>

<div class="index-default">
<?php include('templates/index/index_default.php')?>
</div>

<div class="min-width-576-98">
<?php include('templates/index/index_576px.php')?>
</div>

<div class="min-width-768">
<?php include('templates/index/index_768px.php')?>
</div>

<div class="min-width-992">
<?php include('templates/index/index_992px.php')?>
</div>

<?php
require_once("templates/footer.php");
?>