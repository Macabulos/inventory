<?php
require_once '../connection/auth.php';

logout();
echo json_encode(['success' => true]);
?>