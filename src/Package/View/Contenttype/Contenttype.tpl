{{$request = request()}}
Package: {{$request.package}}

Module: {{$request.module|>string.uppercase.first}}

{{binary()}} {{$request.package}} {{$request.module}} create
{{binary()}} {{$request.package}} {{$request.module}} delete
{{binary()}} {{$request.package}} {{$request.module}} list
