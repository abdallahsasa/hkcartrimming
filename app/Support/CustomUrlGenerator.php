<?php

namespace App\Support;

use Spatie\MediaLibrary\Support\UrlGenerator\DefaultUrlGenerator;

class CustomUrlGenerator extends DefaultUrlGenerator
{
    public function getUrl(): string
    {
        $url = parent::getUrl();
        
        if (str_contains($url, '/storage/')) {
            $url = str_replace('/storage/', '/uploads/', $url);
        }
        
        return $url;
    }

    public function getBaseMediaDirectoryUrl(): string
    {
        $url = parent::getBaseMediaDirectoryUrl();
        
        if (str_contains($url, '/storage/')) {
            $url = str_replace('/storage/', '/uploads/', $url);
        }
        
        return $url;
    }

    public function getResponsiveImagesDirectoryUrl(): string
    {
        $url = parent::getResponsiveImagesDirectoryUrl();
        
        if (str_contains($url, '/storage/')) {
            $url = str_replace('/storage/', '/uploads/', $url);
        }
        
        return $url;
    }
}
