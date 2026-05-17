<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class TransformApiPayload
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->isJson() && is_array($request->json()->all())) {
            $request->merge($this->transformKeysToSnakeCase($request->json()->all()));
        }

        /** @var Response $response */
        $response = $next($request);

        if ($response instanceof JsonResponse) {
            $data = $response->getData(true);
            $data = $this->applyFieldFiltering($data, $request);
            $response->setData($this->transformKeysToCamelCase($data));
        }

        return $response;
    }

    protected function applyFieldFiltering(array $data, Request $request): array
    {
        $fieldQuery = $request->query('fields');

        if (! is_string($fieldQuery) || trim($fieldQuery) === '') {
            return $data;
        }

        $fields = collect(explode(',', $fieldQuery))
            ->map(fn ($field) => Str::snake(trim($field)))
            ->filter()
            ->values();

        if ($fields->isEmpty()) {
            return $data;
        }

        if (Arr::has($data, 'data') && is_array($data['data'])) {
            if (array_is_list($data['data'])) {
                $data['data'] = array_map(fn ($row) => Arr::only($row, $fields->all()), $data['data']);
            } else {
                $data['data'] = Arr::only($data['data'], $fields->all());
            }
        }

        return $data;
    }

    protected function transformKeysToSnakeCase(array $payload): array
    {
        $result = [];

        foreach ($payload as $key => $value) {
            $result[Str::snake((string) $key)] = is_array($value)
                ? $this->transformKeysToSnakeCase($value)
                : $value;
        }

        return $result;
    }

    protected function transformKeysToCamelCase(array $payload): array
    {
        $result = [];

        foreach ($payload as $key => $value) {
            $camel = is_string($key) ? Str::camel($key) : $key;
            $result[$camel] = is_array($value)
                ? $this->transformKeysToCamelCase($value)
                : $value;
        }

        return $result;
    }
}
