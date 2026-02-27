<?php
declare(strict_types=1);

/**
 * Run a command and capture stdout/stderr and exit code.
 *
 * @param list<string> $command
 * @return array{exit:int,output:string,error?:string}
 */
function runCommand(array $command): array
{
    if (function_exists('proc_open')) {
        $descriptorSpec = [
            0 => ['pipe', 'r'],
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w'],
        ];

        $process = @proc_open($command, $descriptorSpec, $pipes);
        if (!is_resource($process)) {
            return ['exit' => 1, 'output' => '', 'error' => 'Failed to start process with proc_open().'];
        }

        fclose($pipes[0]);

        $stdout = stream_get_contents($pipes[1]);
        $stderr = stream_get_contents($pipes[2]);

        fclose($pipes[1]);
        fclose($pipes[2]);

        $exitCode = proc_close($process);

        return [
            'exit' => is_int($exitCode) ? $exitCode : 1,
            'output' => trim((string) $stdout . ((string) $stderr !== '' ? PHP_EOL . (string) $stderr : '')),
        ];
    }

    if (!function_exists('shell_exec')) {
        return ['exit' => 1, 'output' => '', 'error' => 'Both proc_open() and shell_exec() are unavailable.'];
    }

    $escaped = array_map('escapeshellarg', $command);
    $cmd = implode(' ', $escaped) . ' 2>&1';
    $output = shell_exec($cmd);

    return ['exit' => 0, 'output' => trim((string) $output)];
}

/**
 * @return list<list<string>>
 */
function pythonCandidates(): array
{
    if (stripos(PHP_OS_FAMILY, 'Windows') === 0) {
        return [
            ['py', '-3'],
            ['python'],
            ['python3'],
        ];
    }

    return [
        ['python3'],
        ['python'],
    ];
}

/**
 * @return list<string>|null
 */
function resolvePythonWithPypdf(): ?array
{
    foreach (pythonCandidates() as $candidate) {
        $probe = array_merge($candidate, ['-c', 'import pypdf; print("OK")']);
        $result = runCommand($probe);

        if (($result['exit'] ?? 1) === 0) {
            return $candidate;
        }
    }

    return null;
}

/**
 * @param array<string, string> $fields
 * @return array{ok:bool,output:string,pdf_path?:string,error?:string}
 */
function generatePdfFromTemplate(string $templatePath, string $scriptPath, array $fields, string $prefix = 'ao'): array
{
    if (!is_file($templatePath)) {
        return ['ok' => false, 'output' => '', 'error' => 'Template PDF not found.'];
    }

    if (!is_file($scriptPath)) {
        return ['ok' => false, 'output' => '', 'error' => 'Python fill script not found.'];
    }

    $python = resolvePythonWithPypdf();
    if ($python === null) {
        return [
            'ok' => false,
            'output' => '',
            'error' => "Python with pypdf is not available. Install with: python -m pip install pypdf",
        ];
    }

    try {
        $json = json_encode($fields, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR);
    } catch (JsonException $exception) {
        return ['ok' => false, 'output' => '', 'error' => 'Failed to encode fields: ' . $exception->getMessage()];
    }

    $tempBase = sys_get_temp_dir() . DIRECTORY_SEPARATOR . $prefix . '_' . uniqid('', true);
    $jsonPath = $tempBase . '.json';
    $pdfPath = $tempBase . '.pdf';

    if (file_put_contents($jsonPath, $json, LOCK_EX) === false) {
        return ['ok' => false, 'output' => '', 'error' => 'Failed to write temporary JSON file.'];
    }

    $result = runCommand(array_merge($python, [
        $scriptPath,
        $templatePath,
        $pdfPath,
        $jsonPath,
    ]));

    @unlink($jsonPath);

    if (($result['exit'] ?? 1) !== 0) {
        @unlink($pdfPath);
        return ['ok' => false, 'output' => $result['output'] ?? '', 'error' => 'PDF generation process failed.'];
    }

    if (!is_file($pdfPath) || filesize($pdfPath) === 0) {
        @unlink($pdfPath);
        return ['ok' => false, 'output' => $result['output'] ?? '', 'error' => 'Generated PDF file is empty.'];
    }

    return ['ok' => true, 'output' => $result['output'] ?? '', 'pdf_path' => $pdfPath];
}
