<?php
use Core\Enums\LogType;
use Core\Logger;
?>
<h2 class="text-xl">Users</h2>
<?php listUsers(); ?>
<h2 class="text-xl">Logs</h2>
<div>
    <?php echo nl2br(Logger::getLogs(LogType::INFO)); ?>
</div>
