<?php

require __DIR__ . '/vendor/autoload.php';

use Symfony\Component\Process\Process;

$python = __DIR__ . '/.venv/Scripts/python.exe';

$pythonCode = '
import sys
from ortools.sat.python import cp_model

print("PYTHON:", sys.executable)
print("OR-TOOLS: siap")
';

echo "====================================\n";
echo "PENGUJIAN PYTHON MELALUI LARAVEL\n";
echo "====================================\n";

echo "Lokasi Python: " . $python . "\n";
echo "File Python ditemukan: " . (file_exists($python) ? "YA" : "TIDAK") . "\n\n";

$tests = [
    'Pengujian normal' => null,
    'Pengujian PYTHONHASHSEED=0' => [
        'PYTHONHASHSEED' => '0',
    ],
];

foreach ($tests as $testName => $environment) {

    echo "\n------------------------------------\n";
    echo $testName . "\n";
    echo "------------------------------------\n";

    try {
        $process = new Process(
            [$python, '-c', $pythonCode],
            __DIR__,
            $environment,
            null,
            30
        );

        $process->run();

        echo "Exit Code: " . $process->getExitCode() . "\n";

        echo "OUTPUT:\n";
        echo $process->getOutput();

        echo "ERROR:\n";
        echo $process->getErrorOutput();

    } catch (Throwable $e) {
        echo "PHP ERROR: " . $e->getMessage() . "\n";
    }
}

echo "\n====================================\n";
echo "PENGUJIAN SELESAI\n";
echo "====================================\n";