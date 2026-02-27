<?php
declare(strict_types=1);

require_once __DIR__ . '/../db.php';

/**
 * @return list<array<string, mixed>>
 */
function getAllOrders(): array
{
    return getDB()
        ->query('SELECT * FROM assignment_orders ORDER BY created_at DESC')
        ->fetchAll();
}

/**
 * @return array<string, mixed>|null
 */
function findOrderById(int $id): ?array
{
    $stmt = getDB()->prepare('SELECT * FROM assignment_orders WHERE id = :id');
    $stmt->execute([':id' => $id]);

    $row = $stmt->fetch();

    return $row === false ? null : $row;
}

/**
 * @return array<string, string>
 */
function collectOrderInput(array $source): array
{
    return [
        'order_date' => trim((string) ($source['order_date'] ?? '')),
        'order_number' => trim((string) ($source['order_number'] ?? '')),
        'order_year' => trim((string) ($source['order_year'] ?? '')),
        'district' => trim((string) ($source['district'] ?? '')),
        'teacher' => trim((string) ($source['teacher'] ?? '')),
        'school' => trim((string) ($source['school'] ?? '')),
        'conforme_name' => trim((string) ($source['conforme_name'] ?? '')),
    ];
}

/**
 * @param array<string, string> $input
 * @return list<string>
 */
function validateOrderInput(array $input): array
{
    $errors = [];

    if ($input['order_date'] === '') {
        $errors[] = 'Date is required.';
    }

    if ($input['order_number'] === '') {
        $errors[] = 'Order number is required.';
    }

    if ($input['order_year'] === '' || !ctype_digit($input['order_year']) || strlen($input['order_year']) !== 4) {
        $errors[] = 'A valid 4-digit year is required.';
    }

    if ($input['district'] === '') {
        $errors[] = 'District is required.';
    }

    if ($input['teacher'] === '') {
        $errors[] = 'Teacher name is required.';
    }

    if ($input['school'] === '') {
        $errors[] = 'School is required.';
    }

    if ($input['conforme_name'] === '') {
        $errors[] = 'Conforme name is required.';
    }

    return $errors;
}

/**
 * @param array<string, string> $input
 */
function createOrder(array $input): int
{
    $stmt = getDB()->prepare(
        'INSERT INTO assignment_orders
            (order_date, order_number, order_year, district, teacher, school, conforme_name)
         VALUES
            (:order_date, :order_number, :order_year, :district, :teacher, :school, :conforme_name)'
    );

    $stmt->execute([
        ':order_date' => $input['order_date'],
        ':order_number' => $input['order_number'],
        ':order_year' => $input['order_year'],
        ':district' => $input['district'],
        ':teacher' => $input['teacher'],
        ':school' => $input['school'],
        ':conforme_name' => $input['conforme_name'],
    ]);

    return (int) getDB()->lastInsertId();
}
