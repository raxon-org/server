<?php
namespace Package\Raxon\Server\Trait;

use Exception;
use Raxon\Exception\ObjectException;
use Raxon\Node\Module\Node;
use Raxon\Node\Service\Security;

trait Extension {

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
        if(
            !property_exists($options, 'name') ||
            empty($options->name)
        ){
            throw new Exception('Option: name not set');
        }
        if(
            !property_exists($options, 'extension') ||
            empty($options->extension)
        ){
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
        if(!$response){
            $record = (object) [
                'name' => $options->name,
                'extension' => $options->extension,
                '#class' => $class
            ];
            return $node->create($class, $node->role_system(), $record);
        }
        throw new Exception('Extension already exists...');
    }

    /**
     * @throws ObjectException
     * @throws Exception
     */
    public function delete(object $flags, object $options): bool
    {
        $object = $this->object();
        $node = new Node($object);
        $class = 'System.Server.Extension';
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
        if(property_exists($options, 'uuid')){
            $response = $node->record($class, $node->role_system(), [
                'where' => [
                    [
                        'attribute' => 'uuid',
                        'value' => $options->uuid,
                        'operator' => '===',
                    ]
                ]
            ]);
        } else {
            if(
                !property_exists($options, 'name') ||
                empty($options->name)
            ){
                throw new Exception('Option: name not set');
            }
            if(
                !property_exists($options, 'extension') ||
                empty($options->extension)
            ){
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
        }
        if (!$response) {
            return false;
        }
        $delete = [
            'uuid' => $response['node']->uuid,
        ];
        return $node->delete($class, $node->role_system(), $delete);
    }

    /**
     * @throws ObjectException
     * @throws Exception
     */
    public function list(object $flags, object $options): array|null|false
    {
        $object = $this->object();
        $node = new Node($object);
        $class = 'System.Server.Extension';
        if (!property_exists($options, 'function')) {
            $options->function = __FUNCTION__;
        }
        if (!property_exists($options, 'relation')) {
            $options->relation = false;
        }
        if (!Security::is_granted(
            $class,
            $node->role_system(),
            $options
        )) {
            return false;
        }
        $options_list = (array)$options;
        return $node->list($class, $node->role_system(), $options_list);
    }
}