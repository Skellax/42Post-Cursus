<?php

enum LoggerStatus {
    case INFO;
    case WARNING;
    case ERROR;
    case DEBUG;
    case FATAL;
    case TRACE;
}

 function getLabel(LoggerStatus $level): string {
    return match($level) {
        LoggerStatus::INFO => "info",
        LoggerStatus::WARNING => "warning",
        LoggerStatus::ERROR => "error",
        LoggerStatus::DEBUG => "debug",
        LoggerStatus::FATAL => "fatal",
        LoggerStatus::TRACE => "trace",
    };
}