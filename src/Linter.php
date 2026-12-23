<?php
declare(strict_types=1);
namespace TsvLint;

final class Linter
{
    /** @param array<string, array{type?:string, required?:bool, enum?:list<string>}> $schema column name => rule */
    public function __construct(private array $schema) {}

    /** @return list<string> problems, each prefixed with its 1-based line number */
    public function lintString(string $tsv): array
    {
        $lines = preg_split('/\r?\n/', rtrim($tsv, "\r\n")) ?: [];
        $head = explode("\t", (string) array_shift($lines));
        $errs = [];
        foreach (array_keys($this->schema) as $col) {
            if (!in_array($col, $head, true)) { $errs[] = "line 1: missing column '$col'"; }
        }
        foreach ($lines as $i => $line) {
            $n = $i + 2;
            $cells = explode("\t", $line);
            if (count($cells) !== count($head)) { $errs[] = "line $n: expected " . count($head) . ' cells, got ' . count($cells); continue; }
            $row = array_combine($head, $cells);
            foreach ($this->schema as $col => $rule) {
                $v = $row[$col] ?? '';
                if ($v === '') { if (!empty($rule['required'])) { $errs[] = "line $n: '$col' is required"; } continue; }
                $type = $rule['type'] ?? 'string';
                if ($type === 'int' && !preg_match('/^-?[0-9]+$/', $v)) { $errs[] = "line $n: '$col' is not an integer: $v"; }
                if ($type === 'float' && !is_numeric($v)) { $errs[] = "line $n: '$col' is not a number: $v"; }
                if ($type === 'date' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $v)) { $errs[] = "line $n: '$col' is not YYYY-MM-DD: $v"; }
                if (isset($rule['enum']) && !in_array($v, $rule['enum'], true)) { $errs[] = "line $n: '$col' not in allowed values: $v"; }
            }
        }
        return $errs;
    }
}
