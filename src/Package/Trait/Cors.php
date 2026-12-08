<?php
namespace Package\Raxon\Server\Trait;

use Exception;
use Raxon\Exception\ObjectException;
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
        if($response){
            $delete = [
                'uuid' => $response['node']->uuid,
            ];
            $response_delete = $node->delete($class, $node->role_system(), $delete);
        }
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
        if(
            property_exists($options, 'header') &&
            property_exists($options->header, 'expose') &&
            is_array($options->header->expose)
        ){
            $record->header->expose = $options->header->expose;
        }
        if(
            property_exists($options, 'header') &&
            property_exists($options->header, 'allow') &&
            is_array($options->header->allow)
        ){
            $record->header->allow = $options->header->allow;
        }
        if(
            property_exists($options, 'domain') &&
            is_array($options->domain)
        ){
            $record->domain = $options->domain;
        }
        if(property_exists($options, 'allow_credential')){
            $record->allow_credential = $options->allow_credential;
            if(
                is_string($record->allow_credential) &&
                in_array(
                    $record->allow_credential,
                    [
                        '1',
                        'true',
                        true
                    ],
                    true
                )
            ){
                $record->allow_credential = true;
            } else {
                $record->allow_credential = false;
            }
        }
        if(property_exists($options, 'max_age')){
            $record->max_age = intval($options->max_age);
        }
        if(
            property_exists($options, 'method') &&
            is_array($options->method)
        ){
            $record->method = $options->method;
        }
        $response = $node->create($class, $node->role_system(), $record);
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
            $patch['cors'] = $response['node']->uuid ?? '*';
            $response_patch = $node->patch($class, $node->role_system(), $patch);
        }
        return $response;
    }

    /**
     * @throws ObjectException
     * @throws Exception
     */
    public function domain_add(object $flags, object $options): array|null|false
    {
        if(!property_exists($options, 'function')){
            $options->function = __FUNCTION__;
        }
        $object = $this->object();
        $node = new Node($object);
        $class = 'System.Server.Cors';
        if (!Security::is_granted(
            $class,
            $node->role_system(),
            $options
        )) {
            return false;
        }
        $response = $node->record($class, $node->role_system());
        $domain = (array) $response['node']->domain ?? [];
        foreach($options->domain as $domain_add){
            $domain[] = $domain_add;
        }
        if(
            is_array($response) &&
            array_key_exists('node', $response) &&
            is_object($response['node']) &&
            property_exists($response['node'], 'uuid')
        ){
            $patch = [
                'uuid' => $response['node']->uuid,
                'domain' => $domain,
            ];
            return $node->patch($class, $node->role_system(), $patch);
        }
        $exception = [];
        $exception[] = 'No cors object, aborting...';
        $exception[] = 'Use below to get started:';
        $exception[] = 'app raxon/server cors create -domain[]=\'example.com\' -domain[]=\'*.example.com\'';
        throw new Exception(implode(PHP_EOL, $exception));
    }

    /**
     * @throws ObjectException
     * @throws Exception
     */
    public function domain_delete(object $flags, object $options): array|null|false
    {
        if (!property_exists($options, 'function')) {
            $options->function = __FUNCTION__;
        }
        $object = $this->object();
        $node = new Node($object);
        $class = 'System.Server.Cors';
        if (!Security::is_granted(
            $class,
            $node->role_system(),
            $options
        )) {
            return false;
        }
        $response = $node->record($class, $node->role_system());
        $domains = (array)$response['node']->domain ?? [];
        foreach ($domains as $nr => $domain) {
            foreach ($options->domain as $domain_delete) {
                if ($domain === $domain_delete) {
                    unset($domains[$nr]);
                }
            }
        }
        if (
            is_array($response) &&
            array_key_exists('node', $response) &&
            is_object($response['node']) &&
            property_exists($response['node'], 'uuid')
        ) {
            $patch = [
                'uuid' => $response['node']->uuid,
                'domain' => $domains,
            ];
            return $node->patch($class, $node->role_system(), $patch);
        }
        $exception = [];
        $exception[] = 'No cors object, aborting...';
        $exception[] = 'Use below to get started:';
        $exception[] = 'app raxon/server cors create -domain[]=\'example.com\' -domain[]=\'*.example.com\'';
        throw new Exception(implode(PHP_EOL, $exception));
    }
}