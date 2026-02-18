<?php

namespace Core\Enums;

enum LogType: string
{
    case INFO = 'info';
    case WARNING = 'warning';
    case ERROR = 'error';
}
