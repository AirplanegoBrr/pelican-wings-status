<?php

namespace AirplaneGobrr\WingsStatus\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Node;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Http;

class WingsStatusController extends Controller
{
    public function index(): JsonResponse
    {
        $nodes = Node::all();

        if ($nodes->isEmpty()) {
            return response()->json(['nodes' => []], 503);
        }

        $results = $nodes->map(fn (Node $node) => $this->checkNode($node))->values()->all();

        $online = collect($results)->where('online', true)->count();
        $total = count($results);

        $status = match (true) {
            $online === $total => 200,
            $online === 0 => 503,
            default => 207,
        };

        return response()->json(['nodes' => $results], $status);
    }

    public function show(int $nodeId): JsonResponse
    {
        $node = Node::find($nodeId);

        if (!$node) {
            return response()->json(['error' => 'Node not found.'], 404);
        }

        $result = $this->checkNode($node);

        return response()->json($result, $result['online'] ? 200 : 503);
    }

    private function checkNode(Node $node): array
    {
        $data = ['id' => $node->id];

        if (config('wings-status.show_node_name')) {
            $data['name'] = $node->name;
        }

        if (config('wings-status.show_node_fqdn')) {
            $data['fqdn'] = $node->fqdn;
        }

        try {
            $start = microtime(true);

            $systemInfo = Http::daemon($node)
                ->timeout(5)
                ->connectTimeout(3)
                ->get('/api/system')
                ->throw()
                ->json();

            $data['online'] = true;

            if (config('wings-status.show_response_time')) {
                $data['response_time_ms'] = (int) round((microtime(true) - $start) * 1000);
            }

            if (config('wings-status.show_version')) {
                $data['version'] = data_get($systemInfo, 'version');
            }

            if (config('wings-status.show_system_info')) {
                $data['system'] = array_filter([
                    'os' => data_get($systemInfo, 'os_type') ?? data_get($systemInfo, 'os'),
                    'architecture' => data_get($systemInfo, 'architecture'),
                    'cpu_threads' => data_get($systemInfo, 'cpu_threads') ?? data_get($systemInfo, 'cpu_count'),
                    'kernel_version' => data_get($systemInfo, 'kernel_version'),
                ], fn ($v) => $v !== null);
            }
        } catch (\Exception) {
            $data['online'] = false;
        }

        return $data;
    }
}
