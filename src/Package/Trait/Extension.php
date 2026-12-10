<?php
namespace Package\Raxon\Server\Trait;

use Exception;
use Raxon\Node\Module\Node;
use Raxon\Node\Service\Security;

trait Extension {

    const CONNECTION = 'system';

    /**
     * @throws ObjectException
     * @throws Exception
     */
    public function create(object $flags, object $options): array|null|false
    {
        $object = $this->object();
        $node = new Node($object);
        $class = 'System.Server.Extension';
        if(!property_exists($options, 'function')){
            $options->function = __FUNCTION__;
        }
        $options->relation = false;
        if (!Security::is_granted(
            $class,
            $node->role_system(),
            $options
        )) {
            return false;
        }
        if(!property_exists($options, 'name') || empty($options->name)){
            throw new Exception('Option: name not set');
        }
        if(!property_exists($options, 'extension') || empty($options->extension)){
            throw new Exception('Option: extension not set');
        }
        $response = $node->record($class, $node->role_system(), [
            'where' => [
                [
                    'attribute' => 'name',
                    'value' => $options->name,
                    'operator' => '===',
                ],
                'and',
                [
                    'attribute' => 'extension',
                    'value' => $options->extension,
                    'operator' => '===',
                ]
            ]
        ]);
        ddd($response);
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
            $patch['url'] = [ 'limit' => '*' ];
            $response_patch = $node->patch($class, $node->role_system(), $patch);
        }
        return $response;
    }

    /**
     * @throws ObjectException
     * @throws Exception
     */
    public function delete(object $flags, object $options): bool
    {
        $object = $this->object();
        $node = new Node($object);
        $class = 'System.Server.Url';
        if (!property_exists($options, 'function')) {
            $options->function = __FUNCTION__;
        }
        $options->relation = false;
        if (!Security::is_granted(
            $class,
            $node->role_system(),
            $options
        )) {
            return false;
        }
        if (!property_exists($options, 'name') || empty($options->name)) {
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
        if (!$response) {
            return false;
        }
        $delete = [
            'uuid' => $response['node']->uuid,
        ];
        return $node->delete($class, $node->role_system(), $delete);
    }
}