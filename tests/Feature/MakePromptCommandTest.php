<?php

use Illuminate\Support\Facades\File;
use Prismaticoder\LaravelPromptManager\Tests\TestCase;

uses(TestCase::class);

afterEach(fn () => File::deleteDirectory(app_path('Prompts')));

it('generates a working prompt class', function () {
    $this->artisan('make:prompt', ['name' => 'WelcomePrompt'])->assertSuccessful();

    require_once app_path('Prompts/WelcomePrompt.php');

    $result = App\Prompts\WelcomePrompt::make()->generate();

    expect($result->version)->toBe('v1');
    expect($result->name)->toBe('WelcomePrompt');
    expect($result->prompt)->toContain('Start entering your multiline prompt');
});
