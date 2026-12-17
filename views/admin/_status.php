<?php
// Small helper used by problem views.
if (!function_exists('problem_badge')) {
    function problem_badge(string $s): string
    {
        $map = ['new' => ['New', 'primary'], 'in_progress' => ['Working on it', 'secondary'], 'fixed' => ['Fixed', 'outline'], 'rejected' => ['Not taken up', 'destructive']];
        [$t, $v] = $map[$s] ?? [$s, 'secondary'];
        return '<span class="badge" data-variant="' . $v . '">' . e($t) . '</span>';
    }
}
