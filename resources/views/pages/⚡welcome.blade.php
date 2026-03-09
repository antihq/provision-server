<?php

use App\Services\ProvisioningScriptGenerator;
use Livewire\Component;

new class extends Component
{
    public string $serverName = '';

    public string $sshKeys = '';

    public int $memory = 2048;

    public string $sitesUser = 'deploy';

    public bool $showScript = false;

    public string $generatedScript = '';

    protected function rules(): array
    {
        return [
            'serverName' => ['required', 'string', 'min:1', 'max:255'],
            'sshKeys' => ['required', 'string', 'min:10'],
            'memory' => ['required', 'integer', 'min:512', 'max:131072'],
            'sitesUser' => ['required', 'string', 'min:1', 'max:32', 'regex:/^[a-z][a-z0-9_-]*$/'],
        ];
    }

    protected function messages(): array
    {
        return [
            'serverName.required' => 'Please enter a server name.',
            'sshKeys.required' => 'Please enter at least one SSH public key.',
            'memory.required' => 'Please enter the server memory.',
            'memory.min' => 'Memory must be at least 512 MB.',
            'sitesUser.required' => 'Please enter a username for the sites user.',
            'sitesUser.regex' => 'Username must start with a lowercase letter and contain only lowercase letters, numbers, underscores, or hyphens.',
        ];
    }

    public function submit(): void
    {
        $this->validate();

        $generator = new ProvisioningScriptGenerator(
            serverName: $this->serverName,
            sshKeys: $this->sshKeys,
            memory: $this->memory,
            sitesUser: $this->sitesUser
        );

        $this->generatedScript = $generator->generate();
        $this->showScript = true;
    }

    public function back(): void
    {
        $this->showScript = false;
        $this->generatedScript = '';
    }
};
?>

<div class="min-h-screen py-12 px-4">
    <div class="max-w-2xl mx-auto space-y-8">
        <div class="space-y-2">
            <flux:heading size="lg">Server Provisioner</flux:heading>
            <flux:text>Generate a script to provision your Laravel server</flux:text>
        </div>

        <flux:callout icon="exclamation-triangle" color="amber">
            <flux:callout.heading>Ubuntu LTS Required</flux:callout.heading>
            <flux:callout.text>This script must be run on the latest Ubuntu LTS version (24.04).</flux:callout.text>
        </flux:callout>

        @unless($showScript)
            <form wire:submit="submit" class="space-y-6">
                <flux:field>
                    <flux:label>Server Name</flux:label>
                    <flux:input wire:model="serverName" placeholder="production-server-01" />
                    <flux:description>A descriptive name for your server</flux:description>
                    <flux:error name="serverName" />
                </flux:field>

                <flux:field>
                    <flux:label>SSH Authorized Keys</flux:label>
                    <flux:textarea wire:model="sshKeys" rows="4" placeholder="ssh-rsa AAAAB3...&#10;ssh-ed25519 AAAAC3..." />
                    <flux:description>One SSH public key per line - you'll need these to log in</flux:description>
                    <flux:error name="sshKeys" />
                </flux:field>

                <flux:field>
                    <flux:label>Memory (MB)</flux:label>
                    <flux:input wire:model="memory" type="number" placeholder="2048" />
                    <flux:description>Server memory in MB - used to calculate swap, MySQL, and PHP-FPM settings</flux:description>
                    <flux:error name="memory" />
                </flux:field>

                <flux:field>
                    <flux:label>Sites User</flux:label>
                    <flux:input wire:model="sitesUser" placeholder="deploy" />
                    <flux:description>Username that will own all hosted sites and be used for deployments</flux:description>
                    <flux:error name="sitesUser" />
                </flux:field>

                <div class="pt-4">
                    <flux:button type="submit" variant="primary" class="w-full">
                        Generate Script
                    </flux:button>
                </div>
            </form>
        @else
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <flux:heading size="md">Provisioning Script</flux:heading>
                    <div x-data="{ copied: false }" class="flex gap-2">
                        <flux:button wire:click="back" icon="arrow-left" variant="ghost" size="sm">
                            Back
                        </flux:button>
                        <flux:button
                            x-on:click="navigator.clipboard.writeText($wire.generatedScript); copied = true; setTimeout(() => copied = false, 2000)"
                            icon="clipboard-document-check"
                            variant="primary"
                            size="sm"
                        >
                            <span x-text="copied ? 'Copied!' : 'Copy Script'"></span>
                        </flux:button>
                    </div>
                </div>

                <flux:callout icon="light-bulb" color="blue">
                    <flux:callout.heading>How to use</flux:callout.heading>
                    <flux:callout.text>
                        Run this script as root on a fresh Ubuntu 24.04 server:
                        <code class="bg-blue-100 dark:bg-blue-900/50 px-1 rounded text-sm">curl -sSL YOUR_URL | sudo bash</code>
                        or save it to a file and run with <code class="bg-blue-100 dark:bg-blue-900/50 px-1 rounded text-sm">sudo bash provision.sh</code>
                    </flux:callout.text>
                </flux:callout>

                <div class="relative">
                    <pre id="provision-script" class="bg-zinc-900 text-zinc-100 p-4 rounded-lg overflow-x-auto text-sm font-mono max-h-[60vh] overflow-y-auto whitespace-pre">{{ $generatedScript }}</pre>
                </div>

                <flux:callout icon="exclamation-circle" color="red">
                    <flux:callout.heading>Save your credentials!</flux:callout.heading>
                    <flux:callout.text>
                        The script will generate random passwords for MySQL and the deploy user. Make sure to save these credentials securely after running the script.
                    </flux:callout.text>
                </flux:callout>
            </div>
        @endif
    </div>
</div>
