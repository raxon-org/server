<?php
namespace Package\Raxon\Server\Trait;

use Exception;
use Raxon\Exception\ObjectException;
use Raxon\Node\Module\Node;
use Raxon\Node\Service\Security;

trait ContentType {

    /**
     * @throws ObjectException
     * @throws Exception
     */
    public function create(object $flags, object $options): array|null|false
    {
        $object = $this->object();
        $node = new Node($object);
        $class = 'System.Server.ContentType';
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
            !property_exists($options, 'extension') ||
            empty($options->extension)
        ){
            throw new Exception('Option: extension not set');
        }
        if(
            !property_exists($options, 'content_type') ||
            empty($options->content_type)
        ){
            throw new Exception('Option: content_type not set');
        }
        $response = $node->record($class, $node->role_system(), [
            'where' => [
                [
                    'attribute' => 'extension',
                    'value' => $options->extension,
                    'operator' => '===',
                ],
                'and',
                [
                    'attribute' => 'content_type',
                    'value' => $options->content_type,
                    'operator' => '===',
                ]
            ]
        ]);
        if(!$response){
            $record = (object) [
                'extension' => $options->extension,
                'content_type' => $options->content_type,
                '#class' => $class
            ];
            return $node->create($class, $node->role_system(), $record);
        }
        throw new Exception('Content_type already exists...');
    }

    /**
     * @throws ObjectException
     * @throws Exception
     */
    public function delete(object $flags, object $options): bool
    {
        $object = $this->object();
        $node = new Node($object);
        $class = 'System.Server.ContentType';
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
                !property_exists($options, 'extension') ||
                empty($options->extension)
            ){
                throw new Exception('Option: extension not set');
            }
            if(
                !property_exists($options, 'content_type') ||
                empty($options->content_type)
            ){
                throw new Exception('Option: content_type not set');
            }
            $response = $node->record($class, $node->role_system(), [
                'where' => [
                    [
                        'attribute' => 'extension',
                        'value' => $options->extension,
                        'operator' => '===',
                    ],
                    'and',
                    [
                        'attribute' => 'content_type',
                        'value' => $options->content_type,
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
        $class = 'System.Server.ContentType';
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