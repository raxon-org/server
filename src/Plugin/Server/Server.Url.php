<?php
namespace Plugin;

use Exception;
use Raxon\Module\Core;

trait Server_Url {

    /**
     * @throws Exception
     */
    public function server_url(string $name): ?string
    {
        $object = $this->object();
        $name = str_replace('.', '-', $name);
        ddd($object->config('server.url'));
        $url = $object->config('server.url.' . $name . '.' . $object->config('framework.environment'));
        if(empty($url)){
            $exception[] = 'Server url not found, You need to manually configure it using:';
            $exception[] = Core::binary($object) . ' raxon/server url create -name=' . $name;
            throw new Exception(implode(PHP_EOL, $exception));
        }
        if(
            $url &&
            substr($url, -1, 1) !== '/'
        ){
            $url .= '/';
        }
        elseif(!$url) {
            $url = '/';
        }
        return $url;
    }
}