<?php

test('the application redirects guests from root to login', function (): void {
    $response = $this->get('/');

    $response->assertRedirect(route('login'));
});
