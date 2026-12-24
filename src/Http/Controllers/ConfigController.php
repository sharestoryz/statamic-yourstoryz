<?php

namespace YourStoryz\StatamicYourStoryz\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Statamic\CP\PublishForm;
use Statamic\Facades\Blueprint;
use Statamic\Facades\File;
use Statamic\Facades\YAML;

class ConfigController extends Controller
{
    protected array $defaults = [
        'storiable_type' => null,
        'storiable_id' => null,
        'include_departments' => null,
    ];

    public function edit()
    {
        $data = YAML::file(base_path('content/yourstoryz.yaml'))->parse() ?: $this->defaults;

        $config['storiable_type'] = $data['storiable_type'];
        $config[$data['storiable_type'].'_id'] = $data['storiable_id'];
        $config['include_departments'] = $data['include_departments'];

        return PublishForm::make($this->getBlueprint())
            ->title(__('YourStoryz config'))
            ->values($config)
            ->submittingTo(cp_route('yourstoryz.update'));
    }

    public function update(Request $request)
    {
        $values = PublishForm::make($this->getBlueprint())->submit($request->all());

        $config['storiable_type'] = $values['storiable_type'];
        $config['storiable_id'] = match ($values['storiable_type']) {
            'company' => $values['company_id'],
            'department' => $values['department_id'],
            default => null,
        };
        $config['include_departments'] = $values['include_departments'];

        File::put(base_path('content/yourstoryz.yaml'), YAML::dump($config));
    }

    private function getBlueprint()
    {
        return Blueprint::find('statamic-yourstoryz::config');
    }
}
