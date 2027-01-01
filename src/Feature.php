<?php
namespace Chillbook;

use ReflectionClass;
abstract class Feature
{

    public static function page(string $page, array $data = [])
    {
        return view()->file(static::folder('Pages/' . $page), $data);
    }
    public static function component(string $component, array $data = [])
    {
        return view()->file(static::folder('Components/' . $component), $data);
    }

    protected static function folder(string $path = '')
    {
        $reflection = new ReflectionClass(static::class);
        
        return dirname($reflection->getFileName()). '/' . $path;
    
    }

    protected static function assets(string $path, string $type)
    {
        $file = static::folder('Assets/'.ucfirst($type).'/'.$path);

        $mime_types = [
            'image' => mime_content_type($file)?:'application/octet-stream',
            'style' => 'text/css',
            'javascript' => 'application/javascript',
        ];

        return response()->file($file, [
            'Content-Type' => $mime_types[$type],
        ]);
    }

    public static function image(string $image)
    {
        return static::assets($image, 'image');
    }
    public static function style(string $style){
        return static::assets($style,'style');
    }
    public static function javascript(string $script){
        return static::assets($script,'javascript');
    }

}