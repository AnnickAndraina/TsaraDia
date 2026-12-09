<?php

if (!function_exists('h')) {
  function h($value): string {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
  }
}

function flash_set(string $type, string $message): void {
  $_SESSION['_flash'][] = ['type' => $type, 'message' => $message];
}

function flash_pull(): array {
  $messages = $_SESSION['_flash'] ?? [];
  unset($_SESSION['_flash']);
  return is_array($messages) ? $messages : [];
}

function csrf_field(): string {
  if (empty($_SESSION['_csrf_token'])) {
    $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
  }

  return '<input type="hidden" name="_csrf_token" value="' . h($_SESSION['_csrf_token']) . '">';
}

function csrf_valid(): bool {
  $token = $_POST['_csrf_token'] ?? '';
  $sessionToken = $_SESSION['_csrf_token'] ?? '';

  return is_string($token)
    && is_string($sessionToken)
    && $token !== ''
    && hash_equals($sessionToken, $token);
}

function ar($amount): string {
  return number_format((float)$amount, 0, ',', ' ') . ' Ar';
}

function fdate($date): string {
  $date = (string)($date ?? '');
  $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $date);

  return $parsed ? $parsed->format('d/m/Y') : $date;
}

function fheure($time): string {
  return substr((string)($time ?? ''), 0, 5);
}

function list_url(string $path, array $params = [], array $merge = []): string {
  $query = array_filter(
    array_merge($params, $merge),
    static fn($value) => $value !== '' && $value !== null
  );

  return $path . ($query ? '?' . http_build_query($query) : '');
}

function sort_th(
  string $label,
  string $key,
  string $path,
  array $params,
  string $sort,
  string $order,
  string $class = ''
): string {
  $nextOrder = ($sort === $key && $order === 'asc') ? 'desc' : 'asc';
  $ariaSort = $sort === $key ? ($order === 'asc' ? 'ascending' : 'descending') : 'none';
  $arrow = $sort === $key ? ($order === 'asc' ? ' ▲' : ' ▼') : '';
  $classAttribute = $class !== '' ? ' class="' . h($class) . '"' : '';

  return '<th scope="col"' . $classAttribute . ' aria-sort="' . $ariaSort . '">'
    . '<a href="' . h(list_url($path, $params, ['tri' => $key, 'ordre' => $nextOrder, 'page' => 1]))
    . '" class="th-sort">' . h($label . $arrow) . '</a></th>';
}
