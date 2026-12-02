<?php
namespace Plugin;

trait Server {

    public function server(string $attribute): mixed
    {
        $object = $this->object();
        return $object->server($attribute);
    }

}