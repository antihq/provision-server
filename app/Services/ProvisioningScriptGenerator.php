<?php

namespace App\Services;

class ProvisioningScriptGenerator
{
    public function __construct(
        public string $serverName,
        public string $sshKeys,
        public int $memory,
        public string $sitesUser
    ) {}

    public function swapInMegabytes(): int
    {
        return match (true) {
            $this->memory <= 1024 => 512,
            $this->memory <= 2048 => 1024,
            $this->memory <= 4096 => 2048,
            $this->memory <= 8192 => 3072,
            default => 4096
        };
    }

    public function swappiness(): int
    {
        return match (true) {
            $this->memory <= 1024 => 10,
            $this->memory <= 2048 => 20,
            $this->memory <= 4096 => 35,
            default => 50
        };
    }

    public function mysqlMaxConnections(): int
    {
        return match (true) {
            $this->memory <= 1024 => 75,
            $this->memory <= 2048 => 150,
            $this->memory <= 4096 => 300,
            $this->memory <= 8192 => 500,
            default => 1000
        };
    }

    public function mysqlInnodbBufferPoolSize(): int
    {
        $memoryForMysql = (int) ($this->memory * 0.5);

        return max(128, $memoryForMysql);
    }

    public function maxChildrenPhpPool(): int
    {
        $gigabytes = max(1, (int) floor($this->memory / 1024) - 1);

        return (int) ceil($gigabytes * 5 * 0.9);
    }

    public function generate(): string
    {
        $script = view('scripts.provision-server', [
            'serverName' => $this->serverName,
            'sshKeys' => $this->sshKeys,
            'memory' => $this->memory,
            'sitesUser' => $this->sitesUser,
            'swapInMegabytes' => $this->swapInMegabytes(),
            'swappiness' => $this->swappiness(),
            'mysqlMaxConnections' => $this->mysqlMaxConnections(),
            'mysqlInnodbBufferPoolSize' => $this->mysqlInnodbBufferPoolSize(),
            'maxChildrenPhpPool' => $this->maxChildrenPhpPool(),
        ])->render();

        return $this->formatScript($script);
    }

    protected function formatScript(string $script): string
    {
        $script = preg_replace('/^(\s*\n){2,}/m', "\n", trim($script));

        return $script."\n";
    }
}
