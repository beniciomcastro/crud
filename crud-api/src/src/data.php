<?php

function loadData(string $dataFile): array
{
    if (!file_exists($dataFile)) {
        return ['nextId' => 1, 'users' => []];
    }

    $data = json_decode(file_get_contents($dataFile), true);
    return is_array($data) ? $data : ['nextId' => 1, 'users' => []];
}

function saveData(string $dataFile, array $data): void
{
    file_put_contents(
        $dataFile,
        json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
        LOCK_EX
    );
}

function insertUser(string $dataFile, array $user): array
{
    $data = loadData($dataFile);
    $user['id'] = $data['nextId'];
    $data['nextId']++;
    $data['users'][] = $user;
    saveData($dataFile, $data);
    return $user;
}

function updateUser(string $dataFile, int $id, array $fields): ?array
{
    $data = loadData($dataFile);
    foreach ($data['users'] as $index => $user) {
        if ($user['id'] === $id) {
            $data['users'][$index] = array_merge($user, $fields, ['id' => $id]);
            saveData($dataFile, $data);
            return $data['users'][$index];
        }
    }
    return null;
}

function deleteUserById(string $dataFile, int $id): ?array
{
    $data = loadData($dataFile);
    foreach ($data['users'] as $index => $user) {
        if ($user['id'] === $id) {
            array_splice($data['users'], $index, 1);
            saveData($dataFile, $data);
            return $user;
        }
    }
    return null;
}
