<?php


/**
 * Adds a toast notification message to the session storage.
 * @param string $message
 * @param string $type
 * @return void
 */
function addToastNotification(string $message, string $type = "success"): void  {
    $_SESSION['flash'][$type] = $message;
}