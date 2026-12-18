<?php

test('the landing page links to the Android download page', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee(route('download'))
        ->assertSee('Download APK Android');
});

test('the Android download page offers the APK file', function () {
    $this->get('/download')
        ->assertOk()
        ->assertSee('ChessWar.apk')
        ->assertSee(route('download.apk'));

    $this->get('/download/apk')
        ->assertDownload('ChessWar.apk');
});
