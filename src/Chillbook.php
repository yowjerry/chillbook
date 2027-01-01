<?php
namespace Chillbook;

use Illuminate\Support\Facades\View;

class Chillbook{
    public array $features_directories;
    public function __construct(){

    }
    public function boot(){
        $this->include_helper_functions();
        $this->features_directories = glob(normalize_os_path(app_path('Chillbook/Features/*/')))?:[];
        $this->register_views_namespaces();
        $this->create_routes();
    }
    public function include_helper_functions(){
        require_once __DIR__.'/Features/Shared/functions.php';
    }
    public function register_views_namespaces(){
        $view_namespace_types = ['Pages','Components'];
        foreach($this->features_directories as $feature_directory){
            foreach($view_namespace_types as $view_type){
                $feature_name = strtolower(basename($feature_directory));
                $view_namespace = $feature_name.'.'.strtolower($view_type);
                $view_directory = normalize_os_path($feature_directory.$view_type.'/');
                if(is_dir($view_directory)){
                    View::addNamespace($view_namespace,$view_directory);    
                }
            }
        }
    }
    public function create_routes(){
        $routes_types = ['web'];
        foreach($this->features_directories as $directory){
            foreach($routes_types as $route_type){
                $route_files = glob($directory.'Routes/*.'.$route_type.'.php')?:[];
                foreach($route_files as $route_file){
                    require_once $route_file;
                }
            }
        }
    }
}