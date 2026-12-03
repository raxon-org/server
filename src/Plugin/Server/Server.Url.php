<?php
namespace Plugin;

use Exception;

trait Server_Url {

    /**
     * @throws Exception
     */
    public function server_url(string $name): ?string
    {
        $object = $this->object();
        $name = str_replace('.', '-', $name);
        $url = $object->config('server.url.' . $name . '.' . $object->config('framework.environment'));
        if(empty($url)){



            throw new Exception('Server url not found, is it manually configured: ' . $name);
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