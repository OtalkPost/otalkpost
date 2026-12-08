<?php

declare(strict_types=1);

use Illuminate\Support\Uri;

beforeEach(function () {
    $result = createApiTestToken();
    subscribeAccount($result['user']->account);

    $this->token = mcpBearerToken($result['user'], $result['workspace'])['plain_token'];
});

test('AI apps connect to the MCP server at /mcp/otalkpost', function () {
    expect(Uri::of(route('mcp.trypost'))->path())->toBe('mcp/otalkpost');
});

test('the MCP server introduces itself to AI apps as OtalkPost', function () {
    $response = $this->withHeaders([
        'Authorization' => "Bearer {$this->token}",
        'Accept' => 'application/json, text/event-stream',
    ])->postJson(route('mcp.trypost'), [
        'jsonrpc' => '2.0',
        'id' => 1,
        'method' => 'initialize',
        'params' => [
            'protocolVersion' => '2025-06-18',
            'capabilities' => (object) [],
            'clientInfo' => ['name' => 'Claude', 'version' => '1.0.0'],
        ],
    ])->assertOk();

    expect($response->json('result.serverInfo.name'))->toBe('OtalkPost')
        ->and($response->json('result.instructions'))->toContain('OtalkPost')->not->toContain('TryPost');
});

test('the tool list AI apps read never names the upstream brand', function () {
    $response = $this->withHeaders([
        'Authorization' => "Bearer {$this->token}",
        'Accept' => 'application/json, text/event-stream',
    ])->postJson(route('mcp.trypost'), [
        'jsonrpc' => '2.0',
        'id' => 1,
        'method' => 'tools/list',
        'params' => (object) [],
    ])->assertOk();

    expect($response->json('result.tools'))->not->toBeEmpty()
        ->and($response->getContent())->not->toContain('TryPost')->not->toContain('trypost.it');
});
