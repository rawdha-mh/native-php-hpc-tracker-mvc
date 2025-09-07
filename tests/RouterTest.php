<?php

use App\Core\Router;

it('dispatches parameterized routes', function () {
    $r = new Router();
    $r->get('/jobs/{id}', function (array $p): string {
        return (string)($p['id'] ?? 'missing');
    });

    $out = $r->dispatch('GET', '/jobs/42');
    expect($out)->toBe('42');
});
