<?php
    function showErrorInfos(): void
    {
        echo "error_reporting: " . ini_get("error_reporting") . "<br>";
        echo "display_errors: " . ini_get("display_errors") . "<br>";
        echo "log_errors: " . ini_get("log_errors") . "<br>";
        echo "error_log: " . ini_get("error_log");
    }
