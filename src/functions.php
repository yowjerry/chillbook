<?php
function normalize_os_path(string $path): string
{
    return str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $path);
}
function extract_class_name(string $class_name_with_namespace){
    $parts = explode('\\',$class_name_with_namespace);
    return array_pop($parts);
}

function short_route(string $route_name,string $resource){
    return route($route_name,[$resource]);
}