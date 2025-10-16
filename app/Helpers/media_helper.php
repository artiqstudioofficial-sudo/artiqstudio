<?php 

use Config\Database;
use Config\Services;

function escapeField($val) {
    $db = Database::connect();

    return $db->escape($val);
}

function getFileExtension($file) {
    return strtolower(pathinfo($file, PATHINFO_EXTENSION));
}

function checkFileSize($size) {
    $maxFileSize = 10 * 1024 * 1024; // 10MB

    if($size > $maxFileSize) {
        return true;
    }

    return false;
}

function compressImg($file) {
    $img = Services::image();

    return $img->withFile($file)->save($file, 50);
}

function checkFile($file) {
    $allowedFileType = ["jpg", "png", "jpeg", "gif"];
    $fileType = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    if (!in_array($fileType, $allowedFileType)) {
        return true;
    }
    return false;
}