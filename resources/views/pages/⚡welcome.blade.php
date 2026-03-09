<?php

use Livewire\Component;

new class extends Component
{
    public string $serverName = '';

    public string $sshKeys = '';

    public ?int $memory = null;

    public string $sitesUser = '';

    public function submit(): void {}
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
            <flux:callout.text>This script must be run on the latest Ubuntu LTS version.</flux:callout.text>
        </flux:callout>

        <form wire:submit="submit" class="space-y-6">
            <flux:field>
                <flux:label>Server Name</flux:label>
                <flux:input wire:model="serverName" placeholder="production-server-01" />
                <flux:error name="serverName" />
            </flux:field>

            <flux:field>
                <flux:label>SSH Authorized Keys</flux:label>
                <flux:textarea wire:model="sshKeys" rows="auto" placeholder="ssh-rsa AAAAB3..."></flux:textarea>
                <flux:description>One SSH key per line</flux:description>
                <flux:error name="sshKeys" />
            </flux:field>

            <flux:field>
                <flux:label>Memory</flux:label>
                <flux:input wire:model="memory" type="number" placeholder="2048" />
                <flux:description>Server memory in MB (used to calculate swap, MySQL, and PHP-FPM settings)</flux:description>
                <flux:error name="memory" />
            </flux:field>

            <flux:field>
                <flux:label>Sites User</flux:label>
                <flux:input wire:model="sitesUser" placeholder="deploy" />
                <flux:description>Username that will own all hosted sites</flux:description>
                <flux:error name="sitesUser" />
            </flux:field>

            <div class="pt-4">
                <flux:button type="submit" variant="primary" class="w-full">
                    Generate Script
                </flux:button>
            </div>
        </form>
    </div>
</div>
