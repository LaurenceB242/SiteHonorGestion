<?php
header('Content-Type: application/json');
require_once 'config.php';

$action = $_POST['action'] ?? '';

switch ($action) {
    case 'login':
        $inputPassword = $_POST['password'] ?? '';
        // Exemple sécurisé : comparez toujours avec password_verify
        // Pour l'instant, on garde votre logique simple
        echo json_encode(['success' => ($inputPassword === "HonorHG")]);
        break;

    case 'get_data':
        $stock = $pdo->query("SELECT * FROM stock ORDER BY name ASC")->fetchAll();
        $finance = $pdo->query("SELECT * FROM finances WHERE id = 1")->fetch();
        echo json_encode([
            'stock' => $stock,
            'balance' => $finance['balance'],
            'initialBalance' => $finance['initial_balance']
        ]);
        break;

    case 'update_stock':
        $name = $_POST['name'] ?? '';
        $qty = (int)($_POST['quantity'] ?? 0);
        
        $stmt = $pdo->prepare("SELECT id, quantity FROM stock WHERE name = ?");
        $stmt->execute([$name]);
        $item = $stmt->fetch();

        if ($item) {
            $update = $pdo->prepare("UPDATE stock SET quantity = quantity + ? WHERE id = ?");
            $update->execute([$qty, $item['id']]);
        } else if ($qty > 0) {
            $insert = $pdo->prepare("INSERT INTO stock (name, quantity) VALUES (?, ?)");
            $insert->execute([$name, $qty]);
        }
        echo json_encode(['success' => true]);
        break;

    case 'delete_item':
        $id = $_POST['id'] ?? 0;
        $stmt = $pdo->prepare("DELETE FROM stock WHERE id = ?");
        $stmt->execute([$id]);
        echo json_encode(['success' => true]);
        break;

    case 'update_finance':
        $expense = (float)($_POST['expense'] ?? 0);
        $income = (float)($_POST['income'] ?? 0);
        
        $update = $pdo->prepare("UPDATE finances SET balance = balance + ? - ? WHERE id = 1");
        $update->execute([$income, $expense]);
        
        $newBalance = $pdo->query("SELECT balance FROM finances WHERE id = 1")->fetchColumn();
        echo json_encode(['success' => true, 'newBalance' => $newBalance]);
        break;

    case 'set_initial':
        $amount = (float)($_POST['amount'] ?? 0);
        $update = $pdo->prepare("UPDATE finances SET initial_balance = ?, balance = ? WHERE id = 1");
        $update->execute([$amount, $amount]);
        echo json_encode(['success' => true]);
        break;

    default:
        echo json_encode(['error' => 'Action invalide']);
        break;
}