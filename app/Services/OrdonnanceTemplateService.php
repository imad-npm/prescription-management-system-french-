<?php

namespace App\Services;

use App\Models\OrdonnanceTemplate;
use Illuminate\Support\Arr;

class OrdonnanceTemplateService
{
    public function createTemplate(array $templateData): OrdonnanceTemplate
    {
        $template = OrdonnanceTemplate::create($templateData);
        return $template;
    }

    public function updateTemplate(OrdonnanceTemplate $template, array $templateData): OrdonnanceTemplate
    {
        $template->update($templateData);
        return $template;
    }
}