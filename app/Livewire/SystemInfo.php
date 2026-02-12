<?php

namespace App\Livewire;

use Livewire\Component;
use Native\Mobile\Facades\Device;

class SystemInfo extends Component
{
    public $systemInfo = [];
    public $deviceInfo = [];
    public $batteryInfo = [];

    public function mount()
    {
        $this->loadSystemInfo();
        $this->loadDeviceInfo();
    }

    public function loadSystemInfo()
    {
        try {
            $this->systemInfo = [
                'os' => [
                    'name' => PHP_OS_FAMILY,
                    'version' => php_uname('r'),
                    'architecture' => php_uname('m'),
                ],
                'cpu' => [
                    'cores' => $this->getCpuCores(),
                    'model' => $this->getCpuModel(),
                ],
                'memory' => [
                    'total' => $this->formatBytes($this->getTotalMemory()),
                    'free' => $this->formatBytes($this->getFreeMemory()),
                    'used' => $this->formatBytes($this->getTotalMemory() - $this->getFreeMemory()),
                ],
                'disk' => [
                    'total' => $this->formatBytes(disk_total_space('/')),
                    'free' => $this->formatBytes(disk_free_space('/')),
                    'used' => $this->formatBytes(disk_total_space('/') - disk_free_space('/')),
                ],
                'php' => [
                    'version' => PHP_VERSION,
                    'memory_limit' => ini_get('memory_limit'),
                ],
            ];
        } catch (\Exception $e) {
            $this->systemInfo = ['error' => $e->getMessage()];
        }
    }

    public function loadDeviceInfo()
    {
        try {
            // Get device ID
            $deviceId = Device::getId();
            
            // Get device info
            $deviceInfoRaw = Device::getInfo();
            $deviceInfoData = json_decode($deviceInfoRaw['info'] ?? '{}', true);
            
            // Get battery info
            $batteryInfoRaw = Device::getBatteryInfo();
            $batteryInfoData = json_decode($batteryInfoRaw['info'] ?? '{}', true);
            
            $this->deviceInfo = [
                'id' => $deviceId['id'] ?? 'N/A',
                'name' => $deviceInfoData['name'] ?? 'N/A',
                'model' => $deviceInfoData['model'] ?? 'N/A',
                'platform' => $deviceInfoData['platform'] ?? 'N/A',
                'os' => $deviceInfoData['operatingSystem'] ?? 'N/A',
                'osVersion' => $deviceInfoData['osVersion'] ?? 'N/A',
                'manufacturer' => $deviceInfoData['manufacturer'] ?? 'N/A',
                'isVirtual' => $deviceInfoData['isVirtual'] ?? false,
                'memUsed' => isset($deviceInfoData['memUsed']) ? $this->formatBytes($deviceInfoData['memUsed']) : 'N/A',
                'webViewVersion' => $deviceInfoData['webViewVersion'] ?? 'N/A',
            ];
            
            $this->batteryInfo = [
                'level' => isset($batteryInfoData['batteryLevel']) ? round($batteryInfoData['batteryLevel'] * 100) : 0,
                'isCharging' => $batteryInfoData['isCharging'] ?? false,
            ];
        } catch (\Exception $e) {
            $this->deviceInfo = ['error' => $e->getMessage()];
            $this->batteryInfo = ['level' => 0, 'isCharging' => false];
        }
    }

    public function refresh()
    {
        $this->loadSystemInfo();
        $this->loadDeviceInfo();
    }

    private function getCpuCores()
    {
        if (PHP_OS_FAMILY === 'Windows') {
            $output = shell_exec('wmic cpu get NumberOfCores');
            preg_match_all('/\d+/', $output, $matches);
            return isset($matches[0][0]) ? (int) $matches[0][0] : 'N/A';
        }
        return 'N/A';
    }

    private function getCpuModel()
    {
        if (PHP_OS_FAMILY === 'Windows') {
            $output = shell_exec('wmic cpu get name');
            $lines = explode("\n", trim($output));
            return isset($lines[1]) ? trim($lines[1]) : 'N/A';
        }
        return 'N/A';
    }

    private function getTotalMemory()
    {
        if (PHP_OS_FAMILY === 'Windows') {
            $output = shell_exec('wmic ComputerSystem get TotalPhysicalMemory');
            preg_match_all('/\d+/', $output, $matches);
            return isset($matches[0][0]) ? (int) $matches[0][0] : 0;
        }
        return 0;
    }

    private function getFreeMemory()
    {
        if (PHP_OS_FAMILY === 'Windows') {
            $output = shell_exec('wmic OS get FreePhysicalMemory');
            preg_match_all('/\d+/', $output, $matches);
            return isset($matches[0][0]) ? (int) $matches[0][0] * 1024 : 0;
        }
        return 0;
    }

    private function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, $precision) . ' ' . $units[$i];
    }

    public function render()
    {
        return view('livewire.system-info');
    }
}
