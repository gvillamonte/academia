<?php

session_start();
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['academy_cart']) || !is_array($_SESSION['academy_cart'])) {
    $_SESSION['academy_cart'] = [];
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$courseId = isset($_POST['course_id']) ? (int) $_POST['course_id'] : (isset($_GET['course_id']) ? (int) $_GET['course_id'] : 0);

if ($action === 'add' && $courseId > 0) {
    if (!in_array($courseId, $_SESSION['academy_cart'], true)) {
        $_SESSION['academy_cart'][] = $courseId;
        echo json_encode([
            'ok' => true,
            'added' => true,
            'count' => count($_SESSION['academy_cart']),
            'message' => 'Curso agregado al carrito de compras.',
        ]);
        exit;
    }
    echo json_encode([
        'ok' => true,
        'added' => false,
        'count' => count($_SESSION['academy_cart']),
        'message' => 'Este curso ya se encuentra en tu carrito.',
    ]);
    exit;
}

if ($action === 'remove' && $courseId > 0) {
    $_SESSION['academy_cart'] = array_values(array_filter(
        $_SESSION['academy_cart'],
        static fn ($id) => (int) $id !== $courseId
    ));
    echo json_encode([
        'ok' => true,
        'count' => count($_SESSION['academy_cart']),
        'message' => 'Curso eliminado del carrito.',
    ]);
    exit;
}

if ($action === 'clear') {
    $_SESSION['academy_cart'] = [];
    echo json_encode([
        'ok' => true,
        'count' => 0,
        'message' => 'Carrito vaciado.',
    ]);
    exit;
}

echo json_encode([
    'ok' => false,
    'count' => count($_SESSION['academy_cart']),
    'message' => 'Acción no válida.',
]);
