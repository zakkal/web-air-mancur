<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class Esp32ProxyController extends Controller
{
    private $esp32Ip = '192.168.4.1';
    private $timeout = 5; // 5 seconds timeout

    /**
     * Proxy request to ESP32 - Start Show 1
     */
    public function startShow1()
    {
        return $this->proxyToEsp32('/start1');
    }

    /**
     * Proxy request to ESP32 - Start Show 2
     */
    public function startShow2()
    {
        return $this->proxyToEsp32('/start2');
    }

    /**
     * Proxy request to ESP32 - Start Show 3
     */
    public function startShow3()
    {
        return $this->proxyToEsp32('/start3');
    }

    /**
     * Proxy request to ESP32 - Start Show 4
     */
    public function startShow4()
    {
        return $this->proxyToEsp32('/start4');
    }

    /**
     * Proxy request to ESP32 - Start Show 5
     */
    public function startShow5()
    {
        return $this->proxyToEsp32('/start5');
    }

    /**
     * Proxy request to ESP32 - Start Show 6
     */
    public function startShow6()
    {
        return $this->proxyToEsp32('/start6');
    }

    /**
     * Proxy request to ESP32 - Stop All Shows
     */
    public function stopShow()
    {
        return $this->proxyToEsp32('/stop');
    }

    /**
     * Generic proxy method to forward request to ESP32
     * 
     * @param string $endpoint ESP32 endpoint (e.g., '/start1', '/stop')
     * @return \Illuminate\Http\JsonResponse
     */
    private function proxyToEsp32($endpoint)
    {
        try {
            $url = "http://{$this->esp32Ip}{$endpoint}";
            
            Log::info("[ESP32 Proxy] Forwarding request to: {$url}");

            // Send HTTP GET request to ESP32 (server-to-server, no CORS issue!)
            $response = Http::timeout($this->timeout)->get($url);

            if ($response->successful()) {
                Log::info("[ESP32 Proxy] Success: {$endpoint}");
                
                return response()->json([
                    'success' => true,
                    'message' => 'ESP32 command sent successfully',
                    'endpoint' => $endpoint,
                    'esp32_response' => $response->body(),
                ]);
            } else {
                Log::warning("[ESP32 Proxy] ESP32 returned error: HTTP {$response->status()}");
                
                return response()->json([
                    'success' => false,
                    'message' => 'ESP32 returned error',
                    'status_code' => $response->status(),
                    'endpoint' => $endpoint,
                ], 500);
            }

        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            Log::error("[ESP32 Proxy] Connection failed: {$e->getMessage()}");
            
            return response()->json([
                'success' => false,
                'message' => 'Cannot connect to ESP32',
                'error' => 'Connection timeout or refused',
                'endpoint' => $endpoint,
                'esp32_ip' => $this->esp32Ip,
            ], 503);

        } catch (\Exception $e) {
            Log::error("[ESP32 Proxy] Unexpected error: {$e->getMessage()}");
            
            return response()->json([
                'success' => false,
                'message' => 'Proxy error',
                'error' => $e->getMessage(),
                'endpoint' => $endpoint,
            ], 500);
        }
    }

    /**
     * Check ESP32 connection status
     */
    public function checkStatus()
    {
        try {
            $url = "http://{$this->esp32Ip}/";
            
            $response = Http::timeout(3)->get($url);

            if ($response->successful()) {
                return response()->json([
                    'connected' => true,
                    'ip' => $this->esp32Ip,
                    'message' => 'ESP32 is online',
                ]);
            } else {
                return response()->json([
                    'connected' => false,
                    'ip' => $this->esp32Ip,
                    'message' => 'ESP32 returned error',
                ], 503);
            }

        } catch (\Exception $e) {
            return response()->json([
                'connected' => false,
                'ip' => $this->esp32Ip,
                'message' => 'Cannot reach ESP32',
                'error' => $e->getMessage(),
            ], 503);
        }
    }
}
