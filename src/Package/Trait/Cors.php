<?php
namespace Package\Raxon\Server\Trait;

use Exception;
use Raxon\Exception\AuthorizationException;
use Raxon\Module\Core;
use Raxon\Node\Module\Node;
use Raxon\Node\Service\Security;

trait Cors {

    /**
     * @throws ObjectException
     * @throws Exception
     */
    public function create(object $flags, object $options): array|null|false
    {
        $object = $this->object();
        $node = new Node($object);
        $class = 'System.Server.Cors';
        if(!property_exists($options, 'function')){
            $options->function = __FUNCTION__;
        }
        if(!property_exists($options, 'domain')){
            $exception = [];
            $exception[] = 'Invalid options -domain[]=...';
            $exception[] = Core::binary($object) . ' raxon/server cors create -domain[]=\'example.com\' -domain[]=\'*.example.com\'';
            throw new Exception(implode(PHP_EOL, $exception));
        }
        if(!is_array($options->domain)){
            $exception = [];
            $exception[] = 'Invalid options -domain[]=...';
            $exception[] = Core::binary($object) . ' raxon/server cors create -domain[]=\'example.com\' -domain[]=\'*.example.com\'';
            throw new Exception(implode(PHP_EOL, $exception));
        }
        $options->relation = false;
        if (!Security::is_granted(
            $class,
            $node->role_system(),
            $options
        )) {
            return false;
        }
        $response = $node->record($class, $node->role_system());
        if(!$response){
            $record = (object)[
                '#class' => $class,
                'header' => (object)[
                    'expose' => [
                        'Cache-Control',
                        'Content-Language',
                        'Content-Length',
                        'Content-Type',
                        'Expires',
                        'Last-Modified',
                        'Pragma'
                    ],
                    'allow' => [
                        'Origin',
                        'Cache-Control',
                        'Content-Type',
                        'Authorization',
                        'X-Requested-With',
                    ]
                ],
                'domain' => [],
                'allow_credential' => true,
                'max_age' => 86400,
                'method' => [
                    'GET',
                    'POST',
                    'PATCH',
                    'PUT',
                    'DELETE',
                    'OPTIONS'
                ]
            ];
            $response = $node->create($class, $node->role_system(), $record);
        }
        ddd($response);


        if(!property_exists($options, 'name') || empty($options->name)){
            throw new Exception('name property not set');
        }
        $response = $node->record($class, $node->role_system(), [
            'where' => [
                [
                    'attribute' => 'name',
                    'value' => $options->name,
                    'operator' => '===',
                ]
            ]
        ]);
        if(!$response){
            $explode = explode('.', $options->name);
            if(array_key_exists(2, $explode)){
                $url_development = 'https://' . $explode[0] . '.' . $explode[1] . '.local';
                $url_staging = 'https://' . $explode[0] . '.' . $explode[1] . '.staging';
                $url_production = 'https://' . $explode[0] . '.' . $explode[1] . '.' . $explode[2];
            }
            elseif(array_key_exists(1, $explode)){
               $url_development = 'https://' . $explode[0] . '.local';
               $url_staging = 'https://' . $explode[0] . '.staging';
               $url_production = 'https://' . $explode[0] . '.' . $explode[1];
            } else {
                throw new Exception('Invalid options -name=...');
            }
            $record = (object) [
                'name' => $options->name,
                'options' => (object) [
                    'development' => $url_development,
                    'staging' => $url_staging,
                    'production' => $url_production,
                ],
                '#class' => $class
            ];
            $response = $node->create($class, $node->role_system(), $record);
        }
        $class = 'System.Server';
        $server = $node->record($class, $node->role_system(), []);
        if(
            is_array($server) &&
            array_key_exists('node', $server) &&
            is_object($server['node']) &&
            property_exists($server['node'], 'uuid')
        ){
            $patch = [];
            $patch['uuid'] = $server['node']->uuid;
            $patch['cors'] = '*';
            $response_patch = $node->patch($class, $node->role_system(), $patch);
            d($response_patch);
        }
        return $response;
    }


}