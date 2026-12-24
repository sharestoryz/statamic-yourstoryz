<?php

use Statamic\Facades\File;
use Statamic\Facades\User;
use Statamic\Facades\YAML;

beforeEach(function (): void {
    $this->actingAs(User::make()->id('admin')->email('admin@example.com')->makeSuper());
});

it('shows the config in the Statamic publish form', function (): void {
    $this->get(cp_route('yourstoryz.edit'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('PublishForm')
            ->where('title', 'YourStoryz config')
            ->where('submitUrl', cp_route('yourstoryz.update'))
            ->where('submitMethod', 'PATCH')
            ->has('blueprint.tabs')
            ->has('values.storiable_type'));
});

it('stores the selected company', function (): void {
    File::partialMock()
        ->shouldReceive('put')
        ->once()
        ->with(base_path('content/yourstoryz.yaml'), YAML::dump([
            'storiable_type' => 'company',
            'storiable_id' => 12,
            'include_departments' => true,
        ]));

    $this->patchJson(cp_route('yourstoryz.update'), [
        'storiable_type' => 'company',
        'company_id' => [12],
        'include_departments' => true,
    ])->assertOk();
});

it('requires a company when the company type is selected', function (): void {
    $this->patchJson(cp_route('yourstoryz.update'), ['storiable_type' => 'company'])
        ->assertJsonValidationErrors('company_id');
});
