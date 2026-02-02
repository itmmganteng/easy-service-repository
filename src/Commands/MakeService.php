<?php

namespace Itmm\EasyRepository\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Str;
use Itmm\EasyRepository\AssistCommand;
use Itmm\EasyRepository\CreateFile;
use File;

class MakeService extends Command
{
    use AssistCommand;

    public $signature = 'make:service
        {name : The name of the service }
        {--repository : Create a repository along with the service}?
        {--blank : Create a service with the blank template}?';

    public $description = 'Create a new service class';

    public function handle()
    {
        $name = str_replace(config("itmm-repository.service_support_suffix"), "", $this->argument("name"));
        $className = Str::studly($name);

        $this->checkIfRequiredDirectoriesExist($className);

        $this->createServiceSupport($className);

        $this->createService($className);

        if ($this->option('repository')) {
            $this->createRepository();
        }
    }

    /**
     * Create the service
     *
     * @param string $className
     * @return void
     */
    public function createService(string $className)
    {
        $nameOfService = $this->getServiceName($className);
        $serviceName = $nameOfService . config("itmm-repository.service_suffix");

        $namespace = $this->getNameSpace($className);
        $stubProperties = [
            "{namespace}" => $namespace,
            "{serviceName}" => $serviceName,
            "{serviceSupport}" => $nameOfService. config("itmm-repository.service_support_suffix"),
            "{repositoryInterfaceName}" => $this->getRepositoryInterfaceName($nameOfService),
            "{repositoryInterfaceNamespace}" => $this->getRepositoryInterfaceNamespace($nameOfService),
        ];
        // cek file exist
        if(file_exists($this->getServicePath($className,$nameOfService))) {
            $this->error("file $className service already exist");
            return ;
        }

        // check command blank
        if($this->option("blank")) {
            $stubPath = __DIR__ . "/stubs/service-blank.stub";
        } else {
            $stubPath = __DIR__ . "/stubs/service.stub";
        }

        // create file
        new CreateFile(
            $stubProperties,
            $this->getServicePath($className, $nameOfService),
            $stubPath
        );
        $this->line("<info>Created $className service implement:</info> {$serviceName}");
    }

    /**
     * Create the service interface
     *
     * @param string $className
     * @return void
     */
    public function createServiceSupport(string $className)
    {
        $nameOfService = $this->getServiceName($className);
        $serviceName = $nameOfService . config("itmm-repository.service_support_suffix");

        $namespace = $this->getNameSpace($className);
        $stubProperties = [
            "{namespace}" => $namespace,
            "{serviceName}" => $nameOfService. config("itmm-repository.service_suffix"),
            "{serviceSupport}" => $serviceName,
        ];
        // cek file exist
        if(file_exists($this->getServiceSupportPath($className,$serviceName))) {
            $this->error("file $className service support already exist");
            return ;
        }

        // create file
        new CreateFile(
            $stubProperties,
            $this->getServiceSupportPath($className,$serviceName),
            __DIR__ . "/stubs/service-support.stub"
        );
        $this->line("<info>Created $className service support:</info> {$serviceName}");
    }

    /**
     * Get service path
     *
     * @return string
     */
    private function getServicePath($className, $servicename)
    {
        return $this->appPath() . "/" .
            config("itmm-repository.service_directory") .
            "/$className". "/$servicename" . config("itmm-repository.service_suffix") .".php";
    }

    /**
     * Get service interface path
     *
     * @return string
     */
    private function getServiceSupportPath($className, $servicename)
    {
        return $this->appPath() . "/" .
            config("itmm-repository.service_directory") .
            "/$className". "/$servicename" .".php";
    }

    /**
     * Get repository interface namespace
     *
     * @return string
     */
    private function getRepositoryInterfaceNamespace(string $className)
    {
        return config("itmm-repository.repository_namespace") . "\\".$className;
    }

    /**
     * Get repository interface namespace
     *
     * @return string
     */
    private function getRepositoryNamespace(string $className)
    {
        return config("itmm-repository.repository_namespace") . "\Eloquent";
    }

    /**
     * Get repository interface name
     *
     * @return string
     */
    private function getRepositoryInterfaceName(string $className)
    {
        return $className . config("itmm-repository.repository_interface_suffix");
    }

    /**
     * get repository name
     * @param string $className
     * @return string
     */
    private function getRepositoryName(string $className) {
        return $className. config("itmm-repository.repository_suffix");
    }

    /**
     * Check to make sure if all required directories are available
     *
     * @return void
     */
    private function checkIfRequiredDirectoriesExist($className)
    {
        $this->ensureDirectoryExists(config("itmm-repository.service_directory"));
        $this->ensureDirectoryExists(config("itmm-repository.service_directory").'/'.$className);
    }

    /**
     * get service name
     * @param $className
     * @return string
     */
    private function getServiceName($className):string {
        $explode = explode('/', $className);
        return $explode[array_key_last($explode)];
    }

    /**
     * get namespace
     * @param $className
     * @return string
     */
    private function getNameSpace($className):string {
        $explode = explode('/', $className);
        if (count($explode) > 1) {
            $namespace = '';
            for($i=0; $i < count($explode)-1; $i++) {
                $namespace .= '\\'.$explode[$i];
            }
            return config("itmm-repository.service_namespace").$namespace."\\".end($explode);
        } else {
            return config("itmm-repository.service_namespace")."\\".$className;
        }
    }

    /**
     * Create repository for the service
     *
     * @return void
     */
    private function createRepository()
    {
        $name = str_replace(config("itmm-repository.service_support_suffix"), "", $this->argument("name"));
        $name = Str::studly($name);

        $this->call("make:repository", [
            "name" => $name,
        ]);
    }
}
