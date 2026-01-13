<?php
function tableExists(PDO $pdo, string $table): bool {
    $stmt = $pdo->prepare("SHOW TABLES LIKE ?");
    $stmt->execute([$table]);
    return (bool)$stmt->fetchColumn();
}

function safeCount(PDO $pdo, string $table, string $where = ''): int {
    if (!tableExists($pdo, $table)) return 0;
    $sql = "SELECT COUNT(*) FROM `$table`";
    if ($where) $sql .= " WHERE $where";
    return (int)$pdo->query($sql)->fetchColumn();
}

function safeSum(PDO $pdo, string $table, string $field, string $where = ''): float {
    if (!tableExists($pdo, $table)) return 0;
    $sql = "SELECT COALESCE(SUM($field),0) FROM `$table`";
    if ($where) $sql .= " WHERE $where";
    return (float)$pdo->query($sql)->fetchColumn();
}
?>