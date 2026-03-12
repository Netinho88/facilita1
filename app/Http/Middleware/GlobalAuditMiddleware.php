<?php

namespace App\Http\Middleware;

use App\Services\AuditCore\AuditLoggerService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class GlobalAuditMiddleware
{
    public function __construct(private AuditLoggerService $auditLoggerService)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (!$this->shouldAudit($request, $response)) {
            return $response;
        }

        [$module, $risk] = $this->resolveModuleAndRisk($request);
        $route = $request->route();
        $parameters = $route ? $route->parameters() : [];
        $entityType = $this->resolveEntityType($parameters);
        $entityId = $this->resolveEntityId($parameters);

        $this->auditLoggerService->logFromRequest(
            $request,
            $module,
            (string) ($route?->getName() ?: $request->path()),
            $risk,
            $entityType,
            $entityId,
            ['http_status' => $response->getStatusCode()]
        );

        return $response;
    }

    private function shouldAudit(Request $request, Response $response): bool
    {
        if (!$request->user()) {
            return false;
        }

        if (in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'], true)) {
            return true;
        }

        $routeName = (string) optional($request->route())->getName();
        if ($routeName !== '' && str_starts_with($routeName, 'admin.')) {
            return true;
        }

        $criticalReads = ['hospital.network', 'facilita-vida.triage.create', 'hospital.logs'];
        if (in_array($routeName, $criticalReads, true)) {
            return true;
        }

        return $response->getStatusCode() >= 400;
    }

    private function resolveModuleAndRisk(Request $request): array
    {
        $name = (string) optional($request->route())->getName();

        $map = [
            'wallet' => ['module' => 'wallet', 'risk' => 'alto'],
            'security' => ['module' => 'seguranca', 'risk' => 'critico'],
            'triage' => ['module' => 'triage', 'risk' => 'critico'],
            'medications' => ['module' => 'farmacia', 'risk' => 'alto'],
            'pharmacies' => ['module' => 'farmacia', 'risk' => 'alto'],
            'blood' => ['module' => 'sangue', 'risk' => 'alto'],
            'admin.settings' => ['module' => 'configuracao_global', 'risk' => 'critico'],
            'settings' => ['module' => 'configuracao_global', 'risk' => 'critico'],
            'hospital.network' => ['module' => 'acesso_hospitalar_cruzado', 'risk' => 'alto'],
            'profile' => ['module' => 'perfil', 'risk' => 'medio'],
            'login' => ['module' => 'auth', 'risk' => 'baixo'],
        ];

        foreach ($map as $needle => $data) {
            if (str_contains($name, $needle)) {
                return [$data['module'], $data['risk']];
            }
        }

        if (str_starts_with($name, 'admin.')) {
            return ['admin', 'alto'];
        }

        return ['sistema', 'medio'];
    }

    private function resolveEntityType(array $parameters): ?string
    {
        $firstKey = array_key_first($parameters);
        return $firstKey ? (string) $firstKey : null;
    }

    private function resolveEntityId(array $parameters): ?string
    {
        foreach ($parameters as $value) {
            if (is_object($value) && property_exists($value, 'id')) {
                return (string) $value->id;
            }
            if (is_scalar($value)) {
                return (string) $value;
            }
        }
        return null;
    }
}
