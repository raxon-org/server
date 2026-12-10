{{$request = request()}}
Package: {{$request.package}}

Module: {{$request.module|>string.uppercase.first}}

{{if(!is.empty($request.submodule))}}
Submodule: {{$request.submodule|>string.uppercase.first}}
{{/if}}

{{binary()}} {{$request.package}} {{$request.module}} create
{{binary()}} {{$request.package}} {{$request.module}} delete

